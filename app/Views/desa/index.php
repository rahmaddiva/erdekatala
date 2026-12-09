<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<?php
    $tot   = count($desa);
    $kec   = count(array_unique(array_map(fn($r) => $r['id_kecamatan'] ?? '', $desa)));
    $koord = count(array_filter($desa, fn($r) => !empty($r['latitude']) && !empty($r['longitude'])));
    $tanpa = $tot - $koord;
?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#2563eb;"><i class="fas fa-map-marker-alt"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub">
                        <span class="chip"><i class="fas fa-home"></i> <?= number_format($tot) ?> desa</span>
                        <span class="chip"><i class="fas fa-building"></i> <?= $kec ?> kecamatan</span>
                    </div>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item">Master Wilayah</li>
                    <li class="breadcrumb-item active">Data Desa</li>
                </ol>
            </div>

            <div class="crud-kpis">
                <div class="crud-kpi" style="--kpi-accent:#2563eb;"><span class="k-ico"><i class="fas fa-home"></i></span><div class="k-body"><div class="k-label">Total Desa</div><div class="k-value"><?= number_format($tot) ?></div><div class="k-sub">wilayah desa</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#7c3aed;"><span class="k-ico"><i class="fas fa-building"></i></span><div class="k-body"><div class="k-label">Kecamatan</div><div class="k-value"><?= $kec ?></div><div class="k-sub">wilayah induk</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#16a34a;"><span class="k-ico"><i class="fas fa-map-pin"></i></span><div class="k-body"><div class="k-label">Berkoordinat</div><div class="k-value"><?= number_format($koord) ?></div><div class="k-sub">punya lat/lon</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#f59e0b;"><span class="k-ico"><i class="fas fa-location-crosshairs"></i></span><div class="k-body"><div class="k-label">Tanpa Koordinat</div><div class="k-value"><?= number_format($tanpa) ?></div><div class="k-sub">perlu dilengkapi</div></div></div>
            </div>

            <div class="crud-panel">
                <div class="crud-panel-head">
                    <span class="ico" style="background:#2563eb;"><i class="fas fa-list"></i></span>Daftar Wilayah Desa
                    <div class="head-tools">
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahDesa">
                            <i class="fas fa-plus-circle mr-1"></i> Tambah Desa
                        </button>
                    </div>
                </div>
                <div class="crud-panel-body p-0">
                    <div class="table-responsive">
                        <table id="example2" class="table table-hover table-striped m-0">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center" style="width: 50px">No</th>
                                    <th>Nama Desa</th>
                                    <th>Kode Desa</th>
                                    <th class="text-center" style="width: 150px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($desa as $index => $d): ?>
                                    <tr>
                                        <td class="text-center align-middle"><?= $index + 1 ?></td>
                                        <td class="align-middle font-weight-bold text-dark"><?= esc($d['nama_desa']) ?></td>
                                        <td class="align-middle"><span class="badge badge-light border px-2 py-1 text-monospace"><?= esc($d['kode_desa']) ?></span></td>
                                        <td class="text-center align-middle">
                                            <div class="btn-group">
                                                <button class="btn btn-warning btn-sm btn-flat" data-toggle="modal" data-target="#editDesaModal<?= (int) $d['id_desa'] ?>" title="Edit Data"><i class="fas fa-edit"></i></button>
                                                <form action="/desa/delete/<?= (int) $d['id_desa'] ?>" method="post" style="display:inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-danger btn-sm btn-flat"
                                                        data-confirm="Hapus desa &quot;<?= esc($d['nama_desa'], 'attr') ?>&quot;? Tindakan ini tidak dapat dibatalkan."
                                                        data-title="Hapus Desa" title="Hapus Data"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editDesaModal<?= (int) $d['id_desa'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <form action="/desa/update/<?= (int) $d['id_desa'] ?>" method="post">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-header bg-warning">
                                                        <h5 class="modal-title font-weight-bold">Update Data Desa</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Nama Desa</label>
                                                            <input type="text" name="nama_desa" class="form-control" value="<?= esc($d['nama_desa'], 'attr') ?>" required>
                                                        </div>
                                                        <div class="form-group mb-0">
                                                            <label class="font-weight-bold">Kode Desa</label>
                                                            <input type="text" name="kode_desa" class="form-control" value="<?= esc($d['kode_desa'], 'attr') ?>" required>
                                                        </div>
                                                        <div class="form-group mb-0 mt-3">
                                                            <label class="font-weight-bold">Latitude</label>
                                                            <input type="text" name="latitude" class="form-control" value="<?= esc($d['latitude'] ?? '', 'attr') ?>" placeholder="Contoh: -3.8616000">
                                                        </div>
                                                        <div class="form-group mb-0 mt-3">
                                                            <label class="font-weight-bold">Longitude</label>
                                                            <input type="text" name="longitude" class="form-control" value="<?= esc($d['longitude'] ?? '', 'attr') ?>" placeholder="Contoh: 114.6266000">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer justify-content-between border-0">
                                                        <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary btn-flat">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalTambahDesa" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form action="/desa/store" method="post">
                            <?= csrf_field() ?>
                            <div class="modal-header bg-primary">
                                <h5 class="modal-title font-weight-bold text-white">Tambah Data Desa Baru</h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="font-weight-bold">Nama Desa</label>
                                    <input type="text" name="nama_desa" class="form-control" placeholder="Masukkan Nama Desa" required>
                                </div>
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Kode Desa</label>
                                    <input type="text" name="kode_desa" class="form-control" placeholder="Masukkan Kode Desa" required>
                                </div>
                                <div class="form-group mb-0 mt-3">
                                    <label class="font-weight-bold">Latitude</label>
                                    <input type="text" name="latitude" class="form-control" placeholder="Contoh: -3.8616000">
                                </div>
                                <div class="form-group mb-0 mt-3">
                                    <label class="font-weight-bold">Longitude</label>
                                    <input type="text" name="longitude" class="form-control" placeholder="Contoh: 114.6266000">
                                </div>
                            </div>
                            <div class="modal-footer justify-content-between border-0">
                                <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary btn-flat">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<?= $this->endSection() ?>
