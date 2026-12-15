<?php

namespace Tests\Unit;

use App\Libraries\ChartPdf;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Unit test pemetaan topik -> seri ChartPdf (murni, tanpa DB).
 * Jalankan: php vendor/phpunit/phpunit/phpunit tests/unit/ChartPdfTest.php
 */
final class ChartPdfTest extends CIUnitTestCase
{
    private function row(): array
    {
        return [
            'jiwa_l' => 100, 'jiwa_p' => 90,
            'kk_l' => 30, 'kk_p' => 25, 'total_kk' => 55,
            'kk_pend_tidak_sekolah' => 5, 'kk_pend_sd' => 20, 'kk_pend_smp' => 10,
            'kk_pend_sma' => 12, 'kk_pend_diploma' => 3, 'kk_pend_s1' => 4, 'kk_pend_s2_s3' => 1,
            'kk_ker_pns' => 4, 'kk_ker_swasta' => 9, 'kk_ker_wiraswasta' => 8, 'kk_ker_pedagang' => 6,
            'kk_ker_tani' => 20, 'kk_ker_nelayan' => 2, 'kk_ker_buruh' => 4, 'kk_ker_tidak_kerja' => 2,
            'kk_kawin' => 33, 'kk_belum_kawin' => 18, 'kk_cerai_hidup' => 2, 'kk_cerai_mati' => 2,
            'jml_pus' => 30,
            'pus_pbi' => 15, 'pus_non_pbi' => 15, 'jkn' => 160, 'non_jkn' => 30,
            'pend_punya_akta_lahir' => 150,
            'kk_punya_akta_nikah' => 28,
            'u0_4_l' => 8, 'u0_4_p' => 7, 'u85_atas_l' => 1, 'u85_atas_p' => 2,
            'jml_balita' => 15, 'jml_remaja' => 25, 'jml_lansia' => 12,
            'jml_penggunaan_alat_kontrasepsi' => 28, 'kb_aktif' => 27,
            'penduduk_hub_kepala' => 50, 'penduduk_hub_istri' => 45,
            'penduduk_hub_anak' => 80, 'penduduk_hub_lainnya' => 15,
            'kk_punya_kartu_fisik' => 48, 'kk_belum_punya_kartu_fisik' => 7,
            'dok_kia' => 60, 'dok_akta_cerai' => 3,
            'u15_19_l' => 10, 'u15_19_p' => 9, 'u20_24_l' => 12, 'u20_24_p' => 11,
        ];
    }

    public function testTopicsCoverRequestedTitles(): void
    {
        $judul = array_column(ChartPdf::topics(), 'judul');
        $this->assertCount(16, $judul);
        $this->assertContains('Jumlah Jiwa dalam Keluarga Menurut Jenis Kelamin', $judul);
        $this->assertContains('Piramida Penduduk Berdasarkan Kelompok Umur dan Jenis Kelamin', $judul);
        $this->assertContains('Jumlah Kepemilikan BPJS Penduduk', $judul);
        $tipe = array_unique(array_column(ChartPdf::topics(), 'tipe'));
        $this->assertContains('donut', $tipe);
        $this->assertContains('kolom', $tipe);
        $this->assertContains('barh', $tipe);
        $this->assertContains('piramida', $tipe);
        $this->assertContains('stacked', $tipe);
    }

    public function testDerivedSeries(): void
    {
        $topics = array_column(ChartPdf::topics(), null, 'judul');
        $row = $this->row();

        $pus = ChartPdf::seriesFor($topics['Jumlah Kepala Keluarga (KK) Menurut Status PUS dan Non PUS'], $row);
        $this->assertSame(30, $pus[0]['value']);
        $this->assertSame(25, $pus[1]['value']); // 55 - 30

        $akta = ChartPdf::seriesFor($topics['Jumlah Penduduk yang Memiliki Akta Kelahiran'], $row);
        $this->assertSame(40, $akta[1]['value']); // 190 - 150

        $nikah = ChartPdf::seriesFor($topics['Jumlah KK Status Kawin yang Memiliki Akta Nikah'], $row);
        $this->assertSame(5, $nikah[1]['value']); // 33 - 28
    }

    public function testPyramidMapping(): void
    {
        $topics = array_column(ChartPdf::topics(), null, 'judul');
        $pir = ChartPdf::seriesFor($topics['Piramida Penduduk Berdasarkan Kelompok Umur dan Jenis Kelamin'], $this->row());
        $this->assertCount(18, $pir);
        $this->assertSame(['label' => '0-4', 'l' => 8, 'p' => 7], $pir[0]);
        $this->assertSame(['label' => '85+', 'l' => 1, 'p' => 2], $pir[17]);
    }

    public function testPagesSkipEmptyTopics(): void
    {
        $pages = ChartPdf::pagesFromRow($this->row(), 'Batulicin', 'Kuranji', 'uji', __FILE__);
        $judul = array_column($pages, 'judul');
        $this->assertContains('Jumlah Kepala Keluarga (KK) Menurut Jenis Kelamin', $judul);

        $pagesKosong = ChartPdf::pagesFromRow([], 'X', 'Y', 'uji', __FILE__);
        $this->assertSame([], $pagesKosong);
    }

    public function testNewTopicsAndRequireGuard(): void
    {
        $topics = array_column(ChartPdf::topics(), null, 'judul');
        $row = $this->row();

        $kelompok = ChartPdf::seriesFor($topics['Jumlah Penduduk Berdasarkan Kelompok Umur Khusus'], $row);
        $this->assertSame([15, 25, 12, 42], array_column($kelompok, 'value')); // produktif turunan piramida

        $hub = ChartPdf::seriesFor($topics['Jumlah Penduduk Berdasarkan Hubungan Keluarga'], $row);
        $this->assertSame([50, 45, 80, 15], array_column($hub, 'value'));

        // KIA hanya bila kolom sumber ada (require guard)
        $denganKia = array_column(ChartPdf::pagesFromRow($row, 'X', 'Y', 'uji', __FILE__), 'judul');
        $this->assertContains('Jumlah Penduduk yang Memiliki KIA', $denganKia);
        $tanpaKia = $row;
        unset($tanpaKia['dok_kia'], $tanpaKia['dok_akta_cerai']);
        $judulTanpa = array_column(ChartPdf::pagesFromRow($tanpaKia, 'X', 'Y', 'uji', __FILE__), 'judul');
        $this->assertNotContains('Jumlah Penduduk yang Memiliki KIA', $judulTanpa);
        $this->assertNotContains('Jumlah Penduduk yang Memiliki Akta Cerai', $judulTanpa);
    }

    public function testRenderPdfProducesPages(): void
    {
        $pages = ChartPdf::pagesFromRow($this->row(), 'Batulicin', 'Kuranji', 'uji', FCPATH . 'assets/img/logoheader.png');
        $pdf = ChartPdf::renderPdf($pages, FCPATH . 'assets/img/logoheader.png', 'uji');
        $this->assertStringStartsWith('%PDF', $pdf);
        $this->assertSame(count($pages), substr_count($pdf, '/Type /Page') - substr_count($pdf, '/Type /Pages'));
    }
}
