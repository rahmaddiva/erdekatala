<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('laporan/_style') ?>

<?php
    // Hitung ringkasan HANYA dari data yang dimuat (feed maks. 100 terbaru) — jujur, tidak mengklaim total sistem.
    $aksiLabel = ['create' => 'Dibuat', 'update' => 'Diperbarui', 'delete' => 'Dihapus'];
    $aksiAccent = ['create' => '#16a34a', 'update' => '#f59e0b', 'delete' => '#dc2626'];
    $aksiIcon   = ['create' => 'fa-plus', 'update' => 'fa-pen', 'delete' => 'fa-trash'];
    $aksiPill   = ['create' => 'ok', 'update' => 'warn', 'delete' => 'bad'];
    $cnt = ['create' => 0, 'update' => 0, 'delete' => 0];
    foreach ($logs as $l) { $a = $l['aksi'] ?? ''; if (isset($cnt[$a])) { $cnt[$a]++; } }
    $totalLog = count($logs);

    // Kelompokkan per tanggal (log sudah terurut DESC)
    $groups = [];
    foreach ($logs as $log) {
        $ts  = !empty($log['created_at']) ? strtotime($log['created_at']) : null;
        $key = $ts ? date('Y-m-d', $ts) : 'na';
        $groups[$key]['ts'] = $ts;
        $groups[$key]['items'][] = $log;
    }
?>

