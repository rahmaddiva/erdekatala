<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<?php
    $totalUser = count($users);
    $roleSet = [];
    foreach ($users as $u) { $roleSet[$u['role']] = 1; }
    $roleUnik = count($roleSet);
    $akunDesa = count(array_filter($users, fn($u) => !empty($u['id_desa'])));
    $akunPusat = $totalUser - $akunDesa;
?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#2563eb;"><i class="fas fa-users-cog"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub">
                        <span class="chip"><i class="fas fa-users"></i> <?= number_format($totalUser) ?> pengguna</span>
                        <span class="chip"><i class="fas fa-user-tag"></i> <?= $roleUnik ?> role</span>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-end" style="gap:.5rem;">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Manajemen User</li>
                    </ol>
                    <?php if (can('users.manage')): ?>
                        <a href="/users/create" class="btn btn-sm btn-primary"><i class="fas fa-plus-circle mr-1"></i> Tambah Pengguna</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="crud-kpis">
                <div class="crud-kpi" style="--kpi-accent:#2563eb;"><span class="k-ico"><i class="fas fa-users"></i></span><div class="k-body"><div class="k-label">Total Pengguna</div><div class="k-value"><?= number_format($totalUser) ?></div><div class="k-sub">akun terdaftar</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#7c3aed;"><span class="k-ico"><i class="fas fa-user-tag"></i></span><div class="k-body"><div class="k-label">Role Terpakai</div><div class="k-value"><?= $roleUnik ?></div><div class="k-sub">jenis role aktif</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#16a34a;"><span class="k-ico"><i class="fas fa-home"></i></span><div class="k-body"><div class="k-label">Akun Desa</div><div class="k-value"><?= number_format($akunDesa) ?></div><div class="k-sub">terikat desa</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#0d9488;"><span class="k-ico"><i class="fas fa-building"></i></span><div class="k-body"><div class="k-label">Akun Pusat</div><div class="k-value"><?= number_format($akunPusat) ?></div><div class="k-sub">dinas / kecamatan</div></div></div>
            </div>

            <div class="crud-panel">
                <div class="crud-panel-head">
                    <span class="ico" style="background:#2563eb;"><i class="fas fa-list"></i></span>Daftar Pengguna
                    <span class="crud-pill info" style="margin-left:.5rem;"><i class="fas fa-users"></i> <?= number_format($totalUser) ?> akun</span>
                </div>
                <div class="crud-panel-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0" id="example2">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Nama Lengkap</th>
                                    <th>Role</th>
                                    <?php if (isset($is_kecamatan) && $is_kecamatan): ?>
                                        <th>Desa</th>
                                    <?php endif; ?>
                                    <th>Dibuat</th>
                                    <th class="text-center" style="width:130px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $i => $u): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><code><?= esc($u['username']) ?></code></td>
                                        <td class="font-weight-bold text-dark"><?= esc($u['nama_lengkap']) ?></td>
                                        <td><span class="crud-pill info"><?= esc($role_labels[$u['role']] ?? $u['role']) ?></span></td>
                                        <?php if (isset($is_kecamatan) && $is_kecamatan): ?>
                                            <td><?= esc($u['nama_desa']) ?></td>
                                        <?php endif; ?>
                                        <td><small class="text-muted"><?= esc($u['created_at']) ?></small></td>
                                        <td class="text-center" style="white-space:nowrap;">
                                            <?php if (!empty($can_manage)): ?>
                                                <a href="/users/edit/<?= $u['id_user'] ?>" class="btn btn-sm btn-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                                <form action="/users/delete/<?= $u['id_user'] ?>" method="post" style="display:inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-danger btn-delete-user"
                                                        data-url="/users/delete/<?= $u['id_user'] ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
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

<?= $this->section('scripts') ?>
<script>
    $(function () {
        $('.btn-delete-user').on('click', function (e) {
            e.preventDefault();
            var form = $(this).closest('form');
            Swal.fire({
                title: 'Hapus Pengguna?',
                text: 'Data pengguna akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>
