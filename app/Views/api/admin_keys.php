<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<?php
    $total   = count($apikeys);
    $active  = count(array_filter($apikeys, fn($k) => $k['is_active'] == 1));
    $revoked = $total - $active;
    $publik  = $publikCount ?? 0;
?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#0891b2;"><i class="fas fa-key"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub">
                        <span class="chip"><i class="fas fa-key"></i> <?= $total ?> key</span>
                        <span class="chip"><i class="fas fa-check-circle"></i> <?= $active ?> aktif</span>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-end" style="gap:.5rem;">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">API Key</li>
                    </ol>
                    <div class="d-flex" style="gap:.4rem;flex-wrap:wrap;justify-content:flex-end;">
                        <a href="<?= base_url('apikeys/create') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i> Buat API Key Baru</a>
                        <a href="<?= base_url('api/docs') ?>" target="_blank" class="btn btn-sm btn-info"><i class="fas fa-book mr-1"></i> Dokumentasi API</a>
                    </div>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <i class="fas fa-check-circle mr-1"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php endif; ?>

            <div class="crud-kpis">
                <div class="crud-kpi" style="--kpi-accent:#0891b2;"><span class="k-ico"><i class="fas fa-key"></i></span><div class="k-body"><div class="k-label">Total Key</div><div class="k-value"><?= $total ?></div><div class="k-sub">terdaftar</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#16a34a;"><span class="k-ico"><i class="fas fa-check-circle"></i></span><div class="k-body"><div class="k-label">Aktif</div><div class="k-value"><?= $active ?></div><div class="k-sub">bisa dipakai</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#64748b;"><span class="k-ico"><i class="fas fa-ban"></i></span><div class="k-body"><div class="k-label">Nonaktif</div><div class="k-value"><?= $revoked ?></div><div class="k-sub">dicabut</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#2563eb;"><span class="k-ico"><i class="fas fa-user-plus"></i></span><div class="k-body"><div class="k-label">Registrasi Publik</div><div class="k-value"><?= $publik ?></div><div class="k-sub">via form publik</div></div></div>
            </div>

            <div class="crud-panel">
                <div class="crud-panel-head">
                    <span class="ico" style="background:#0891b2;"><i class="fas fa-list"></i></span>Daftar API Key Terdaftar
                    <span class="crud-pill info" style="margin-left:.5rem;"><i class="fas fa-key"></i> <?= $total ?> key</span>
                </div>
                <div class="crud-panel-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th width="40">No</th>
                                    <th>Nama Pemilik</th>
                                    <th>Instansi</th>
                                    <th>Email</th>
                                    <th>Label Key</th>
                                    <th class="text-center">Sumber</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Dibuat</th>
                                    <th class="text-center" width="130">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($apikeys)): ?>
                                    <tr>
                                        <td colspan="9">
                                            <div class="crud-empty">
                                                <div class="e-ico"><i class="fas fa-inbox"></i></div>
                                                <h5>Belum ada API key</h5>
                                                <p>Belum ada API key terdaftar.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($apikeys as $k): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td>
                                            <?php if (!empty($k['owner_name'])): ?>
                                                <strong><?= esc($k['owner_name']) ?></strong>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($k['owner_org'])): ?>
                                                <small><?= esc($k['owner_org']) ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><small><?= esc($k['email']) ?></small></td>
                                        <td><small class="text-muted"><?= esc($k['name']) ?></small></td>
                                        <td class="text-center">
                                            <?php if ($k['created_by'] === null): ?>
                                                <span class="crud-pill info"><i class="fas fa-globe mr-1"></i>Publik</span>
                                            <?php else: ?>
                                                <span class="crud-pill mute"><i class="fas fa-user-shield mr-1"></i>Admin</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($k['is_active'] == 1): ?>
                                                <span class="crud-pill ok"><i class="fas fa-check mr-1"></i>Aktif</span>
                                            <?php else: ?>
                                                <span class="crud-pill mute"><i class="fas fa-ban mr-1"></i>Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center"><small><?= $k['created_at'] ? date('d M Y', strtotime($k['created_at'])) : '-' ?></small></td>
                                        <td class="text-center" style="white-space:nowrap;">
                                            <?php if ($k['is_active'] == 1): ?>
                                                <form action="<?= base_url('apikeys/revoke/' . $k['id']) ?>" method="post" style="display:inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-warning btn-xs"
                                                        data-confirm="Nonaktifkan API key &quot;<?= esc($k['name'], 'attr') ?>&quot;? Client tidak akan bisa memakainya lagi."
                                                        data-title="Nonaktifkan API Key"
                                                        data-ok="Ya, nonaktifkan"
                                                        title="Nonaktifkan"><i class="fas fa-ban"></i></button>
                                                </form>
                                            <?php else: ?>
                                                <form action="<?= base_url('apikeys/activate/' . $k['id']) ?>" method="post" style="display:inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-success btn-xs" title="Aktifkan"><i class="fas fa-check"></i></button>
                                                </form>
                                            <?php endif; ?>
                                            <form action="<?= base_url('apikeys/delete/' . $k['id']) ?>" method="post" style="display:inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger btn-xs ml-1"
                                                    data-confirm="Hapus permanen API key &quot;<?= esc($k['name'], 'attr') ?>&quot;? Tindakan ini tidak dapat dibatalkan."
                                                    data-title="Hapus API Key"
                                                    title="Hapus"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<?= $this->endSection() ?>
