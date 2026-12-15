<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Generator PDF chart per subjudul (1414×1000 px @96dpi = 1061×750 pt).
 *
 * Satu halaman = satu subjudul, mengikuti resep chart global AGENTS.md:
 * logoheader center atas, judul topik saja, subtitle wilayah·sumber,
 * footnote sumber, palet #1b3a5f #2980b9 #e67e22 #1f8a70, semua batang
 * berlabel nilai. Bar digambar dari tabel HTML (dompdf tidak andal di
 * flex/conic-gradient). Topik tanpa data tidak dibuat halamannya.
 */
class ChartPdf
{
    private const PALETTE = ['#1b3a5f', '#2980b9', '#e67e22', '#1f8a70', '#7d3c98', '#b03a2e', '#2e86c1', '#935116'];

    /** Definisi topik berbasis kolom DB (laporan_agregat / profil_dukcapil). */
    public static function topics(): array
    {
        return [
            ['judul' => 'Jumlah Jiwa dalam Keluarga Menurut Jenis Kelamin', 'tipe' => 'donut',
                'seri' => [['label' => 'Laki-laki', 'field' => 'jiwa_l'], ['label' => 'Perempuan', 'field' => 'jiwa_p']]],
            ['judul' => 'Jumlah Kepala Keluarga (KK) Menurut Jenis Kelamin', 'tipe' => 'kolom',
                'seri' => [['label' => 'Laki-laki', 'field' => 'kk_l'], ['label' => 'Perempuan', 'field' => 'kk_p']]],
            ['judul' => 'Jumlah Kepala Keluarga (KK) Berdasarkan Tingkat Pendidikan', 'tipe' => 'barh',
                'seri' => [
                    ['label' => 'Tidak Sekolah', 'field' => 'kk_pend_tidak_sekolah'],
                    ['label' => 'SD', 'field' => 'kk_pend_sd'],
                    ['label' => 'SMP', 'field' => 'kk_pend_smp'],
                    ['label' => 'SMA', 'field' => 'kk_pend_sma'],
                    ['label' => 'Diploma', 'field' => 'kk_pend_diploma'],
                    ['label' => 'S1', 'field' => 'kk_pend_s1'],
                    ['label' => 'S2/S3', 'field' => 'kk_pend_s2_s3'],
                ]],
            ['judul' => 'Jumlah Kepala Keluarga (KK) Berdasarkan Jenis Pekerjaan', 'tipe' => 'barh',
                'seri' => [
                    ['label' => 'PNS', 'field' => 'kk_ker_pns'],
                    ['label' => 'Swasta', 'field' => 'kk_ker_swasta'],
                    ['label' => 'Wiraswasta', 'field' => 'kk_ker_wiraswasta'],
                    ['label' => 'Pedagang', 'field' => 'kk_ker_pedagang'],
                    ['label' => 'Tani', 'field' => 'kk_ker_tani'],
                    ['label' => 'Nelayan', 'field' => 'kk_ker_nelayan'],
                    ['label' => 'Buruh', 'field' => 'kk_ker_buruh'],
                    ['label' => 'Tidak Kerja', 'field' => 'kk_ker_tidak_kerja'],
                ]],
            ['judul' => 'Piramida Penduduk Berdasarkan Kelompok Umur dan Jenis Kelamin', 'tipe' => 'piramida',
                'grup' => ['0-4', '5-9', '10-14', '15-19', '20-24', '25-29', '30-34', '35-39', '40-44', '45-49', '50-54', '55-59', '60-64', '65-69', '70-74', '75-79', '80-84', '85+']],
            ['judul' => 'Jumlah KK Berdasarkan Status Perkawinan', 'tipe' => 'kolom',
                'seri' => [
                    ['label' => 'Kawin', 'field' => 'kk_kawin'],
                    ['label' => 'Belum Kawin', 'field' => 'kk_belum_kawin'],
                    ['label' => 'Cerai Hidup', 'field' => 'kk_cerai_hidup'],
                    ['label' => 'Cerai Mati', 'field' => 'kk_cerai_mati'],
                ]],
            ['judul' => 'Jumlah Kepala Keluarga (KK) Menurut Status PUS dan Non PUS', 'tipe' => 'donut',
                'note' => 'PUS = jml_pus; Non PUS = total KK − PUS (turunan).',
                'seri' => [
                    ['label' => 'PUS', 'field' => 'jml_pus'],
                    ['label' => 'Non PUS', 'field' => '_non_pus'],
                ]],
            ['judul' => 'Jumlah Penduduk Berdasarkan Kelompok Umur Khusus', 'tipe' => 'kolom',
                'note' => 'Balita 0–4 · Remaja 10–19 · Lansia 60+ (kolom jml_*); Produktif 15–64 turunan piramida.',
                'seri' => [
                    ['label' => 'Balita (0–4)', 'field' => 'jml_balita'],
                    ['label' => 'Remaja (10–19)', 'field' => 'jml_remaja'],
                    ['label' => 'Lansia (60+)', 'field' => 'jml_lansia'],
                    ['label' => 'Produktif (15–64)', 'field' => '_produktif'],
                ]],
            ['judul' => 'Jumlah Kepemilikan BPJS Penduduk', 'tipe' => 'kolom',
                'seri' => [
                    ['label' => 'PBI', 'field' => 'pus_pbi'],
                    ['label' => 'Non-PBI (PUS)', 'field' => 'pus_non_pbi'],
                    ['label' => 'Punya JKN (total)', 'field' => 'jkn'],
                    ['label' => 'Belum JKN', 'field' => 'non_jkn'],
                ]],
            ['judul' => 'Jumlah Penggunaan Metode Kontrasepsi PUS KB', 'tipe' => 'kolom',
                'note' => 'Penggunaan alat kontrasepsi vs peserta KB aktif (data laporan desa).',
                'seri' => [
                    ['label' => 'Penggunaan Alat Kontrasepsi', 'field' => 'jml_penggunaan_alat_kontrasepsi'],
                    ['label' => 'KB Aktif', 'field' => 'kb_aktif'],
                ]],
            ['judul' => 'Jumlah Penduduk yang Memiliki Akta Kelahiran', 'tipe' => 'donut',
                'note' => 'Punya = pend_punya_akta_lahir; Belum = total jiwa − punya (turunan).',
                'seri' => [
                    ['label' => 'Punya Akta Lahir', 'field' => 'pend_punya_akta_lahir'],
                    ['label' => 'Belum', 'field' => '_belum_akta'],
                ]],
            ['judul' => 'Jumlah Penduduk Berdasarkan Hubungan Keluarga', 'tipe' => 'kolom',
                'seri' => [
                    ['label' => 'Kepala Keluarga', 'field' => 'penduduk_hub_kepala'],
                    ['label' => 'Istri', 'field' => 'penduduk_hub_istri'],
                    ['label' => 'Anak', 'field' => 'penduduk_hub_anak'],
                    ['label' => 'Lainnya', 'field' => 'penduduk_hub_lainnya'],
                ]],
            ['judul' => 'Jumlah KK yang Memiliki Kartu Keluarga Fisik', 'tipe' => 'stacked',
                'seri' => [
                    ['label' => 'Punya KK Fisik', 'field' => 'kk_punya_kartu_fisik'],
                    ['label' => 'Belum Punya', 'field' => 'kk_belum_punya_kartu_fisik'],
                ]],
            ['judul' => 'Jumlah KK Status Kawin yang Memiliki Akta Nikah', 'tipe' => 'donut',
                'note' => 'Punya = kk_punya_akta_nikah; Belum = KK kawin − punya (turunan).',
                'seri' => [
                    ['label' => 'Punya Akta Nikah', 'field' => 'kk_punya_akta_nikah'],
                    ['label' => 'Belum', 'field' => '_belum_nikah'],
                ]],
            ['judul' => 'Jumlah Penduduk yang Memiliki KIA', 'tipe' => 'stacked', 'require' => 'dok_kia',
                'note' => 'Khusus snapshot Dukcapil. Punya = dok_kia; Belum = total jiwa − punya (turunan).',
                'seri' => [
                    ['label' => 'Punya KIA', 'field' => 'dok_kia'],
                    ['label' => 'Belum', 'field' => '_belum_kia'],
                ]],
            ['judul' => 'Jumlah Penduduk yang Memiliki Akta Cerai', 'tipe' => 'barh', 'require' => 'dok_akta_cerai',
                'note' => 'Khusus snapshot Dukcapil (basis penduduk).',
                'seri' => [
                    ['label' => 'Punya Akta Cerai', 'field' => 'dok_akta_cerai'],
                ]],
        ];
    }

