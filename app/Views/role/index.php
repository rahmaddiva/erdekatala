<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<?php
    $totalRole = count($roles);
    $sistem = count(array_filter($roles, fn($r) => !empty($r['is_system'])));
    $kustom = $totalRole - $sistem;
    $totalUser = array_sum(array_map(fn($n) => (int) $n, array_values($userCounts)));
?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#7c3aed;"><i class="fas fa-user-shield"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub">
                        <span class="chip"><i class="fas fa-user-tag"></i> <?= $totalRole ?> role</span>
                        <span class="chip"><i class="fas fa-users"></i> <?= number_format($totalUser) ?> pengguna</span>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-end" style="gap:.5rem;">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Manajemen Role</li>
                    </ol>
                    <a href="<?= base_url('roles/create') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus-circle mr-1"></i> Tambah Role</a>
                </div>
            </div>

            <div class="crud-kpis">
                <div class="crud-kpi" style="--kpi-accent:#7c3aed;"><span class="k-ico"><i class="fas fa-user-tag"></i></span><div class="k-body"><div class="k-label">Total Role</div><div class="k-value"><?= $totalRole ?></div><div class="k-sub">jenis role</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#2563eb;"><span class="k-ico"><i class="fas fa-lock"></i></span><div class="k-body"><div class="k-label">Role Sistem</div><div class="k-value"><?= $sistem ?></div><div class="k-sub">bawaan sistem</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#0d9488;"><span class="k-ico"><i class="fas fa-sliders-h"></i></span><div class="k-body"><div class="k-label">Role Kustom</div><div class="k-value"><?= $kustom ?></div><div class="k-sub">dibuat manual</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#16a34a;"><span class="k-ico"><i class="fas fa-users"></i></span><div class="k-body"><div class="k-label">Total Pengguna</div><div class="k-value"><?= number_format($totalUser) ?></div><div class="k-sub">memakai role</div></div></div>
            </div>

            <div class="crud-panel">
                <div class="crud-panel-head">
                    <span class="ico" style="background:#7c3aed;"><i class="fas fa-list"></i></span>Daftar Role
                    <span class="crud-pill info" style="margin-left:.5rem;"><i class="fas fa-user-tag"></i> <?= $totalRole ?> role</span>
                </div>
                <div class="crud-panel-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Role</th>
                                    <th>Label</th>
                                    <th>Scope Data</th>
                                    <th class="text-center">Pengguna</th>
                                    <th class="text-center">Permission</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($roles as $r): ?>
                                    <?php $perms = json_decode($r['permissions'] ?? '[]', true) ?: []; ?>
                                    <tr>
                                        <td>
                                            <code><?= esc($r['nama_role']) ?></code>
                                            <?php if ((bool) $r['is_system']): ?>
                                                <span class="crud-pill mute ml-1">sistem</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-weight-bold text-dark"><?= esc($r['label']) ?></td>
                                        <td><span class="crud-pill info"><?= esc($r['scope']) ?></span></td>
                                        <td class="text-center"><strong><?= (int) ($userCounts[$r['nama_role']] ?? 0) ?></strong></td>
                                        <td class="text-center"><?= count($perms) ?> / <?= count(\App\Libraries\Permissions::all()) ?></td>
                                        <td class="text-right" style="white-space:nowrap;">
                                            <a href="<?= base_url('roles/edit/' . rawurlencode($r['nama_role'])) ?>" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                            <?php if (!(bool) $r['is_system'] && $r['nama_role'] !== session()->get('role')): ?>
                                                <form action="<?= base_url('roles/delete/' . rawurlencode($r['nama_role'])) ?>" method="post" class="d-inline form-hapus-role">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                                </form>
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
        $('.form-hapus-role').on('submit', function (e) {
            e.preventDefault();
            var form = this;
            Swal.fire({
                title: 'Hapus Role?',
                text: 'Role akan dihapus permanen. Role yang masih dipakai tidak bisa dihapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>
