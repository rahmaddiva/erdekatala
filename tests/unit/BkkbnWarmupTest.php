<?php

namespace Tests\Unit;

use App\Commands\BkkbnWarmup;
use App\Libraries\BkkbnMirrorService;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Regresi warmup Dallap per-kecamatan (2026-12-15):
 * - mode `all` & `--only dallap-kec` tanpa --kec menarik 1 kecamatan bergiliran
 *   (state di writable/cache/dallap_kec_rotasi.txt), bukan 11 sekaligus;
 * - --kec menerima id BKKBN, nama kecamatan, atau "all";
 * - --kec tak dikenal ditolak (null).
 */
final class BkkbnWarmupTest extends CIUnitTestCase
{
    private ReflectionClass $ref;
    private string $stateFile;
    private ?string $stateBackup = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ref = new ReflectionClass(BkkbnWarmup::class);
        $this->stateFile = WRITEPATH . 'cache/dallap_kec_rotasi.txt';
        if (is_file($this->stateFile)) {
            $this->stateBackup = file_get_contents($this->stateFile);
        } else {
            @unlink($this->stateFile);
        }
    }

    protected function tearDown(): void
    {
        if ($this->stateBackup !== null) {
            file_put_contents($this->stateFile, $this->stateBackup);
        } else {
            @unlink($this->stateFile);
        }
        parent::tearDown();
    }

    private function panggil(string $method, array $args = [])
    {
        $cmd = $this->ref->newInstanceWithoutConstructor();
        $m = $this->ref->getMethod($method);
        $m->setAccessible(true);

        return $m->invoke($cmd, ...$args);
    }

    public function testKecByIdBkkbn(): void
    {
        $hasil = $this->panggil('targetKecamatan', [new BkkbnMirrorService(), '5847']);

        $this->assertSame(['PELAIHARI' => 5847], $hasil);
    }

    public function testKecByNamaDenganNormalisasi(): void
    {
        $hasil = $this->panggil('targetKecamatan', [new BkkbnMirrorService(), 'bati-bati']);

        $this->assertSame(['BATI BATI' => 5845], $hasil);
    }

    public function testKecAllMengembalikanSemuaKecamatan(): void
    {
        $hasil = $this->panggil('targetKecamatan', [new BkkbnMirrorService(), 'all']);

        $this->assertCount(11, $hasil);
        $this->assertArrayHasKey('PELAIHARI', $hasil);
    }

    public function testKecTidakDikenalMengembalikanNull(): void
    {
        $this->assertNull($this->panggil('targetKecamatan', [new BkkbnMirrorService(), 'bogus']));
        $this->assertNull($this->panggil('targetKecamatan', [new BkkbnMirrorService(), '999999']));
    }

    public function testRotasiMenggilirSatuKecamatanPerRun(): void
    {
        $svc = new BkkbnMirrorService();
        $terpilih = [];
        for ($i = 0; $i < 12; $i++) {
            $hasil = $this->panggil('targetKecamatan', [$svc, null]);
            $this->assertCount(1, $hasil);
            $terpilih[] = array_key_first($hasil);
        }

        // 11 kecamatan bergiliran, lalu kembali ke awal (siklus 12 = 11 + 1).
        $this->assertCount(11, array_unique(array_slice($terpilih, 0, 11)));
        $this->assertSame($terpilih[0], $terpilih[11]);
    }

    public function testRewindTidakMenampilkan1970DanMemulihkanYangGagal(): void
    {
        $gagal  = WRITEPATH . 'cache/yankb_Tabel1_2096_05.html';
        $sukses = WRITEPATH . 'cache/yankb_Tabel21_2096_05.html';
        $asli   = time() - 600;
        foreach ([$gagal, $sukses] as $f) {
            file_put_contents($f, 'x');
            touch($f, $asli);
        }

        try {
            $mtime = $this->panggil('rewindTime', [2096, 'yankb', 5]);
            clearstatcache();
            $umur = time() - filemtime($gagal);
            $this->assertGreaterThanOrEqual(1800, $umur, 'harus dianggap kedaluwarsa');
            $this->assertLessThan(1900, $umur, 'tanggal tampil tidak boleh melompat ke masa lampau');

            touch($sukses); // fetch berhasil menulis ulang file
            $this->assertSame(1, $this->panggil('pulihkanMtime', [$mtime]));
            clearstatcache();
            $this->assertSame($asli, filemtime($gagal));
            $this->assertGreaterThan($asli, filemtime($sukses));
        } finally {
            @unlink($gagal);
            @unlink($sukses);
        }
    }
}