    /** Nilai seri untuk satu topik dari satu baris data desa. Rumus turunan `_x` dihitung di sini. */
    public static function seriesFor(array $topic, array $row): array
    {
        $get = static fn(string $f): int => (int) ($row[$f] ?? 0);
        $totalKk = $get('total_kk') ?: ($get('kk_l') + $get('kk_p'));
        $produktif = 0;
        foreach (['u15_19', 'u20_24', 'u25_29', 'u30_34', 'u35_39', 'u40_44', 'u45_49', 'u50_54', 'u55_59', 'u60_64'] as $b) {
            $produktif += $get($b . '_l') + $get($b . '_p');
        }
        $derived = [
            '_non_pus'     => max(0, $totalKk - $get('jml_pus')),
            '_belum_akta'  => max(0, ($get('jiwa_l') + $get('jiwa_p')) - $get('pend_punya_akta_lahir')),
            '_belum_nikah' => max(0, $get('kk_kawin') - $get('kk_punya_akta_nikah')),
            '_produktif'   => $produktif,
            '_belum_kia'   => max(0, ($get('jiwa_l') + $get('jiwa_p')) - $get('dok_kia')),
        ];

        if (($topic['tipe'] ?? '') === 'piramida') {
            $out = [];
            foreach ($topic['grup'] as $i => $label) {
                $base = $label === '85+' ? 'u85_atas' : 'u' . str_replace('-', '_', $label);
                $out[] = ['label' => $label, 'l' => $get($base . '_l'), 'p' => $get($base . '_p')];
            }
            return $out;
        }

        $out = [];
        foreach ($topic['seri'] as $i => $s) {
            $out[] = [
                'label' => $s['label'],
                'value' => $derived[$s['field']] ?? $get($s['field']),
                'color' => self::PALETTE[$i % count(self::PALETTE)],
            ];
        }
        return $out;
    }

