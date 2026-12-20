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
                        <div class="d-flex" style="gap:.5rem;">
                            <form action="/users/reset-passwords" method="post" class="m-0" id="formResetPw">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-warning" id="btnResetPw">
                                    <i class="fas fa-key mr-1"></i> Acak Semua Sandi
                                </button>
                            </form>
                            <a href="/users/create" class="btn btn-sm btn-primary"><i class="fas fa-plus-circle mr-1"></i> Tambah Pengguna</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="crud-kpis">
                <div class="crud-kpi" style="--kpi-accent:#2563eb;"><span class="k-ico"><i class="fas fa-users"></i></span><div class="k-body"><div class="k-label">Total Pengguna</div><div class="k-value"><?= number_format($totalUser) ?></div><div class="k-sub">akun terdaftar</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#7c3aed;"><span class="k-ico"><i class="fas fa-user-tag"></i></span><div class="k-body"><div class="k-label">Role Terpakai</div><div class="k-value"><?= $roleUnik ?></div><div class="k-sub">jenis role aktif</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#16a34a;"><span class="k-ico"><i class="fas fa-home"></i></span><div class="k-body"><div class="k-label">Akun Desa</div><div class="k-value"><?= number_format($akunDesa) ?></div><div class="k-sub">terikat desa</div></div></div>
                <div class="crud-kpi" style="--kpi-accent:#0d9488;"><span class="k-ico"><i class="fas fa-building"></i></span><div class="k-body"><div class="k-label">Akun Pusat</div><div class="k-value"><?= number_format($akunPusat) ?></div><div class="k-sub">dinas / kecamatan</div></div></div>
            </div>

            <?php if (can('users.manage')): ?>
            <div class="crud-panel">
                <div class="crud-panel-head">
                    <span class="ico" style="background:#d97706;"><i class="fas fa-lock"></i></span>Rotasi Sandi
                    <span class="crud-pill mute" style="margin-left:.5rem;">
                        <i class="fas fa-clock"></i>
                        <?= $pw_max_age > 0 ? 'setiap ' . esc($pw_opsi[$pw_max_age] ?? $pw_max_age . ' hari') : 'nonaktif' ?>
                    </span>
                    <?php if ($pw_expired > 0): ?>
                        <span class="crud-pill" style="margin-left:.35rem;background:rgba(220,38,38,.12);color:#dc2626;"><i class="fas fa-exclamation-triangle"></i> <?= $pw_expired ?> akun harus ganti</span>
                    <?php endif; ?>
                </div>
                <div class="crud-panel-body">
                    <form action="/users/password-policy" method="post" class="d-flex flex-wrap align-items-center" style="gap:.75rem;">
                        <?= csrf_field() ?>
                        <label for="maxAge" class="mb-0" style="font-size:.85rem;font-weight:600;">Akun wajib ganti sandi setiap</label>
                        <select name="max_age_days" id="maxAge" class="form-control form-control-sm" style="max-width:200px;">
                            <?php foreach ($pw_opsi as $hari => $label): ?>
                                <option value="<?= $hari ?>" <?= (int) $hari === (int) $pw_max_age ? 'selected' : '' ?>>
                                    <?= esc($label) ?><?= $hari ? " ({$hari} hari)" : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                        <small class="text-muted ml-auto">
                            <i class="fas fa-info-circle mr-1"></i>User yang sandinya kedaluwarsa mendapat modal peringatan untuk mengganti sandi.
                        </small>
                    </form>
                </div>
            </div>
            <?php endif; ?>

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
                                    <th>Status Sandi</th>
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
                                        <td>
                                            <?php $pws = $u['pw_status']; ?>
                                            <span class="badge badge-<?= esc($pws['cls']) ?>"><?= esc($pws['label']) ?></span>
                                        </td>
                                        <td class="text-center" style="white-space:nowrap;">
                                            <?php if (!empty($can_manage)): ?>
                                                <a href="/users/edit/<?= $u['id_user'] ?>" class="btn btn-sm btn-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                                <?php if ((int) $u['id_user'] !== (int) session('id_user')): ?>
                                                <form action="/users/reset-password/<?= $u['id_user'] ?>" method="post" style="display:inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-warning btn-reset-user"
                                                        data-name="<?= esc($u['nama_lengkap']) ?>" data-username="<?= esc($u['username']) ?>"
                                                        title="Reset sandi"><i class="fas fa-key"></i></button>
                                                </form>
                                                <?php endif; ?>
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

        // Reset sandi satu akun: konfirmasi dulu.
        $('.btn-reset-user').on('click', function (e) {
            e.preventDefault();
            var form = $(this).closest('form');
            var nama = $(this).data('nama'), uname = $(this).data('username');
            Swal.fire({
                title: 'Reset sandi akun ini?',
                html: 'Sandi <strong>' + $('<div>').text(uname).html() + '</strong> (' + $('<div>').text(nama).html() + ') diganti menjadi <code>DivG@nt3ng</code>.<br><br>User harus login ulang dengan sandi itu.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d97706',
                confirmButtonText: 'Ya, reset',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then(function (r) {
                if (r.isConfirmed) { form.submit(); }
            });
        });

        // Reset massal: konfirmasi dulu, karena semua user harus login ulang.
        $('#formResetPw').on('submit', function (e) {
            e.preventDefault();
            var form = this;
            Swal.fire({
                title: 'Reset semua sandi?',
                html: 'Sandi <strong>semua akun yang Anda kelola</strong> (kecuali akun Anda sendiri) diganti menjadi <code>DivG@nt3ng</code>.<br><br>Sesi Anda saat ini tetap aktif, tetapi login berikutnya memakai sandi baru. Setiap user sebaiknya segera mengganti sandinya di halaman Profil.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d97706',
                confirmButtonText: 'Ya, reset sekarang',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then(function (r) {
                if (r.isConfirmed) { form.submit(); }
            });
        });
    });
</script>
<?= $this->endSection() ?>
