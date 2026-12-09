<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LaporanAgregatModel;
use App\Models\KecamatanModel;
use App\Models\DesaModel;

class DashboardController extends BaseController
{
    protected $laporanModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanAgregatModel();
    }

    public function index()
    {
        if (!can('dashboard.view')) {
            return redirect()->to('/profile')->with('error', 'Akses dashboard ditolak.');
        }

        $user = session()->get();
        $scope = role_scope();
        $id_kecamatan_filter = $this->request->getGet('id_kecamatan');
        $id_desa_filter = $this->request->getGet('id_desa');

        $list_kecamatan = [];
        $list_desa = [];
        $data_summary = [];

        $kecamatanModel = new KecamatanModel();
        $desaModel = new DesaModel();

        // Tentukan scope filter berdasarkan scope role
        $scope_kec = null;
        $scope_desa = null;

        if ($scope === 'dinas') {
            $list_kecamatan = $kecamatanModel->findAll();
            if ($id_kecamatan_filter) {
                $list_desa = $desaModel->where('id_kecamatan', $id_kecamatan_filter)->findAll();
            }
            if ($id_desa_filter) {
                $scope_desa = (int) $id_desa_filter;
                $data_summary = $this->laporanModel->getSummaryPerDesa(
                    $desaModel->find($id_desa_filter)['id_kecamatan'] ?? 0
                );
            } elseif ($id_kecamatan_filter) {
                $scope_kec = (int) $id_kecamatan_filter;
                $data_summary = $this->laporanModel->getSummaryPerDesa($id_kecamatan_filter);
            } else {
                $data_summary = $this->laporanModel->getSummaryPerKecamatan();
            }
        } elseif ($scope === 'kecamatan') {
            $list_desa = $desaModel->where('id_kecamatan', $user['id_kecamatan'])->findAll();
            // id_desa dari URL hanya dipakai bila desa itu memang milik kecamatan user.
            $desaScope = $id_desa_filter
                ? $desaModel->where('id_desa', $id_desa_filter)
                    ->where('id_kecamatan', $user['id_kecamatan'])
                    ->first()
                : null;
            if ($desaScope) {
                $scope_desa = (int) $desaScope['id_desa'];
            } else {
                $id_desa_filter = null;
                $scope_kec = (int) $user['id_kecamatan'];
                $data_summary = $this->laporanModel->getSummaryPerDesa($user['id_kecamatan']);
            }
        } else {
            // Admin Desa
            $scope_desa = (int) $user['id_desa'];
        }

        // Single SQL SUM query — no findAll() + PHP loop
        $stats = $this->laporanModel->getAggregatedStats($scope_kec, $scope_desa);
        $chart = LaporanAgregatModel::statsToChartData($stats);

        // Status belom lapor + anomali untuk periode berjalan
        $bulanNow = (int) date('n');
        $tahunNow = (int) date('Y');
        $scopeKecForStatus = null;
        if ($scope === 'kecamatan') {
            $scopeKecForStatus = (int) $user['id_kecamatan'];
        } elseif ($scope === 'dinas' && $id_kecamatan_filter) {
            $scopeKecForStatus = (int) $id_kecamatan_filter;
        }

        $statusLapor = [];
        $desaBelumLapor = [];
        $desaSudahLapor = 0;
        $desaTotal = 0;
        $statusDesaSendiri = null;
        $anomali = [];

        if ($scope === 'desa') {
            $row = $this->laporanModel
                ->where('id_desa', $user['id_desa'])
                ->where('bulan', $bulanNow)
                ->where('tahun', $tahunNow)
                ->first();
            $statusDesaSendiri = [
                'sudah_lapor' => !empty($row),
                'id_laporan'  => $row['id_laporan'] ?? null,
                'bulan'       => $bulanNow,
                'tahun'       => $tahunNow,
            ];
        } else {
            $statusLapor = $this->laporanModel->getStatusLaporDesa($bulanNow, $tahunNow, $scopeKecForStatus);
            $desaTotal = count($statusLapor);
            $desaSudahLapor = count(array_filter($statusLapor, fn($r) => $r['sudah_lapor']));
            $desaBelumLapor = array_values(array_filter($statusLapor, fn($r) => !$r['sudah_lapor']));
            $anomali = $this->laporanModel->getAnomaliJiwa($bulanNow, $tahunNow, 20.0, $scopeKecForStatus);
        }

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $data = [
            'title'              => 'Statistik Agregat Kependudukan',
            'grafik'             => $chart['grafik'],
            'list_kecamatan'     => $list_kecamatan,
            'list_desa'          => $list_desa,
            'list_dusun'         => [],
            'list_rt'            => [],
            'filter_kec'         => $id_kecamatan_filter,
            'filter_desa'        => $id_desa_filter,
            'filter_dusun'       => null,
            'filter_rt'          => null,
            'data_summary'       => $data_summary,
            'pendidikan'         => $chart['pendidikan'],
            'pekerjaan'          => $chart['pekerjaan'],
            'status_kawin'       => $chart['status_kawin'],
            'ageLabels'          => $chart['ageLabels'],
            'piramidaL'          => $chart['piramidaL'],
            'piramidaP'          => $chart['piramidaP'],
            'totals'             => $chart['totals'],
            'bulanNow'           => $bulanNow,
            'tahunNow'           => $tahunNow,
            'bulanList'          => $bulanList,
            'desaBelumLapor'     => $desaBelumLapor,
            'desaSudahLapor'     => $desaSudahLapor,
            'desaTotal'          => $desaTotal,
            'statusDesaSendiri'  => $statusDesaSendiri,
            'anomali'            => $anomali,
            'scope'              => $scope,
        ];

        return view('dashboard/index', $data);
    }

    // AJAX endpoint untuk chained dropdown (dipakai UI yang butuh memilih desa:
    // dashboard dinas, export, dan filter laporan). Butuh hak lihat laporan/data;
    // scope kecamatan dibatasi ke kecamatannya sendiri.
    public function getDesaByKecamatan($id_kecamatan)
    {
        if (!can('laporan.view') && !can('data_tabel.view')) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Akses ditolak.']);
        }

        $id_kecamatan = (int) $id_kecamatan;
        $scope = role_scope();

        // Role kecamatan/desa tidak boleh memilih desa dari kecamatan lain:
        // paksa ke kecamatan milik sesi (hanya dinas yang bebas pilih kecamatan).
        if ($scope !== 'dinas') {
            $ownKec = (int) session('id_kecamatan');
            if ($ownKec > 0) {
                $id_kecamatan = $ownKec;
            }
        }

        $desaModel = new \App\Models\DesaModel();
        $desa = $desaModel
            ->select('id_desa, nama_desa, id_kecamatan')
            ->where('id_kecamatan', $id_kecamatan)
            ->findAll();

        return $this->response->setJSON($desa);
    }

    // ponytail: getDusunByDesa & getRtByDusun kept for backward compat with other views
    public function getDusunByDesa($id_desa)
    {
        $dusunModel = new \App\Models\DusunModel();
        return $this->response->setJSON($dusunModel->where('id_desa', $id_desa)->findAll());
    }

    public function getRtByDusun($id_dusun)
    {
        $rtModel = new \App\Models\RtModel();
        return $this->response->setJSON($rtModel->where('id_dusun', $id_dusun)->findAll());
    }
}