    /** Halaman dari baris DB; topik yang semua nilainya 0 dilewati. */
    public static function pagesFromRow(array $row, string $desa, string $kecamatan, string $sumber, string $logoAbs): array
    {
        $pages = [];
        foreach (self::topics() as $topic) {
            if (! empty($topic['require']) && empty($row[$topic['require']])) {
                continue; // kolom khusus sumber tertentu (mis. dok_kia hanya di profil_dukcapil)
            }
            $seri = self::seriesFor($topic, $row);
            $ada  = $topic['tipe'] === 'piramida'
                ? array_sum(array_column($seri, 'l')) + array_sum(array_column($seri, 'p')) > 0
                : array_sum(array_column($seri, 'value')) > 0;
            if (! $ada) {
                continue;
            }
            $pages[] = [
                'judul'    => $topic['judul'],
                'subtitle' => $desa . ' · ' . $kecamatan . ' · ' . $sumber,
                'note'     => $topic['note'] ?? '',
                'html'     => $topic['tipe'] === 'piramida' ? self::htmlPiramida($seri) : self::htmlSeri($seri, $topic['tipe']),
            ];
        }
        return $pages;
    }

    /** Satu halaman topik bebas (dipakai sumber SIGA BKKBN). $seri = [['label','value'],...] */
    public static function pageFromSeries(string $judul, array $seri, string $subtitle, string $note = '', ?string $tipe = null): array
    {
        $seri = array_map(static fn($s, $i) => [
            'label' => $s['label'], 'value' => (int) $s['value'],
            'color' => $s['color'] ?? self::PALETTE[$i % count(self::PALETTE)],
        ], $seri, array_keys($seri));

        return ['judul' => $judul, 'subtitle' => $subtitle, 'note' => $note,
            'html' => self::htmlSeri($seri, $tipe ?? (count($seri) === 2 ? 'stacked' : 'barh'))];
    }