<style>
    /* ===== Aktivitas — timeline feed (flat, mengikuti design-system/erdekatala/MASTER.md) ===== */
    .lap-feeddate { display:flex; align-items:center; gap:.6rem; margin:1.15rem 0 .65rem; }
    .lap-feeddate:first-child { margin-top:.15rem; }
    .lap-feeddate .d-label { font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.04em; color:var(--ux-muted); background:var(--ux-soft); border:1px solid var(--ux-border); border-radius:999px; padding:.22rem .75rem; white-space:nowrap; }
    .lap-feeddate .d-line { flex:1; height:1px; background:var(--ux-border); }
    .lap-feeddate .d-count { font-size:.74rem; color:var(--ux-muted); font-weight:600; white-space:nowrap; }

    .lap-tl { position:relative; }
    .feed-item { display:flex; gap:.8rem; padding:.12rem 0 .85rem; }
    .feed-rail { position:relative; flex:0 0 36px; display:flex; justify-content:center; }
    .feed-rail::before { content:''; position:absolute; top:36px; bottom:-8px; left:50%; width:2px; transform:translateX(-50%); background:var(--ux-border); }
    .feed-item:last-child .feed-rail::before { display:none; }
    .feed-dot { width:36px; height:36px; border-radius:11px; color:#fff; display:inline-flex; align-items:center; justify-content:center; font-size:.82rem; position:relative; z-index:1; }
    .feed-body { flex:1; min-width:0; background:var(--ux-card); border:1px solid var(--ux-border); border-radius:11px; padding:.62rem .85rem; box-shadow:0 1px 2px rgba(0,0,0,.03); }
    .feed-item:hover .feed-body { border-color:#93c5fd; }
    body.dark-mode .feed-item:hover .feed-body { border-color:#3b82f6; }
    .feed-top { display:flex; align-items:center; gap:.5rem; flex-wrap:wrap; font-size:.88rem; color:var(--ux-ink); }
    .feed-top .who { font-weight:700; }
    .feed-top .role { color:var(--ux-muted); font-size:.74rem; text-transform:capitalize; }
    .feed-time { margin-left:auto; color:var(--ux-muted); font-size:.75rem; display:inline-flex; gap:.32rem; align-items:center; white-space:nowrap; }
    .feed-meta { display:flex; gap:.95rem; flex-wrap:wrap; margin-top:.4rem; color:var(--ux-muted); font-size:.78rem; }
    .feed-meta span { display:inline-flex; gap:.32rem; align-items:center; }
    .feed-detail { margin-top:.5rem; }
    .feed-detail .btn { font-size:.76rem; border-radius:7px; }
    @media (max-width:575px) {
        .feed-time { margin-left:0; width:100%; }
        .feed-meta { gap:.6rem .9rem; }
    }
</style>

<div class="content-wrapper lap-page">
    <section class="content">
        <div class="container-fluid">

            <!-- Head -->
            <div class="lap-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#0d9488;"><i class="fas fa-history"></i></span><?= esc($title) ?></h1>
                    <div class="lap-sub">
                        <span class="chip"><i class="fas fa-stream"></i> <?= $totalLog ?> aktivitas terbaru</span>
                        <?php if (!empty($filter['aksi'])): ?><span class="chip"><i class="fas fa-bolt"></i> <?= esc($aksiLabel[$filter['aksi']] ?? $filter['aksi']) ?></span><?php endif; ?>
                        <?php if (!empty($filter['bulan']) || !empty($filter['tahun'])): ?><span class="chip"><i class="fas fa-calendar"></i> <?= esc(!empty($filter['bulan']) ? ($bulanList[$filter['bulan']] ?? $filter['bulan']) : 'Semua') ?> <?= esc($filter['tahun']) ?></span><?php endif; ?>
                    </div>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('laporan') ?>">Laporan</a></li>
                    <li class="breadcrumb-item active">Aktivitas</li>
                </ol>
            </div>

            <!-- KPI strip (dihitung dari feed yang dimuat) -->
            <div class="lap-kpis">
                <div class="lap-kpi" style="--kpi-accent:#2563eb;">
                    <span class="k-ico"><i class="fas fa-stream"></i></span>
                    <div class="k-body">
                        <div class="k-label">Ditampilkan</div>
                        <div class="k-value"><?= $totalLog ?></div>
                        <div class="k-sub">maks. 100 terbaru</div>
                    </div>
                </div>
                <div class="lap-kpi" style="--kpi-accent:#16a34a;">
                    <span class="k-ico"><i class="fas fa-plus"></i></span>
                    <div class="k-body">
                        <div class="k-label">Dibuat</div>
                        <div class="k-value"><?= $cnt['create'] ?></div>
                        <div class="k-sub">dalam filter ini</div>
                    </div>
                </div>
                <div class="lap-kpi" style="--kpi-accent:#f59e0b;">
                    <span class="k-ico"><i class="fas fa-pen"></i></span>
                    <div class="k-body">
                        <div class="k-label">Diperbarui</div>
                        <div class="k-value"><?= $cnt['update'] ?></div>
                        <div class="k-sub">dalam filter ini</div>
                    </div>
                </div>
                <div class="lap-kpi" style="--kpi-accent:#dc2626;">
                    <span class="k-ico"><i class="fas fa-trash"></i></span>
                    <div class="k-body">
                        <div class="k-label">Dihapus</div>
                        <div class="k-value"><?= $cnt['delete'] ?></div>
                        <div class="k-sub">dalam filter ini</div>
                    </div>
                </div>
            </div>

            <!-- Filter toolbar -->
            <form method="get" action="/laporan/aktivitas" class="lap-toolbar">
                <div class="tb-field grow">
                    <label><i class="fas fa-map-marker-alt"></i> Desa</label>
                    <select name="id_desa" class="form-control">
                        <option value="">-- Semua Desa --</option>
                        <?php foreach ($list_desa as $d): ?>
                            <option value="<?= $d['id_desa'] ?>" <?= ($filter['id_desa'] == $d['id_desa']) ? 'selected' : '' ?>><?= esc($d['nama_desa']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="tb-field">
                    <label><i class="fas fa-bolt"></i> Aksi</label>
                    <select name="aksi" class="form-control">
                        <option value="">-- Semua --</option>
                        <option value="create" <?= $filter['aksi'] === 'create' ? 'selected' : '' ?>>Dibuat</option>
                        <option value="update" <?= $filter['aksi'] === 'update' ? 'selected' : '' ?>>Diperbarui</option>
                        <option value="delete" <?= $filter['aksi'] === 'delete' ? 'selected' : '' ?>>Dihapus</option>
                    </select>
                </div>
                <div class="tb-field">
                    <label><i class="fas fa-calendar-alt"></i> Bulan</label>
                    <select name="bulan" class="form-control">
                        <option value="">-- Semua --</option>
                        <?php foreach ($bulanList as $num => $nama): ?>
                            <option value="<?= $num ?>" <?= $filter['bulan'] == $num ? 'selected' : '' ?>><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="tb-field">
                    <label><i class="fas fa-calendar"></i> Tahun</label>
                    <select name="tahun" class="form-control">
                        <option value="">-- Semua --</option>
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= $filter['tahun'] == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="tb-field" style="min-width:auto;">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Terapkan</button>
                </div>
                <div class="tb-field" style="min-width:auto;">
                    <label>&nbsp;</label>
                    <a href="/laporan/aktivitas" class="btn btn-outline-secondary"><i class="fas fa-times"></i> Reset</a>
                </div>
            </form>

            <!-- Feed panel -->
            <div class="lap-panel">
                <div class="lap-panel-head">
                    <span class="ico" style="background:#0d9488;"><i class="fas fa-stream"></i></span>
                    Log Perubahan
                    <span class="lap-pill info" style="margin-left:auto;"><i class="fas fa-list"></i> <?= $totalLog ?> entri</span>
                </div>
                <div class="lap-panel-body">
                    <?php if (empty($logs)): ?>
                        <div class="lap-empty">
                            <div class="e-ico"><i class="fas fa-inbox"></i></div>
                            <h5>Belum ada aktivitas</h5>
                            <p>Tidak ada perubahan laporan yang cocok dengan filter saat ini.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($groups as $g): ?>
                            <?php
                                $gts   = $g['ts'];
                                $glabel = $gts ? sprintf('%02d %s %s', date('d', $gts), $bulanList[(int) date('n', $gts)] ?? date('M', $gts), date('Y', $gts)) : 'Tanggal tidak diketahui';
                            ?>
                            <div class="lap-feeddate">
                                <span class="d-label"><i class="far fa-calendar-alt"></i> <?= esc($glabel) ?></span>
                                <span class="d-line"></span>
                                <span class="d-count"><?= count($g['items']) ?> aktivitas</span>
                            </div>
                            <div class="lap-tl">
                                <?php foreach ($g['items'] as $log): ?>
                                    <?php
                                        $aksi = $log['aksi'] ?? '';
                                        $ts   = !empty($log['created_at']) ? strtotime($log['created_at']) : null;
                                        $accent = $aksiAccent[$aksi] ?? '#64748b';
                                        $icon   = $aksiIcon[$aksi] ?? 'fa-circle';
                                        $pill   = $aksiPill[$aksi] ?? 'mute';
                                    ?>
                                    <div class="feed-item">
                                        <div class="feed-rail">
                                            <span class="feed-dot" style="background:<?= $accent ?>;"><i class="fas <?= $icon ?>"></i></span>
                                        </div>
                                        <div class="feed-body">
                                            <div class="feed-top">
                                                <span class="lap-pill <?= $pill ?>"><?= esc($aksiLabel[$aksi] ?? $aksi) ?></span>
                                                <span class="who"><?= esc($log['nama_lengkap'] ?? 'Sistem') ?></span>
                                                <span class="role"><?= esc($log['role'] ?? '-') ?></span>
                                                <span class="feed-time"><i class="far fa-clock"></i> <?= $ts ? date('H:i', $ts) : '-' ?></span>
                                            </div>
                                            <?php
                                                $hasDesa    = !empty($log['nama_desa']);
                                                $hasPeriode = !empty($log['bulan']) && !empty($log['tahun']);
                                                $hasKec     = !empty($log['nama_kecamatan']);
                                            ?>
                                            <?php if ($hasDesa || $hasPeriode || $hasKec): ?>
                                                <div class="feed-meta">
                                                    <?php if ($hasDesa): ?><span><i class="fas fa-map-marker-alt"></i> <?= esc($log['nama_desa']) ?></span><?php endif; ?>
                                                    <?php if ($hasPeriode): ?><span><i class="fas fa-calendar"></i> <?= esc($bulanList[(int) $log['bulan']] ?? $log['bulan']) ?> <?= esc($log['tahun']) ?></span><?php endif; ?>
                                                    <?php if ($hasKec): ?><span><i class="fas fa-building"></i> <?= esc($log['nama_kecamatan']) ?></span><?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="feed-meta"><span class="lap-pill mute"><i class="fas fa-unlink"></i> laporan sudah dihapus</span></div>
                                            <?php endif; ?>
                                            <div class="feed-detail">
                                                <?php if (!empty($log['perubahan']) && is_array($log['perubahan'])): ?>
                                                    <button type="button" class="btn btn-xs btn-outline-info btn-detail-diff"
                                                        data-diff='<?= esc(json_encode($log['perubahan']), 'attr') ?>'>
                                                        <i class="fas fa-list mr-1"></i> <?= count($log['perubahan']) ?> field berubah
                                                    </button>
                                                <?php elseif ($aksi === 'update'): ?>
                                                    <small class="text-muted">Tidak ada field berubah</small>
                                                <?php elseif ($aksi === 'create'): ?>
                                                    <small class="text-muted"><i class="fas fa-plus-circle text-success mr-1"></i>Laporan baru dibuat</small>
                                                <?php elseif ($aksi === 'delete'): ?>
                                                    <small class="text-muted"><i class="fas fa-trash text-danger mr-1"></i>Laporan dihapus</small>
                                                <?php else: ?>
                                                    <small class="text-muted">-</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <?php if (!empty($logs)): ?>
                <div class="lap-panel-head" style="border-top:1px solid var(--ux-border); border-bottom:none; background:var(--ux-soft2); font-weight:400; font-size:.78rem; color:var(--ux-muted);">
                    <i class="fas fa-info-circle"></i> Menampilkan maksimal 100 aktivitas terbaru.
                </div>
                <?php endif; ?>
            </div>

        </div>
    </section>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Modal Detail Perubahan (diff) -->
<div class="modal fade" id="modalDiff" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-exchange-alt mr-1"></i> Detail Perubahan Field</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="modalDiffContent"></div>
        </div>
    </div>
</div>
<script>
$(document).on('click', '.btn-detail-diff', function () {
    var diff = $(this).data('diff');
    if (typeof diff === 'string') {
        try { diff = JSON.parse(diff); } catch (e) { diff = []; }
    }
    if (!diff || !diff.length) {
        $('#modalDiffContent').html('<p class="text-muted text-center">Tidak ada detail.</p>');
    } else {
        var html = '<table class="table table-sm table-bordered mb-0"><thead class="bg-light"><tr>';
        html += '<th>Field</th><th class="text-right">Lama</th><th class="text-right">Baru</th></tr></thead><tbody>';
        diff.forEach(function (p) {
            html += '<tr><td>' + (p.label || p.field) + '</td>';
            html += '<td class="text-right text-danger">' + p.lama + '</td>';
            html += '<td class="text-right text-success"><strong>' + p.baru + '</strong></td></tr>';
        });
        html += '</tbody></table>';
        $('#modalDiffContent').html(html);
    }
    $('#modalDiff').modal('show');
});
</script>
<?= $this->endSection() ?>
