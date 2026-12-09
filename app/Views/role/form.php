<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<?php $isEdit = $role !== null;
$errors = session('errors') ?? []; ?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#7c3aed;"><i class="fas fa-user-shield"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub"><span class="chip"><i class="fas fa-user-shield"></i> <?= $isEdit ? 'Ubah role & permission' : 'Buat role baru' ?></span></div>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('roles') ?>">Role</a></li>
                    <li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Tambah' ?></li>
                </ol>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    <?php foreach ($errors as $err): ?>
                        <div><?= esc($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post"
                action="<?= $isEdit ? base_url('roles/update/' . rawurlencode($role['nama_role'])) : base_url('roles/store') ?>">
                <?= csrf_field() ?>

                <div class="crud-panel">
                    <div class="crud-panel-head"><span class="ico" style="background:#7c3aed;"><i class="fas fa-tags"></i></span>Data Role</div>
                    <div class="crud-panel-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nama Role</label>
                                    <input type="text" name="nama_role" class="form-control"
                                        value="<?= esc(old('nama_role', $role['nama_role'] ?? '')) ?>"
                                        <?= $isEdit ? 'disabled' : 'required' ?>>
                                    <?php if ($isEdit): ?>
                                        <small class="text-muted">Nama role tidak bisa diubah.</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Label</label>
                                    <input type="text" name="label" class="form-control"
                                        value="<?= esc(old('label', $role['label'] ?? '')) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Scope Data</label>
                                    <select name="scope" class="form-control" <?= $isEdit && (bool) $role['is_system'] ? 'disabled' : '' ?>>
                                        <?php $scopeVal = old('scope', $role['scope'] ?? 'desa'); ?>
                                        <option value="dinas" <?= $scopeVal === 'dinas' ? 'selected' : '' ?>>Dinas — semua wilayah</option>
                                        <option value="kecamatan" <?= $scopeVal === 'kecamatan' ? 'selected' : '' ?>>Kecamatan — wilayah sendiri</option>
                                        <option value="desa" <?= $scopeVal === 'desa' ? 'selected' : '' ?>>Desa — desa sendiri</option>
                                    </select>
                                    <?php if ($isEdit && (bool) $role['is_system']): ?>
                                        <small class="text-muted">Scope role sistem terkunci.</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="crud-panel">
                    <div class="crud-panel-head"><span class="ico" style="background:#16a34a;"><i class="fas fa-check-square"></i></span>Permission per Fitur</div>
                    <div class="crud-panel-body">
                        <?php foreach ($groups as $group => $items): ?>
                            <div class="crud-perm-group">
                                <h6><?= esc($group) ?></h6>
                                <div class="crud-perm">
                                    <?php foreach ($items as $key => $label): ?>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="perm_<?= esc($key) ?>" name="permissions[]"
                                                value="<?= esc($key) ?>"
                                                <?= in_array($key, $checked, true) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="perm_<?= esc($key) ?>">
                                                <?= esc($label) ?>
                                                <small class="text-muted d-block"><code><?= esc($key) ?></code></small>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="crud-formfoot">
                    <span class="hint"><i class="fas fa-info-circle mr-1"></i>Centang permission yang diizinkan untuk role ini.</span>
                    <a href="<?= base_url('roles') ?>" class="btn btn-secondary"><i class="fas fa-times mr-1"></i> Batal</a>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan</button>
                </div>
            </form>

        </div>
    </section>
</div>

<?= $this->endSection() ?>
