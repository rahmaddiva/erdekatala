<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<?php
// Definisi kelompok kolom (sumber tunggal). Dipindah ke atas agar bisa dihitung untuk KPI.
$groups = [
    'identitas'  => ['label' => 'Identitas Wilayah & Periode',   'icon' => 'fa-map-marker-alt', 'cols' => [
        'nama_kecamatan' => 'Kecamatan', 'nama_desa' => 'Desa',
        'bulan' => 'Bulan', 'tahun' => 'Tahun',
    ]],
    'jiwa'       => ['label' => 'Jiwa & KK',                     'icon' => 'fa-users', 'cols' => [
        'jiwa_l' => 'Jiwa L', 'jiwa_p' => 'Jiwa P',
        'kk_l'   => 'KK L',   'kk_p'   => 'KK P',
    ]],
    'pendidikan' => ['label' => 'Pendidikan',                     'icon' => 'fa-graduation-cap', 'cols' => [
        'kk_pend_tidak_sekolah' => 'Tdk Sekolah', 'kk_pend_sd' => 'SD', 'kk_pend_smp' => 'SMP',
        'kk_pend_sma' => 'SMA', 'kk_pend_diploma' => 'Diploma', 'kk_pend_s1' => 'S1', 'kk_pend_s2_s3' => 'S2/S3',
    ]],
    'pekerjaan'  => ['label' => 'Pekerjaan',                      'icon' => 'fa-briefcase', 'cols' => [
        'kk_ker_tani' => 'Tani', 'kk_ker_nelayan' => 'Nelayan', 'kk_ker_pns' => 'PNS',
        'kk_ker_swasta' => 'Swasta', 'kk_ker_pedagang' => 'Pedagang',
        'kk_ker_wiraswasta' => 'Wiraswasta', 'kk_ker_buruh' => 'Buruh', 'kk_ker_tidak_kerja' => 'Tdk Kerja',
    ]],
    'piramida'   => ['label' => 'Piramida Penduduk',              'icon' => 'fa-chart-bar', 'cols' => [
        'u0_4_l' => '0-4 L',   'u0_4_p' => '0-4 P',
        'u5_9_l' => '5-9 L',   'u5_9_p' => '5-9 P',
        'u10_14_l' => '10-14 L','u10_14_p' => '10-14 P',
        'u15_19_l' => '15-19 L','u15_19_p' => '15-19 P',
        'u20_24_l' => '20-24 L','u20_24_p' => '20-24 P',
        'u25_29_l' => '25-29 L','u25_29_p' => '25-29 P',
        'u30_34_l' => '30-34 L','u30_34_p' => '30-34 P',
        'u35_39_l' => '35-39 L','u35_39_p' => '35-39 P',
        'u40_44_l' => '40-44 L','u40_44_p' => '40-44 P',
        'u45_49_l' => '45-49 L','u45_49_p' => '45-49 P',
        'u50_54_l' => '50-54 L','u50_54_p' => '50-54 P',
        'u55_59_l' => '55-59 L','u55_59_p' => '55-59 P',
        'u60_64_l' => '60-64 L','u60_64_p' => '60-64 P',
        'u65_69_l' => '65-69 L','u65_69_p' => '65-69 P',
        'u70_74_l' => '70-74 L','u70_74_p' => '70-74 P',
        'u75_79_l' => '75-79 L','u75_79_p' => '75-79 P',
        'u80_84_l' => '80-84 L','u80_84_p' => '80-84 P',
        'u85_atas_l' => '85+ L','u85_atas_p' => '85+ P',
        'jml_balita' => 'Balita','jml_remaja' => 'Remaja','jml_lansia' => 'Lansia',
    ]],
    'kawin'      => ['label' => 'Status Perkawinan',              'icon' => 'fa-heart', 'cols' => [
        'kk_kawin' => 'Kawin', 'kk_belum_kawin' => 'Blm Kawin',
        'kk_cerai_hidup' => 'Cerai Hidup', 'kk_cerai_mati' => 'Cerai Mati',
    ]],
    'kesehatan'  => ['label' => 'Kesehatan & Dokumen',            'icon' => 'fa-heartbeat', 'cols' => [
        'pend_bpjs' => 'BPJS', 'pend_non_bpjs' => 'Non BPJS',
        'kk_punya_kartu_fisik' => 'Punya Kartu', 'kk_belum_punya_kartu_fisik' => 'Blm Punya Kartu',
        'penduduk_hub_kepala' => 'Hub.Kepala', 'penduduk_hub_istri' => 'Hub.Istri',
        'penduduk_hub_anak' => 'Hub.Anak', 'penduduk_hub_lainnya' => 'Hub.Lainnya',
        'pus_jkn' => 'PUS JKN', 'pus_pbi' => 'PUS PBI', 'pus_non_pbi' => 'PUS Non-PBI',
        'jkn' => 'JKN', 'non_jkn' => 'Non JKN',
        'pend_wajib_ktp' => 'Wajib KTP', 'kk_punya_akta_nikah' => 'Akta Nikah', 'pend_punya_akta_lahir' => 'Akta Lahir',
    ]],
    'kb'         => ['label' => 'KB & PUS',                       'icon' => 'fa-child', 'cols' => [
        'kb_aktif' => 'KB Aktif', 'jml_pus' => 'Jml PUS', 'jml_penggunaan_alat_kontrasepsi' => 'Alat Kontrasepsi',
    ]],
];

