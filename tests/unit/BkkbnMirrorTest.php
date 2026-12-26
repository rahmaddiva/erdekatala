<?php

namespace Tests\Unit;

use App\Controllers\BkkbnMirror;
use App\Libraries\BkkbnMirrorService;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Regresi untuk perbaikan cache BKKBN:
 * - 2026-11-25: laporan YanKB/Dallap butuh timeout 90 dtk di CLI (JasperReports
 *   35–50 dtk); pesan fallback cache harus menyebut tanggal cache sebenarnya.
 * - 2026-12-15: request web CACHE-ONLY (tidak pernah fetch sinkron ke SIGA,
 *   yang membuat landing page menunggu 10–23 dtk saat cache dingin); httpGet
 *   tidak lagi fallback stream setelah curl gagal (dobel timeout); tulis cache
 *   atomik + lock single-flight.
 */
final class BkkbnMirrorTest extends CIUnitTestCase
{
    private ReflectionClass $ref;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ref = new ReflectionClass(BkkbnMirrorService::class);
    }

    private function panggil(string $method, array $args = [])
    {
        $m = $this->ref->getMethod($method);
        $m->setAccessible(true);

        return $m->invoke($this->ref->newInstance(), ...$args);
    }

    /** Path cache untuk tahun uji (jauh dari data produksi 2026). */
    private function cachePath(string $nama): string
    {
        return WRITEPATH . 'cache/' . $nama;
    }

    /** @param list<string> $files */
    private function bersihkan(array $files): void
    {
        foreach ($files as $f) {
            @unlink($f);
            @unlink($f . '.lock');
        }
    }

    public function testPeriodeDefaultJanuariMemakaiDesemberTahunLalu(): void
    {
        $periode = static fn (string $tanggal) => BkkbnMirrorService::periodeDefault(strtotime($tanggal));

        $this->assertSame([2026, 12], $periode('2026-12-31 23:59:59'));
        $this->assertSame([2026, 12], $periode('2027-01-01 00:00:00'));
        $this->assertSame([2026, 12], $periode('2027-01-31 23:59:59'));
        $this->assertSame([2027, 2], $periode('2027-02-01 00:00:00'));
    }

    public function testTimeoutLaporanCliMinimalSembilanPuluhDetik(): void
    {
        // PHPUnit berjalan di CLI, jadi jalur CLI yang diuji.
        $this->assertSame(90, $this->panggil('laporanTimeout'));
    }

    public function testCacheTimestampMemakaiMtimeFile(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'bkkbn_');
        file_put_contents($file, 'x');
        touch($file, strtotime('2026-11-20 19:13:27'));

        try {
            $this->assertSame('20 Nov 2026, 19:13', $this->panggil('cacheTimestamp', [$file]));
        } finally {
            @unlink($file);
        }
    }

    public function testCacheTimestampFileHilangTidakMelemparError(): void
    {
        $hasil = $this->panggil('cacheTimestamp', [sys_get_temp_dir() . '/tidak-ada-' . uniqid() . '.json']);

        $this->assertMatchesRegularExpression('/^\d{2} [A-Z][a-z]{2} \d{4}, \d{2}:\d{2}$/', $hasil);
    }

    public function testCacheSegarBerdasarkanUmurFile(): void
    {
        $file = $this->cachePath('test_segar_' . uniqid() . '.tmp');
        file_put_contents($file, 'x');

        try {
            $this->assertTrue($this->panggil('cacheSegar', [$file, 1800]));

            touch($file, time() - 3600);
            $this->assertFalse($this->panggil('cacheSegar', [$file, 1800]));
        } finally {
            @unlink($file);
        }

        $this->assertFalse($this->panggil('cacheSegar', [$file, 1800]));
    }

    public function testTulisCacheAtomikMenulisIsiLengkap(): void
    {
        $file = $this->cachePath('test_atomik_' . uniqid() . '.html');

        try {
            $this->panggil('tulisCacheAtomik', [$file, 'isi-baru']);
            $this->assertSame('isi-baru', file_get_contents($file));
            // Menimpa file lama juga harus berhasil.
            $this->panggil('tulisCacheAtomik', [$file, 'isi-lagi']);
            $this->assertSame('isi-lagi', file_get_contents($file));
        } finally {
            @unlink($file);
        }
    }

    public function testKunciRefreshMembuatFileLockDanBisaDilepas(): void
    {
        $file = $this->cachePath('test_kunci_' . uniqid() . '.json');

        try {
            $fp = $this->panggil('kunciRefresh', [$file]);
            $this->assertIsResource($fp);
            $this->assertFileExists($file . '.lock');

            $this->panggil('lepasKunci', [$fp]);
            $this->assertFalse(is_resource($fp));
        } finally {
            $this->bersihkan([$file]);
        }
    }

    public function testWebKrsMemakaiCacheBasiTanpaFetch(): void
    {
        $file = $this->cachePath('krs_monitoring_2099_kab.json');
        file_put_contents($file, json_encode([
            'rows' => [['namaDaerah' => 'PELAIHARI']],
            'updated_at' => '2026-12-15 10:00:00',
            'error' => null,
        ]));
        touch($file, time() - 3600);

        try {
            $svc = new WebBkkbnMirrorDouble();
            $t0 = microtime(true);
            $hasil = $svc->krs(2099, null);
            $elapsed = microtime(true) - $t0;

            $this->assertLessThan(2.0, $elapsed, 'Mode web tidak boleh menunggu gateway');
            $this->assertSame([['namaDaerah' => 'PELAIHARI']], $hasil['rows']);
            $this->assertStringContainsString('cache belum disegarkan', (string) $hasil['error']);
        } finally {
            $this->bersihkan([$file]);
        }
    }

    public function testWebKrsTanpaCacheLangsungMengembalikanErrorJelas(): void
    {
        $file = $this->cachePath('krs_monitoring_2098_kab.json');
        @unlink($file);

        $svc = new WebBkkbnMirrorDouble();
        $t0 = microtime(true);
        $hasil = $svc->krs(2098, null);
        $elapsed = microtime(true) - $t0;

        $this->assertLessThan(2.0, $elapsed);
        $this->assertSame([], $hasil['rows']);
        $this->assertNull($hasil['updated_at']);
        $this->assertStringContainsString('bkkbn:warmup', (string) $hasil['error']);
    }

    public function testWebYankbMemakaiCacheBasiTanpaFetch(): void
    {
        $file = $this->cachePath('yankb_Tabel1_2099_12.html');
        file_put_contents($file, '<table>cache lama</table>');
        touch($file, time() - 3600);

        try {
            $svc = new WebBkkbnMirrorDouble();
            $t0 = microtime(true);
            $hasil = $svc->yankb('Tabel1', 2099, 12);
            $elapsed = microtime(true) - $t0;

            $this->assertLessThan(2.0, $elapsed);
            $this->assertSame('<table>cache lama</table>', $hasil['html']);
            $this->assertNotNull($hasil['updated_at']);
            $this->assertStringContainsString('cache belum disegarkan', (string) $hasil['error']);
        } finally {
            $this->bersihkan([$file]);
        }
    }

    public function testWebYankbTanpaCacheLangsungErrorJelas(): void
    {
        $file = $this->cachePath('yankb_Tabel21_2098_12.html');
        @unlink($file);

        $svc = new WebBkkbnMirrorDouble();
        $t0 = microtime(true);
        $hasil = $svc->yankb('Tabel21', 2098, 12);
        $elapsed = microtime(true) - $t0;

        $this->assertLessThan(2.0, $elapsed);
        $this->assertSame('', $hasil['html']);
        $this->assertStringContainsString('bkkbn:warmup', (string) $hasil['error']);
    }

    public function testWebDallapCacheBasiTanpaFetch(): void
    {
        $file = $this->cachePath('dallap_Tabel2A_2099.html');
        file_put_contents($file, '<table>dallap lama</table>');
        touch($file, time() - 3600);

        try {
            $svc = new WebBkkbnMirrorDouble();
            $t0 = microtime(true);
            $hasil = $svc->dallap(2099, 12);
            $elapsed = microtime(true) - $t0;

            $this->assertLessThan(2.0, $elapsed);
            $this->assertNotEmpty($hasil['defs']);
            $this->assertNotNull($hasil['updated_at']);
            $this->assertStringContainsString('cache belum disegarkan', (string) $hasil['error']);
        } finally {
            $this->bersihkan([$file]);
        }
    }

    public function testWebDallapSemuaCacheBasiErrorDideduplikasi(): void
    {
        $tahun = 2097;
        $bulan = 12;
        $files = [];
        foreach (BkkbnMirrorService::dallapReportDefs() as $nama => $def) {
            $suffix = $def['monthly'] ? '_' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) : '';
            $f = $this->cachePath('dallap_' . $nama . '_' . $tahun . $suffix . '.html');
            file_put_contents($f, '<table><tr><td>1</td><td>DESA</td><td>5</td></tr></table>');
            touch($f, time() - 3600);
            $files[] = $f;
        }

        try {
            $svc = new WebBkkbnMirrorDouble();
            $hasil = $svc->dallap($tahun, $bulan);

            // Semua 8 laporan punya pesan identik → error cukup muncul SEKALI,
            // bukan diulang 8× dengan prefix label masing-masing.
            $this->assertSame(1, substr_count((string) $hasil['error'], 'cache belum disegarkan'));
            $this->assertStringNotContainsString('PKB:', (string) $hasil['error']);
        } finally {
            $this->bersihkan($files);
        }
    }

    public function testHttpGetDiblokirDiModeWeb(): void
    {
        $svc = new WebBkkbnMirrorDouble();
        $t0 = microtime(true);
        $hasil = $svc->httpGetPublik('https://siga-api-gateway.bkkbn.go.id/tidak-boleh-dipanggil', 30);
        $elapsed = microtime(true) - $t0;

        $this->assertNull($hasil);
        $this->assertLessThan(1.0, $elapsed);
    }
}

/**
 * Double khusus test: memaksa mode web (cache-only) tanpa mengubah PHP_SAPI.
 * Wrapper publik sempit hanya untuk method private trait yang diuji.
 */
final class WebBkkbnMirrorDouble
{
    use BkkbnMirror;

    private function bolehFetchLangsung(): bool
    {
        return false;
    }

    public function httpGetPublik(string $url, ?int $timeout = null): ?string
    {
        return $this->httpGet($url, $timeout);
    }

    public function krs(int $tahun = 2026, ?int $idKecamatanBkkbn = null): array
    {
        return $this->fetchMonitoringKrsInternal($tahun, $idKecamatanBkkbn);
    }

    public function yankb(string $reportName, int $tahun = 2026, int $bulan = 8): array
    {
        return $this->fetchYankbReportInternal($reportName, $tahun, $bulan);
    }

    public function dallap(int $tahun = 2026, int $bulan = 8): array
    {
        return $this->fetchDallapMatrixInternal($tahun, $bulan);
    }
}
