<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('laporan/_style') ?>

<?php
    // Ringkasan dihitung HANYA dari data yang benar-benar dimuat ($grouped hanya berisi
    // bulan yang punya laporan), jadi tidak ada metrik "belum lapor/kepatuhan %" yang menyesatkan.
    $totalLaporan = 0;
    $totalPeriode = 0;
    foreach ($grouped as $th => $bd) {
        foreach ($bd as $bl => $list) {
            $totalPeriode++;
            $totalLaporan += count($list);
        }
    }
    $tahunCount     = count($grouped);
    $latestTahun    = $tahunCount > 0 ? array_key_first($grouped) : null;
    $latestBulan    = ($latestTahun !== null && !empty($grouped[$latestTahun])) ? array_key_first($grouped[$latestTahun]) : null;
    $labelTerakhir  = $latestBulan !== null ? (($bulanList[$latestBulan] ?? $latestBulan) . ' ' . $latestTahun) : '—';
    $namaDesaHeader = $nama_desa ?? session()->get('nama_desa') ?? '';
    $labelPeriode   = (!empty($filterBulan) ? ($bulanList[$filterBulan] ?? $filterBulan) : 'Semua Bulan') . ' ' . (!empty($filterTahun) ? $filterTahun : 'Semua Tahun');
?>

