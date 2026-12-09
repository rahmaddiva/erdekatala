<?php

namespace App\Controllers;

use App\Models\LaporanAgregatModel;

class DataTabelController extends BaseController
{
    public function index()
    {
        if (!can('data_tabel.view')) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $m      = new LaporanAgregatModel();
        $scope  = role_scope();
        // Cast int agar konsisten dengan aturan hardening (nilai masuk filter query).
        $bulan  = (int) $this->request->getGet('bulan');
        $tahun  = (int) $this->request->getGet('tahun');
        $idDesa = (int) $this->request->getGet('id_desa');

        // id_desa opsional: dipakai tombol "Tabel" dari kartu desa (kecamatan).
        // Divalidasi ke desa dalam scope role; jika tidak valid → diabaikan.
        $desaFilter = null;
        $namaDesaFilter = null;
        if ($idDesa > 0 && $scope !== 'desa') {
            $d = (new \App\Models\DesaModel())->find($idDesa);
            // Aturan scoping dipisah ke library murni agar mudah diuji (lihat DataTabelScopeTest).
            $desaFilter = \App\Libraries\DataTabelScope::resolveDesaFilter(
                $scope,
                session('id_kecamatan'),
                session('id_desa'),
                $idDesa,
                $d ?: null
            );
            if ($desaFilter !== null) {
                $namaDesaFilter = $d['nama_desa'] ?? null;
            }
        }

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April',   5 => 'Mei',       6 => 'Juni',
            7 => 'Juli',    8 => 'Agustus',   9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        // select semua kolom statistik + nama wilayah
        $base = $m->select('laporan_agregat.*, m_desa.nama_desa, kecamatan.nama_kecamatan')
                   ->join('m_desa',    'm_desa.id_desa = laporan_agregat.id_desa')
                   ->join('kecamatan', 'kecamatan.id_kecamatan = m_desa.id_kecamatan');

        if ($scope === 'desa') {
            $base->where('laporan_agregat.id_desa', session('id_desa'));
        } elseif ($scope === 'kecamatan') {
            $base->where('m_desa.id_kecamatan', session('id_kecamatan'));
        }

        if ($bulan) $base->where('laporan_agregat.bulan', $bulan);
        if ($tahun) $base->where('laporan_agregat.tahun', $tahun);
        if ($desaFilter) $base->where('laporan_agregat.id_desa', $desaFilter);

        // daftar tahun untuk dropdown, di-scope sesuai role (desa: tahun yang ada
        // di laporannya saja; kecamatan: se-kecamatannya; dinas: semua).
        $tahunBase = (new LaporanAgregatModel())->select('laporan_agregat.tahun')->distinct()
            ->join('m_desa', 'm_desa.id_desa = laporan_agregat.id_desa');
        if ($scope === 'desa') {
            $tahunBase->where('laporan_agregat.id_desa', session('id_desa'));
        } elseif ($scope === 'kecamatan') {
            $tahunBase->where('m_desa.id_kecamatan', session('id_kecamatan'));
        }
        $tahunList = $tahunBase->orderBy('laporan_agregat.tahun', 'DESC')->findAll();

        return view('data_tabel/index', [
            'title'      => 'Data Tabel Laporan Agregat',
            'laporan'    => $base->orderBy('laporan_agregat.tahun', 'DESC')->orderBy('laporan_agregat.bulan', 'DESC')->findAll(1000),
            'namaBulan'  => $namaBulan,
            'tahunList'  => array_column($tahunList, 'tahun'),
            'filterBulan' => $bulan,
            'filterTahun' => $tahun,
            'desaFilter'  => $desaFilter,
            'namaDesaFilter' => $namaDesaFilter,
        ]);
    }
}
