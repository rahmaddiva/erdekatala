<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#16a34a;"><i class="fas fa-user-plus"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub"><span class="chip"><i class="fas fa-user-plus"></i> Tambah pengguna baru</span></div>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/users">Pengguna</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </div>

            <form method="post" action="/users/store">
                <?= csrf_field() ?>
                <div class="crud-panel">
                    <div class="crud-panel-head"><span class="ico" style="background:#16a34a;"><i class="fas fa-id-card"></i></span>Form Tambah Pengguna</div>
                    <div class="crud-panel-body">
                        <div class="crud-grid2">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?= esc(old('nama_lengkap'), 'attr') ?>" placeholder="Nama lengkap pengguna">
                            </div>
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" value="<?= esc(old('username'), 'attr') ?>" placeholder="Username untuk login">
                            </div>
                        </div>
                        <div class="crud-grid2">
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                            </div>
                            <div class="form-group">
                                <label>Konfirmasi Password</label>
                                <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi password">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" id="sel_role" class="form-control">
                                <?php foreach ($roles as $r): ?>
                                <option value="<?= esc($r['nama_role']) ?>" data-scope="<?= esc($r['scope']) ?>"
                                    <?= old('role', 'admin_desa') === $r['nama_role'] ? 'selected' : '' ?>>
                                    <?= esc($r['label']) ?> — <?= esc($r['scope']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group scope-kecamatan">
                            <label>Kecamatan</label>
                            <select name="id_kecamatan" class="form-control">
                                <option value="">-- Pilih Kecamatan --</option>
                                <?php foreach ($kecamatan_list as $k): ?>
                                <option value="<?= $k['id_kecamatan'] ?>" <?= old('id_kecamatan') == $k['id_kecamatan'] ? 'selected' : '' ?>>
                                    <?= esc($k['nama_kecamatan']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group scope-desa">
                            <label>Desa</label>
                            <select name="id_desa" class="form-control">
                                <option value="">-- Pilih Desa --</option>
                                <?php foreach ($desa_list as $d): ?>
                                <option value="<?= $d['id_desa'] ?>" <?= old('id_desa') == $d['id_desa'] ? 'selected' : '' ?>>
                                    <?= esc($d['nama_desa']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="crud-formfoot">
                    <span class="hint"><i class="fas fa-info-circle mr-1"></i>Field bertanda wajib harus diisi sebelum menyimpan.</span>
                    <a href="/users" class="btn btn-secondary"><i class="fas fa-times mr-1"></i> Batal</a>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan</button>
                </div>
            </form>

        </div>
    </section>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(function () {
        function syncScope() {
            var scope = $('#sel_role option:selected').data('scope');
            $('.scope-kecamatan').toggle(scope === 'kecamatan');
            $('.scope-desa').toggle(scope === 'desa');
        }
        $('#sel_role').on('change', syncScope);
        syncScope();
    });
</script>
<?= $this->endSection() ?>
