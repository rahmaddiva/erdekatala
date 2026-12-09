<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('laporan/_style') ?>

<?php
    $totalDesa       = count($desaStats);
    $desaLengkap     = count(array_filter($desaStats, fn($d) => $d['sudah_lapor'] > 0));
    $belumLapor      = $totalDesa - $desaLengkap;
    $persenSemua     = $totalDesa > 0 ? round($desaLengkap / $totalDesa * 100) : 0;
    $namaBulanFilter = $bulanList[$filterBulan] ?? $filterBulan;
    $capaianAccent   = $persenSemua == 100 ? '#16a34a' : ($persenSemua >= 50 ? '#f59e0b' : '#dc2626');
?>

<div class="content-wrapper lap-page">
    <section class="content">
        <div class="container-fluid">

            <!-- Head -->
            <div class="lap-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico"><i class="fas fa-map-marked-alt"></i></span><?= esc($title) ?></h1>
                    <div class="lap-sub">
                        <span class="chip"><i class="fas fa-calendar-alt"></i> <?= esc($namaBulanFilter) ?> <?= (int) $filterTahun ?></span>
                        <span class="chip"><i class="fas fa-building"></i> <?= $totalDesa ?> desa</span>
                    </div>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Riwayat Laporan</li>
                </ol>
            </div>

            <!-- Toolbar: periode + actions -->
            <form method="get" action="/laporan" class="lap-toolbar">
                <div class="tb-field">
                    <label><i class="fas fa-calendar-alt"></i> Bulan</label>
                    <select name="bulan" class="form-control select2bs4">
                        <?php foreach ($bulanList as $num => $nama): ?>
                            <option value="<?= $num ?>" <?= $filterBulan == $num ? 'selected' : '' ?>><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="tb-field">
                    <label><i class="fas fa-calendar"></i> Tahun</label>
                    <select name="tahun" class="form-control">
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>" <?= $filterTahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="tb-field" style="min-width:auto;">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Terapkan</button>
                </div>

                <div class="tb-actions">
                    <?php if (can('laporan.aktivitas')): ?>
                        <a href="/laporan/aktivitas" class="btn btn-outline-secondary"><i class="fas fa-history"></i> Aktivitas</a>
                    <?php endif; ?>
                    <?php if (can('laporan.export')): ?>
                        <a href="/laporan/export-options" class="btn btn-info"><i class="fas fa-sliders-h"></i> Cetak Kustom</a>
                        <div class="btn-group">
                            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown"><i class="fas fa-file-export"></i> Export</button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="/laporan/export/excel?bulan=<?= $filterBulan ?>&tahun=<?= $filterTahun ?>"><i class="fas fa-file-excel text-success mr-2"></i> Excel (.xlsx)</a>
                                <a class="dropdown-item" href="/laporan/export/pdf?bulan=<?= $filterBulan ?>&tahun=<?= $filterTahun ?>"><i class="fas fa-file-pdf text-danger mr-2"></i> PDF (.pdf)</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </form>

            <!-- KPI strip -->
            <div class="lap-kpis">
                <div class="lap-kpi" style="--kpi-accent:#2563eb;">
                    <span class="k-ico"><i class="fas fa-map-marker-alt"></i></span>
                    <div class="k-body">
                        <div class="k-label">Total Desa</div>
                        <div class="k-value"><?= $totalDesa ?></div>
                        <div class="k-sub">wilayah binaan</div>
                    </div>
                </div>
                <div class="lap-kpi" style="--kpi-accent:#16a34a;">
                    <span class="k-ico"><i class="fas fa-check-double"></i></span>
                    <div class="k-body">
                        <div class="k-label">Sudah Lapor</div>
                        <div class="k-value"><?= $desaLengkap ?></div>
                        <div class="k-sub">desa lengkap</div>
                    </div>
                </div>
                <div class="lap-kpi" style="--kpi-accent:#dc2626;">
                    <span class="k-ico"><i class="fas fa-clock"></i></span>
                    <div class="k-body">
                        <div class="k-label">Belum Lapor</div>
                        <div class="k-value"><?= $belumLapor ?></div>
                        <div class="k-sub">perlu ditindak</div>
                    </div>
                </div>
                <div class="lap-kpi" style="--kpi-accent:<?= $capaianAccent ?>;">
                    <span class="k-ico"><i class="fas fa-percent"></i></span>
                    <div class="k-body">
                        <div class="k-label">Capaian</div>
                        <div class="k-value"><?= $persenSemua ?>%</div>
                        <div class="k-sub">periode ini</div>
                    </div>
                </div>
            </div>

            <!-- Card grid per desa -->
            <?php if (empty($desaStats)): ?>
                <div class="lap-panel"><div class="lap-empty">
                    <div class="e-ico"><i class="fas fa-inbox"></i></div>
                    <h5>Belum ada desa</h5>
                    <p>Tidak ada wilayah desa pada kecamatan ini untuk periode terpilih.</p>
                </div></div>
            <?php else: ?>
                <div class="lap-cardgrid">
                    <?php foreach ($desaStats as $stat): ?>
                        <?php
                            $desa   = $stat['desa'];
                            $persen = $stat['persen'];
                            $accent = $persen == 100 ? '#16a34a' : ($persen >= 50 ? '#f59e0b' : '#dc2626');
                            $barBg  = $persen == 100 ? '#16a34a' : ($persen >= 50 ? '#f59e0b' : '#dc2626');
                        ?>
                        <div class="lap-desa-card" style="--dc-accent:<?= $accent ?>;">
                            <div class="dc-head">
                                <div class="dc-title"><i class="fas fa-map-marker-alt"></i> <span><?= esc($desa['nama_desa']) ?></span></div>
                                <?php if ($persen == 100): ?>
                                    <span class="lap-pill ok"><i class="fas fa-check"></i> Lengkap</span>
                                <?php elseif ($stat['sudah_lapor'] == 0): ?>
                                    <span class="lap-pill bad"><i class="fas fa-times"></i> Belum</span>
                                <?php else: ?>
                                    <span class="lap-pill warn"><?= $persen ?>%</span>
                                <?php endif; ?>
                            </div>
                            <div class="dc-body">
                                <div class="lap-prog" title="<?= $persen ?>% desa sudah lapor">
                                    <span style="width:<?= $persen ?>%;background:<?= $barBg ?>;"></span>
                                </div>
                                <div class="dc-stats">
                                    <div class="dc-stat">
                                        <div class="n" style="color:#16a34a;"><?= (int) $stat['sudah_lapor'] ?></div>
                                        <div class="t">Sudah Lapor</div>
                                    </div>
                                    <div class="dc-stat">
                                        <div class="n" style="color:#dc2626;"><?= (int) $stat['belum_lapor'] ?></div>
                                        <div class="t">Belum Lapor</div>
                                    </div>
                                </div>
                            </div>
                            <div class="dc-foot">
                                <button type="button" class="btn btn-sm btn-outline-secondary btn-detail-desa"
                                    data-id="<?= $desa['id_desa'] ?>" data-nama="<?= esc($desa['nama_desa']) ?>"
                                    data-toggle="modal" data-target="#modalDetailDesa">
                                    <i class="fas fa-list"></i> Detail
                                </button>
                                <a href="<?= base_url('data-tabel') ?>?id_desa=<?= (int) $desa['id_desa'] ?>&bulan=<?= (int) $filterBulan ?>&tahun=<?= (int) $filterTahun ?>"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-table"></i> Tabel
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>
</div>

