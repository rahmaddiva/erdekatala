<?php

namespace App\Libraries;

use App\Controllers\BkkbnMirror;

/**
 * Pembungkus tipis trait BkkbnMirror supaya bisa dipakai di luar Controller,
 * khususnya dari spark command (CLI) yang tidak punya konteks HTTP.
 *
 * Kenapa perlu class ini: method di trait sengaja `private` agar tidak bocor
 * sebagai API publik. Method private hanya bisa dipanggil dari dalam class
 * yang memakai trait, jadi di sini disediakan wrapper publik yang sempit —
 * bukan membuka seluruh trait.
 *
 * Pemakaian: (new BkkbnMirrorService())->fetchMonitoringKrs(2026, 6157)
 */
class BkkbnMirrorService
{
    use BkkbnMirror;

    /**
     * Daftar kecamatan BKKBN: nama tampilan => id BKKBN.
     * Diambil dari trait supaya tidak ada daftar kedua yang bisa basi.
     */
    public function kecamatanMap(): array
    {
        return $this->bkkbnKecamatanMap();
    }

    /**
     * Periode default laporan BKKBN: tahun & bulan berjalan. Januari memakai
     * Desember tahun lalu karena data tahun baru di SIGA belum terisi.
     *
     * @return array{0:int,1:int} [tahun, bulan]
     */
    public static function periodeDefault(?int $waktu = null): array
    {
        $waktu ??= time();
        $tahun = (int) date('Y', $waktu);
        $bulan = (int) date('n', $waktu);

        return $bulan === 1 ? [$tahun - 1, 12] : [$tahun, $bulan];
    }

    /** Monitoring VERVAL KRS. $idKecamatanBkkbn null = level kabupaten. */
    public function fetchMonitoringKrs(int $tahun, ?int $idKecamatanBkkbn = null): array
    {
        return $this->fetchMonitoringKrsInternal($tahun, $idKecamatanBkkbn);
    }

    /** Laporan YanKB. $reportName: Tabel1 | Tabel21. */
    public function fetchYankbReport(string $reportName, int $tahun, int $bulan): array
    {
        return $this->fetchYankbReportInternal($reportName, $tahun, $bulan);
    }

    /** Matriks Rekap Bangga Kencana (Dallap) level kabupaten. */
    public function fetchDallapMatrix(int $tahun, int $bulan): array
    {
        return $this->fetchDallapMatrixInternal($tahun, $bulan);
    }

    /** Matriks Dallap level per-kecamatan (rincian per desa) — dipakai warmup rotasi. */
    public function fetchDallapMatrixKecamatan(int $tahun, int $bulan, int $idKecamatanBkkbn, ?string $namaKecamatan = null): array
    {
        return $this->fetchDallapMatrixInternal($tahun, $bulan, $idKecamatanBkkbn, $namaKecamatan);
    }

    /**
     * Definisi laporan Dallap (reportName => ['label','qtyCol','category','monthly']).
     * Dipakai command warm-up untuk menghitung nama file cache tanpa
     * menduplikasi definisinya.
     */
    public static function dallapReportDefs(): array
    {
        return (new self())->dallapReports();
    }
}