<div class="content-wrapper lap-page">
    <section class="content">
        <div class="container-fluid">

            <!-- Head -->
            <div class="lap-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#0d9488;"><i class="fas fa-file-signature"></i></span><?= esc($title) ?></h1>
                    <div class="lap-sub">
                        <span class="chip"><i class="fas fa-map-marker-alt"></i> <?= esc($namaDesaHeader) ?: 'Desa' ?></span>
                        <span class="chip"><i class="fas fa-calendar-alt"></i> <?= esc($labelPeriode) ?></span>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-end" style="gap:.5rem;">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Riwayat Laporan</li>
                    </ol>
                    <div class="d-flex" style="gap:.4rem;flex-wrap:wrap;justify-content:flex-end;">
                        <?php if (can('laporan.input')): ?>
                            <a href="/laporan/input" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Input Laporan</a>
                        <?php endif; ?>
                        <?php if (can('laporan.export')): ?>
                            <a href="/laporan/export-options" class="btn btn-sm btn-info"><i class="fas fa-sliders-h"></i> Cetak Kustom</a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-success dropdown-toggle" data-toggle="dropdown"><i class="fas fa-file-export"></i> Export</button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="/laporan/export/excel"><i class="fas fa-file-excel text-success mr-2"></i> Excel (.xlsx)</a>
                                    <a class="dropdown-item" href="/laporan/export/pdf"><i class="fas fa-file-pdf text-danger mr-2"></i> PDF (.pdf)</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Toolbar: filter periode -->
            <form method="get" action="/laporan" class="lap-toolbar">
                <div class="tb-field grow">
                    <label><i class="fas fa-calendar-alt"></i> Bulan</label>
                    <select name="bulan" class="form-control">
                        <option value="">-- Semua Bulan --</option>
                        <?php foreach ($bulanList as $num => $nama): ?>
                            <option value="<?= $num ?>" <?= $filterBulan == $num ? 'selected' : '' ?>><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="tb-field grow">
                    <label><i class="fas fa-calendar"></i> Tahun</label>
                    <select name="tahun" class="form-control">
                        <option value="">-- Semua Tahun --</option>
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= $filterTahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="tb-field" style="min-width:auto;">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Terapkan</button>
                </div>
                <?php if (!empty($filterBulan) || !empty($filterTahun)): ?>
                    <div class="tb-field" style="min-width:auto;">
                        <label>&nbsp;</label>
                        <a href="/laporan" class="btn btn-outline-secondary"><i class="fas fa-times"></i> Reset</a>
                    </div>
                <?php endif; ?>
            </form>

            <!-- KPI strip -->
            <div class="lap-kpis">
                <div class="lap-kpi" style="--kpi-accent:#2563eb;">
                    <span class="k-ico"><i class="fas fa-file-alt"></i></span>
                    <div class="k-body">
                        <div class="k-label">Total Laporan</div>
                        <div class="k-value"><?= $totalLaporan ?></div>
                        <div class="k-sub">data tersimpan</div>
                    </div>
                </div>
                <div class="lap-kpi" style="--kpi-accent:#0d9488;">
                    <span class="k-ico"><i class="fas fa-calendar-alt"></i></span>
                    <div class="k-body">
                        <div class="k-label">Periode Terisi</div>
                        <div class="k-value"><?= $totalPeriode ?></div>
                        <div class="k-sub">bulan tercatat</div>
                    </div>
                </div>
                <div class="lap-kpi" style="--kpi-accent:#7c3aed;">
                    <span class="k-ico"><i class="fas fa-calendar"></i></span>
                    <div class="k-body">
                        <div class="k-label">Tahun Tercatat</div>
                        <div class="k-value"><?= $tahunCount ?></div>
                        <div class="k-sub"><?= $tahunCount > 0 ? 'rentang tahun' : 'belum ada data' ?></div>
                    </div>
                </div>
                <div class="lap-kpi" style="--kpi-accent:#0891b2;">
                    <span class="k-ico"><i class="fas fa-clock"></i></span>
                    <div class="k-body">
                        <div class="k-label">Periode Terakhir</div>
                        <div class="k-value" style="font-size:1.05rem;"><?= esc($labelTerakhir) ?></div>
                        <div class="k-sub">laporan terbaru</div>
                    </div>
                </div>
            </div>

            <?php if (empty($grouped)): ?>
                <div class="lap-panel"><div class="lap-empty">
                    <div class="e-ico"><i class="fas fa-inbox"></i></div>
                    <h5>Belum ada laporan</h5>
                    <p>Belum ada laporan yang diinput untuk periode ini.</p>
                    <?php if (can('laporan.input')): ?>
                        <a href="/laporan/input" class="btn btn-primary mt-2"><i class="fas fa-plus"></i> Input Laporan Pertama</a>
                    <?php endif; ?>
                </div></div>
            <?php else: ?>

                <?php foreach ($grouped as $tahun => $bulanData): ?>
                    <!-- Year divider -->
                    <div class="lap-year">
                        <span class="y-badge"><?= $tahun ?></span>
                        <span class="y-line"></span>
                        <span class="y-count"><?= count($bulanData) ?> bulan</span>
                    </div>

                    <?php foreach ($bulanData as $bulan => $laporanList): ?>
                        <?php
                            $namaBulan   = $bulanList[$bulan] ?? $bulan;
                            $laporan     = $laporanList[0] ?? null;
                            $sudahLapor  = !empty($laporan);
                            $persen      = $sudahLapor ? 100 : 0;
                            $collapseId  = 'col-' . $tahun . '-' . $bulan;
                            $isLatest    = ($tahun == array_key_first($grouped) && $bulan == array_key_first($bulanData));
                        ?>

                        <div class="lap-acc">
                            <div class="acc-head" data-toggle="collapse" data-target="#<?= $collapseId ?>"
                                aria-expanded="<?= $isLatest ? 'true' : 'false' ?>">
                                <span class="m-badge lap-pill <?= $sudahLapor ? 'ok' : 'bad' ?>" style="font-size:.84rem;"><?= $namaBulan ?></span>
                                <div class="acc-meta">
                                    <?php if ($sudahLapor): ?>
                                        <span class="lap-pill ok"><i class="fas fa-check-circle"></i> Sudah lapor</span>
                                        <span><i class="fas fa-users mr-1"></i><?= number_format($laporan['jiwa_l'] + $laporan['jiwa_p']) ?> jiwa</span>
                                        <span><i class="fas fa-home mr-1"></i><?= number_format($laporan['kk_l'] + $laporan['kk_p']) ?> KK</span>
                                    <?php else: ?>
                                        <span class="lap-pill bad"><i class="fas fa-times-circle"></i> Belum lapor</span>
                                        <span>Belum ada data untuk bulan ini</span>
                                    <?php endif; ?>
                                </div>
                                <div class="acc-right">
                                    <span class="pct <?= $sudahLapor ? 'ok' : 'bad' ?>"><?= $persen ?>%</span>
                                    <i class="fas fa-chevron-down chev"></i>
                                </div>
                            </div>

                            <div id="<?= $collapseId ?>" class="collapse <?= $isLatest ? 'show' : '' ?>">
                                <div class="lap-tablewrap" style="border:none;border-radius:0;border-top:1px solid var(--ux-border);">
                                    <table class="lap-table">
                                        <thead>
                                            <tr>
                                                <th class="ctr">Status</th>
                                                <th class="num">Jiwa</th>
                                                <th class="num">KK</th>
                                                <th class="num">Jiwa L</th>
                                                <th class="num">Jiwa P</th>
                                                <th class="ctr">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($sudahLapor): ?>
                                                <tr>
                                                    <td class="ctr"><span class="lap-pill ok"><i class="fas fa-check"></i> Sudah Lapor</span></td>
                                                    <td class="num"><strong><?= number_format($laporan['jiwa_l'] + $laporan['jiwa_p']) ?></strong></td>
                                                    <td class="num"><strong><?= number_format($laporan['kk_l'] + $laporan['kk_p']) ?></strong></td>
                                                    <td class="num" style="color:#0891b2;"><?= number_format($laporan['jiwa_l']) ?></td>
                                                    <td class="num" style="color:#db2777;"><?= number_format($laporan['jiwa_p']) ?></td>
                                                    <td class="ctr" style="white-space:nowrap;">
                                                        <?php if (can('laporan.edit')): ?>
                                                            <a href="/laporan/edit/<?= $laporan['id_laporan'] ?>" class="btn btn-xs btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                                        <?php endif; ?>
                                                        <?php if (can('laporan.view')): ?>
                                                            <button type="button" class="btn btn-xs btn-info btn-riwayat" data-id="<?= $laporan['id_laporan'] ?>" title="Riwayat"><i class="fas fa-history"></i></button>
                                                        <?php endif; ?>
                                                        <?php if (can('laporan.delete')): ?>
                                                            <button type="button" class="btn btn-xs btn-danger" onclick="confirmDelete(<?= $laporan['id_laporan'] ?>)" title="Hapus"><i class="fas fa-trash"></i></button>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <tr style="background:rgba(220,38,38,.05);">
                                                    <td class="ctr"><span class="lap-pill bad"><i class="fas fa-times"></i> Belum Lapor</span></td>
                                                    <td colspan="4" class="ctr text-muted">-</td>
                                                    <td class="ctr">
                                                        <?php if (can('laporan.input')): ?>
                                                            <a href="/laporan/input" class="btn btn-xs btn-primary" title="Input"><i class="fas fa-plus"></i></a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>
    </section>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Modal Riwayat -->