    /** Registry file PNG donut sementara (dibersihkan renderPdf). */
    private static array $tmpImages = [];

    /**
     * Donut: digambar PNG via GD (dompdf tidak mendukung conic-gradient/SVG
     * inline). Bila GD tidak tersedia, fallback mosaik grid tabel.
     */
    private static function htmlDonut(array $seri): string
    {
        $img = self::donutPng($seri);
        if ($img !== null) {
            $total  = array_sum(array_column($seri, 'value')) ?: 1;
            $legend = '<div style="font-size:15pt;margin-bottom:14pt;">Total: <b>' . self::fmt($total) . '</b></div>';
            foreach ($seri as $s) {
                $pct = round($s['value'] / $total * 100, 1);
                $legend .= '<div style="font-size:15pt;margin-bottom:10pt;"><span style="display:inline-block;width:13pt;height:13pt;background:' . $s['color'] . ';"></span> '
                    . esc($s['label']) . ' — <b>' . self::fmt($s['value']) . '</b> (' . self::fmt($pct) . '%)</div>';
            }
            return '<table style="width:100%;border-collapse:collapse;margin-top:55pt;"><tr>'
                . '<td style="width:52%;vertical-align:middle;"><img src="' . $img . '" style="width:287pt;height:287pt;"></td>'
                . '<td style="width:48%;vertical-align:middle;padding-left:30pt;">' . $legend . '</td></tr></table>';
        }
        $total = array_sum(array_column($seri, 'value')) ?: 1;
        $segs  = [];
        foreach ($seri as $s) {
            $segs[] = [self::hexRgb($s['color']), $s['value'] / $total * 360];
        }
        $sample = static function (float $x, float $y) use ($segs): ?array {
            $r = sqrt($x * $x + $y * $y);
            if ($r < 0.52 || $r > 0.98) {
                return null;
            }
            $deg = (atan2($x, -$y) * 180 / M_PI + 360) % 360;
            $acc = 0.0;
            foreach ($segs as [$rgb, $span]) {
                $acc += $span;
                if ($deg < $acc) {
                    return $rgb;
                }
            }
            return $segs[count($segs) - 1][0];
        };

        $n    = 41;
        $grid = '<table style="border-collapse:collapse;">';
        for ($j = 0; $j < $n; $j++) {
            $grid .= '<tr>';
            for ($i = 0; $i < $n; $i++) {
                $cx = ($i - ($n - 1) / 2) / (($n - 1) / 2);
                $cy = ($j - ($n - 1) / 2) / (($n - 1) / 2);
                $rSum = $gSum = $bSum = 0;
                $cnt  = 0;
                for ($sy = -1; $sy <= 1; $sy++) {
                    for ($sx = -1; $sx <= 1; $sx++) {
                        $c = $sample($cx + $sx * 0.0167, $cy + $sy * 0.0167);
                        if ($c !== null) {
                            [$rSum, $gSum, $bSum] = [$rSum + $c[0], $gSum + $c[1], $bSum + $c[2]];
                            $cnt++;
                        }
                    }
                }
                // Sel di luar pita penuh transparan; sel tepi dicampur ke putih (latar halaman).
                $bg = $cnt === 9 ? sprintf('rgb(%d,%d,%d)', $rSum / 9, $gSum / 9, $bSum / 9)
                    : ($cnt === 0 ? 'transparent' : sprintf('rgb(%d,%d,%d)',
                        round($rSum / 9 + 255 * (9 - $cnt) / 9), round($gSum / 9 + 255 * (9 - $cnt) / 9), round($bSum / 9 + 255 * (9 - $cnt) / 9)));
                $grid .= '<td style="width:7pt;height:7pt;background:' . $bg . ';"></td>';
            }
            $grid .= '</tr>';
        }
        $grid .= '</table>';

        $legend = '<div style="font-size:15pt;margin-bottom:14pt;">Total: <b>' . self::fmt($total) . '</b></div>';
        foreach ($seri as $s) {
            $pct = round($s['value'] / $total * 100, 1);
            $legend .= '<div style="font-size:15pt;margin-bottom:10pt;"><span style="display:inline-block;width:13pt;height:13pt;background:' . $s['color'] . ';"></span> '
                . esc($s['label']) . ' — <b>' . self::fmt($s['value']) . '</b> (' . self::fmt($pct) . '%)</div>';
        }

        return '<table style="width:100%;border-collapse:collapse;margin-top:55pt;"><tr>'
            . '<td style="width:52%;vertical-align:middle;">' . $grid . '</td>'
            . '<td style="width:48%;vertical-align:middle;padding-left:30pt;">' . $legend . '</td></tr></table>';
    }

