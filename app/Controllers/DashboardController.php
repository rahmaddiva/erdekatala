<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LaporanAgregatModel;
use App\Models\KecamatanModel;
use App\Models\DesaModel;
use App\Libraries\ChartPdf;
use App\Libraries\BkkbnMirrorService;
use App\Models\ProfilDukcapilModel;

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

    /** Form generate chart PDF per subjudul (semua role yang bisa lihat dashboard). */
    public function chart()
    {
        if (!can('dashboard.view')) {
            return redirect()->to('/profile')->with('error', 'Akses dashboard ditolak.');
        }
        $scope = role_scope();
        $user  = session()->get();
        $kecModel  = new KecamatanModel();
        $desaModel = new DesaModel();

        $listKecamatan = [];
        $listDesa = [];
        $selKec = null;
        $selDesa = null;
        if ($scope === 'dinas') {
            $listKecamatan = $kecModel->orderBy('nama_kecamatan')->findAll();
        } elseif ($scope === 'kecamatan') {
            $selKec       = (int) $user['id_kecamatan'];
            $listKecamatan = $kecModel->find($selKec) ? [$kecModel->find($selKec)] : [];
            $listDesa     = $desaModel->where('id_kecamatan', $selKec)->orderBy('nama_desa')->findAll();
        } else {
            $selDesa = (int) $user['id_desa'];
            $d = $desaModel->find($selDesa);
            $selKec = $d ? (int) $d['id_kecamatan'] : null;
            $listDesa = $d ? [$d] : [];
            $listKecamatan = $selKec ? [$kecModel->find($selKec)] : [];
        }

        return view('dashboard/chart', array_merge(compact('listKecamatan', 'listDesa', 'selKec', 'selDesa', 'scope'), ['title' => 'Generate Chart PDF']));
    }

    /** Generate PDF: 1 halaman per subjudul berdata untuk desa terpilih. */
    public function generateChart()
    {
        if (!can('dashboard.view')) {
            return redirect()->to('/profile')->with('error', 'Akses dashboard ditolak.');
        }
        $idDesa = (int) $this->request->getPost('id_desa');
        $idKec  = (int) $this->request->getPost('id_kecamatan');
        $scope  = role_scope();
        $user   = session()->get();

        // Kunci scope: abaikan input di luar wilayah role.
        if ($scope === 'desa') {
            $idDesa = (int) $user['id_desa'];
        } elseif ($scope === 'kecamatan') {
            $idKec = (int) $user['id_kecamatan'];
        }
        if ($idDesa <= 0) {
            return redirect()->back()->with('error', 'Pilih desa terlebih dahulu.');
        }

        $desaModel = new DesaModel();
        $desa = $desaModel->find($idDesa);
        if (! $desa || ($scope === 'kecamatan' && (int) $desa['id_kecamatan'] !== $idKec)) {
            return redirect()->back()->with('error', 'Desa tidak ditemukan / di luar wilayah Anda.');
        }
        $idKec  = (int) $desa['id_kecamatan'];
        $kecRow = (new KecamatanModel())->find($idKec);
        $namaKec = $kecRow['nama_kecamatan'] ?? '';

        // Sumber data: snapshot Dukcapil terbaru per desa, fallback laporan desa terbaru.
        $duk = (new ProfilDukcapilModel())
            ->where('id_desa', $idDesa)
            ->orderBy('tahun DESC')->orderBy('semester DESC')->orderBy('id_profil DESC')
            ->first();
        $row = $duk;
        $sumber = $duk ? ('DKB Dukcapil SM ' . $duk['semester'] . '/' . $duk['tahun']) : 'Laporan desa';
        if (! $duk) {
            $row = $this->laporanModel->where('id_desa', $idDesa)->orderBy('tahun DESC')->orderBy('bulan DESC')->orderBy('id_laporan DESC')->first();
        }
        if (! $row) {
            return redirect()->back()->with('error', 'Belum ada data untuk desa ini.');
        }

        $logoAbs = FCPATH . 'assets/img/logoheader.png';
        $pages = ChartPdf::pagesFromRow($row, $desa['nama_desa'], $namaKec, $sumber, $logoAbs);

        // Keluarga PUS KB & Non KB: utamakan SIGA (Dallap Tabel11 vs Tabel10 per desa),
        // fallback data DB (kb_aktif vs jml_pus). Disisipkan setelah topik Kontrasepsi.
        $pusKbPage = $this->bkkbnPusKbPage($desa['nama_desa'], $namaKec);
        if ($pusKbPage === null && (int) ($row['jml_pus'] ?? 0) > 0) {
            $kbAktif = (int) ($row['kb_aktif'] ?? 0);
            $pusKbPage = ChartPdf::pageFromSeries(
                'Jumlah Keluarga Status PUS KB & Non KB',
                [['label' => 'PUS KB', 'value' => $kbAktif], ['label' => 'Non KB', 'value' => max(0, (int) $row['jml_pus'] - $kbAktif)]],
                $desa['nama_desa'] . ' · ' . $namaKec . ' · ' . $sumber,
                'PUS KB = kb_aktif; Non KB = jml_pus − kb_aktif (data laporan).', 'kolom'
            );
        }
        $anchor = null;
        foreach ($pages as $i => $p) {
            if ($p['judul'] === 'Jumlah Penggunaan Metode Kontrasepsi PUS KB') { $anchor = $i + 1; break; }
        }
        if ($pusKbPage !== null) {
            array_splice($pages, $anchor ?? count($pages), 0, [$pusKbPage]);
        }

        // SIGA BKKBN (cache-only): Cakupan Bangga Kencana per desa (PKB/UPPKA/BKB/BKL/BKR/PIK Remaja).
        $dallapPage = $this->bkkbnDallapPage($desa['nama_desa'], $namaKec);
        if ($dallapPage !== null) {
            array_splice($pages, ($anchor ?? count($pages)) + ($pusKbPage !== null ? 1 : 0), 0, [$dallapPage]);
        }
        if ($pages === []) {
            return redirect()->back()->with('error', 'Tidak ada data chart untuk desa ini.');
        }

        $filename = 'Chart_' . preg_replace('/[^A-Za-z0-9]+/', '_', $desa['nama_desa']) . '_' . preg_replace('/[^A-Za-z0-9]+/', '_', $namaKec) . '.pdf';
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody(ChartPdf::renderPdf($pages, $logoAbs, $sumber . ' · Erdekatala'));
    }

    /** Baris desa dari cache Dallap per-kecamatan SIGA + metadata cache. Null bila tidak ada. */
    private function bkkbnDallapRow(string $namaDesa, string $namaKec): ?array
    {
        $svc = new BkkbnMirrorService();
        $idBkkbn = null;
        foreach ($svc->kecamatanMap() as $nama => $id) {
            if (strcasecmp($nama, $namaKec) === 0) { $idBkkbn = (int) $id; break; }
        }
        if ($idBkkbn === null) {
            return null;
        }
        [$tahun, $bulan] = BkkbnMirrorService::periodeDefault();
        $data = $svc->fetchDallapMatrixKecamatan($tahun, $bulan, $idBkkbn, $namaKec);
        foreach ($data['rows'] ?? [] as $r) {
            if (strcasecmp(trim((string) ($r['nama'] ?? '')), $namaDesa) === 0) {
                return ['row' => $r, 'updated_at' => $data['updated_at'] ?? null];
            }
        }
        return null;
    }

    /** Halaman SIGA: PUS KB vs Non KB untuk satu desa dari cache Dallap. Null bila tidak ada. */
    private function bkkbnPusKbPage(string $namaDesa, string $namaKec): ?array
    {
        $hit = $this->bkkbnDallapRow($namaDesa, $namaKec);
        if ($hit === null) {
            return null;
        }
        $r   = $hit['row'];
        $pus = (int) ($r['qty']['Tabel10'] ?? 0);
        $kb  = (int) ($r['qty']['Tabel11'] ?? 0);
        if ($pus <= 0) {
            return null;
        }
        return ChartPdf::pageFromSeries(
            'Jumlah Keluarga Status PUS KB & Non KB',
            [['label' => 'PUS KB', 'value' => $kb], ['label' => 'Non KB', 'value' => max(0, $pus - $kb)]],
            $namaDesa . ' · ' . $namaKec . ' · SIGA BKKBN (cache ' . ($hit['updated_at'] ?? '-') . ')',
            'PUS KB = KB Aktif (SIGA Tabel11); Non KB = PUS (SIGA Tabel10) − KB Aktif.', 'kolom'
        );
    }

    /** Halaman SIGA: cakupan program Bangga Kencana per desa (PKB/UPPKA/BKB/BKL/BKR/PIK Remaja). */
    private function bkkbnDallapPage(string $namaDesa, string $namaKec): ?array
    {
        $hit = $this->bkkbnDallapRow($namaDesa, $namaKec);
        if ($hit === null) {
            return null;
        }
        $defs = ['Tabel2A' => 'PKB', 'Tabel11A' => 'UPPKA', 'Tabel3A' => 'BKB', 'Tabel10A' => 'BKL', 'Tabel9B' => 'BKR', 'Tabel12A' => 'PIK Remaja'];
        $seri = [];
        foreach ($defs as $report => $label) {
            $v = (int) ($hit['row']['qty'][$report] ?? 0);
            if ($v > 0) {
                $seri[] = ['label' => $label, 'value' => $v];
            }
        }
        if ($seri === []) {
            return null;
        }
        return ChartPdf::pageFromSeries(
            'Cakupan Program Bangga Kencana per Desa (SIGA BKKBN)',
            $seri,
            $namaDesa . ' · ' . $namaKec . ' · SIGA BKKBN (cache ' . ($hit['updated_at'] ?? '-') . ')',
            'Qty Dallap per program: PKB, UPPKA, BKB, BKL, BKR, PIK Remaja.', 'kolom'
        );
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