$totalBaris = count($laporan);
$tahunCount = count($tahunList);
$grupCount  = count($groups);
$totalKolom = 0;
foreach ($groups as $g) { $totalKolom += count($g['cols']); }
$accents = ['#2563eb', '#16a34a', '#f59e0b', '#0d9488', '#7c3aed', '#dc2626', '#0891b2', '#4f46e5', '#db2777', '#65a30d'];
$labelFilter = $filterBulan ? ($namaBulan[$filterBulan] ?? $filterBulan) : '';
?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <!-- Head -->
            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#0d9488;"><i class="fas fa-table"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub">
                        <span class="chip"><i class="fas fa-layer-group"></i> <?= $grupCount ?> kelompok data</span>
                        <span class="chip"><i class="fas fa-list-ol"></i> <?= number_format($totalBaris) ?> baris</span>
                        <?php if (!empty($namaDesaFilter)): ?>
                            <span class="chip chip-desa"><i class="fas fa-map-marker-alt"></i> Desa: <?= esc($namaDesaFilter) ?></span>
                        <?php endif; ?>
                        <?php if ($labelFilter || $filterTahun): ?>
                            <span class="chip chip-filter"><i class="fas fa-filter"></i> <?= esc(trim($labelFilter . ' ' . ($filterTahun ?: ''))) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Data Tabel</li>
                </ol>
            </div>

            <!-- KPI strip -->
            <div class="crud-kpis">
                <div class="crud-kpi" style="--kpi-accent:#2563eb;">
                    <span class="k-ico"><i class="fas fa-list-ol"></i></span>
                    <div class="k-body"><div class="k-label">Total Baris</div><div class="k-value"><?= number_format($totalBaris) ?></div><div class="k-sub">maks. 1000 baris</div></div>
                </div>
                <div class="crud-kpi" style="--kpi-accent:#7c3aed;">
                    <span class="k-ico"><i class="fas fa-calendar"></i></span>
                    <div class="k-body"><div class="k-label">Tahun Tercatat</div><div class="k-value"><?= $tahunCount ?></div><div class="k-sub">rentang data</div></div>
                </div>
                <div class="crud-kpi" style="--kpi-accent:#0d9488;">
                    <span class="k-ico"><i class="fas fa-layer-group"></i></span>
                    <div class="k-body"><div class="k-label">Kelompok Data</div><div class="k-value"><?= $grupCount ?></div><div class="k-sub">kategori kolom</div></div>
                </div>
                <div class="crud-kpi" style="--kpi-accent:#16a34a;">
                    <span class="k-ico"><i class="fas fa-columns"></i></span>
                    <div class="k-body"><div class="k-label">Total Kolom</div><div class="k-value"><?= $totalKolom ?></div><div class="k-sub">variabel statistik</div></div>
                </div>
            </div>

            <!-- Toolbar filter -->
            <form method="GET" action="" class="crud-toolbar">
                <?php if (!empty($desaFilter)): ?>
                    <input type="hidden" name="id_desa" value="<?= (int) $desaFilter ?>">
                <?php endif; ?>
                <div class="tb-field">
                    <label><i class="fas fa-calendar-alt"></i> Bulan</label>
                    <select name="bulan" class="form-control">
                        <option value="">-- Semua --</option>
                        <?php foreach ($namaBulan as $num => $nama): ?>
                            <option value="<?= $num ?>" <?= (string)$filterBulan === (string)$num ? 'selected' : '' ?>><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="tb-field">
                    <label><i class="fas fa-calendar"></i> Tahun</label>
                    <select name="tahun" class="form-control">
                        <option value="">-- Semua --</option>
                        <?php foreach ($tahunList as $t): ?>
                            <option value="<?= esc($t) ?>" <?= (string)$filterTahun === (string)$t ? 'selected' : '' ?>><?= esc($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="tb-field" style="min-width:auto;">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Terapkan</button>
                </div>
                <div class="tb-field" style="min-width:auto;">
                    <label>&nbsp;</label>
                    <a href="?" class="btn btn-secondary"><i class="fas fa-times"></i> Reset</a>
                </div>
                <?php if ($totalBaris === 0): ?>
                    <div class="tb-field" style="min-width:auto; margin-left:auto;"><span class="crud-pill mute"><i class="fas fa-inbox"></i> tidak ada data pada filter ini</span></div>
                <?php endif; ?>
            </form>

            <!-- Grouped collapsible tables -->
            <div id="accordion-laporan">
            <?php $gi = 0; foreach ($groups as $gid => $g): $accent = $accents[$gi % count($accents)]; $gi++; ?>
                <div class="crud-group">
                    <button class="crud-group-head" type="button" data-toggle="collapse"
                            data-target="#grp-<?= $gid ?>" aria-expanded="false" aria-controls="grp-<?= $gid ?>">
                        <span class="ico" style="background:<?= $accent ?>;"><i class="fas <?= $g['icon'] ?>"></i></span>
                        <?= $g['label'] ?>
                        <span class="g-count"><?= count($g['cols']) ?> kolom</span>
                        <i class="fas fa-chevron-down g-chev"></i>
                    </button>
                    <div id="grp-<?= $gid ?>" class="collapse crud-group-body" data-parent="#accordion-laporan">
                        <div class="table-responsive">
                            <table id="dt-<?= $gid ?>" class="table table-bordered table-striped table-sm mb-0" style="white-space:nowrap;">
                                <thead>
                                    <tr>
                                        <?php if ($gid !== 'identitas'): ?>
                                            <th>Kecamatan</th><th>Desa</th><th>Bulan</th><th>Tahun</th>
                                        <?php endif; ?>
                                        <?php foreach ($g['cols'] as $lbl): ?>
                                            <th><?= $lbl ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($laporan as $row): ?>
                                    <tr>
                                        <?php if ($gid !== 'identitas'): ?>
                                            <td><?= esc($row['nama_kecamatan']) ?></td>
                                            <td><?= esc($row['nama_desa']) ?></td>
                                            <td><?= esc($namaBulan[$row['bulan']] ?? $row['bulan']) ?></td>
                                            <td><?= esc($row['tahun']) ?></td>
                                        <?php endif; ?>
                                        <?php foreach (array_keys($g['cols']) as $col): ?>
                                            <td><?= esc($col === 'bulan' ? ($namaBulan[$row[$col]] ?? $row[$col]) : ($row[$col] ?? '')) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>

        </div>
    </section>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function () {
    const cfg = {
        responsive: true, pageLength: 25,
        language: {
            search: "Cari:", lengthMenu: "Tampilkan _MENU_",
            info: "_START_-_END_ dari _TOTAL_",
            paginate: { previous: "Prev", next: "Next" },
            zeroRecords: "Tidak ada data"
        }
    };
    // init DataTable saat accordion dibuka
    $('[data-toggle="collapse"]').on('click', function () {
        const tid = '#dt-' + $(this).data('target').replace('#grp-', '');
        setTimeout(function () {
            if (!$.fn.DataTable.isDataTable(tid)) {
                $(tid).DataTable(tid.includes('piramida') ? Object.assign({}, cfg, { scrollX: true }) : cfg);
            } else {
                $(tid).DataTable().columns.adjust();
            }
        }, 50);
    });
});
</script>
<?= $this->endSection() ?>
