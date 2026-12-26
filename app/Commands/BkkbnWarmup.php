<?php

namespace App\Commands;

use App\Libraries\BkkbnMirrorService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Panaskan cache mirror BKKBN (SIGA) supaya pengunjung landing page tidak
 * pernah disuguhi data basi.
 *
 * Alasan: cache KRS diambil on-demand saat pengguna klik ▶ pada kecamatan.
 * Kecamatan yang lama tidak dibuka akan menyimpan cache berbulan-bulan, dan
 * bila fetch ulang kebetulan kena gelombang gagal gateway (endpoint ini
 * flaky: terukur 60-75% sukses, gagal = 0 byte tanpa respons), pengguna
 * melihat banner "data tersimpan per <tanggal lama>".
 *
 * Perintah ini menarik ulang seluruh cache kabupaten + 11 kecamatan.
 *
 * Timeout: KRS 15 dtk/call (cepat), laporan YanKB/Dallap 90 dtk/call karena
 * JasperReports BKKBN terukur butuh 35–50 dtk untuk generate. Tanpa timeout
 * panjang, warm-up selalu gagal dan landing page menampilkan cache berhari-hari.
 *
 * Pemakaian:
 *   php spark bkkbn:warmup                    # KRS + YanKB + Dallap kab + 1 kecamatan (rotasi) Dallap
 *   php spark bkkbn:warmup --only krs         # hanya KRS
 *   php spark bkkbn:warmup --only yankb       # hanya laporan YanKB
 *   php spark bkkbn:warmup --only dallap      # hanya matriks Dallap kabupaten
 *   php spark bkkbn:warmup --only dallap-kec  # Dallap per-kecamatan (default: rotasi 1 kecamatan/run)
 *   php spark bkkbn:warmup --only dallap-kec --kec all      # semua 11 kecamatan (seed awal, lama)
 *   php spark bkkbn:warmup --only dallap-kec --kec 5847     # kecamatan tertentu (id BKKBN)
 *   php spark bkkbn:warmup --only dallap-kec --kec pelaihari
 *   php spark bkkbn:warmup --bulan 9          # bulan laporan YanKB/Dallap
 *
 * Dallap per-kecamatan (rincian per desa, dipakai AJAX getDallapDesa saat user
 * klik ▶) = 8 laporan JasperReports per kecamatan (bisa 1–2 menit). Menarik
 * semua 11 kecamatan sekaligus terlalu berat, jadi mode `all` dan
 * `--only dallap-kec` tanpa `--kec` menarik SATU kecamatan bergiliran
 * (state di writable/cache/dallap_kec_rotasi.txt) — semua kecamatan segar
 * setelah ~11 putaran cron.
 *
 * Catatan: parser CLI CodeIgniter hanya mengenal opsi bergaya `--nama nilai`
 * (dipisah spasi). Bentuk `--nama=nilai` TIDAK terbaca dan akan diabaikan
 * diam-diam. Kedua bentuk tetap ditangani di bawah agar tidak menyesatkan.
 */
class BkkbnWarmup extends BaseCommand
{
    protected $group       = 'Erdekatala';
    protected $name        = 'bkkbn:warmup';
    protected $description = 'Panaskan cache mirror BKKBN (KRS + YanKB + Dallap) agar landing page tidak menampilkan data basi.';
    protected $usage       = 'bkkbn:warmup [--only krs|yankb|dallap|dallap-kec|all] [--bulan 1..12] [--tahun YYYY] [--kec <id|nama|all>]';

    /** Jeda antar-request (mikrodetik) — sopan terhadap gateway, tidak memicu rate limit. */
    private const JEDA_US = 250_000;

