<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?php
$namaPeriode = ($bulanList[$bulanNow] ?? $bulanNow) . ' ' . $tahunNow;
$persenLapor = $desaTotal > 0 ? round($desaSudahLapor / $desaTotal * 100) : 0;
$totJiwa = (int)($totals['jiwa_l'] ?? 0) + (int)($totals['jiwa_p'] ?? 0);
?>

<style>
    /* ============ DASHBOARD (flat, no-gradient, per design-system/erdekatala/MASTER.md) ============ */
    .ds-page { --ux-ink:#1e293b; --ux-muted:#64748b; --ux-card:#ffffff; --ux-border:#e2e8f0; --ux-soft:#f1f5f9; --ux-soft2:#f8fafc; --ux-brand:#1e293b; }
    body.dark-mode .ds-page { --ux-ink:#e8eef6; --ux-muted:#94a3b8; --ux-card:#1f2a3a; --ux-border:#334155; --ux-soft:#243040; --ux-soft2:#1b2433; --ux-brand:#0f1c30; }
    .ds-page { color: var(--ux-ink); }
    .ds-page .content { padding-top: 1rem; }

    .ds-head h1 { font-size: 1.3rem; font-weight: 700; color: var(--ux-ink); margin: 0; }

    /* Cards */
    .ds-card { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; overflow: hidden; margin-bottom: 1rem; }
    .ds-card-head { display: flex; align-items: center; gap: .55rem; font-weight: 700; font-size: .92rem; color: var(--ux-ink); padding: .75rem 1.05rem; border-bottom: 1px solid var(--ux-border); background: var(--ux-soft2); }
    .ds-card-head .ico { width: 28px; height: 28px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: .76rem; flex: 0 0 auto; }
    .ds-card-head .tools { margin-left: auto; }
    .ds-card-body { padding: 1.05rem; }
    .ds-card-body.p0 { padding: 0; }

    /* KPI */
    .ds-kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: .9rem; margin-bottom: 1.1rem; }
    @media (max-width: 991px){ .ds-kpis { grid-template-columns: repeat(2, 1fr); } }
    .ds-kpi { background: var(--ux-card); border: 1px solid var(--ux-border); border-left: 4px solid var(--k-accent,#2563eb); border-radius: 10px; padding: .85rem 1rem; display: flex; align-items: center; gap: .85rem; }
    .ds-kpi .kico { width: 42px; height: 42px; border-radius: 9px; flex: 0 0 auto; display: flex; align-items: center; justify-content: center; font-size: 1rem; color: #fff; background: var(--k-accent,#2563eb); }
    .ds-kpi .klabel { font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; color: var(--ux-muted); font-weight: 600; margin: 0; }
    .ds-kpi .kval { font-size: 1.4rem; font-weight: 700; line-height: 1.1; color: var(--ux-ink); }
    .ds-kpi .ksub { font-size: .74rem; color: var(--ux-muted); }

    /* Progress bullet */
    .ds-track { height: 9px; border-radius: 6px; background: var(--ux-soft); overflow: hidden; margin: .5rem 0 .35rem; }
    .ds-fill { height: 100%; border-radius: 6px; background: #16a34a; }
    .ds-fill.warn { background: #f59e0b; }

    /* Alert (flat) */
    .ds-alert { display: flex; align-items: center; gap: .8rem; padding: .85rem 1.1rem; border-radius: 11px; border: 1px solid; margin-bottom: 1rem; }
    .ds-alert .aico { width: 38px; height: 38px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: .95rem; flex: 0 0 auto; }
    .ds-alert .abody { flex: 1; min-width: 0; }
    .ds-alert .atitle { font-weight: 700; font-size: .9rem; margin: 0 0 1px; }
    .ds-alert .atext { font-size: .84rem; color: var(--ux-muted); margin: 0; }
    .ds-alert.warn  { background: #fffbeb; border-color: #fde68a; }
    .ds-alert.ok    { background: #f0fdf4; border-color: #bbf7d0; }
    body.dark-mode .ds-alert.warn { background: #2a2410; border-color: #5c4718; }
    body.dark-mode .ds-alert.ok   { background: #10281b; border-color: #1c5434; }
    body.dark-mode .ds-alert .atext { color: #cbd5e1; }

    /* Chips (desa belum lapor) */
    .ds-chip { display: inline-flex; align-items: center; gap: .3rem; padding: .22rem .6rem; border-radius: 999px; font-size: .78rem; font-weight: 600; margin: 0 .3rem .3rem 0; background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    body.dark-mode .ds-chip { background: #2a1618; color: #fca5a5; border-color: #5c2427; }

    /* Table */
    .ds-table { width: 100%; border-collapse: collapse; font-size: .86rem; }
    .ds-table thead th { background: var(--ux-soft2); color: var(--ux-muted); font-weight: 700; font-size: .74rem; text-transform: uppercase; letter-spacing: .03em; padding: .6rem .8rem; border-bottom: 1px solid var(--ux-border); white-space: nowrap; }
    .ds-table tbody td { padding: .55rem .8rem; border-bottom: 1px solid var(--ux-border); color: var(--ux-ink); }
    .ds-table tbody tr:last-child td { border-bottom: 0; }
    .ds-table tbody tr:hover { background: var(--ux-soft); }
    .ds-num { text-align: right; font-variant-numeric: tabular-nums; }
    .ds-center { text-align: center; }

    /* Chart cards */
    .ds-charts { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media (max-width: 991px){ .ds-charts { grid-template-columns: 1fr; } }
    .ds-chartcard { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 11px; overflow: hidden; }
    .ds-chartcard.span2 { grid-column: 1 / -1; }
    .ds-chart-title { font-size: .88rem; font-weight: 700; color: var(--ux-ink); padding: .7rem 1rem; border-bottom: 1px solid var(--ux-border); display: flex; align-items: center; gap: .5rem; }
    .ds-chart-title i { color: #2563eb; }
    .ds-chart-box { padding: .35rem; }

    /* Filter form controls inherit .form-control styling from template */
    .ds-filter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: .8rem; align-items: end; }
</style>

<div class="content-wrapper ds-page">
    <section class="content">
        <div class="container-fluid">

            <!-- Page head -->
            <div class="ds-head d-flex justify-content-between align-items-center mb-3">
                <h1><i class="fas fa-chart-line mr-2" style="color:#2563eb;"></i><?= esc($title) ?></h1>
                <ol class="breadcrumb mb-0 bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>

            <?php if ($scope !== 'desa'): ?>
            <!-- Filter -->
            <div class="ds-card">
                <div class="ds-card-head"><span class="ico" style="background:#2563eb;"><i class="fas fa-filter"></i></span> Filter Wilayah</div>
                <div class="ds-card-body">
                    <form action="<?= base_url('dashboard') ?>" method="get" id="filterForm" class="ds-filter-grid">
                        <?php if (role_scope() === 'dinas'): ?>
                            <div class="form-group mb-0">
                                <label class="mb-1" style="font-size:.78rem;color:var(--ux-muted);font-weight:600;">Kecamatan</label>
                                <select name="id_kecamatan" id="filter_kecamatan" class="form-control select2bs4">
                                    <option value="">-- Semua Kecamatan --</option>
                                    <?php foreach ($list_kecamatan as $k): ?>
                                        <option value="<?= $k['id_kecamatan'] ?>" <?= ($filter_kec == $k['id_kecamatan']) ? 'selected' : '' ?>><?= esc($k['nama_kecamatan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <?php if (role_scope() !== 'desa'): ?>
                            <div class="form-group mb-0">
                                <label class="mb-1" style="font-size:.78rem;color:var(--ux-muted);font-weight:600;">Desa</label>
                                <select name="id_desa" id="filter_desa" class="form-control select2bs4">
                                    <option value="">-- Semua Desa --</option>
                                    <?php foreach ($list_desa as $d): ?>
                                        <option value="<?= $d['id_desa'] ?>" <?= ($filter_desa == $d['id_desa']) ? 'selected' : '' ?>><?= esc($d['nama_desa']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="form-group mb-0" style="max-width:140px;">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search mr-1"></i> Terapkan</button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- Status: desa -->
            <?php if ($scope === 'desa' && $statusDesaSendiri): ?>
                <?php if (!$statusDesaSendiri['sudah_lapor']): ?>
                <div class="ds-alert warn">
                    <span class="aico" style="background:#f59e0b;"><i class="fas fa-exclamation-triangle"></i></span>
                    <div class="abody">
                        <p class="atitle">Belum Lapor</p>
                        <p class="atext">Desa Anda belum menginput laporan untuk periode <strong><?= esc($namaPeriode) ?></strong>.</p>
                    </div>
                    <?php if (can('laporan.input')): ?><a href="/laporan/input" class="btn btn-warning btn-sm"><i class="fas fa-plus mr-1"></i>Input Sekarang</a><?php endif; ?>
                </div>
                <?php else: ?>
                <div class="ds-alert ok">
                    <span class="aico" style="background:#16a34a;"><i class="fas fa-check"></i></span>
                    <div class="abody">
                        <p class="atitle">Sudah Lapor</p>
                        <p class="atext">Laporan periode <strong><?= esc($namaPeriode) ?></strong> sudah diinput.</p>
                    </div>
                    <?php if (can('laporan.edit')): ?><a href="/laporan/edit/<?= $statusDesaSendiri['id_laporan'] ?>" class="btn btn-outline-success btn-sm"><i class="fas fa-edit mr-1"></i>Edit</a><?php endif; ?>
                </div>
                <?php endif; ?>
            <?php elseif ($scope !== 'desa'): ?>
                <!-- Status: kecamatan/dinas -->
                <div class="row">
                    <div class="col-lg-5">
                        <div class="ds-card">
                            <div class="ds-card-head"><span class="ico" style="background:#16a34a;"><i class="fas fa-clipboard-check"></i></span> Capaian Lapor · <?= esc($namaPeriode) ?></div>
                            <div class="ds-card-body">
                                <div class="d-flex justify-content-between align-items-baseline">
                                    <span style="font-size:1.35rem;font-weight:700;"><?= $persenLapor ?>%</span>
                                    <span style="color:var(--ux-muted);font-size:.82rem;"><?= $desaSudahLapor ?> / <?= $desaTotal ?> desa</span>
                                </div>
                                <div class="ds-track"><div class="ds-fill <?= $persenLapor < 100 ? 'warn' : '' ?>" style="width:<?= $persenLapor ?>%;"></div></div>
                                <div style="font-size:.8rem;color:var(--ux-muted);"><i class="fas fa-check-circle text-success mr-1"></i><?= $desaSudahLapor ?> desa sudah lapor · <?= max(0,(int)$desaTotal - (int)$desaSudahLapor) ?> belum</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="ds-card">
                            <div class="ds-card-head"><span class="ico" style="background:#dc2626;"><i class="fas fa-exclamation-circle"></i></span> Desa Belum Lapor (<?= count($desaBelumLapor) ?>)</div>
                            <div class="ds-card-body" style="max-height:132px;overflow-y:auto;">
                                <?php if (empty($desaBelumLapor)): ?>
                                    <span style="color:#16a34a;"><i class="fas fa-check"></i> Semua desa sudah lapor.</span>
                                <?php else: ?>
                                    <?php foreach ($desaBelumLapor as $d): ?>
                                        <span class="ds-chip"><i class="fas fa-times-circle"></i><?= esc($d['nama_desa']) ?><?= $scope === 'dinas' ? ' · ' . esc($d['nama_kecamatan']) : '' ?></span>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($anomali)): ?>
                <div class="ds-card">
                    <div class="ds-card-head"><span class="ico" style="background:#f59e0b;"><i class="fas fa-chart-line"></i></span> Alert Anomali Jiwa (±20% vs bulan lalu) — <?= count($anomali) ?> desa</div>
                    <div class="ds-card-body p0">
                        <div class="table-responsive">
                            <table class="ds-table">
                                <thead>
                                    <tr>
                                        <th>Desa</th>
                                        <?php if ($scope === 'dinas'): ?><th>Kecamatan</th><?php endif; ?>
                                        <th class="ds-num">Jiwa Lalu</th>
                                        <th class="ds-num">Jiwa Sekarang</th>
                                        <th class="ds-num">Selisih</th>
                                        <th class="ds-num">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($anomali, 0, 15) as $a): ?>
                                    <tr>
                                        <td><?= esc($a['nama_desa']) ?></td>
                                        <?php if ($scope === 'dinas'): ?><td><?= esc($a['nama_kecamatan']) ?></td><?php endif; ?>
                                        <td class="ds-num"><?= number_format($a['jiwa_sebelum']) ?></td>
                                        <td class="ds-num"><?= number_format($a['jiwa_sekarang']) ?></td>
                                        <td class="ds-num" style="color:<?= $a['selisih'] > 0 ? '#16a34a' : '#dc2626' ?>;"><?= $a['selisih'] > 0 ? '+' : '' ?><?= number_format($a['selisih']) ?></td>
                                        <td class="ds-num"><span class="badge badge-<?= abs($a['persen_perubahan']) >= 50 ? 'danger' : 'warning' ?>"><?= $a['persen_perubahan'] > 0 ? '+' : '' ?><?= $a['persen_perubahan'] ?>%</span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($anomali) > 15): ?><div style="padding:.5rem 1rem;color:var(--ux-muted);font-size:.78rem;">Menampilkan 15 dari <?= count($anomali) ?> anomali.</div><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- KPI -->
            <div class="ds-kpis">
                <div class="ds-kpi" style="--k-accent:#2563eb;">
                    <div class="kico"><i class="fas fa-users"></i></div>
                    <div>
                        <p class="klabel">Total Penduduk</p>
                        <div class="kval"><?= number_format($totJiwa) ?></div>
                        <div class="ksub"><i class="fas fa-male"></i> <?= number_format($totals['jiwa_l'] ?? 0) ?> · <i class="fas fa-female"></i> <?= number_format($totals['jiwa_p'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ds-kpi" style="--k-accent:#16a34a;">
                    <div class="kico"><i class="fas fa-home"></i></div>
                    <div>
                        <p class="klabel">Kepala Keluarga</p>
                        <div class="kval"><?= number_format((int)($totals['kk_l'] ?? 0) + (int)($totals['kk_p'] ?? 0)) ?></div>
                        <div class="ksub">KK L <?= number_format($totals['kk_l'] ?? 0) ?> · P <?= number_format($totals['kk_p'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="ds-kpi" style="--k-accent:#f59e0b;">
                    <div class="kico"><i class="fas fa-baby"></i></div>
                    <div>
                        <p class="klabel">Balita (0–4 th)</p>
                        <div class="kval"><?= number_format($totals['balita'] ?? 0) ?></div>
                        <div class="ksub"><?= $totJiwa > 0 ? number_format(($totals['balita'] ?? 0) / $totJiwa * 100, 1) . '% dari jiwa' : '—' ?></div>
                    </div>
                </div>
                <div class="ds-kpi" style="--k-accent:#7c3aed;">
                    <div class="kico"><i class="fas fa-female"></i></div>
                    <div>
                        <p class="klabel">PUS (15–49 th)</p>
                        <div class="kval"><?= number_format($totals['pus'] ?? 0) ?></div>
                        <div class="ksub">Pasangan usia subur</div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan per wilayah -->
            <?php if (!empty($data_summary)): ?>
                <div class="ds-card">
                    <div class="ds-card-head"><span class="ico" style="background:#0d9488;"><i class="fas fa-table"></i></span>
                        Ringkasan Data
                        <?php if ($filter_desa): ?>Desa Terpilih
                        <?php elseif ($filter_kec): ?>Per Desa
                        <?php else: ?>Per Kecamatan<?php endif; ?>
                    </div>
                    <div class="ds-card-body p0">
                        <div class="table-responsive">
                            <table class="ds-table">
                                <thead>
                                    <tr>
                                        <th>Wilayah</th>
                                        <th class="ds-center">Total KK</th>
                                        <th class="ds-center">Total Jiwa</th>
                                        <th class="ds-center">Laki-laki</th>
                                        <th class="ds-center">Perempuan</th>
                                        <th class="ds-center">Balita</th>
                                        <th class="ds-center">PUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data_summary as $s): ?>
                                    <tr>
                                        <td><strong><?= $s['nama_kecamatan'] ?? $s['nama_desa'] ?? '-' ?></strong></td>
                                        <td class="ds-center"><?= number_format($s['total_kk']) ?></td>
                                        <td class="ds-center"><strong><?= number_format($s['total_jiwa']) ?></strong></td>
                                        <td class="ds-center" style="color:#2563eb;"><i class="fas fa-male"></i> <?= number_format($s['total_jiwa_l']) ?></td>
                                        <td class="ds-center" style="color:#db2777;"><i class="fas fa-female"></i> <?= number_format($s['total_jiwa_p']) ?></td>
                                        <td class="ds-center"><?= number_format($s['total_balita']) ?></td>
                                        <td class="ds-center"><?= number_format($s['total_pus']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Charts -->
            <div class="ds-charts">
                <div class="ds-chartcard span2">
                    <div class="ds-chart-title"><i class="fas fa-chart-bar"></i> Piramida Penduduk</div>
                    <div class="ds-chart-box"><div id="chartPiramida" style="height:420px;"></div></div>
                </div>
                <div class="ds-chartcard">
                    <div class="ds-chart-title"><i class="fas fa-graduation-cap"></i> Tingkat Pendidikan KK</div>
                    <div class="ds-chart-box"><div id="chartPendidikan" style="height:320px;"></div></div>
                </div>
                <div class="ds-chartcard">
                    <div class="ds-chart-title"><i class="fas fa-heart"></i> Status Perkawinan KK</div>
                    <div class="ds-chart-box"><div id="chartKawin" style="height:320px;"></div></div>
                </div>
                <div class="ds-chartcard span2">
                    <div class="ds-chart-title"><i class="fas fa-briefcase"></i> Jenis Pekerjaan KK</div>
                    <div class="ds-chart-box"><div id="chartPekerjaan" style="height:340px;"></div></div>
                </div>
                <div class="ds-chartcard">
                    <div class="ds-chart-title"><i class="fas fa-venus-mars"></i> Jiwa &amp; KK per Gender</div>
                    <div class="ds-chart-box"><div id="chartGender" style="height:320px;"></div></div>
                </div>
                <div class="ds-chartcard">
                    <div class="ds-chart-title"><i class="fas fa-id-card-alt"></i> Kepemilikan Dokumen Adminduk</div>
                    <div class="ds-chart-box"><div id="chartDokumen" style="height:320px;"></div></div>
                </div>
                <div class="ds-chartcard span2">
                    <div class="ds-chart-title"><i class="fas fa-notes-medical"></i> Distribusi JKN / BPJS</div>
                    <div class="ds-chart-box"><div id="chartBPJS" style="height:320px;"></div></div>
                </div>
            </div>

        </div>
    </section>
</div>

<script src="https://cdn.zingchart.com/zingchart.min.js"></script>
<script>
(function () {
    var DATA = {
        ageLabels: <?= json_encode($ageLabels) ?>,
        piramidaL: <?= json_encode(array_map('intval', $piramidaL)) ?>,
        piramidaP: <?= json_encode(array_map('intval', $piramidaP)) ?>,
        pendidikan: <?= json_encode($pendidikan) ?>,
        pekerjaan: <?= json_encode($pekerjaan) ?>,
        status_kawin: <?= json_encode($status_kawin) ?>,
        dokumen: <?= json_encode(['ktp'=>$grafik['dokumen']['ktp_elektronik'],'akta_lahir'=>$grafik['dokumen']['akta_lahir'],'akta_nikah'=>$grafik['dokumen']['akta_nikah'],'kk_fisik'=>$grafik['dokumen']['kk_fisik']]) ?>,
        bpjs: <?= json_encode(['pbi'=>$grafik['bpjs']['pbi'],'non_pbi'=>$grafik['bpjs']['non_pbi'],'non_jkn'=>$grafik['bpjs']['non_jkn']]) ?>,
        gender: <?= json_encode($grafik['gender']) ?>
    };

    function renderAll() {
        if (typeof zingchart === 'undefined') { setTimeout(renderAll, 120); return; }
        // Hancurkan chart yang sudah ada dulu. ZingChart TIDAK memperbarui warna
        // teks/grid saat render ulang pada id yang sama, sehingga chart lama
        // menyisakan palet tema sebelumnya (teks gelap di kartu gelap = tampak kosong).
        ['chartPiramida','chartPendidikan','chartKawin','chartPekerjaan','chartGender','chartDokumen','chartBPJS'].forEach(function (id) {
            try { zingchart.exec(id, 'destroy'); } catch (e) {}
        });
        var isDark = document.body.classList.contains('dark-mode');
        var TEXT = isDark ? '#e2e8f0' : '#334155';
        var GRID = isDark ? 'rgba(148,163,184,.22)' : 'rgba(100,116,139,.16)';
        var BG   = 'transparent';
        var FONT = { 'font-family': 'inherit', 'font-size': '12px', 'font-color': TEXT };
        var TIP  = { 'font-color': '#fff', 'background-color': '#1e293b', 'border-radius': '5px', padding: '6px' };
        var C = ['#2563eb','#16a34a','#f59e0b','#0d9488','#7c3aed','#dc2626','#0891b2','#4f46e5'];
        var maleNeg = DATA.piramidaL.map(function (v) { return -v; });

        // 1. Piramida
        zingchart.render({ id:'chartPiramida', height:'100%', width:'100%', data:{
            type:'hbar','background-color':BG, stacked:true, title:{visible:false},
            plot:{ animation:{effect:2,speed:600}, 'bar-width':'82%', tooltip:Object.assign({text:'%t Umur %scale-key-text: %node-value orang'},TIP) },
            'scale-x':{ values:DATA.ageLabels, item:Object.assign({},FONT), guide:{'line-color':GRID} },
            'scale-y':{ item:Object.assign({},FONT), guide:{'line-color':GRID}, format:'%v' },
            legend:{ layout:'x2','background-color':'none','border-width':0, item:Object.assign({},FONT) },
            series:[
                { text:'Laki-laki', values:maleNeg, 'background-color':'#2563eb','legend-marker':{'background-color':'#2563eb'} },
                { text:'Perempuan', values:DATA.piramidaP, 'background-color':'#db2777','legend-marker':{'background-color':'#db2777'} }
            ]
        }});

        // 2. Pendidikan (pie)
        var pL=Object.keys(DATA.pendidikan), pV=Object.values(DATA.pendidikan).map(Number);
        zingchart.render({ id:'chartPendidikan', height:'100%', width:'100%', data:{
            type:'pie','background-color':BG, title:{visible:false},
            plot:{ 'value-box':{text:'%v','font-size':'10px','font-color':'#fff',placement:'in'}, tooltip:Object.assign({text:'%t: %v KK (%npv%)'},TIP), animation:{effect:4,speed:600}, slice:72 },
            legend:{ layout:'x3','background-color':'none','border-width':0, item:Object.assign({},FONT) },
            series:pV.map(function(v,i){return{text:pL[i],values:[v],'background-color':C[i%C.length]};})
        }});

        // 3. Status kawin (ring)
        var kL=Object.keys(DATA.status_kawin), kV=Object.values(DATA.status_kawin).map(Number);
        zingchart.render({ id:'chartKawin', height:'100%', width:'100%', data:{
            type:'ring','background-color':BG, title:{visible:false},
            plot:{ 'value-box':{text:'%npv%','font-size':'10px','font-color':'#fff',placement:'out'}, tooltip:Object.assign({text:'%t: %v KK (%npv%)'},TIP), animation:{effect:4,speed:600}, slice:62 },
            legend:{ layout:'x2','background-color':'none','border-width':0, item:Object.assign({},FONT) },
            series:kV.map(function(v,i){return{text:kL[i],values:[v],'background-color':C[(i+2)%C.length]};})
        }});

        // 4. Pekerjaan (hbar)
        var wL=Object.keys(DATA.pekerjaan), wV=Object.values(DATA.pekerjaan).map(Number);
        zingchart.render({ id:'chartPekerjaan', height:'100%', width:'100%', data:{
            type:'hbar','background-color':BG, title:{visible:false},
            plot:{ 'background-color':'#16a34a','border-radius':'3px', animation:{effect:2,speed:500}, 'value-box':{text:'%v','font-size':'10px','font-color':TEXT,placement:'top-out'}, tooltip:Object.assign({text:'%t: %v KK'},TIP) },
            'scale-x':{ values:wL, item:Object.assign({},FONT), guide:{'line-color':GRID} },
            'scale-y':{ item:Object.assign({},FONT), guide:{'line-color':GRID} },
            series:[{ text:'Jumlah KK', values:wV }]
        }});

        // 5. Gender (grouped bar)
        zingchart.render({ id:'chartGender', height:'100%', width:'100%', data:{
            type:'bar','background-color':BG, title:{visible:false},
            plot:{ 'bar-width':'40%','border-radius':'4px', animation:{effect:5,speed:500}, 'value-box':{text:'%v','font-size':'10px','font-color':TEXT,placement:'top'}, tooltip:Object.assign({text:'%t: %v'},TIP) },
            'scale-x':{ values:['Jiwa','KK'], item:Object.assign({},FONT), guide:{'line-color':GRID} },
            'scale-y':{ item:Object.assign({},FONT), guide:{'line-color':GRID} },
            legend:{ layout:'x2','background-color':'none','border-width':0, item:Object.assign({},FONT) },
            series:[
                { text:'Laki-laki', values:[Number(DATA.gender.jiwa_l),Number(DATA.gender.kk_l)], 'background-color':'#2563eb','legend-marker':{'background-color':'#2563eb'} },
                { text:'Perempuan', values:[Number(DATA.gender.jiwa_p),Number(DATA.gender.kk_p)], 'background-color':'#db2777','legend-marker':{'background-color':'#db2777'} }
            ]
        }});

        // 6. Dokumen (hbar)
        zingchart.render({ id:'chartDokumen', height:'100%', width:'100%', data:{
            type:'hbar','background-color':BG, title:{visible:false},
            plot:{ 'background-color':'#0d9488','border-radius':'3px', animation:{effect:2,speed:500}, 'value-box':{text:'%v','font-size':'10px','font-color':TEXT,placement:'top-out'}, tooltip:Object.assign({text:'%t: %v orang'},TIP) },
            'scale-x':{ values:['KTP-el','Akta Lahir','Akta Nikah','KK Fisik'], item:Object.assign({},FONT), guide:{'line-color':GRID} },
            'scale-y':{ item:Object.assign({},FONT), guide:{'line-color':GRID} },
            series:[{ text:'Pemilik Dokumen', values:[Number(DATA.dokumen.ktp),Number(DATA.dokumen.akta_lahir),Number(DATA.dokumen.akta_nikah),Number(DATA.dokumen.kk_fisik)] }]
        }});

        // 7. JKN/BPJS (ring)
        zingchart.render({ id:'chartBPJS', height:'100%', width:'100%', data:{
            type:'ring','background-color':BG, title:{visible:false},
            plot:{ 'value-box':{text:'%npv%','font-size':'10px','font-color':'#fff',placement:'out'}, tooltip:Object.assign({text:'%t: %v orang (%npv%)'},TIP), animation:{effect:4,speed:600}, slice:66 },
            legend:{ layout:'x3','background-color':'none','border-width':0, item:Object.assign({},FONT) },
            series:[
                { text:'BPJS PBI', values:[Number(DATA.bpjs.pbi)], 'background-color':'#0891b2' },
                { text:'BPJS Non-PBI', values:[Number(DATA.bpjs.non_pbi)], 'background-color':'#0d9488' },
                { text:'Tidak Ber-JKN', values:[Number(DATA.bpjs.non_jkn)], 'background-color':'#f59e0b' }
            ]
        }});
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderAll();

        // Re-render chart saat tema berubah. Setup SETELAH render pertama & setelah
        // tema awal diterapkan, agar tidak memicu render ganda saat halaman dimuat.
        var lastDark = document.body.classList.contains('dark-mode');
        try {
            new MutationObserver(function () {
                var isDark = document.body.classList.contains('dark-mode');
                if (isDark !== lastDark) { lastDark = isDark; setTimeout(renderAll, 60); }
            }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
        } catch (e) {}

        // Chained dropdown (dinas)
        <?php if (role_scope() === 'dinas'): ?>
        $('#filter_kecamatan').on('change', function () {
            var idKecamatan = $(this).val();
            $('#filter_desa').html('<option value="">-- Semua Desa --</option>');
            if (idKecamatan) {
                $.get('<?= base_url('dashboard/getDesaByKecamatan') ?>/' + idKecamatan, function (data) {
                    data.forEach(function (desa) {
                        $('#filter_desa').append('<option value="' + desa.id_desa + '">' + desa.nama_desa + '</option>');
                    });
                });
            }
        });
        <?php endif; ?>
    });
})();
</script>

<?= $this->endSection() ?>