<!-- Modal Detail Laporan per Desa -->
<div class="modal fade" id="modalDetailDesa" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    Detail Laporan - <span id="modalDesaNama"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="modalDesaContent">
                    <div class="text-center py-4">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Memuat data...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    $('.btn-detail-desa').on('click', function () {
        const idDesa = $(this).data('id');
        const namaDesa = $(this).data('nama');
        const bulan = <?= $filterBulan ?>;
        const tahun = <?= $filterTahun ?>;

        $('#modalDesaNama').text(namaDesa);
        $('#modalDesaContent').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Memuat data...</p></div>');

        $.get('<?= base_url('laporan/detailDesa') ?>/' + idDesa + '?bulan=' + bulan + '&tahun=' + tahun, function (res) {
            if (res.status === 'success') {
                function esc(str) {
                    return $('<span>').text(str).html();
                }

                let html = '<div class="lap-tablewrap"><table class="lap-table">';
                html += '<thead><tr><th class="ctr">Status</th><th class="num">Jiwa</th><th class="num">KK</th><th class="ctr">Aksi</th></tr></thead><tbody>';

                res.data.forEach(function (row) {
                    const statusBadge = row.id_laporan
                        ? '<span class="lap-pill ok"><i class="fas fa-check"></i> Sudah Lapor</span>'
                        : '<span class="lap-pill bad"><i class="fas fa-times"></i> Belum Lapor</span>';

                    const jiwa = row.id_laporan ? (parseInt(row.jiwa_l) + parseInt(row.jiwa_p)).toLocaleString('id-ID') : '-';
                    const kk   = row.id_laporan ? (parseInt(row.kk_l)   + parseInt(row.kk_p)).toLocaleString('id-ID')   : '-';

                    const idLaporan = parseInt(row.id_laporan) || 0;
                    // admin_kecamatan: read-only — hanya lihat riwayat
                    const aksi = idLaporan
                        ? `<button type="button" class="btn btn-xs btn-info btn-riwayat" data-id="${idLaporan}" title="Riwayat"><i class="fas fa-history"></i></button>`
                        : `<span class="text-muted">-</span>`;

                    html += `<tr>`;
                    html += `<td class="ctr">${statusBadge}</td>`;
                    html += `<td class="num">${jiwa}</td>`;
                    html += `<td class="num">${kk}</td>`;
                    html += `<td class="ctr">${aksi}</td>`;
                    html += '</tr>';
                });

                html += '</tbody></table></div>';
                $('#modalDesaContent').html(html);
            } else {
                $('#modalDesaContent').html('<p class="text-danger">Gagal memuat data.</p>');
            }
        }).fail(function () {
            $('#modalDesaContent').html('<p class="text-danger">Gagal memuat data.</p>');
        });
    });
});
</script>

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