    private static function hexRgb(string $hex): array
    {
        return [hexdec(substr($hex, 1, 2)), hexdec(substr($hex, 3, 2)), hexdec(substr($hex, 5, 2))];
    }

    /** Gambar donut 600×600 via GD ke file sementara di assets/img; null bila GD tidak ada. */
    private static function donutPng(array $seri): ?string
    {
        if (! function_exists('imagefilledarc')) {
            return null;
        }
        $total = array_sum(array_column($seri, 'value')) ?: 1;
        $size  = 600;
        $im    = imagecreatetruecolor($size, $size);
        imagealphablending($im, false);
        imagesavealpha($im, true);
        $trans = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefilledrectangle($im, 0, 0, $size, $size, $trans);
        imagealphablending($im, true);

        $cx = $cy = $size / 2;
        $d  = $size - 16;
        $start = -90; // mulai dari atas (3 o'clock = 0 di GD)
        foreach ($seri as $s) {
            $span = (int) round($s['value'] / $total * 360);
            if ($span <= 0) {
                continue;
            }
            $rgb        = self::hexRgb($s['color']);
            $color      = imagecolorallocate($im, $rgb[0], $rgb[1], $rgb[2]);
            imagefilledarc($im, $cx, $cy, $d, $d, $start, $start + $span, $color, IMG_ARC_PIE);
            $start += $span;
        }
        // Bolong tengah: gambar ulang transparan.
        $hole = (int) round($d * 0.57);
        imagealphablending($im, false);
        imagefilledellipse($im, $cx, $cy, $hole, $hole, $trans);
        imagealphablending($im, true);

        $path = FCPATH . 'assets/img/.chart_donut_' . uniqid() . '.png';
        if (! imagepng($im, $path)) {
            imagedestroy($im);
            return null;
        }
        imagedestroy($im);
        self::$tmpImages[] = $path;
        return $path;
    }