    public function run(array $params)
    {
        [$tahunDefault, $bulanDefault] = BkkbnMirrorService::periodeDefault();
        $tahun = (int) ($this->opsi('tahun') ?: $tahunDefault);
        $bulan = (int) ($this->opsi('bulan') ?: $bulanDefault);
        $only  = (string) ($this->opsi('only') ?: 'all');

        if ($bulan < 1 || $bulan > 12) {
            CLI::error('Bulan harus 1-12.');
            return EXIT_ERROR;
        }
        if (!in_array($only, ['all', 'krs', 'yankb', 'dallap', 'dallap-kec'], true)) {
            CLI::error('--only harus salah satu dari: all, krs, yankb, dallap, dallap-kec');
            return EXIT_ERROR;
        }

        $svc = new BkkbnMirrorService();

        // Target kecamatan untuk Dallap per-kecamatan. Mode `all` & `dallap-kec`
        // tanpa --kec memakai rotasi 1 kecamatan per run; --kec all menarik semua
        // (seed awal / manual); --kec <id|nama> menarik kecamatan tertentu.
        $kecTargets = [];
        if ($only === 'all' || $only === 'dallap-kec') {
            $kecTargets = $this->targetKecamatan($svc, $this->opsi('kec'));
            if ($kecTargets === null) {
                CLI::error('--kec tidak dikenal. Pakai id BKKBN (mis. 5847), nama kecamatan, atau "all".');
                return EXIT_ERROR;
            }
        }

        // 1. Hapus penanda throttle supaya fetch benar-benar dicoba.
        //    Tanpa ini, kegagalan < 10 menit terakhir membuat semua request
        //    langsung dilayani cache basi dan warm-up tidak ada gunanya.
        //    HARUS mencakup yankb/dallap juga — dulu hanya krs, sehingga
        //    `--only yankb`/`--only dallap` selalu "GAGAL" palsu karena
        //    throttle dari percobaan sebelumnya.
        $polaThrottle = [];
        if ($only === 'all' || $only === 'krs') {
            $polaThrottle[] = 'krs_attempt_*.txt';
        }
        if ($only === 'all' || $only === 'yankb') {
            $polaThrottle[] = 'yankb_attempt_*.txt';
        }
        if (in_array($only, ['all', 'dallap', 'dallap-kec'], true)) {
            $polaThrottle[] = 'dallap_attempt_*.txt';
        }
        foreach ($polaThrottle as $pola) {
            foreach (glob(WRITEPATH . 'cache/' . $pola) ?: [] as $f) {
                @unlink($f);
            }
        }
        $mtimeAsli = $this->rewindTime($tahun, $only, $bulan, $kecTargets);

        $hasil = [];

        if ($only === 'all' || $only === 'krs') {
            $hasil[] = $this->warmKrs($svc, $tahun);
        }
        if ($only === 'all' || $only === 'yankb') {
            $hasil[] = $this->warmYankb($svc, $tahun, $bulan);
        }
        if ($only === 'all' || $only === 'dallap') {
            $hasil[] = $this->warmDallap($svc, $tahun, $bulan);
        }
        if (($only === 'all' || $only === 'dallap-kec') && $kecTargets) {
            $hasil[] = $this->warmDallapKec($svc, $tahun, $bulan, $kecTargets);
        }

        $dipulihkan = $this->pulihkanMtime($mtimeAsli);
        if ($dipulihkan > 0) {
            CLI::newLine();
            CLI::write('  ' . $dipulihkan . ' cache gagal di-refresh; mtime asli dikembalikan agar umurnya tidak menyesatkan.', 'light_gray');
        }

        return $this->ringkas($hasil, $only, $tahun, $bulan);
    }

    /**
     * Tarik KRS kabupaten + semua kecamatan.
     * Sengaja memakai endpoint per-kecamatan (bukan hanya kabupaten) supaya
     * cache drill-down desa ikut segar — itulah yang paling sering basi.
     */
    private function warmKrs(BkkbnMirrorService $svc, int $tahun): array
    {
        CLI::write('KRS — Monitoring VERVAL', 'yellow');

        // Daftar diambil dari trait, bukan disalin — supaya tidak ada daftar
        // kedua yang bisa basi bila id BKKBN berubah.
        $kecamatan = $svc->kecamatanMap();

        $ok = 0;
        $gagal = [];
        $t0 = microtime(true);

        $kab = $svc->fetchMonitoringKrs($tahun, null);
        $kabOk = empty($kab['error']) && !empty($kab['rows']);
        $this->baris('kabupaten', 'semua', $kabOk, count($kab['rows'] ?? []), $kab['error'] ?? null);
        $kabOk ? $ok++ : $gagal[] = 'kabupaten';
        usleep(self::JEDA_US);

        foreach ($kecamatan as $nama => $id) {
            $r = $svc->fetchMonitoringKrs($tahun, $id);
            $berhasil = empty($r['error']) && !empty($r['rows']);
            $this->baris('kecamatan', $nama, $berhasil, count($r['rows'] ?? []), $r['error'] ?? null);
            $berhasil ? $ok++ : $gagal[] = $nama;
            usleep(self::JEDA_US);
        }

        $total = 1 + count($kecamatan);

        return [
            'nama'   => 'KRS',
            'ok'     => $ok,
            'total'  => $total,
            'gagal'  => $gagal,
            'detik'  => round(microtime(true) - $t0, 1),
        ];
    }