<div class="modal fade" id="modalRiwayat" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-history mr-1"></i> Riwayat Perubahan</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="modalRiwayatContent"></div>
        </div>
    </div>
</div>
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus Laporan',
        text: 'Data laporan ini akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        focusCancel: true
    }).then(function (r) {
        if (!r.isConfirmed) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/laporan/delete/' + id;
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '<?= csrf_token() ?>';
        csrf.value = '<?= csrf_hash() ?>';
        form.appendChild(csrf);
        document.body.appendChild(form);
        form.submit();
    });
}
function formatWaktu(dt) {
    if (!dt) return '-';
    var d = new Date(dt.replace(' ', 'T'));
    if (isNaN(d)) return dt;
    var pad = function (n) { return n < 10 ? '0' + n : n; };
    return pad(d.getDate()) + '-' + pad(d.getMonth() + 1) + '-' + d.getFullYear() + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes());
}
function renderRiwayat(res) {
    if (!res.data.length) return '<p class="text-muted text-center">Belum ada riwayat.</p>';
    const label = {create:'Dibuat', update:'Diperbarui', delete:'Dihapus'};
    const color = {create:'success', update:'warning', delete:'danger'};
    let html = '';
    res.data.forEach(function (r) {
        html += '<div class="border-bottom pb-2 mb-2">';
        html += '<div class="mb-1"><span class="badge badge-' + color[r.aksi] + ' mr-1">' + label[r.aksi] + '</span>';
        html += '<strong>' + (r.nama_lengkap || 'Sistem') + '</strong> ';
        html += '<small class="text-muted">(' + (r.role || '-') + ')</small>';
        html += ' &mdash; <small>' + formatWaktu(r.created_at) + '</small></div>';
        if (r.perubahan && r.perubahan.length) {
            html += '<table class="table table-sm table-bordered mb-0 mt-1"><thead class="bg-light"><tr>';
            html += '<th>Field</th><th class="text-right">Lama</th><th class="text-right">Baru</th></tr></thead><tbody>';
            r.perubahan.forEach(function (p) {
                html += '<tr><td>' + (p.label || p.field) + '</td>';
                html += '<td class="text-right text-danger">' + p.lama + '</td>';
                html += '<td class="text-right text-success"><strong>' + p.baru + '</strong></td></tr>';
            });
            html += '</tbody></table>';
        } else if (r.aksi === 'update') {
            html += '<small class="text-muted">Tidak ada field yang berubah.</small>';
        }
        html += '</div>';
    });
    return html;
}
$(document).on('click', '.btn-riwayat', function () {
    const id = $(this).data('id');
    $('#modalRiwayatContent').html('<p class="text-center"><i class="fas fa-spinner fa-spin"></i> Memuat...</p>');
    $('#modalRiwayat').modal('show');
    $.get('/laporan/riwayat/' + id, function (res) {
        $('#modalRiwayatContent').html(renderRiwayat(res));
    });
});
</script>
<?= $this->endSection() ?>
