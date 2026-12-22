<?php

namespace App\Controllers;

/**
 * Cermin live API BKKBN (SIGA gateway) + cache file 30 menit.
 * Dipakai PublicController (halaman publik) dan ApiController (endpoint /api/v1/bkkbn/*).
 * Data BUKAN milik Erdekatala — selalu labeli sumber di konsumen.
 *
 * Method di trait ini sengaja `private`. Untuk memakainya dari luar
 * controller (mis. spark command), bungkus lewat App\Libraries\BkkbnMirrorService —
 * jangan ubah visibility di sini agar API-nya tidak melebar.
 *
 * Catatan penamaan: tiga method fetch*Internal dipakai sebagai implementasi
 * oleh BkkbnMirrorService (yang mengekspos nama publik tanpa suffix).
 */
trait BkkbnMirror
{
    /**
     * Apakah request boleh memanggil gateway BKKBN secara langsung?
     *
     * Hanya CLI (`php spark bkkbn:warmup`) yang boleh fetch sinkron. Request
     * web (landing page, halaman kecamatan, API) SELALU cache-only: membaca
     * file cache di writable/cache/ — termasuk cache basi — sehingga TTFB
     * tidak pernah menunggu gateway BKKBN. Sebelum perbaikan 2026-12-15,
     * cache dingin membuat landing page menunggu 10–23 dtk (terukur 23,2 dtk).
     *
     * Sengaja private seperti method trait lainnya (lihat AGENTS.md #19);
     * unit test mensimulasikan mode web dengan mendefinisikan method bernama
     * sama di class double (method class meng-override method trait).
     */
    private function bolehFetchLangsung(): bool
    {
        return PHP_SAPI === 'cli';
    }

    /**
     * Timeout per panggilan CLI untuk laporan JasperReports BKKBN (YanKB & Dallap).
     * Terukur di gateway: 35–50 dtk per laporan. Timeout lama 15 dtk membuat
     * warm-up hampir selalu gagal dan cache menua berhari-hari.
     */
    private const HTTP_REPORT_TIMEOUT_CLI = 90;

    /**
     * Timeout laporan YanKB/Dallap untuk request web. Dipertahankan untuk
     * kompatibilitas kontrak lama, tetapi jalur web kini cache-only sehingga
     * nilai ini tidak lagi dipakai untuk fetch sinkron.
     */
    private const HTTP_REPORT_TIMEOUT_WEB = 8;

    /**
     * Timeout laporan YanKB/Dallap: CLI 90 dtk, web 8 dtk.
     */
    private function laporanTimeout(): int
    {
        return PHP_SAPI === 'cli' ? self::HTTP_REPORT_TIMEOUT_CLI : self::HTTP_REPORT_TIMEOUT_WEB;
    }

    /** Label waktu cache yang jujur untuk pesan fallback ("data tersimpan per …"). */
    private function cacheTimestamp(string $cacheFile): string
    {
        $ts = is_file($cacheFile) ? (int) filemtime($cacheFile) : time();

        return date('d M Y, H:i', $ts);
    }

    /** True bila file cache ada dan umurnya masih di bawah TTL. */
    private function cacheSegar(string $cacheFile, int $ttl): bool
    {
        clearstatcache(true, $cacheFile);

        return is_file($cacheFile) && (time() - (int) filemtime($cacheFile)) < $ttl;
    }

    /** Baca payload JSON cache KRS; null bila file tidak ada / rusak. */
    private function bacaCacheKrs(string $cacheFile): ?array
    {
        if (!is_file($cacheFile)) {
            return null;
        }
        $cached = json_decode((string) @file_get_contents($cacheFile), true);

        return (is_array($cached) && isset($cached['rows'])) ? $cached : null;
    }

    /** Baca isi cache HTML; null bila file tidak ada / kosong. */
    private function bacaCacheHtml(string $cacheFile): ?string
    {
        if (!is_file($cacheFile)) {
            return null;
        }
        $cached = @file_get_contents($cacheFile);

        return ($cached !== false && $cached !== '') ? $cached : null;
    }

