<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('_crud') ?>

<div class="content-wrapper crud-page">
    <section class="content">
        <div class="container-fluid">

            <?php $isEdit = isset($kec); ?>

            <div class="crud-head d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h1><span class="h-ico" style="background:#2563eb;"><i class="fas fa-map-marked-alt"></i></span><?= esc($title) ?></h1>
                    <div class="crud-sub"><span class="chip"><i class="fas fa-map-marked-alt"></i> <?= $isEdit ? 'Ubah data kecamatan' : 'Tambah kecamatan baru' ?></span></div>
                </div>
                <div class="d-flex flex-column align-items-end" style="gap:.5rem;">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('kecamatan') ?>">Kecamatan</a></li>
                        <li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Tambah' ?></li>
                    </ol>
                </div>
            </div>

            <?php if (isset($errors) && !empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                            <li><?= esc($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= $isEdit ? base_url('kecamatan/update/' . $kec['id_kecamatan']) : base_url('kecamatan/store') ?>"
                method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row">
                    <!-- ===== DATA DASAR ===== -->
                    <div class="col-lg-6">
                        <div class="crud-panel">
                            <div class="crud-panel-head"><span class="ico" style="background:#2563eb;"><i class="fas fa-map-marked-alt"></i></span>Data Dasar</div>
                            <div class="crud-panel-body">
                                <div class="form-group">
                                    <label for="nama_kecamatan">Nama Kecamatan <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_kecamatan" id="nama_kecamatan" class="form-control" required
                                        value="<?= esc(old('nama_kecamatan', $isEdit ? $kec['nama_kecamatan'] : ''), 'attr') ?>"
                                        placeholder="Contoh: Takisung">
                                </div>
                                <div class="form-group mb-0">
                                    <label for="kode_kecamatan">Kode Kecamatan</label>
                                    <input type="text" name="kode_kecamatan" id="kode_kecamatan" class="form-control"
                                        value="<?= esc(old('kode_kecamatan', $isEdit ? $kec['kode_kecamatan'] : ''), 'attr') ?>"
                                        placeholder="Contoh: 6301">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== SEO & VISIBILITAS ===== -->
                    <div class="col-lg-6">
                        <div class="crud-panel">
                            <div class="crud-panel-head"><span class="ico" style="background:#0891b2;"><i class="fas fa-search"></i></span>SEO &amp; Visibilitas</div>
                            <div class="crud-panel-body">
                                <div class="form-group">
                                    <label for="slug">Slug URL</label>
                                    <input type="text" name="slug" id="slug" class="form-control"
                                        value="<?= esc(old('slug', $isEdit ? ($kec['slug'] ?? '') : ''), 'attr') ?>"
                                        placeholder="Otomatis dari nama jika dikosongkan">
                                    <small class="form-text text-muted">URL: <code><?= base_url('/') ?><span id="slugPreview"><?= $isEdit ? ($kec['slug'] ?: strtolower(str_replace(' ', '-', $kec['nama_kecamatan']))) : 'otomatis' ?></span></code></small>
                                </div>
                                <div class="form-group">
                                    <label for="page_title">Judul Halaman (H1)</label>
                                    <input type="text" name="page_title" id="page_title" class="form-control"
                                        value="<?= esc(old('page_title', $isEdit ? ($kec['page_title'] ?? '') : ''), 'attr') ?>"
                                        placeholder="Otomatis: Kecamatan {nama} jika dikosongkan">
                                </div>
                                <div class="form-group">
                                    <label for="meta_description">Meta Description</label>
                                    <textarea name="meta_description" id="meta_description" class="form-control" rows="2"
                                        placeholder="Deskripsi singkat untuk mesin pencari (max ~160 karakter)"><?= esc(old('meta_description', $isEdit ? ($kec['meta_description'] ?? '') : ''), 'attr') ?></textarea>
                                </div>
                                <div class="form-group mb-0">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_public"
                                            name="is_public" value="1"
                                            <?= old('is_public', $isEdit ? ($kec['is_public'] ?? 1) : 1) ? 'checked' : '' ?>>
                                        <label class="custom-control-label" for="is_public">Halaman publik tampil di landing page</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== KONTEN HALAMAN PUBLIK ===== -->
                <div class="crud-panel">
                    <div class="crud-panel-head"><span class="ico" style="background:#16a34a;"><i class="fas fa-newspaper"></i></span>Konten Halaman Publik</div>
                    <div class="crud-panel-body">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="form-group">
                                    <label for="deskripsi">Deskripsi Kecamatan</label>
                                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4"
                                        placeholder="Deskripsi singkat tentang kecamatan..."><?= esc(old('deskripsi', $isEdit ? ($kec['deskripsi'] ?? '') : ''), 'attr') ?></textarea>
                                </div>
                                <div class="crud-grid2">
                                    <div class="form-group">
                                        <label for="nama_camat">Nama Camat</label>
                                        <input type="text" name="nama_camat" id="nama_camat" class="form-control"
                                            value="<?= esc(old('nama_camat', $isEdit ? ($kec['nama_camat'] ?? '') : ''), 'attr') ?>"
                                            placeholder="Nama lengkap camat">
                                    </div>
                                    <div class="form-group">
                                        <label for="jam_layanan">Jam Layanan</label>
                                        <input type="text" name="jam_layanan" id="jam_layanan" class="form-control"
                                            value="<?= esc(old('jam_layanan', $isEdit ? ($kec['jam_layanan'] ?? '') : ''), 'attr') ?>"
                                            placeholder="Contoh: Senin-Jumat 08:00-16:00">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="alamat_kantor">Alamat Kantor</label>
                                    <textarea name="alamat_kantor" id="alamat_kantor" class="form-control" rows="2"
                                        placeholder="Alamat lengkap kantor kecamatan..."><?= esc(old('alamat_kantor', $isEdit ? ($kec['alamat_kantor'] ?? '') : ''), 'attr') ?></textarea>
                                </div>
                                <div class="crud-grid2 mb-0">
                                    <div class="form-group mb-0">
                                        <label for="telepon">Telepon</label>
                                        <input type="text" name="telepon" id="telepon" class="form-control"
                                            value="<?= esc(old('telepon', $isEdit ? ($kec['telepon'] ?? '') : ''), 'attr') ?>"
                                            placeholder="Contoh: 0512-123456">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label for="email">Email</label>
                                        <input type="email" name="email" id="email" class="form-control"
                                            value="<?= esc(old('email', $isEdit ? ($kec['email'] ?? '') : ''), 'attr') ?>"
                                            placeholder="Contoh: kec.takisung@tala.go.id">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group mb-0">
                                    <label>Foto / Kantor Kecamatan</label>
                                    <div class="mb-2">
                                        <?php if ($isEdit && !empty($kec['foto']) && file_exists(FCPATH . $kec['foto'])): ?>
                                            <img src="<?= base_url($kec['foto']) ?>" alt="Foto"
                                                class="img-thumbnail mb-2" style="max-height: 200px; width: 100%; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="d-flex align-items-center justify-content-center mb-2"
                                                style="height: 200px; border: 2px dashed var(--ux-border); border-radius: 10px; background: var(--ux-soft);">
                                                <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="foto" id="foto"
                                            accept="image/jpeg,image/png,image/webp">
                                        <label class="custom-file-label" for="foto">Pilih foto (jpg/png/webp, max 2MB)</label>
                                    </div>
                                    <?php if ($isEdit && !empty($kec['foto'])): ?>
                                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="crud-formfoot">
                    <span class="hint"><i class="fas fa-info-circle mr-1"></i><?= $isEdit ? 'Perbarui data kecamatan.' : 'Isi data kecamatan baru.' ?></span>
                    <a href="<?= base_url('kecamatan') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Batal</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> <?= $isEdit ? 'Update Data' : 'Simpan Data' ?></button>
                </div>

            </form>

        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var namaInput = document.getElementById('nama_kecamatan');
    var slugInput = document.getElementById('slug');
    var slugPreview = document.getElementById('slugPreview');

    function autoSlug() {
        if (slugInput && slugInput.value === '') {
            var slug = namaInput.value.toLowerCase().replace(/\s+/g, '-');
            slugPreview.textContent = slug || 'otomatis';
        }
    }

    if (namaInput) {
        namaInput.addEventListener('input', autoSlug);
    }
    if (slugInput) {
        slugInput.addEventListener('input', function() {
            slugPreview.textContent = this.value || (namaInput ? namaInput.value.toLowerCase().replace(/\s+/g, '-') : 'otomatis');
        });
    }

    var fotoInput = document.getElementById('foto');
    if (fotoInput) {
        fotoInput.addEventListener('change', function(e) {
            var fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih foto (jpg/png/webp, max 2MB)';
            var label = document.querySelector('.custom-file-label');
            if (label) label.textContent = fileName;
        });
    }
});
</script>

<?= $this->endSection() ?>
