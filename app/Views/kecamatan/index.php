<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<?php
    $tot   = count($kecamatan);
    $publik = count(array_filter($kecamatan, fn($k) => !empty($k['is_public'])));
    $sembunyi = $tot - $publik;
    $camat = count(array_filter($kecamatan, fn($k) => !empty($k['nama_camat'])));
?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#2563eb;"><i class="fas fa-building"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub">
                        <span class="chip"><i class="fas fa-building"></i> <?= number_format($tot) ?> kecamatan</span>
                        <span class="chip"><i class="fas fa-eye"></i> <?= $publik ?> publik</span>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-end" style="gap:.5rem;">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item">Master Wilayah</li>
                        <li class="breadcrumb-item active">Data Kecamatan</li>
                    </ol>
                    <a href="<?= base_url('kecamatan/create') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus-circle mr-1"></i> Tambah Kecamatan</a>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="fas fa-check-circle mr-1"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="fas fa-exclamation-circle mr-1"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <div class="crud-kpis">
                <div class="crud-kpi" style="--kpi-accent:#2563eb;"><span class="k-ico"><i class="fas fa-building"></i></span><div class="k-body"><div class="k-label">Total Kecamatan</div><div class="k-value"><?= number_format($tot) ?></div><div class="k-sub">wilayah</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#16a34a;"><span class="k-ico"><i class="fas fa-eye"></i></span><div class="k-body"><div class="k-label">Publik</div><div class="k-value"><?= $publik ?></div><div class="k-sub">tampil di web</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#64748b;"><span class="k-ico"><i class="fas fa-eye-slash"></i></span><div class="k-body"><div class="k-label">Disembunyikan</div><div class="k-value"><?= $sembunyi ?></div><div class="k-sub">tidak publik</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#f59e0b;"><span class="k-ico"><i class="fas fa-user-tie"></i></span><div class="k-body"><div class="k-label">Data Camat</div><div class="k-value"><?= $camat ?></div><div class="k-sub">terisi</div></div></div>
            </div>

            <div class="crud-panel">
                <div class="crud-panel-head">
                    <span class="ico" style="background:#2563eb;"><i class="fas fa-list"></i></span>Daftar Kecamatan
                    <span class="crud-pill info" style="margin-left:.5rem;"><i class="fas fa-building"></i> <?= number_format($tot) ?> kecamatan</span>
                </div>
                <div class="crud-panel-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped m-0">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center" style="width: 50px">No</th>
                                    <th>Nama Kecamatan</th>
                                    <th>Kode</th>
                                    <th>Slug URL</th>
                                    <th class="text-center">Halaman Publik</th>
                                    <th class="text-center" style="width: 180px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kecamatan as $index => $k):
                                    $slug = $k['slug'] ?: strtolower(str_replace(' ', '-', $k['nama_kecamatan']));
                                ?>
                                    <tr>
                                        <td class="text-center align-middle"><?= $index + 1 ?></td>
                                        <td class="align-middle font-weight-bold text-dark">
                                            <?= esc($k['nama_kecamatan']) ?>
                                            <?php if (!empty($k['nama_camat'])): ?>
                                                <br><small class="text-muted"><i class="fas fa-user-tie mr-1"></i><?= esc($k['nama_camat']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="align-middle"><?= esc($k['kode_kecamatan'] ?: '-') ?></td>
                                        <td class="align-middle"><code><?= esc($slug) ?></code></td>
                                        <td class="text-center align-middle">
                                            <?php if ($k['is_public']): ?>
                                                <span class="crud-pill ok"><i class="fas fa-eye"></i> Publik</span>
                                            <?php else: ?>
                                                <span class="crud-pill mute"><i class="fas fa-eye-slash"></i> Sembunyi</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center align-middle" style="white-space:nowrap;">
                                            <a href="<?= base_url('kecamatan/edit/' . $k['id_kecamatan']) ?>" class="btn btn-warning btn-sm btn-flat" title="Edit"><i class="fas fa-edit"></i></a>
                                            <a href="<?= base_url($slug) ?>" target="_blank" class="btn btn-info btn-sm btn-flat" title="Lihat Halaman Publik"><i class="fas fa-external-link-alt"></i></a>
                                            <form action="<?= base_url('kecamatan/delete/' . $k['id_kecamatan']) ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger btn-sm btn-flat"
                                                    data-confirm="Hapus kecamatan <?= esc($k['nama_kecamatan'], 'attr') ?>? Semua data terkait (desa, laporan) juga akan terhapus."
                                                    data-title="Hapus Kecamatan" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<?= $this->endSection() ?>