    /**
     * Kunci single-flight per file cache (flock). Mencegah dua proses CLI
     * (mis. cron + warmup manual) menarik laporan yang sama bersamaan.
     * Mengembalikan resource lock, atau null bila lock tidak bisa dibuat
     * (pemanggil tetap lanjut tanpa lock).
     */
    private function kunciRefresh(string $cacheFile)
    {
        $lockFile = $cacheFile . '.lock';
        if (!is_dir(dirname($lockFile))) {
            @mkdir(dirname($lockFile), 0755, true);
        }
        $fp = @fopen($lockFile, 'c');
        if (!$fp) {
            return null;
        }
        if (!@flock($fp, LOCK_EX)) {
            @fclose($fp);
            return null;
        }

        return $fp;
    }

    /** Lepas kunci refresh (aman dipanggil dengan null). */
    private function lepasKunci($fp): void
    {
        if (is_resource($fp)) {
            @flock($fp, LOCK_UN);
            @fclose($fp);
        }
    }

    /**
     * Tulis file cache secara atomik (tmp + rename) agar pembaca web tidak
     * pernah melihat file setengah jadi saat CLI sedang menyegarkan cache.
     */
    private function tulisCacheAtomik(string $cacheFile, string $isi): void
    {
        $dir = dirname($cacheFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $tmp = $cacheFile . '.tmp.' . getmypid() . '.' . bin2hex(random_bytes(4));
        if (@file_put_contents($tmp, $isi) === false) {
            return;
        }
        if (!@rename($tmp, $cacheFile)) {
            // Windows: rename bisa gagal bila tujuan sudah ada.
            @unlink($cacheFile);
            if (!@rename($tmp, $cacheFile)) {
                @unlink($tmp);
            }
        }
    }

    /** // ponytail: hardcoded BKKBN ids, ganti DB column jika berubah */
    private function bkkbnKecamatanMap(): array
    {
        return [
            'TAKISUNG'      => 6157,
            'JORONG'        => 5721,
            'PELAIHARI'     => 5847,
            'KURAU'         => 5846,
            'BATI BATI'     => 5845,
            'PANYIPATAN'    => 5844,
            'KINTAP'        => 5720,
            'TAMBANG ULANG' => 5712,
            'BATU AMPAR'    => 5843,
            'BAJUIN'        => 6625,
            'BUMI MAKMUR'   => 6624,
        ];
    }


    private function resolveBkkbnKecamatanId(string $nama): ?int
    {
        $key = strtoupper(trim(str_replace(['_', '-'], ' ', $nama)));
        $key = preg_replace('/\s+/', ' ', $key) ?? $key;
        return $this->bkkbnKecamatanMap()[$key] ?? null;
    }


    /**
     * Mirror live Monitoring KRS dari API BKKBN (Tanah Laut).
     * Cache file 30 menit. idKecamatan BKKBN opsional → drill-down desa.
     */
    private function fetchMonitoringKrsInternal(int $tahun = 2026, ?int $idKecamatanBkkbn = null): array
    {
        $cacheKey  = $tahun . ($idKecamatanBkkbn ? '_kec' . $idKecamatanBkkbn : '_kab');
        $cacheFile = WRITEPATH . 'cache/krs_monitoring_' . $cacheKey . '.json';
        $ttl = 1800; // 30 menit

        $cached = $this->bacaCacheKrs($cacheFile);
        if ($cached !== null && $this->cacheSegar($cacheFile, $ttl)) {
            return $cached;
        }

        // Mode web: cache-only — tidak pernah menunggu gateway BKKBN.
        if (!$this->bolehFetchLangsung()) {
            if ($cached !== null) {
                $asOf = strtotime((string) ($cached['updated_at'] ?? '')) ?: (int) filemtime($cacheFile);
                $cached['error'] = 'Menampilkan data tersimpan per ' . date('d M Y, H:i', $asOf)
                    . ' — cache belum disegarkan (jalankan bkkbn:warmup).';
                return $cached;
            }
            return ['rows' => [], 'updated_at' => null, 'error' => 'Data KRS belum ada di cache — jalankan bkkbn:warmup.'];
        }

        $lock = $this->kunciRefresh($cacheFile);
        try {
            // Double-check setelah dapat lock: proses lain mungkin baru menyegarkan cache.
            $cached = $this->bacaCacheKrs($cacheFile);
            if ($cached !== null && $this->cacheSegar($cacheFile, $ttl)) {
                return $cached;
            }

            $url = 'https://siga-api-gateway.bkkbn.go.id/modul-stunting-sigabaru/siga/stunting/getMonitoringKrs'
                . '?tahun=' . $tahun . '&periode=2&idProvinsi=22&idKabupaten=322';
            if ($idKecamatanBkkbn) {
                $url .= '&idKecamatan=' . $idKecamatanBkkbn;
            }

            // Throttle retry saat API down: skip fetch sinkron bila baru gagal < 10 menit lalu.
            $attemptFile = WRITEPATH . 'cache/krs_attempt_' . $cacheKey . '.txt';
            $throttled   = is_file($attemptFile) && (time() - filemtime($attemptFile)) < 600;
            $raw         = $throttled ? null : $this->httpGet($url);
            if ($raw === null) {
                if (!$throttled) {
                    @touch($attemptFile);
                    log_message('warning', 'KRS BKKBN tidak terjangkau: {url}', ['url' => $url]);
                }
                if ($cached !== null) {
                    $asOf = strtotime((string) ($cached['updated_at'] ?? '')) ?: (int) filemtime($cacheFile);
                    $cached['error'] = 'Menampilkan data tersimpan per ' . date('d M Y, H:i', $asOf)
                        . ' — sumber data BKKBN sementara tidak terjangkau.';
                    return $cached;
                }
                return ['rows' => [], 'updated_at' => null, 'error' => 'Gagal mengambil data KRS dari BKKBN.'];
            }

            $json = json_decode($raw, true);
            $rows = $json['data'] ?? [];
            if (!is_array($rows)) {
                $rows = [];
            }

            // Jangan timpa cache bagus dengan respons kosong.
            if ($rows === []) {
                @touch($attemptFile);
                if ($cached !== null && !empty($cached['rows'])) {
                    $cached['error'] = 'Data BKKBN terbaru kosong — menampilkan data tersimpan.';
                    return $cached;
                }
                return ['rows' => [], 'updated_at' => null, 'error' => 'Data KRS dari BKKBN kosong.'];
            }

            $payload = [
                'rows'       => $rows,
                'updated_at' => date('Y-m-d H:i:s'),
                'error'      => null,
            ];

            $this->tulisCacheAtomik($cacheFile, json_encode($payload));
            @unlink($attemptFile); // sukses: retry berikutnya langsung fetch

            return $payload;
        } finally {
            $this->lepasKunci($lock);
        }
    }


    /**
     * Mirror laporan YanKB bulanan per kecamatan dari SIGA BKKBN (JasperReports HTML).
     * $reportName: 'Tabel1' = Cakupan Laporan Tempat Pelayanan KB,
     *              'Tabel21' = Jumlah Pelayanan Peserta KB Baru per Metode Kontrasepsi.
     * Cache file 30 menit per reportName. Bulan 1-12, tahun 4 digit.
     */
    private function fetchYankbReportInternal(string $reportName, int $tahun = 2026, ?int $bulan = null): array
    {
        $bulan ??= (int) date('n');
        $cacheKey  = $reportName . '_' . $tahun . '_' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT);
        $cacheFile = WRITEPATH . 'cache/yankb_' . $cacheKey . '.html';
        $ttl = 1800; // 30 menit

        $cachedHtml = $this->bacaCacheHtml($cacheFile);
        if ($cachedHtml !== null && $this->cacheSegar($cacheFile, $ttl)) {
            return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)), 'error' => null];
        }

        // Mode web: cache-only — tidak pernah menunggu gateway BKKBN.
        if (!$this->bolehFetchLangsung()) {
            if ($cachedHtml !== null) {
                return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)),
                    'error' => 'Data cache — menampilkan data tersimpan per ' . $this->cacheTimestamp($cacheFile)
                        . ' (cache belum disegarkan).'];
            }
            return ['html' => '', 'updated_at' => null,
                'error' => 'Data YanKB belum ada di cache — jalankan bkkbn:warmup.'];
        }

        $lock = $this->kunciRefresh($cacheFile);
        try {
            // Double-check setelah dapat lock: proses lain mungkin baru menyegarkan cache.
            $cachedHtml = $this->bacaCacheHtml($cacheFile);
            if ($cachedHtml !== null && $this->cacheSegar($cacheFile, $ttl)) {
                return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)), 'error' => null];
            }

            $attemptFile = WRITEPATH . 'cache/yankb_attempt_' . $cacheKey . '.txt';
            $throttled   = is_file($attemptFile) && (time() - filemtime($attemptFile)) < 600;
            if ($throttled) {
                if ($cachedHtml !== null) {
                    return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)),
                        'error' => 'Data cache — API BKKBN tidak terjangkau. Menampilkan data tersimpan per ' . $this->cacheTimestamp($cacheFile) . '.'];
                }
                return ['html' => '', 'updated_at' => null, 'error' => 'API BKKBN tidak terjangkau — coba lagi beberapa menit lagi.'];
            }

            $filter = json_encode([
                'tahun'          => (string) $tahun,
                'bulan'          => $bulan,
                'provinsiId'     => '22',
                'kabupatenId'    => '322',
                'reportName'     => $reportName,
                'reportType'     => 'html',
                'reportCategory' => 'YanKB-Bulanan-Kec',
            ]);
            $url = 'https://siga-api-gateway.bkkbn.go.id/report-siga-yankb-ocp/viewReport'
                . '?filterPencarian=' . urlencode($filter);

            $raw = $this->httpGet($url, $this->laporanTimeout());
            if ($raw === null || trim($raw) === '') {
                @touch($attemptFile);
                if ($cachedHtml !== null) {
                    return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)),
                        'error' => 'Data cache — API BKKBN tidak terjangkau. Menampilkan data tersimpan per ' . $this->cacheTimestamp($cacheFile) . '.'];
                }
                return ['html' => '', 'updated_at' => null, 'error' => 'Gagal mengambil data Cakupan Laporan Tempat Pelayanan KB dari BKKBN.'];
            }
            @unlink($attemptFile);

            $this->tulisCacheAtomik($cacheFile, $raw);

            return ['html' => $raw, 'updated_at' => date('Y-m-d H:i:s'), 'error' => null];
        } finally {
            $this->lepasKunci($lock);
        }
    }


    /** Definis laporan Dallap: reportName => [label, kolom jumlah (1-based), kategori, bulanan?]. */
    private function dallapReports(): array
    {
        return [
            'Tabel2A'  => ['label' => 'PKB',        'qtyCol' => 3, 'category' => 'Dallap-Tahunan', 'monthly' => false],
            'Tabel11A' => ['label' => 'UPPKA',      'qtyCol' => 4, 'category' => 'Dallap-Tahunan', 'monthly' => false],
            'Tabel3A'  => ['label' => 'BKB',        'qtyCol' => 3, 'category' => 'Dallap-Bulanan', 'monthly' => true],
            'Tabel10A' => ['label' => 'BKL',        'qtyCol' => 4, 'category' => 'Dallap-Tahunan', 'monthly' => false],
            'Tabel9B'  => ['label' => 'BKR',        'qtyCol' => 3, 'category' => 'Dallap-Tahunan', 'monthly' => false],
            'Tabel12A' => ['label' => 'PIK Remaja', 'qtyCol' => 3, 'category' => 'Dallap-Tahunan', 'monthly' => false],
            'Tabel10'  => ['label' => 'PUS (SIGA)',      'qtyCol' => 3, 'category' => 'Dallap-Bulanan', 'monthly' => true],
            'Tabel11'  => ['label' => 'KB Aktif (SIGA)', 'qtyCol' => 3, 'category' => 'Dallap-Bulanan', 'monthly' => true],
        ];
    }


    /**
     * Matriks Rekap Bangga Kencana: 6 laporan Dallap level kecamatan (default),
     * atau per-desa jika $idKecamatanBkkbn diberikan. Cache HTML 30 menit per
     * (report, level, bulan). Return ['defs','rows','updated_at','error'];
     * rows = [['nama'=>..., 'kode'=>..., 'qty'=>[reportName=>int|null]]].
     */
    private function fetchDallapMatrixInternal(int $tahun = 2026, ?int $bulan = null, ?int $idKecamatanBkkbn = null, ?string $namaKecamatan = null): array
    {
        $bulan ??= (int) date('n');
        $defs = $this->dallapReports();
        $qty = [];
        $kode = [];
        $errors = [];
        $updated = null;

        foreach ($defs as $reportName => $def) {
            $r = $this->fetchDallapReport($reportName, $def, $tahun, $bulan, $idKecamatanBkkbn);
            if ($r['updated_at'] !== null && ($updated === null || $r['updated_at'] > $updated)) {
                $updated = $r['updated_at'];
            }
            if ($r['error'] !== null) {
                $errors[$def['label']] = $r['error'];
            }
            $parsed = $this->parseDallapRows($r['html'] ?? '', (int) $def['qtyCol'], $idKecamatanBkkbn !== null ? 'desa' : 'kec');
            foreach ($parsed['rows'] as $nama => $p) {
                $qty[$nama][$reportName] = $p['qty'];
                if (!isset($kode[$nama])) {
                    $kode[$nama] = $p['kode'];
                }
            }
        }

        $rows = [];
        foreach (array_keys($qty) as $nama) {
            $row = ['nama' => $nama, 'kode' => $kode[$nama] ?? null, 'qty' => []];
            foreach ($defs as $reportName => $def) {
                $row['qty'][$reportName] = $qty[$nama][$reportName] ?? null;
            }
            $rows[] = $row;
        }
        usort($rows, fn($a, $b) => ((int) ($a['kode'] ?? 99)) <=> ((int) ($b['kode'] ?? 99)));

        // Rangkum error: bila SEMUA laporan gagal dengan pesan identik (mis. cache
        // basi / belum ada di cache), tampilkan sekali saja — bukan diulang 8×.
        $errorText = null;
        if ($errors) {
            $unique = array_values(array_unique($errors));
            if (count($unique) === 1) {
                $errorText = $unique[0];
            } else {
                $parts = [];
                foreach ($errors as $label => $msg) {
                    $parts[] = $label . ': ' . $msg;
                }
                $errorText = implode(' ', $parts);
            }
        }

        return [
            'defs'        => $defs,
            'rows'        => $rows,
            'updated_at'  => $updated,
            'error'       => $errorText,
            'nama_kecamatan' => $namaKecamatan,
        ];
    }


    /** Fetch 1 laporan Dallap level kabupaten/kecamatan/desa; return ['html','updated_at','error']. */
    private function fetchDallapReport(string $reportName, array $def, int $tahun, int $bulan, ?int $idKecamatanBkkbn = null): array
    {
        $suffix = $def['monthly'] ? '_' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) : '';
        $suffix .= $idKecamatanBkkbn ? '_kec' . $idKecamatanBkkbn : '';
        $cacheFile = WRITEPATH . 'cache/dallap_' . $reportName . '_' . $tahun . $suffix . '.html';
        $ttl = 1800; // 30 menit

        $cachedHtml = $this->bacaCacheHtml($cacheFile);
        if ($cachedHtml !== null && $this->cacheSegar($cacheFile, $ttl)) {
            return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)), 'error' => null];
        }

        // Mode web: cache-only — tidak pernah menunggu gateway BKKBN.
        if (!$this->bolehFetchLangsung()) {
            if ($cachedHtml !== null) {
                return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)),
                    'error' => 'cache belum disegarkan — jalankan bkkbn:warmup'];
            }
            return ['html' => '', 'updated_at' => null, 'error' => 'belum ada di cache — jalankan bkkbn:warmup'];
        }

        $lock = $this->kunciRefresh($cacheFile);
        try {
            // Double-check setelah dapat lock: proses lain mungkin baru menyegarkan cache.
            $cachedHtml = $this->bacaCacheHtml($cacheFile);
            if ($cachedHtml !== null && $this->cacheSegar($cacheFile, $ttl)) {
                return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)), 'error' => null];
            }

            $attemptFile = WRITEPATH . 'cache/dallap_attempt_' . $tahun . $suffix . '.txt';
            $throttled   = is_file($attemptFile) && (time() - filemtime($attemptFile)) < 600;
            if ($throttled) {
                if ($cachedHtml !== null) {
                    return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)),
                        'error' => 'Data cache — API BKKBN tidak terjangkau. Menampilkan data tersimpan per ' . $this->cacheTimestamp($cacheFile) . '.'];
                }
                return ['html' => '', 'updated_at' => null, 'error' => 'API BKKBN tidak terjangkau — coba lagi beberapa menit lagi.'];
            }

            $filter = ['tahun' => (string) $tahun, 'provinsiId' => '22', 'kabupatenId' => '322',
                'reportName' => $reportName, 'reportType' => 'html', 'reportCategory' => $def['category']];
            if ($def['monthly']) {
                $filter['bulan'] = $bulan;
            }
            if ($idKecamatanBkkbn !== null) {
                $filter['kecamatanId'] = (string) $idKecamatanBkkbn;
            }
            $url = 'https://siga-api-gateway.bkkbn.go.id/report-siga-dallap-ocp/viewReport'
                . '?filterPencarian=' . urlencode(json_encode($filter));

            $raw = $this->httpGet($url, $this->laporanTimeout());
            if ($raw === null || trim($raw) === '') {
                @touch($attemptFile);
                if ($cachedHtml !== null) {
                    return ['html' => $cachedHtml, 'updated_at' => date('Y-m-d H:i:s', filemtime($cacheFile)),
                        'error' => 'Data cache — API BKKBN tidak terjangkau. Menampilkan data tersimpan per ' . $this->cacheTimestamp($cacheFile) . '.'];
                }
                return ['html' => '', 'updated_at' => null, 'error' => 'Gagal mengambil data ' . $def['label'] . ' dari BKKBN.'];
            }
            @unlink($attemptFile);

            $this->tulisCacheAtomik($cacheFile, $raw);

            return ['html' => $raw, 'updated_at' => date('Y-m-d H:i:s'), 'error' => null];
        } finally {
            $this->lepasKunci($lock);
        }
    }


    /**
     * Parse kolom jumlah (1-based) per baris wilayah dari HTML JasperReports Dallap.
     * Level 'kec': baris = kecamatan (kode 01-11, header KECAMATAN).
     * Level 'desa': baris = desa (kode 4 digit, header KELURAHAN).
     * Return ['rows'=>[NAMA=>['kode'=>int,'qty'=>int]], 'nama_kecamatan'=>?string].
     * Baris JUMLAH TOTAL dilewati (jumlah dihitung ulang client-side).
     */
    private function parseDallapRows(string $html, int $qtyCol, string $level = 'kec'): array
    {
        $html = trim($html);
        $out = ['rows' => [], 'nama_kecamatan' => null];
        if ($html === '') {
            return $out;
        }
        $dom = new \DOMDocument();
        \libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        \libxml_clear_errors();
        $xp = new \DOMXPath($dom);

        $trs = $xp->query('//table[contains(@class,"jrPage")]/tr');
        if (!$trs || $trs->length === 0) {
            $trs = $xp->query('//table//tr');
        }
        if (!$trs || $trs->length === 0) {
            return $out;
        }

        // Level desa: judul "Kec : NAMA" dipakai sebagai nama kecamatan
        if ($level === 'desa') {
            foreach ($xp->query('//span | //td') as $s) {
                $t = trim(preg_replace('/\s+/', ' ', $s->textContent));
                if (preg_match('/^Kec\s*:\s*(.+)$/', $t, $m)) {
                    $out['nama_kecamatan'] = trim($m[1]);
                    break;
                }
            }
        }

        $codeRe = $level === 'desa' ? '/^\d{4}$/' : '/^\d{1,3}$/';
        foreach ($trs as $tr) {
            $cells = [];
            foreach ($xp->query('./td', $tr) as $td) {
                $cells[] = trim(preg_replace('/\s+/', ' ', $td->textContent));
            }
            // Buang spacer kosong di tepi (khas JasperReports) seperti parseYankbHtml
            while ($cells && reset($cells) === '') {
                array_shift($cells);
            }
            while ($cells && end($cells) === '') {
                array_pop($cells);
            }
            if (count($cells) < $qtyCol) {
                continue;
            }
            $kode = $cells[0];
            $nama = strtoupper(trim($cells[1] ?? ''));
            if (!preg_match($codeRe, (string) $kode) || $nama === '' || is_numeric($nama) || stripos($nama, 'total') !== false) {
                continue;
            }
            $qty = (int) str_replace([',', '.', ' '], '', (string) ($cells[$qtyCol - 1] ?? 0));
            $out['rows'][$nama] = ['kode' => (int) $kode, 'qty' => $qty];
        }
        return $out;
    }


    /**
     * Parse HTML JasperReports YanKB menjadi struktur tabel terstruktur
     * (headers multi-row + data rows). Return [] jika tidak dikenali.
     */
    private function parseYankbHtml(string $html): array
    {
        $html = trim($html);
        if ($html === '') {
            return [];
        }

        $dom = new \DOMDocument();
        \libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        \libxml_clear_errors();
        $xp = new \DOMXPath($dom);

        $trs = $xp->query('//table[contains(@class,"jrPage")]/tr');
        if (!$trs || $trs->length === 0) {
            return [];
        }

        // Kumpulkan semua baris sebagai array sel
        $allRows = [];
        foreach ($trs as $tr) {
            $cells = [];
            foreach ($xp->query('./td', $tr) as $td) {
                $text = trim(preg_replace('/\s+/', ' ', $td->textContent));
                $cells[] = [
                    't'  => $text,
                    'rs' => (int) ($td->getAttribute('rowspan') ?: 1),
                    'cs' => (int) ($td->getAttribute('colspan') ?: 1),
                ];
            }
            if ($cells) {
                $allRows[] = $cells;
            }
        }

        // Cari index baris 'KODE' → awal header
        $headerStart = -1;
        foreach ($allRows as $i => $row) {
            $merged = implode('', array_map(fn($c) => $c['t'], $row));
            $clean = preg_replace('/\s+/', '', $merged);
            if (strpos($clean, 'KODE') !== false && strpos($clean, 'KECAMATAN') !== false) {
                $headerStart = $i;
                break;
            }
        }
        if ($headerStart < 0) {
            return [];
        }

        // 4 baris header
        $headerRows = array_slice($allRows, $headerStart, 4);
        $dataRows   = array_slice($allRows, $headerStart + 4);

        // Buang sel kosong di tepi kiri/kanan (colspan 1, teks kosong)
        $stripEdges = static function (array &$rows): void {
            foreach ($rows as &$row) {
                while ($row && $row[0]['t'] === '' && $row[0]['cs'] === 1) {
                    array_shift($row);
                }
                while ($row && end($row)['t'] === '' && end($row)['cs'] === 1) {
                    array_pop($row);
                }
            }
            unset($row);
        };
        $stripEdges($headerRows);
        $stripEdges($dataRows);

        // Filter data rows: hanya baris dengan minimal 1 sel non-kosong
        $dataRows = array_values(array_filter($dataRows, fn($r) => implode('', array_column($r, 't')) !== ''));

        // Tandai baris total (terakhir, teks 'total')
        $totalIdx = -1;
        foreach ($dataRows as $i => $r) {
            $first = $r[0]['t'] ?? '';
            if (stripos($first, 'total') !== false) {
                $totalIdx = $i;
            }
        }

        // Bersihkan label Jasper yang menggabung kata
        $cleanLabel = static function (string $t): string {
            $t = str_replace(['YANGADA', 'YANGLAPOR', 'BIDANJEJARING'], ['YANG ADA', 'YANG LAPOR', 'BIDAN JEJARING'], $t);
            $t = preg_replace('/\(/', ' (', $t);
            return trim(preg_replace('/\s+/', ' ', $t));
        };

        // Bangun output
        $rows = [];
        foreach ($dataRows as $i => $r) {
            $cells = [];
            foreach ($r as $cell) {
                $cells[] = ['t' => $cleanLabel($cell['t']), 'cs' => $cell['cs']];
            }
            $rows[] = ['cells' => $cells, 'total' => ($i === $totalIdx)];
        }

        // Hitung posisi kolom separator grup dari header (grid expand rowspan/colspan)
        $seps = [];
        $grid = [];
        foreach ($headerRows as $ri => $row) {
            $c = 0;
            foreach ($row as $cell) {
                while (isset($grid[$ri][$c])) $c++;
                $endCol = $c + $cell['cs'];
                if ($cell['cs'] > 1) {
                    $seps[] = $endCol;
                }
                for ($dr = 0; $dr < $cell['rs']; $dr++) {
                    for ($dc = 0; $dc < $cell['cs']; $dc++) {
                        $grid[$ri + $dr][$c + $dc] = true;
                    }
                }
                $c = $endCol;
            }
        }
        $seps = array_values(array_unique($seps));
        sort($seps);

        // Bersihkan label header juga
        foreach ($headerRows as &$row) {
            foreach ($row as &$cell) {
                $cell['t'] = $cleanLabel($cell['t']);
            }
        }
        unset($row, $cell);

        return [
            'headers' => $headerRows,
            'rows'    => $rows,
            'seps'    => $seps,
        ];
    }


    /** GET remote URL — HANYA untuk CLI (warmup).
     *
     *  Request web tidak pernah memanggil gateway: semua fetch*Internal
     *  membaca cache (cache-only), dan httpGet() menolak dipanggil dari web
     *  sebagai lapis pertahanan kedua.
     *
     *  CLI: timeout 15 dtk untuk KRS, 90 dtk untuk laporan YanKB/Dallap
     *  (JasperReports terukur 35–50 dtk). Fallback stream hanya dipakai bila
     *  ekstensi curl tidak tersedia; kegagalan curl (timeout/koneksi) TIDAK
     *  diulang dengan stream — dulu ini membuat satu endpoint gagal memakan
     *  ~16 dtk (timeout dobel). */
    private function httpGet(string $url, ?int $timeout = null): ?string
    {
        if (!$this->bolehFetchLangsung()) {
            log_message('warning', 'httpGet diblokir di request web (cache-only): {url}', ['url' => $url]);
            return null;
        }

        $timeout ??= 15;

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => $timeout,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTPHEADER     => ['Accept: application/json'],
                CURLOPT_SSL_VERIFYPEER => true,
            ]);
            $body  = curl_exec($ch);
            $code  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err   = curl_error($ch) ?: '-';
            curl_close($ch);
            if ($body !== false && $code >= 200 && $code < 300) {
                return $body;
            }
            log_message('debug', 'httpGet gagal: {url} (HTTP {code}, curl: {err})', ['url' => $url, 'code' => $code, 'err' => $err]);

            // Gagal koneksi/timeout: jangan fallback ke stream (dobel waktu tunggu).
            return null;
        }

        // Fallback stream hanya bila ekstensi curl tidak tersedia.
        $ctx = stream_context_create([
            'http' => [
                'method'  => 'GET',
                'timeout' => $timeout,
                'header'  => "Accept: application/json\r\n",
            ],
            'ssl' => [
                'verify_peer'      => true,
                'verify_peer_name' => true,
            ],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        if ($body === false) {
            log_message('debug', 'httpGet fallback gagal: {url}', ['url' => $url]);
            return null;
        }
        return $body;
    }

}