    /** Tarik laporan YanKB (Tabel1 + Tabel21) untuk bulan terpilih. */
    private function warmYankb(BkkbnMirrorService $svc, int $tahun, int $bulan): array
    {
        CLI::write('YanKB — Cakupan & Pelayanan KB', 'yellow');

        $ok = 0;
        $gagal = [];
        $t0 = microtime(true);
        $reports = ['Tabel1' => 'Cakupan Laporan Tempat Pelayanan KB', 'Tabel21' => 'Jumlah Pelayanan Peserta KB Baru'];

        foreach ($reports as $name => $label) {
            $r = $svc->fetchYankbReport($name, $tahun, $bulan);
            $berhasil = empty($r['error']) && !empty($r['html']);
            $this->baris('YanKB', $label, $berhasil, $berhasil ? strlen($r['html']) : 0, $r['error'] ?? null, 'byte');
            $berhasil ? $ok++ : $gagal[] = $name;
            usleep(self::JEDA_US);
        }

        return ['nama' => 'YanKB', 'ok' => $ok, 'total' => count($reports), 'gagal' => $gagal, 'detik' => round(microtime(true) - $t0, 1)];
    }

    /** Tarik matriks Dallap level kabupaten (8 laporan sekaligus). */
    private function warmDallap(BkkbnMirrorService $svc, int $tahun, int $bulan): array
    {
        CLI::write('Dallap — Rekap Bangga Kencana', 'yellow');
        $t0 = microtime(true);

        $r = $svc->fetchDallapMatrix($tahun, $bulan);
        $rows = count($r['rows'] ?? []);
        $berhasil = $rows > 0;
        // Laporan Dallap tahunan tidak memakai bulan, jadi error parsial itu wajar —
        // yang penting ada baris terbentuk.
        $this->baris('Dallap', 'matriks kabupaten', $berhasil, $rows, $r['error'] ?? null, 'baris');

        return [
            'nama'  => 'Dallap',
            'ok'    => $berhasil ? 1 : 0,
            'total' => 1,
            'gagal' => $berhasil ? [] : ['matriks kabupaten'],
            'detik' => round(microtime(true) - $t0, 1),
        ];
    }

    /**
     * Tarik matriks Dallap per-kecamatan (rincian per desa) untuk kecamatan
     * target. Dipakai AJAX getDallapDesa (expand ▶ di tab Dallap & PUS/KB);
     * 8 laporan JasperReports per kecamatan, jadi dipanggil bergiliran.
     *
     * @param array<string,int> $kecTargets nama => id BKKBN
     */
    private function warmDallapKec(BkkbnMirrorService $svc, int $tahun, int $bulan, array $kecTargets): array
    {
        CLI::write('Dallap per-kecamatan — rincian desa', 'yellow');
        $t0 = microtime(true);

        $ok = 0;
        $gagal = [];
        foreach ($kecTargets as $nama => $id) {
            $r = $svc->fetchDallapMatrixKecamatan($tahun, $bulan, (int) $id, $nama);
            $rows = count($r['rows'] ?? []);
            $berhasil = $rows > 0;
            $this->baris('Dallap-kec', $nama, $berhasil, $rows, $r['error'] ?? null, 'baris');
            $berhasil ? $ok++ : $gagal[] = $nama;
        }

        return [
            'nama'  => 'Dallap-kec',
            'ok'    => $ok,
            'total' => count($kecTargets),
            'gagal' => $gagal,
            'detik' => round(microtime(true) - $t0, 1),
        ];
    }

