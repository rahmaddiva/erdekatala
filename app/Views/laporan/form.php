<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?php
$isEdit = isset($laporan['id_laporan']);
$nama_bulan_full = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
?>

<style>
    /* ============ INPUT LAPORAN (flat, per design-system/erdekatala/MASTER.md) ============ */
    .ds-page { --ux-ink:#1e293b; --ux-muted:#64748b; --ux-card:#ffffff; --ux-border:#e2e8f0; --ux-soft:#f1f5f9; --ux-soft2:#f8fafc; }
    body.dark-mode .ds-page { --ux-ink:#e8eef6; --ux-muted:#94a3b8; --ux-card:#1f2a3a; --ux-border:#334155; --ux-soft:#243040; --ux-soft2:#1b2433; }
    .ds-page { color: var(--ux-ink); }
    .ds-page .content { padding-top: 1rem; }
    .ds-head h1 { font-size: 1.3rem; font-weight: 700; margin: 0; color: var(--ux-ink); }

    .ds-note { display:flex; gap:.7rem; align-items:flex-start; padding:.75rem 1rem; border-radius:11px; border:1px solid #bae6fd; background:#f0f9ff; margin:.75rem 0 1rem; font-size:.86rem; }
    body.dark-mode .ds-note { background:#0b2233; border-color:#1e4056; color:#cbd5e1; }
    .ds-note i { color:#0284c7; margin-top:.15rem; }

    /* Panel + tabs (Bootstrap pill, restyled flat) */
    .ds-panel { background: var(--ux-card); border:1px solid var(--ux-border); border-radius:12px; overflow:hidden; }
    .ds-tabbar { padding:.5rem .6rem 0; border-bottom:1px solid var(--ux-border); background:var(--ux-soft2); }
    .ds-page .ds-tabbar .nav-tabs { border-bottom:0; gap:.15rem; }
    .ds-page .ds-tabbar .nav-link { border:1px solid transparent; border-bottom:none; color:var(--ux-muted); font-weight:600; font-size:.88rem; padding:.55rem .95rem; border-radius:9px 9px 0 0; position:relative; top:1px; display:inline-flex; align-items:center; gap:.45rem; }
    .ds-page .ds-tabbar .nav-link:hover { color:var(--ux-ink); background:rgba(37,99,235,.06); }
    .ds-page .ds-tabbar .nav-link.active { color:#2563eb; background:var(--ux-card); border-color:var(--ux-border); border-bottom-color:var(--ux-card); }
    .ds-progress { height:4px; background:var(--ux-soft); }
    .ds-progress-fill { height:100%; width:25%; background:#2563eb; transition:width .25s ease; }

    .ds-panel-body { padding:1.25rem; }
    .ds-tabmeta { font-size:.76rem; color:var(--ux-muted); margin-bottom:1rem; display:flex; align-items:center; gap:.45rem; }
    .ds-tabmeta .badge { background:#e0e7ff; color:#3730a3; border-radius:999px; padding:.2rem .6rem; font-weight:700; }
    body.dark-mode .ds-tabmeta .badge { background:#1e2a4a; color:#bcd0ff; }

    /* Cards (sections) */
    .ds-card { background:var(--ux-card); border:1px solid var(--ux-border); border-radius:11px; overflow:hidden; margin-bottom:1rem; }
    .ds-card-head { display:flex; align-items:center; gap:.55rem; font-weight:700; font-size:.92rem; color:var(--ux-ink); padding:.7rem 1rem; border-bottom:1px solid var(--ux-border); background:var(--ux-soft2); }
    .ds-card-head .ico { width:28px; height:28px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-size:.76rem; flex:0 0 auto; }
    .ds-card-body { padding:1rem; }

    /* Field grids */
    .ds-fields { display:grid; grid-template-columns:repeat(auto-fill, minmax(148px, 1fr)); gap:.7rem .85rem; }
    .ds-fields.cols-2 { grid-template-columns:repeat(2, 1fr); }
    @media (max-width:575px){ .ds-fields, .ds-fields.cols-2 { grid-template-columns:1fr 1fr; } }
    .ds-field label { display:block; font-size:.76rem; font-weight:600; color:var(--ux-muted); margin-bottom:.22rem; }
    .ds-field input.form-control { height:38px; font-variant-numeric:tabular-nums; text-align:right; }
    .ds-field input.form-control:focus { border-color:#93c5fd; box-shadow:0 0 0 .12rem rgba(37,99,235,.15); }

    .ds-periodo { display:grid; grid-template-columns:1.4fr 1fr .8fr; gap:.85rem; }
    @media (max-width:767px){ .ds-periodo { grid-template-columns:1fr; } }
    .ds-periodo label { display:block; font-size:.78rem; font-weight:600; color:var(--ux-muted); margin-bottom:.22rem; }
    .ds-periodo .badge-recycle { margin-left:auto; }

    /* Piramida: 2 kolom kartu, field compact */
    .ds-pyr { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    @media (max-width:767px){ .ds-pyr { grid-template-columns:1fr; } }

    /* Footer sticky */
    .ds-footer { position:sticky; bottom:0; z-index:5; display:flex; justify-content:space-between; align-items:center; gap:.75rem; padding:.8rem 1.1rem; background:var(--ux-card); border-top:1px solid var(--ux-border); border-radius:0 0 12px 12px; }
    .ds-footer .hint { font-size:.78rem; color:var(--ux-muted); }
</style>

<div class="content-wrapper ds-page">
    <section class="content">
        <div class="container-fluid">

            <div class="ds-head d-flex justify-content-between align-items-center mb-2">
                <h1><i class="fas fa-file-signature mr-2" style="color:#2563eb;"></i><?= esc($title) ?></h1>
                <ol class="breadcrumb mb-0 bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('laporan') ?>">Laporan</a></li>
                    <li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Input' ?></li>
                </ol>
            </div>

            <div class="ds-note">
                <i class="fas fa-info-circle"></i>
                <div>Form laporan agregat dipakai untuk memasukkan data statistik kependudukan secara berkala (bulanan) per Desa/wilayah. Pastikan data sudah benar sebelum disimpan.</div>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <i class="fas fa-ban mr-1"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= $isEdit ? '/laporan/update/' . $laporan['id_laporan'] : '/laporan/store' ?>" method="post">
                <?= csrf_field() ?>

                <div class="ds-panel">
                    <div class="ds-tabbar">
                        <ul class="nav nav-tabs" id="laporanTab" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#tab-umum"><i class="fas fa-users"></i> Data Pokok</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#tab-sosial"><i class="fas fa-briefcase"></i> Sosio-Ekonomi</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#tab-piramida"><i class="fas fa-chart-bar"></i> Piramida Umur</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="pill" href="#tab-dokumen"><i class="fas fa-id-card"></i> Kesehatan &amp; Dokumen</a></li>
                        </ul>
                    </div>
                    <div class="ds-progress"><div class="ds-progress-fill" id="dsProgress"></div></div>

                    <div class="ds-panel-body">
                        <div class="ds-tabmeta"><span class="badge" id="dsStepLabel">Langkah 1 dari 4</span> <span id="dsStepName">Data Pokok &amp; Periode</span></div>

                        <div class="tab-content">

                            <!-- ===== TAB 1: DATA POKOK ===== -->
                            <div class="tab-pane fade show active" id="tab-umum">
                                <div class="ds-card">
                                    <div class="ds-card-head">
                                        <span class="ico" style="background:#2563eb;"><i class="fas fa-calendar-alt"></i></span> Periode Laporan
                                        <?php if (!$isEdit): ?>
                                            <button type="button" id="btn-recycle" class="btn btn-outline-info btn-sm badge-recycle"><i class="fas fa-sync-alt mr-1"></i>Muat Ulang Data Bulan Lalu</button>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ds-card-body">
                                        <div class="ds-periodo">
                                            <div>
                                                <label for="id_desa">Pilih Desa / Wilayah</label>
                                                <select name="id_desa" id="id_desa" class="form-control select2bs4" required>
                                                    <option value="">-- Pilih Desa --</option>
                                                    <?php foreach ($list_desa as $desa): ?>
                                                        <option value="<?= $desa['id_desa'] ?>" <?= (old('id_desa', $laporan['id_desa'] ?? '') == $desa['id_desa'] && old('id_desa', $laporan['id_desa'] ?? '') !== '') ? 'selected' : '' ?>><?= esc($desa['nama_desa']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="bulan">Bulan (Periode)</label>
                                                <select name="bulan" id="bulan" class="form-control" required>
                                                    <?php foreach ($nama_bulan_full as $val => $name): ?>
                                                        <option value="<?= $val ?>" <?= (old('bulan', $laporan['bulan'] ?? date('n')) == $val) ? 'selected' : '' ?>><?= $name ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="tahun">Tahun</label>
                                                <input type="number" name="tahun" id="tahun" class="form-control" value="<?= old('tahun', $laporan['tahun'] ?? date('Y')) ?>" required inputmode="numeric">
                                            </div>
                                        </div>
                                        <?php if (!$isEdit): ?><small class="text-muted d-block mt-2"><i class="fas fa-info-circle mr-1"></i>Pilih Desa &amp; periode dulu; data bulan sebelumnya dapat dimuat otomatis.</small><?php endif; ?>
                                    </div>
                                </div>

                                <div class="ds-card">
                                    <div class="ds-card-head"><span class="ico" style="background:#2563eb;"><i class="fas fa-users"></i></span> Data Pokok (Jiwa &amp; KK)</div>
                                    <div class="ds-card-body">
                                        <div class="ds-fields">
                                            <?php
                                            $pokok = ['jiwa_l' => 'Total Jiwa (L)', 'jiwa_p' => 'Total Jiwa (P)', 'kk_l' => 'Total KK (L)', 'kk_p' => 'Total KK (P)'];
                                            foreach ($pokok as $field => $label): ?>
                                                <div class="ds-field">
                                                    <label for="<?= $field ?>"><?= $label ?></label>
                                                    <input type="number" name="<?= $field ?>" id="<?= $field ?>" class="form-control" min="0" inputmode="numeric" value="<?= old($field, $laporan[$field] ?? 0) ?>">
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===== TAB 2: SOSIO-EKONOMI ===== -->
                            <div class="tab-pane fade" id="tab-sosial">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="ds-card">
                                            <div class="ds-card-head"><span class="ico" style="background:#7c3aed;"><i class="fas fa-graduation-cap"></i></span> Pendidikan KK</div>
                                            <div class="ds-card-body"><div class="ds-fields">
                                                <?php
                                                $pend = ['kk_pend_tidak_sekolah' => 'Tdk Sekolah', 'kk_pend_sd' => 'SD/Sederajat', 'kk_pend_smp' => 'SMP/Sederajat', 'kk_pend_sma' => 'SMA/Sederajat', 'kk_pend_diploma' => 'Diploma (D1-D3)', 'kk_pend_s1' => 'Sarjana (S1)', 'kk_pend_s2_s3' => 'Pascasarjana (S2-S3)'];
                                                foreach ($pend as $f => $l): ?>
                                                    <div class="ds-field"><label for="<?= $f ?>"><?= $l ?></label><input type="number" name="<?= $f ?>" id="<?= $f ?>" class="form-control" min="0" inputmode="numeric" value="<?= old($f, $laporan[$f] ?? 0) ?>"></div>
                                                <?php endforeach; ?>
                                            </div></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="ds-card">
                                            <div class="ds-card-head"><span class="ico" style="background:#16a34a;"><i class="fas fa-briefcase"></i></span> Pekerjaan KK</div>
                                            <div class="ds-card-body"><div class="ds-fields">
                                                <?php
                                                $kerja = ['kk_ker_tani' => 'Petani', 'kk_ker_nelayan' => 'Nelayan', 'kk_ker_pns' => 'PNS/TNI/Polri', 'kk_ker_swasta' => 'Karyawan Swasta', 'kk_ker_pedagang' => 'Pedagang', 'kk_ker_wiraswasta' => 'Wiraswasta', 'kk_ker_buruh' => 'Buruh Habis Pakai', 'kk_ker_tidak_kerja' => 'Tdk Bekerja'];
                                                foreach ($kerja as $f => $l): ?>
                                                    <div class="ds-field"><label for="<?= $f ?>"><?= $l ?></label><input type="number" name="<?= $f ?>" id="<?= $f ?>" class="form-control" min="0" inputmode="numeric" value="<?= old($f, $laporan[$f] ?? 0) ?>"></div>
                                                <?php endforeach; ?>
                                            </div></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="ds-card">
                                            <div class="ds-card-head"><span class="ico" style="background:#db2777;"><i class="fas fa-heart"></i></span> Status Kawin KK</div>
                                            <div class="ds-card-body"><div class="ds-fields">
                                                <?php
                                                $kawin = ['kk_belum_kawin' => 'Belum Kawin', 'kk_kawin' => 'Kawin', 'kk_cerai_hidup' => 'Cerai Hidup', 'kk_cerai_mati' => 'Cerai Mati'];
                                                foreach ($kawin as $f => $l): ?>
                                                    <div class="ds-field"><label for="<?= $f ?>"><?= $l ?></label><input type="number" name="<?= $f ?>" id="<?= $f ?>" class="form-control" min="0" inputmode="numeric" value="<?= old($f, $laporan[$f] ?? 0) ?>"></div>
                                                <?php endforeach; ?>
                                            </div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===== TAB 3: PIRAMIDA UMUR ===== -->
                            <div class="tab-pane fade" id="tab-piramida">
                                <?php $ageGroups = ['0_4', '5_9', '10_14', '15_19', '20_24', '25_29', '30_34', '35_39', '40_44', '45_49', '50_54', '55_59', '60_64', '65_69', '70_74', '75_79', '80_84', '85_atas']; ?>
                                <div class="ds-pyr">
                                    <div class="ds-card" style="margin-bottom:0;">
                                        <div class="ds-card-head"><span class="ico" style="background:#2563eb;"><i class="fas fa-male"></i></span> Laki-Laki (L)</div>
                                        <div class="ds-card-body"><div class="ds-fields">
                                            <?php foreach ($ageGroups as $g): $lbl = $g === '85_atas' ? '85+' : str_replace('_', '-', $g); $nm = 'u'.$g.'_l'; ?>
                                                <div class="ds-field"><label for="<?= $nm ?>">Umur <?= $lbl ?></label><input type="number" name="<?= $nm ?>" id="<?= $nm ?>" class="form-control" min="0" inputmode="numeric" value="<?= old($nm, $laporan["u{$g}_l"] ?? 0) ?>"></div>
                                            <?php endforeach; ?>
                                        </div></div>
                                    </div>
                                    <div class="ds-card" style="margin-bottom:0;">
                                        <div class="ds-card-head"><span class="ico" style="background:#db2777;"><i class="fas fa-female"></i></span> Perempuan (P)</div>
                                        <div class="ds-card-body"><div class="ds-fields">
                                            <?php foreach ($ageGroups as $g): $lbl = $g === '85_atas' ? '85+' : str_replace('_', '-', $g); $nm = 'u'.$g.'_p'; ?>
                                                <div class="ds-field"><label for="<?= $nm ?>">Umur <?= $lbl ?></label><input type="number" name="<?= $nm ?>" id="<?= $nm ?>" class="form-control" min="0" inputmode="numeric" value="<?= old($nm, $laporan["u{$g}_p"] ?? 0) ?>"></div>
                                            <?php endforeach; ?>
                                        </div></div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===== TAB 4: KESEHATAN & DOKUMEN ===== -->
                            <div class="tab-pane fade" id="tab-dokumen">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="ds-card">
                                            <div class="ds-card-head"><span class="ico" style="background:#0d9488;"><i class="fas fa-notes-medical"></i></span> Hubungan &amp; JKN</div>
                                            <div class="ds-card-body"><div class="ds-fields">
                                                <?php
                                                $misc1 = ['penduduk_hub_kepala' => 'Hub: Kepala Kel.', 'penduduk_hub_istri' => 'Hub: Istri', 'penduduk_hub_anak' => 'Hub: Anak', 'penduduk_hub_lainnya' => 'Hub: Lainnya', 'jkn' => 'Punya JKN/BPJS', 'non_jkn' => 'Tdk Punya JKN', 'pend_bpjs' => 'Total Peserta BPJS'];
                                                foreach ($misc1 as $f => $l): ?>
                                                    <div class="ds-field"><label for="<?= $f ?>"><?= $l ?></label><input type="number" name="<?= $f ?>" id="<?= $f ?>" class="form-control" min="0" inputmode="numeric" value="<?= old($f, $laporan[$f] ?? 0) ?>"></div>
                                                <?php endforeach; ?>
                                            </div></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="ds-card">
                                            <div class="ds-card-head"><span class="ico" style="background:#7c3aed;"><i class="fas fa-people-arrows"></i></span> KB &amp; Pasangan Usia Subur</div>
                                            <div class="ds-card-body"><div class="ds-fields">
                                                <?php
                                                $misc2 = ['jml_pus' => 'Jumlah PUS', 'kb_aktif' => 'Peserta KB Aktif', 'pus_jkn' => 'PUS Punya JKN', 'pus_pbi' => 'PUS JKN PBI', 'pus_non_pbi' => 'PUS JKN Non-PBI', 'jml_balita' => 'Jumlah Balita', 'jml_penggunaan_alat_kontrasepsi' => 'Alat Kontrasepsi'];
                                                foreach ($misc2 as $f => $l): ?>
                                                    <div class="ds-field"><label for="<?= $f ?>"><?= $l ?></label><input type="number" name="<?= $f ?>" id="<?= $f ?>" class="form-control" min="0" inputmode="numeric" value="<?= old($f, $laporan[$f] ?? 0) ?>"></div>
                                                <?php endforeach; ?>
                                            </div></div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="ds-card">
                                            <div class="ds-card-head"><span class="ico" style="background:#f59e0b;"><i class="fas fa-id-card"></i></span> Dokumen Kependudukan</div>
                                            <div class="ds-card-body"><div class="ds-fields">
                                                <?php
                                                $misc3 = ['pend_wajib_ktp' => 'Wajib KTP', 'kk_punya_kartu_fisik' => 'KK Cetak Fisik', 'kk_belum_punya_kartu_fisik' => 'KK Belum Fisik', 'kk_punya_akta_nikah' => 'Punya Akta Nikah', 'pend_punya_akta_lahir' => 'Punya Akta Lahir'];
                                                foreach ($misc3 as $f => $l): ?>
                                                    <div class="ds-field"><label for="<?= $f ?>"><?= $l ?></label><input type="number" name="<?= $f ?>" id="<?= $f ?>" class="form-control" min="0" inputmode="numeric" value="<?= old($f, $laporan[$f] ?? 0) ?>"></div>
                                                <?php endforeach; ?>
                                            </div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="ds-footer">
                        <span class="hint"><i class="fas fa-info-circle mr-1"></i>Isian yang tidak wajib boleh dibiarkan 0.</span>
                        <div>
                            <a href="/laporan" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success btn-submit">
                                <i class="fas fa-save mr-1"></i><?= $isEdit ? 'Update Laporan' : 'Simpan Laporan Baru' ?>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function () {
        // ---- Indikator langkah tab ----
        var stepNames = { 'tab-umum': 'Data Pokok & Periode', 'tab-sosial': 'Sosio-Ekonomi', 'tab-piramida': 'Piramida Umur', 'tab-dokumen': 'Kesehatan & Dokumen' };
        function updateStep() {
            var $active = $('#laporanTab .nav-link.active');
            var idx = $('#laporanTab .nav-link').index($active);  // 0..3
            if (idx < 0) idx = 0;
            $('#dsStepLabel').text('Langkah ' + (idx + 1) + ' dari 4');
            var href = $active.attr('href') || '#tab-umum';
            $('#dsStepName').text(stepNames[href.replace('#', '')] || '');
            $('#dsProgress').css('width', ((idx + 1) / 4 * 100) + '%');
        }
        $('#laporanTab a[data-toggle="pill"]').on('shown.bs.tab', updateStep);
        updateStep();

        // PENTING: sidebar punya <form> logout yang muncul lebih dulu di DOM,
        // jadi $('form') menunjuk form yang salah. Targetkan form laporan secara eksplisit.
        var $laporanForm = $('form[action*="/laporan/"]');
        const isCreateMode = ($laporanForm.attr('action') || '').includes('/store');
        const ignoreFields = ['id_laporan', 'id_desa', 'bulan', 'tahun', 'id_user', 'created_at', 'updated_at'];

        // ---- Validasi UI: field angka hanya boleh berisi digit (tak bisa mengetik huruf) ----
        // 1) Blokir ketikan selain digit (0-9). Tetap izinkan shortcut (Ctrl/Cmd/Alt) & tombol navigasi.
        $laporanForm.on('keydown', 'input[type="number"]', function (e) {
            if (e.ctrlKey || e.metaKey || e.altKey) return;       // copy/paste/select-all, dsb.
            var k = e.key;
            if (k && k.length === 1 && !/[0-9]/.test(k)) {        // karakter tunggal selain digit (a-z, e, +, -, ., ,, spasi)
                e.preventDefault();
            }
        });
        // 2) Sanitasi hasil ketik/IME/autocomplete/drag — buang semua selain digit.
        $laporanForm.on('input', 'input[type="number"]', function () {
            var v = this.value;
            if (v && /[^\d]/.test(v)) { this.value = v.replace(/[^\d]/g, ''); }
        });
        // 3) Paste: ambil hanya digit dari clipboard.
        $laporanForm.on('paste', 'input[type="number"]', function (e) {
            var oe = e.originalEvent || e;
            var clip = oe.clipboardData || window.clipboardData;
            if (!clip) return;
            var digits = (clip.getData('text') || '').replace(/[^\d]/g, '');
            e.preventDefault();
            var cur = (this.value || '').replace(/[^\d]/g, '');
            this.value = cur + digits;
        });


        function fillFormFromData(data) {
            $laporanForm.find('input[type="number"]').each(function () {
                var fieldName = $(this).attr('name');
                if (data[fieldName] !== undefined && !ignoreFields.includes(fieldName)) {
                    $(this).val(data[fieldName]);
                }
            });
        }

        function fetchAndFill(silent) {
            var idDesa = $('select[name="id_desa"]').val();
            var bulan  = $('select[name="bulan"]').val();
            var tahun  = $('input[name="tahun"]').val();

            if (!idDesa || !bulan || !tahun) return;

            $.get('<?= base_url('laporan/getPreviousData') ?>', { id_desa: idDesa, bulan: bulan, tahun: tahun })
                .done(function (response) {
                    if (response.status === 'success') {
                        fillFormFromData(response.data);
                        if (!silent) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Sukses',
                                text: 'Data berhasil dimuat! Silakan periksa kembali sebelum menyimpan.'
                            });
                        } else {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'info',
                                title: 'Data bulan sebelumnya dimuat otomatis.',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    } else if (!silent) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: response.message || 'Gagal mengambil data.' });
                    }
                })
                .fail(function () {
                    if (!silent) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal mengambil data. Pastikan koneksi server tersedia.' });
                    }
                });
        }

        if (isCreateMode) {
            $('select[name="id_desa"], select[name="bulan"], input[name="tahun"]').on('change', function () {
                fetchAndFill(true);
            });
        }

        $('#btn-recycle').on('click', function () {
            if (!isCreateMode) return; // pengaman ekstra: hanya relevan di form input baru

            var idDesa = $('select[name="id_desa"]').val();
            if (!idDesa) {
                Swal.fire({ icon: 'warning', title: 'Pilih Desa', text: 'Silakan pilih Desa terlebih dahulu!' });
                return;
            }
            Swal.fire({
                title: 'Muat ulang data bulan sebelumnya?',
                text: 'Data yang sudah Anda ketik manual akan tertimpa.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Muat Ulang',
                cancelButtonText: 'Batal'
            }).then(function(result) {
                if (result.isConfirmed) fetchAndFill(false);
            });
        });

        // ===== Dialog peringatan konsistensi (dari server) =====
        const WARNINGS = <?= json_encode($warnings ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>;
        if (WARNINGS.length > 0) {
            const daftar = WARNINGS.map(function (w, i) { return (i + 1) + '. ' + w.message; }).join('\n');
            Swal.fire({
                title: 'Data Belum Konsisten',
                text: daftar,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Tetap Simpan',
                cancelButtonText: 'Perbaiki Data',
                confirmButtonColor: '#d33',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then(function (result) {
                if (result.isConfirmed) {
                    if (!$('input[name="force_save"]').length) {
                        $laporanForm.append('<input type="hidden" name="force_save" value="1">');
                    }
                    $laporanForm.trigger('submit');
                }
            });
        }
    });
</script>
<?= $this->endSection() ?>
