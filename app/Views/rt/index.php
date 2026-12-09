<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<?php
    $totRt    = count($rt);
    $dusunCnt = count(array_unique(array_map(fn($r) => $r['id_dusun'] ?? '', $rt)));
?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#7c3aed;"><i class="fas fa-map-marked-alt"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub">
                        <span class="chip"><i class="fas fa-list-ol"></i> <?= number_format($totRt) ?> RT</span>
                        <span class="chip"><i class="fas fa-map-marker-alt"></i> <?= $dusunCnt ?> dusun</span>
                    </div>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item">Master Wilayah</li>
                    <li class="breadcrumb-item active">Data RT</li>
                </ol>
            </div>

            <div class="crud-panel">
                <div class="crud-panel-head">
                    <span class="ico" style="background:#7c3aed;"><i class="fas fa-list"></i></span>Daftar RT
                    <span class="crud-pill mute" style="margin-left:.5rem;"><i class="fas fa-list-ol"></i> <?= number_format($totRt) ?> RT</span>
                    <div class="head-tools">
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahRT">
                            <i class="fas fa-plus-circle mr-1"></i> Tambah RT
                        </button>
                    </div>
                </div>
                <div class="crud-panel-body p-0">
                    <div class="table-responsive">
                        <table id="example2" class="table table-hover table-striped m-0">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center" style="width: 50px">No</th>
                                    <th>Nama Dusun</th>
                                    <th>No RT</th>
                                    <th class="text-center" style="width: 150px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rt as $index => $d): ?>
                                    <tr>
                                        <td class="text-center align-middle"><?= $index + 1 ?></td>
                                        <td class="align-middle font-weight-bold text-dark"><?= esc($d['nama_dusun']) ?></td>
                                        <td class="align-middle"><span class="badge badge-light border px-2 py-1 text-monospace"><?= esc($d['no_rt']) ?></span></td>
                                        <td class="text-center align-middle">
                                            <div class="btn-group">
                                                <button class="btn btn-warning btn-sm btn-flat" data-toggle="modal" data-target="#editDusunModal<?= (int) $d['id_rt'] ?>" title="Edit Data"><i class="fas fa-edit"></i></button>
                                                <form action="/rt/delete/<?= (int) $d['id_rt'] ?>" method="post" style="display:inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-danger btn-sm btn-flat"
                                                        data-confirm="Hapus RT <?= esc($d['no_rt'], 'attr') ?> (Dusun <?= esc($d['nama_dusun'], 'attr') ?>)? Tindakan ini tidak dapat dibatalkan."
                                                        data-title="Hapus RT" title="Hapus Data"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editDusunModal<?= (int) $d['id_rt'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <form action="/rt/update/<?= (int) $d['id_rt'] ?>" method="post">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-header bg-warning">
                                                        <h5 class="modal-title font-weight-bold">Update Data RT</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Nama Dusun</label>
                                                            <select name="id_dusun" class="form-control" required>
                                                                <option value="" disabled>Pilih Dusun</option>
                                                                <?php foreach ($dusun as $dusunOption): ?>
                                                                    <option value="<?= (int) $dusunOption['id_dusun'] ?>" <?= $dusunOption['id_dusun'] == $d['id_dusun'] ? 'selected' : '' ?>><?= esc($dusunOption['nama_dusun']) ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">No RT</label>
                                                            <input type="number" name="no_rt" class="form-control" value="<?= esc($d['no_rt'], 'attr') ?>" required>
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

            <div class="modal fade" id="modalTambahRT" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form action="/rt/store" method="post">
                            <?= csrf_field() ?>
                            <div class="modal-header bg-primary">
                                <h5 class="modal-title font-weight-bold text-white">Tambah Data RT Baru</h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="font-weight-bold">Nama Dusun</label>
                                    <select name="id_dusun" class="form-control" required>
                                        <option value="">Pilih Dusun</option>
                                        <?php foreach ($dusun as $d): ?>
                                            <option value="<?= (int) $d['id_dusun'] ?>"><?= esc($d['nama_dusun']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">No RT</label>
                                    <input type="number" name="no_rt" class="form-control" placeholder="Masukkan No RT" required>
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
