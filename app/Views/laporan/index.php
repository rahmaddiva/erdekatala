<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('laporan/_style') ?>

<div class="content-wrapper lap-page">
    <section class="content">
        <div class="container-fluid">

            <!-- Head -->
            <div class="lap-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico"><i class="fas fa-file-alt"></i></span>Data Laporan Agregat</h1>
                    <div class="lap-sub">
                        <span class="chip"><i class="fas fa-database"></i> Semua kecamatan &amp; desa</span>
                        <span class="chip"><i class="fas fa-table"></i> Tabel server-side</span>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-end" style="gap:.5rem;">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Data Laporan</li>
                    </ol>
                    <div class="d-flex" style="gap:.4rem;flex-wrap:wrap;justify-content:flex-end;">
                        <a href="/laporan/export-options" class="btn btn-sm btn-info"><i class="fas fa-sliders-h"></i> Cetak Kustom</a>
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-success dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-file-export"></i> Export Semua
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <button class="dropdown-item" type="button" onclick="doExport('excel')"><i class="fas fa-file-excel text-success mr-2"></i> File Excel (.xlsx)</button>
                                <button class="dropdown-item" type="button" onclick="doExport('pdf')"><i class="fas fa-file-pdf text-danger mr-2"></i> File PDF (.pdf)</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toolbar: filter -->
            <?php if (role_scope() !== 'desa'): ?>
            <div class="lap-toolbar">
                <?php if (role_scope() === 'dinas'): ?>
                    <div class="tb-field grow">
                        <label><i class="fas fa-building"></i> Kecamatan</label>
                        <select id="filter_kecamatan" class="form-control select2bs4">
                            <option value="">-- Semua Kecamatan --</option>
                            <?php foreach ($list_kecamatan as $k): ?>
                                <option value="<?= $k['id_kecamatan'] ?>"><?= strtoupper($k['nama_kecamatan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="tb-field grow">
                    <label><i class="fas fa-map-marker-alt"></i> Desa</label>
                    <select id="filter_desa" class="form-control select2bs4" <?= (role_scope() === 'dinas') ? 'disabled' : '' ?>>
                        <option value="">-- Semua Desa --</option>
                        <?php if (role_scope() === 'kecamatan'): ?>
                            <?php foreach ($list_desa as $d): ?>
                                <option value="<?= $d['id_desa'] ?>"><?= strtoupper($d['nama_desa']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="tb-field grow">
                    <label><i class="fas fa-calendar-alt"></i> Bulan</label>
                    <select id="filter_bulan" class="form-control">
                        <option value="">-- Semua --</option>
                        <?php foreach ($bulanList as $num => $nama): ?>
                            <option value="<?= $num ?>"><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="tb-field grow">
                    <label><i class="fas fa-calendar"></i> Tahun</label>
                    <select id="filter_tahun" class="form-control">
                        <option value="">-- Semua --</option>
                        <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                            <option value="<?= $y ?>"><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <?php endif; ?>

            <!-- Table panel -->
            <div class="lap-panel">
                <div class="lap-panel-head">
                    <span class="ico" style="background:#2563eb;"><i class="fas fa-table"></i></span>
                    Daftar Laporan
                    <span class="lap-pill info" id="lapCount" style="margin-left:auto;"><i class="fas fa-list"></i> <span>0</span> data</span>
                </div>
                <div class="lap-panel-body">
                    <div class="table-responsive">
                    <table id="tableLaporanServerSide" class="table table-hover w-100">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Periode</th>
                                <?php if (role_scope() !== 'desa'): ?>
                                    <th>Desa</th>
                                <?php endif; ?>
                                <th>Total Jiwa</th>
                                <th>Total KK</th>
                                <th width="10%">Aksi</th>
                            </tr>
                            <!-- Search Row -->
                            <tr>
                                <th class="search-th"></th>
                                <th class="search-th">
                                    <input type="text" class="form-control form-control-sm search-input"
                                        placeholder="Cari periode..." data-column="1">
                                </th>
                                <?php if (role_scope() !== 'desa'): ?>
                                    <th class="search-th">
                                        <input type="text" class="form-control form-control-sm search-input"
                                            placeholder="Cari desa..." data-column="2">
                                    </th>
                                <?php endif; ?>
                                <th class="search-th"></th>
                                <th class="search-th"></th>
                                <th class="search-th"></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    </div>
                </div>
            </div>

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
// --- Export (dipanggil dari tombol di konten) ---
function doExport(format) {
    const idKec = $('#filter_kecamatan').val() || '';
    const idDesa = $('#filter_desa').val() || $('select[name="id_desa"]').val() || '';
    const url = `<?= base_url('laporan/export') ?>/${format}?id_kecamatan=${idKec}&id_desa=${idDesa}`;
    window.location.href = url;
}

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

// --- DataTable server-side (jQuery & DataTables sudah dimuat di main.php sebelum section ini) ---
$(document).ready(function () {
    let searchValues = {};

    const table = $('#tableLaporanServerSide').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?= base_url('laporan') ?>",
            "type": "POST",
            "data": function (d) {
                d.id_kecamatan = $('#filter_kecamatan').val();
                d.id_desa = $('#filter_desa').val() || $('select[name="id_desa"]').val();
                d.bulan = $('#filter_bulan').val();
                d.tahun = $('#filter_tahun').val();
                d.search_periode = searchValues['periode'] || '';
                d.search_desa = searchValues['desa'] || '';
                d.<?= csrf_token() ?> = "<?= csrf_hash() ?>";
            }
        },
        "columnDefs": [
            { "targets": [0, -1], "orderable": false, "className": "text-center" },
        ],
        "language": {
            "processing": '<i class="fas fa-spinner fa-spin"></i> <span class="sr-only">Loading...</span>',
            "zeroRecords": 'Tidak ada data laporan yang cocok dengan filter.',
            "emptyTable": 'Belum ada data laporan.',
            "infoEmpty": 'Tidak ada data',
            "search": 'Cari:',
            "lengthMenu": 'Tampilkan _MENU_ data'
        },
        "drawCallback": function () {
            try {
                var info = this.api().page.info();
                $('#lapCount span').text(info.recordsDisplay);
            } catch (e) { /* noop */ }
        }
    });

    // Multi-column search handler
    $(document).on('keyup change', '.search-input', function () {
        const column = $(this).data('column');
        const value = $(this).val();
        const columnMap = { '1': 'periode', '2': 'desa' };
        if (columnMap[column]) {
            searchValues[columnMap[column]] = value;
        }
        table.draw();
    });

    // Chained dropdown (Kecamatan -> Desa)
    $('#filter_kecamatan').on('change', function () {
        const idKec = $(this).val();
        const $desaSelect = $('#filter_desa');

        if (idKec) {
            $desaSelect.prop('disabled', false).html('<option value="">Memuat...</option>');
            $.get('<?= base_url('dashboard/getDesaByKecamatan') ?>/' + idKec, function (res) {
                let html = '<option value="">-- Semua Desa --</option>';
                res.forEach(d => {
                    html += `<option value="${d.id_desa}">${d.nama_desa.toUpperCase()}</option>`;
                });
                $desaSelect.html(html);
                table.draw();
            });
        } else {
            $desaSelect.prop('disabled', true).html('<option value="">-- Semua Desa --</option>');
            table.draw();
        }
    });

    // Trigger refresh saat filter berubah
    $('#filter_kecamatan').on('change', function () { table.draw(); });
    $('#filter_desa, select[name="id_desa"]').on('change', function () { table.draw(); });
    $('#filter_bulan, #filter_tahun').on('change', function () { table.draw(); });
});

// --- Riwayat modal ---
function formatWaktu(dt) {
    if (!dt) return '-';
    var d = new Date(dt.replace(' ', 'T'));
    if (isNaN(d)) return dt;
    var pad = function (n) { return n < 10 ? '0' + n : n; };
    return pad(d.getDate()) + '-' + pad(d.getMonth() + 1) + '-' + d.getFullYear() + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes());
}
function renderRiwayat(res) {
    if (!res.data.length) {
        return '<p class="text-muted text-center">Belum ada riwayat.</p>';
    }
    const label = {create: 'Dibuat', update: 'Diperbarui', delete: 'Dihapus'};
    const color = {create: 'success', update: 'warning', delete: 'danger'};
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