    /** Kolom vertikal untuk sedikit kategori (2–6): label nilai tepat di atas batang, label kategori di bawah sumbu. */
    private static function htmlKolom(array $seri): string
    {
        $max  = max(array_column($seri, 'value')) ?: 1;
        $maxH = 300;
        $w    = round(100 / count($seri), 2);
        $bars = $labels = '';
        foreach ($seri as $s) {
            $h      = max(2, (int) round($s['value'] / $max * $maxH));
            $bars   .= '<td style="width:' . $w . '%;height:340pt;vertical-align:bottom;border-bottom:2pt solid #9aabc4;">'
                . '<div style="text-align:center;font-weight:bold;font-size:15pt;color:' . $s['color'] . ';margin-bottom:6pt;">' . self::fmt($s['value']) . '</div>'
                . '<div style="width:56%;margin:0 auto;height:' . $h . 'pt;background:' . $s['color'] . ';"></div></td>';
            $labels .= '<td style="width:' . $w . '%;text-align:center;font-size:13pt;padding-top:8pt;">' . esc($s['label']) . '</td>';
        }
        return '<table style="width:100%;border-collapse:collapse;margin-top:45pt;">'
            . '<tr>' . $bars . '</tr><tr>' . $labels . '</tr></table>';
    }

    private static function htmlSeri(array $seri, string $tipe): string
    {
        if ($tipe === 'donut') {
            return self::htmlDonut($seri);
        }
        if ($tipe === 'kolom') {
            return self::htmlKolom($seri);
        }
        // Area chart tersedia ≈460pt (halaman 750pt − margin/logo/judul/footnote).
        // Tinggi baris dihitung dari jumlah kategori agar halaman terisi proporsional,
        // bukan menumpuk di atas dengan ruang kosong di bawah.
        $area = 400;

        if ($tipe === 'stacked' && count($seri) === 2) {
            $total = array_sum(array_column($seri, 'value')) ?: 1;
            $cells = '';
            foreach ($seri as $s) {
                $pct = round($s['value'] / $total * 100, 2);
                $cells .= '<td style="width:' . $pct . '%;background:' . $s['color'] . ';color:#fff;text-align:center;font-weight:bold;font-size:17pt;padding:20pt 6pt;">' . self::fmt($s['value']) . ' (' . self::fmt($pct) . '%)</td>';
            }
            $legend = '';
            foreach ($seri as $s) {
                $legend .= '<span style="margin-right:26px;font-size:16pt;"><span style="display:inline-block;width:14pt;height:14pt;background:' . $s['color'] . ';"></span> ' . esc($s['label']) . '</span>';
            }
            // Bar di tengah vertikal area chart.
            return '<table style="width:100%;border-collapse:collapse;margin-top:185pt;"><tr>' . $cells . '</tr></table>'
                . '<div style="margin-top:26pt;text-align:center;">' . $legend . '</div>';
        }

        $n     = max(1, count($seri));
        $rowH  = (int) max(30, min(96, intdiv($area, $n)));
        $barH  = (int) round($rowH * 0.55);
        $font  = $rowH >= 80 ? 18 : ($rowH >= 52 ? 16 : 14);
        $top   = (int) round(($area - $n * $rowH) / 2) + 10; // kelompok bar di tengah vertikal
        $max   = max(array_column($seri, 'value')) ?: 1;
        $rows  = '';
        foreach ($seri as $s) {
            $pct = round($s['value'] / $max * 100, 2);
            $rows .= '<tr>'
                . '<td style="width:26%;height:' . $rowH . 'pt;text-align:right;padding:0 14pt 0 0;font-size:' . $font . 'pt;vertical-align:middle;">' . esc($s['label']) . '</td>'
                . '<td style="width:58%;height:' . $rowH . 'pt;padding:0 10pt;vertical-align:middle;"><div style="width:' . $pct . '%;height:' . $barH . 'pt;background:' . $s['color'] . ';"></div></td>'
                . '<td style="width:16%;height:' . $rowH . 'pt;font-weight:bold;font-size:' . $font . 'pt;vertical-align:middle;">' . self::fmt($s['value']) . '</td></tr>';
        }
        return '<table style="width:100%;border-collapse:collapse;margin-top:' . $top . 'pt;">' . $rows . '</table>';
    }

