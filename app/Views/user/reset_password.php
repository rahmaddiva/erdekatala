<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid" style="max-width:860px;">

            <div class="card card-outline card-warning mt-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-key mr-2"></i>Sandi Baru Akun</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <strong>Sandi seragam.</strong> Semua akun di bawah kini memakai sandi yang sama.
                        Beri tahu setiap pemilik akun, dan minta mereka segera menggantinya di halaman Profil
                        agar akun tidak bisa dikenali orang lain.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="thead-light">
                                <tr><th>#</th><th>Username</th><th>Nama</th><th>Sandi baru</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hasil as $i => $h): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><code><?= esc($h['username']) ?></code></td>
                                        <td><?= esc($h['nama']) ?></td>
                                        <td><code class="pw-cell"><?= esc($h['sandi']) ?></code></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <p class="text-muted mt-3 mb-0" style="font-size:.85rem;">
                        <i class="fas fa-info-circle mr-1"></i>
                        <?= count($hasil) ?> akun direset. Pemilik akun harus login ulang dengan sandi baru ini
                        (sesi "ingat saya" lama sudah dicabut). Sandi bisa diganti sendiri di halaman Profil.
                    </p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="<?= base_url('users') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
                    <button type="button" class="btn btn-primary" id="copyAll"><i class="fas fa-copy mr-1"></i> Salin semua</button>
                </div>
            </div>

        </div>
    </section>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $('#copyAll').on('click', function () {
        var sandi = $('.pw-cell').first().text().trim();
        var users = [];
        $('tbody tr').each(function () {
            users.push($(this).find('code').eq(0).text());
        });
        var text = 'Sandi: ' + sandi + '\nAkun:\n' + users.join('\n');
        var done = function () { Swal.fire({ icon: 'success', title: 'Disalin', timer: 1500, showConfirmButton: false }); };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done);
        } else {
            var ta = document.createElement('textarea');
            ta.value = text; document.body.appendChild(ta); ta.select();
            document.execCommand('copy'); ta.remove(); done();
        }
    });
</script>
<?= $this->endSection() ?>