    /**
     * Tentukan kecamatan target Dallap per-kecamatan.
     *
     * --kec kosong  → rotasi 1 kecamatan per run (state file di cache).
     * --kec all     → semua kecamatan (seed awal; lama, ±1–2 mnt/kecamatan).
     * --kec <id>    → id BKKBN (mis. 5847).
     * --kec <nama>  → nama kecamatan (case-insensitive, '-'/'_' dianggap spasi).
     *
     * @param array<string,int> $map nama => id BKKBN
     * @return array<string,int>|null null bila --kec tidak dikenal
     */
    private function targetKecamatan(BkkbnMirrorService $svc, ?string $kec): ?array
    {
        $map = $svc->kecamatanMap();
        $kec = $kec === null ? '' : trim($kec);

        if ($kec === '') {
            return $this->rotasiKecamatan($map);
        }
        if (strtolower($kec) === 'all') {
            return $map;
        }
        if (ctype_digit($kec)) {
            $id = (int) $kec;
            foreach ($map as $nama => $v) {
                if ((int) $v === $id) {
                    return [$nama => $id];
                }
            }
            return null;
        }

        $norm = static function (string $s): string {
            $s = strtoupper(trim(str_replace(['_', '-'], ' ', $s)));
            return preg_replace('/\s+/', ' ', $s) ?? $s;
        };
        $target = $norm($kec);
        foreach ($map as $nama => $id) {
            if ($norm($nama) === $target) {
                return [$nama => $id];
            }
        }

        return null;
    }

    /**
     * Rotasi deterministik 1 kecamatan per run: baca indeks berikutnya dari
     * writable/cache/dallap_kec_rotasi.txt lalu simpan indeks sesudahnya.
     * Semua kecamatan mendapat giliran setelah N putaran warm-up.
     *
     * @param array<string,int> $map nama => id BKKBN
     * @return array<string,int>
     */
    private function rotasiKecamatan(array $map): array
    {
        $names = array_keys($map);
        $n = count($names);
        if ($n === 0) {
            return [];
        }
        $stateFile = WRITEPATH . 'cache/dallap_kec_rotasi.txt';
        $idx = is_file($stateFile) ? (int) trim((string) @file_get_contents($stateFile)) : 0;
        $idx = (($idx % $n) + $n) % $n;

        $nama = $names[$idx];
        $next = ($idx + 1) % $n;
        if (!is_dir(dirname($stateFile))) {
            @mkdir(dirname($stateFile), 0755, true);
        }
        @file_put_contents($stateFile, (string) $next);

        return [$nama => $map[$nama]];
    }

    /** Satu baris hasil warm-up. */
    private function baris(string $kelompok, string $nama, bool $ok, int $jumlah, ?string $error, string $satuan = 'baris'): void
    {
        $label = str_pad($kelompok, 10) . str_pad(mb_substr($nama, 0, 34), 36);
        if ($ok) {
            CLI::write('  ' . $label . CLI::color("OK  {$jumlah} {$satuan}", 'green'));
            return;
        }
        $ket = $error ? mb_substr($error, 0, 60) : 'tidak ada data';
        CLI::write('  ' . $label . CLI::color('GAGAL', 'red') . '  ' . CLI::color($ket, 'light_gray'));
    }

    /**
     * Baca opsi CLI secara toleran terhadap dua gaya penulisan:
     *   --only krs        (didukung CodeIgniter)   -> terbaca
     *   --only=krs        (umum tapi TIDAK didukung) -> ditangani manual di sini
     *
     * Tanpa ini, `--only=krs` diabaikan diam-diam dan perintah berjalan
     * dengan cakupan penuh — perilaku yang menyesatkan.
     */
    private function opsi(string $nama): ?string
    {
        $nilai = CLI::getOption($nama);
        if ($nilai !== null && $nilai !== true) {
            return (string) $nilai;
        }

        // Bentuk `--nama=nilai`, termasuk bila CI4 menelannya jadi satu segmen.
        foreach (array_merge($_SERVER['argv'] ?? [], CLI::getSegments()) as $arg) {
            if (str_starts_with($arg, '--' . $nama . '=')) {
                return substr($arg, strlen($nama) + 3);
            }
        }

        // Flag tanpa nilai (mis. --all) dianggap string kosong, bukan null.
        return ($nilai === true) ? '' : null;
    }