    private static function htmlPiramida(array $seri): string
    {
        $max = 1;
        foreach ($seri as $s) {
            $max = max($max, $s['l'], $s['p']);
        }
        // 19 baris (header + 18 grup) mengisi area 460pt → ±24pt/baris.
        $font = '12pt';
        $rows = '<tr><td style="width:38%;text-align:right;padding:4pt 12pt 4pt 0;font-size:' . $font . ';font-weight:bold;">Laki-laki</td>'
            . '<td style="width:24%;text-align:center;padding:4pt;font-size:' . $font . ';font-weight:bold;">Kelompok Umur</td>'
            . '<td style="width:38%;padding:4pt 0 4pt 12pt;font-size:' . $font . ';font-weight:bold;">Perempuan</td></tr>';
        foreach ($seri as $s) {
            $lp = round($s['l'] / $max * 100, 2);
            $pp = round($s['p'] / $max * 100, 2);
            $rows .= '<tr>'
                . '<td style="text-align:right;padding:1pt 12pt 1pt 0;vertical-align:middle;"><span style="color:#2980b9;font-weight:bold;font-size:' . $font . ';">' . self::fmt($s['l']) . '</span> <span style="display:inline-block;width:' . $lp . '%;max-width:62%;height:12pt;background:#2980b9;vertical-align:middle;"></span></td>'
                . '<td style="text-align:center;padding:1pt;font-size:' . $font . ';vertical-align:middle;">' . esc($s['label']) . '</td>'
                . '<td style="padding:1pt 0 1pt 12pt;vertical-align:middle;"><span style="display:inline-block;width:' . $pp . '%;max-width:62%;height:12pt;background:#e67e22;vertical-align:middle;"></span> <span style="color:#e67e22;font-weight:bold;font-size:' . $font . ';">' . self::fmt($s['p']) . '</span></td></tr>';
        }
        return '<table style="width:100%;border-collapse:collapse;margin-top:12pt;">' . $rows . '</table>';
    }

    /** Render semua halaman jadi satu PDF (1 halaman per subjudul). */
    public static function renderPdf(array $pages, string $logoAbs, string $sumberFoot): string
    {
        $opts = new Options();
        $opts->set('isRemoteEnabled', false);
        $opts->setChroot(FCPATH);

        $body = '';
        foreach ($pages as $i => $p) {
            $body .= ($i > 0 ? '<div style="page-break-before:always;"></div>' : '')
                . '<div style="text-align:center;"><img src="' . $logoAbs . '" style="height:56pt;"></div>'
                . '<div style="text-align:center;font-size:25pt;font-weight:bold;color:#1b3a5f;margin-top:10pt;">' . esc($p['judul']) . '</div>'
                . '<div style="text-align:center;font-size:12pt;color:#555;margin-top:6pt;">' . esc($p['subtitle']) . '</div>'
                . $p['html']
                . ($p['note'] !== '' ? '<div style="margin-top:26px;font-size:11pt;color:#555;">' . esc($p['note']) . '</div>' : '')
                . '<div style="margin-top:14px;font-size:10pt;color:#888;">Sumber: ' . esc($sumberFoot) . '</div>';
        }

        $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><style>'
            . 'body{font-family:DejaVu Sans,sans-serif;margin:20pt 36pt;}'
            . '</style></head><body>' . $body . '</body></html>';

        $pdf = new Dompdf($opts);
        $pdf->loadHtml($html);
        $pdf->setPaper([0, 0, 1061, 750], 'portrait'); // ukuran sudah landscape; 'landscape' akan menukarnya
        $pdf->render();

        $out = $pdf->output();
        foreach (self::$tmpImages as $f) {
            @unlink($f);
        }
        self::$tmpImages = [];

        return $out;
    }

    private static function fmt($v): string
    {
        return number_format((float) $v, 0, ',', '.');
    }
}
