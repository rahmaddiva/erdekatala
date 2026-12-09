<?php

namespace Tests\Unit;

use App\Libraries\DataTabelScope;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Menguji aturan scoping filter `id_desa` pada halaman Data Tabel
 * (tombol "Tabel" di kartu desa, role kecamatan).
 *
 * Tujuannya menjamin: kecamatan hanya boleh memfilter desa di wilayahnya,
 * dinas boleh semua, desa selalu diabaikan, dan input tak sah = diabaikan
 * (tidak pernah membocorkan data lintas wilayah).
 *
 * @internal
 */
final class DataTabelScopeTest extends CIUnitTestCase
{
    /** Desa 27 = Angsau, berada di kecamatan 7 (Pelaihari). */
    private array $desaAngsau = ['id_desa' => 27, 'id_kecamatan' => 7, 'nama_desa' => 'Angsau'];

    // ---- dinas: boleh desa mana pun ----

    public function testDinasBolehFilterDesaManaPun(): void
    {
        $this->assertSame(27, DataTabelScope::resolveDesaFilter('dinas', null, null, 27, $this->desaAngsau));
        // Dinas bahkan boleh desa di kecamatan lain (id_kecamatan berbeda tetap sah).
        $desaLain = ['id_desa' => 1, 'id_kecamatan' => 99];
        $this->assertSame(1, DataTabelScope::resolveDesaFilter('dinas', null, null, 1, $desaLain));
    }

    // ---- kecamatan: hanya desa di wilayahnya ----

    public function testKecamatanCocokMengizinkan(): void
    {
        // User kecamatan 7 meminta desa 27 (kecamatan 7) -> sah.
        $this->assertSame(27, DataTabelScope::resolveDesaFilter('kecamatan', 7, null, 27, $this->desaAngsau));
    }

    public function testKecamatanBedaWilayahMengabaikan(): void
    {
        // User kecamatan 7 meminta desa 27... tapi session user kecamatan 5 -> diabaikan.
        $this->assertNull(DataTabelScope::resolveDesaFilter('kecamatan', 5, null, 27, $this->desaAngsau));
    }

    public function testKecamatanCocokDenganSessionString(): void
    {
        // session() sering mengembalikan string; tetap harus cocok.
        $this->assertSame(27, DataTabelScope::resolveDesaFilter('kecamatan', '7', null, 27, $this->desaAngsau));
    }

    // ---- desa: selalu diabaikan (scope desa sudah terkunci) ----

    public function testDesaSelaluDiabaikanWalauDesaSendiri(): void
    {
        // Meski meminta desa-nya sendiri (27), role desa tetap null (sudah dibatasi scope query).
        $this->assertNull(DataTabelScope::resolveDesaFilter('desa', null, 27, 27, $this->desaAngsau));
        // Dan tentu saja desa lain -> null.
        $this->assertNull(DataTabelScope::resolveDesaFilter('desa', null, 27, 1, $this->desaAngsau));
    }

    // ---- input tidak sah: diabaikan ----

    public function testIdDesaNolAtauNegatifDiabaikan(): void
    {
        $this->assertNull(DataTabelScope::resolveDesaFilter('dinas', null, null, 0, $this->desaAngsau));
        $this->assertNull(DataTabelScope::resolveDesaFilter('kecamatan', 7, null, -3, $this->desaAngsau));
    }

    public function testDesaTidakDitemukanDiabaikan(): void
    {
        // find() gagal -> desaRow null -> diabaikan untuk semua scope.
        $this->assertNull(DataTabelScope::resolveDesaFilter('dinas', null, null, 27, null));
        $this->assertNull(DataTabelScope::resolveDesaFilter('kecamatan', 7, null, 27, null));
    }

    public function testScopeTidakDikenalDiabaikan(): void
    {
        $this->assertNull(DataTabelScope::resolveDesaFilter('rt', 7, null, 27, $this->desaAngsau));
        $this->assertNull(DataTabelScope::resolveDesaFilter('', 7, null, 27, $this->desaAngsau));
    }
}