    /**
     * Set mtime seluruh cache KRS ke 0 supaya TTL 30 menit dianggap kedaluwarsa
     * dan fetch benar-benar dijalankan. Kalau tidak, warm-up hanya akan
     * membaca cache (yang basi) tanpa menarik data baru.
     */
    private function rewindTime(int $tahun, string $only, int $bulan, array $kecTargets = []): array
    {
        // HANYA file yang benar-benar akan di-refresh oleh perintah ini.
        // Sengaja sempit: menyentuh file lain (mis. Dallap per-kecamatan yang
        // tak pernah di-refresh di sini) akan meninggalkannya bertimestamp 1970
        // bila fetch gagal — umurnya jadi menyesatkan dan tidak bisa dipulihkan.
        $files = [];
        if ($only === 'all' || $only === 'krs') {
            $files = array_merge($files, glob(WRITEPATH . 'cache/krs_monitoring_' . $tahun . '*.json') ?: []);
        }
        if ($only === 'all' || $only === 'yankb') {
            foreach (['Tabel1', 'Tabel21'] as $r) {
                $files[] = WRITEPATH . 'cache/yankb_' . $r . '_' . $tahun . '_' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) . '.html';
            }
        }
        if ($only === 'all' || $only === 'dallap') {
            // Level kabupaten saja; definisi diambil dari service.
            foreach (BkkbnMirrorService::dallapReportDefs() as $nama => $def) {
                $suffix = $def['monthly'] ? '_' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) : '';
                $files[] = WRITEPATH . 'cache/dallap_' . $nama . '_' . $tahun . $suffix . '.html';
            }
        }
        if (($only === 'all' || $only === 'dallap-kec') && $kecTargets) {
            // Level per-kecamatan untuk target rotasi / --kec.
            foreach (BkkbnMirrorService::dallapReportDefs() as $nama => $def) {
                $suffix = $def['monthly'] ? '_' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) : '';
                foreach ($kecTargets as $id) {
                    $files[] = WRITEPATH . 'cache/dallap_' . $nama . '_' . $tahun . $suffix . '_kec' . (int) $id . '.html';
                }
            }
        }

        $asli = [];
        foreach ($files as $f) {
            if (!is_file($f)) {
                continue;   // belum ada cache: tidak ada yang perlu disentuh
            }
            $asli[$f] = (int) filemtime($f);
            @touch($f, 1);
        }

        return $asli;
    }

    /**
     * Kembalikan mtime asli untuk cache yang GAGAL di-refresh.
     *
     * rewindTime() menandai mtime=1 agar TTL 30 menit dianggap kedaluwarsa.
     * Bila fetch-nya lalu gagal, file tetap bertimestamp 1970: isinya masih
     * benar (fallback basi) tapi umurnya menyesatkan dan TTL selamanya
     * dianggap lewat. Mtime asli dikembalikan supaya umur tetap jujur.
     */
    private function pulihkanMtime(array $asli): int
    {
        clearstatcache();
        $dipulihkan = 0;
        foreach ($asli as $f => $mtime) {
            if (!is_file($f)) {
                continue;
            }
            if (filemtime($f) <= 1) {
                @touch($f, $mtime);
                $dipulihkan++;
            }
        }
        return $dipulihkan;
    }

    /** Tabel ringkasan + exit code (non-zero bila ada yang gagal, agar bisa dipakai cron/monitoring). */
    private function ringkas(array $hasil, string $only, int $tahun, int $bulan): int
    {
        CLI::newLine();
        $rows = [];
        $okTotal = 0;
        $semua = 0;
        foreach ($hasil as $h) {
            $rows[] = [$h['nama'], $h['ok'] . ' / ' . $h['total'], $h['detik'] . 's', $h['gagal'] ? implode(', ', $h['gagal']) : '—'];
            $okTotal += $h['ok'];
            $semua   += $h['total'];
        }
        CLI::table($rows, ['Bagian', 'Berhasil', 'Durasi', 'Gagal']);

        $konteks = 'tahun ' . $tahun;
        if (in_array($only, ['yankb', 'dallap', 'dallap-kec', 'all'], true)) {
            $konteks .= ', bulan ' . $bulan;
        }
        CLI::write('Ringkasan: ' . $okTotal . '/' . $semua . ' berhasil (' . $konteks . ')');

        if ($okTotal === $semua) {
            CLI::write('Cache BKKBN sudah segar.', 'green');
            return EXIT_SUCCESS;
        }

        CLI::newLine();
        CLI::write('Sebagian gagal — gateway BKKBN sedang flaky (gagal = 0 byte tanpa respons).', 'yellow');
        CLI::write('Jalankan ulang perintah yang sama; data yang sudah berhasil tidak perlu diulang.', 'light_gray');
        return EXIT_ERROR;
    }
}
