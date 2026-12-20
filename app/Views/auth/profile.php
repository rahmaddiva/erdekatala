<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?php
// =====================================================================
// Persiapan data tampilan
// =====================================================================
$roleKey   = $user['role'] ?? '';
$roleLabels = [
    'admin_dinas'     => 'Admin Dinas',
    'admin_kecamatan' => 'Admin Kecamatan',
    'admin_desa'      => 'Admin Desa',
];
$roleLabel = $roleLabels[$roleKey] ?? ucfirst(str_replace('_', ' ', $roleKey ?: 'User'));

$namaParts = preg_split('/\s+/', trim((string) ($user['nama_lengkap'] ?: ($user['username'] ?? 'User'))));
$initials  = strtoupper(mb_substr($namaParts[0] ?? 'U', 0, 1) . (isset($namaParts[1]) ? mb_substr($namaParts[1], 0, 1) : ''));

$flashErrorsKec = session()->getFlashdata('errors');
$kecActive = isset($kec) && is_array($flashErrorsKec) && count($flashErrorsKec) > 0;
$memberSince = !empty($user['created_at']) ? date('d M Y', strtotime($user['created_at'])) : '—';

// Agregat (selalu ada, minimal nol)
$chart  = $chart ?? ['totals'=>[], 'pendidikan'=>[], 'pekerjaan'=>[], 'status_kawin'=>[], 'dokumen'=>[], 'jkn_bpjs'=>[], 'grafik'=>[], 'ageLabels'=>[], 'piramidaL'=>[], 'piramidaP'=>[]];
$t      = $chart['totals'] ?? [];
$jiwaL  = (int)($t['jiwa_l'] ?? 0);
$jiwaP  = (int)($t['jiwa_p'] ?? 0);
$jiwa   = $jiwaL + $jiwaP;
$kkL    = (int)($t['kk_l'] ?? 0);
$kkP    = (int)($t['kk_p'] ?? 0);
$kkTot  = $kkL + $kkP;
$balita = (int)($t['balita'] ?? 0);
$lansia = (int)($t['lansia'] ?? 0);
$pus    = (int)($t['pus'] ?? 0);
$kbAktif= (int)($t['kb_aktif'] ?? 0);

$pct = static fn(int $num, int $den): string => $den > 0 ? number_format($num / $den * 100, 1) . '%' : '—';
$sexRatio = $jiwaP > 0 ? number_format($jiwaL / $jiwaP * 100, 0) : '—';

// Cakupan pelaporan (bullet/progress)
$cov        = $coverage ?? ['total_kecamatan'=>0,'total_desa'=>0,'kecamatan_lapor'=>0,'desa_lapor'=>0];
$covTotal   = (int)($cov['total_desa'] ?? 0);
$covLapor   = (int)($cov['desa_lapor'] ?? 0);
$covPersen  = $covTotal > 0 ? (int) round($covLapor / $covTotal * 100) : 0;
$scopeLabel = ['dinas'=>'Kabupaten Tanah Laut','kecamatan'=>'Kecamatan','desa'=>'Desa'][$scope ?? 'desa'] ?? 'Wilayah';

// Palet solid (tanpa gradien)
$palette = ['#2563eb','#16a34a','#f59e0b','#0d9488','#7c3aed','#dc2626','#0891b2','#4f46e5','#db2777','#65a30d'];
?>

<style>
    /* ================= HALAMAN PROFIL (flat, no-gradient) ================= */
    .pf-page { --pf-ink:#1e293b; --pf-muted:#64748b; --pf-card:#ffffff; --pf-border:#e2e8f0; --pf-soft:#f1f5f9; --pf-soft2:#f8fafc; --pf-brand:#1e293b; }
    body.dark-mode .pf-page { --pf-ink:#e8eef6; --pf-muted:#94a3b8; --pf-card:#1f2a3a; --pf-border:#334155; --pf-soft:#243040; --pf-soft2:#1b2433; --pf-brand:#0f1c30; }

    .pf-page { color: var(--pf-ink); }
    .pf-page .content { padding-top: 1rem; }

    /* Hero (flat solid, no gradient) */
    .pf-hero {
        display:flex; align-items:center; gap:1.25rem;
        padding:1.4rem 1.6rem; margin-bottom:1.1rem;
        background: var(--pf-brand); border:1px solid var(--pf-border); border-radius:14px;
        color:#fff;
    }
    .pf-avatar {
        width:76px; height:76px; border-radius:14px; flex:0 0 auto;
        display:flex; align-items:center; justify-content:center;
        font-size:1.7rem; font-weight:700; color:#e2e8f0;
        background:#334155; border:1px solid #475569;
    }
    .pf-hero-main { min-width:0; }
    .pf-hero-name { font-size:1.45rem; font-weight:700; margin:0 0 .4rem; color:#fff !important; line-height:1.15; }
    .pf-hero-meta { display:flex; flex-wrap:wrap; gap:.45rem .9rem; font-size:.84rem; }
    .pf-hchip { display:inline-flex; align-items:center; gap:.35rem; color:#cbd5e1; }
    .pf-hchip .badge { background:#0b1220; color:#e2e8f0; border:1px solid #334155; font-weight:600; padding:.22rem .6rem; border-radius:999px; }
    .pf-hchip i { color:#94a3b8; }

    /* KPI strip */
    .pf-kpis { display:grid; grid-template-columns:repeat(4,1fr); gap:.9rem; margin-bottom:1.1rem; }
    @media (max-width:991px){ .pf-kpis { grid-template-columns:repeat(2,1fr); } }
    .pf-kpi {
        background:var(--pf-card); border:1px solid var(--pf-border); border-left:4px solid var(--pf-accent,#2563eb);
        border-radius:10px; padding:.85rem 1rem; display:flex; align-items:center; gap:.85rem;
    }
    .pf-kpi .kico { width:42px; height:42px; border-radius:9px; flex:0 0 auto; display:flex; align-items:center; justify-content:center; font-size:1rem; color:#fff; background:var(--pf-accent,#2563eb); }
    .pf-kpi .klabel { font-size:.75rem; text-transform:uppercase; letter-spacing:.04em; color:var(--pf-muted); font-weight:600; margin:0; }
    .pf-kpi .kval { font-size:1.4rem; font-weight:700; line-height:1.1; color:var(--pf-ink); }
    .pf-kpi .ksub { font-size:.74rem; color:var(--pf-muted); }

    /* Panel & tab */
    .pf-panel { background:var(--pf-card); border:1px solid var(--pf-border); border-radius:12px; overflow:hidden; }
    .pf-tabs { display:flex; flex-wrap:wrap; gap:.15rem; padding:.5rem .6rem 0; border-bottom:1px solid var(--pf-border); }
    .pf-tab {
        border:1px solid transparent; border-bottom:none; background:transparent; color:var(--pf-muted);
        font-weight:600; font-size:.9rem; cursor:pointer; padding:.6rem .95rem; border-radius:9px 9px 0 0;
        position:relative; top:1px; display:inline-flex; align-items:center; gap:.45rem;
    }
    .pf-tab:hover { color:var(--pf-ink); }
    .pf-tab.active { color:#2563eb; background:var(--pf-card); border-color:var(--pf-border); border-bottom-color:var(--pf-card); }
    .pf-body { padding:1.25rem; }
    .pf-pane { display:none; }
    .pf-pane.active { display:block; }

    /* Kartu dalam panel */
    .pf-card { background:var(--pf-card); border:1px solid var(--pf-border); border-radius:11px; overflow:hidden; }
    .pf-card-head { display:flex; align-items:center; gap:.55rem; font-weight:700; font-size:.95rem; color:var(--pf-ink); padding:.8rem 1.05rem; border-bottom:1px solid var(--pf-border); background:var(--pf-soft2); }
    .pf-card-head .ico { width:30px; height:30px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-size:.8rem; }
    .pf-card-body { padding:1.05rem; }
    .pf-card-foot { padding:.75rem 1.05rem; border-top:1px solid var(--pf-border); display:flex; justify-content:flex-end; gap:.5rem; }

    .pf-grid2 { display:grid; grid-template-columns:1fr 1fr; gap:1.1rem; }
    @media (max-width:1199px){ .pf-grid2 { grid-template-columns:1fr; } }

    .pf-field { margin-bottom:.95rem; }
    .pf-field:last-child { margin-bottom:0; }
    .pf-field > label { display:block; margin-bottom:.3rem; font-size:.75rem; font-weight:600; color:var(--pf-muted); text-transform:uppercase; letter-spacing:.03em; }
    .pf-note { font-size:.8rem; color:var(--pf-muted); margin:.55rem 0 0; }
    .pf-pw { position:relative; }
    .pf-pw .form-control { padding-right:2.6rem; }
    .pf-pw-toggle { position:absolute; right:.3rem; top:50%; transform:translateY(-50%); border:0; background:transparent; color:var(--pf-muted); cursor:pointer; padding:.32rem .5rem; border-radius:6px; line-height:1; }
    .pf-pw-toggle:hover { color:var(--pf-ink); background:var(--pf-soft); }

    /* Sidebar */
    .pf-side .pf-card { margin-bottom:1.1rem; }
    .pf-bullet-track { height:10px; border-radius:6px; background:var(--pf-soft); overflow:hidden; margin:.55rem 0 .4rem; }
    .pf-bullet-fill { height:100%; border-radius:6px; background:#16a34a; }
    .pf-bullet-fill.warn { background:#f59e0b; }
    .pf-facts { list-style:none; margin:0; padding:0; }
    .pf-facts li { display:flex; align-items:center; justify-content:space-between; gap:.5rem; padding:.5rem 0; border-bottom:1px dashed var(--pf-border); font-size:.86rem; }
    .pf-facts li:last-child { border-bottom:0; }
    .pf-facts .lbl { color:var(--pf-muted); display:inline-flex; align-items:center; gap:.4rem; }
    .pf-facts .val { font-weight:700; color:var(--pf-ink); }

    /* Charts */
    .pf-charts { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    @media (max-width:991px){ .pf-charts { grid-template-columns:1fr; } }
    .pf-chart-card { background:var(--pf-card); border:1px solid var(--pf-border); border-radius:11px; overflow:hidden; }
    .pf-chart-card.span2 { grid-column:1 / -1; }
    .pf-chart-title { font-size:.88rem; font-weight:700; color:var(--pf-ink); padding:.7rem 1rem; border-bottom:1px solid var(--pf-border); display:flex; align-items:center; gap:.5rem; }
    .pf-chart-title i { color:#2563eb; }
    .pf-chart-box { padding:.4rem; }

    .pf-flash { border-radius:10px; }
</style>

<div class="content-wrapper pf-page">
    <section class="content">
        <div class="container-fluid">

            <!-- ===== Hero ringkasan akun ===== -->
            <div class="pf-hero">
                <div class="pf-avatar"><?= esc($initials) ?></div>
                <div class="pf-hero-main">
                    <h1 class="pf-hero-name"><?= esc($user['nama_lengkap']) ?></h1>
                    <div class="pf-hero-meta">
                        <span class="pf-hchip"><span class="badge"><i class="fas fa-user-shield mr-1"></i><?= esc($roleLabel) ?></span></span>
                        <span class="pf-hchip"><i class="fas fa-at"></i><?= esc($user['username']) ?></span>
                        <span class="pf-hchip"><i class="fas fa-calendar-alt"></i>Member sejak <?= esc($memberSince) ?></span>
                        <?php if ($periodeLabel): ?><span class="pf-hchip"><i class="fas fa-clock"></i>Data: <?= esc($periodeLabel) ?></span><?php endif; ?>
                        <?php if (isset($kec) && !empty($kec['nama_kecamatan'])): ?><span class="pf-hchip"><i class="fas fa-map-marker-alt"></i>Kec. <?= esc($kec['nama_kecamatan']) ?></span><?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ===== Flash ===== -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible pf-flash">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="fas fa-exclamation-circle mr-1"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible pf-flash">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <i class="fas fa-check-circle mr-1"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <!-- ===== KPI strip ===== -->
            <div class="pf-kpis">
                <div class="pf-kpi" style="--pf-accent:#2563eb;">
                    <div class="kico"><i class="fas fa-users"></i></div>
                    <div>
                        <p class="klabel">Total Jiwa</p>
                        <div class="kval"><?= number_format($jiwa) ?></div>
                        <div class="ksub">L <?= number_format($jiwaL) ?> · P <?= number_format($jiwaP) ?></div>
                    </div>
                </div>
                <div class="pf-kpi" style="--pf-accent:#16a34a;">
                    <div class="kico"><i class="fas fa-house-user"></i></div>
                    <div>
                        <p class="klabel">Kartu Keluarga</p>
                        <div class="kval"><?= number_format($kkTot) ?></div>
                        <div class="ksub">L <?= number_format($kkL) ?> · P <?= number_format($kkP) ?></div>
                    </div>
                </div>
                <div class="pf-kpi" style="--pf-accent:#f59e0b;">
                    <div class="kico"><i class="fas fa-child"></i></div>
                    <div>
                        <p class="klabel">Balita</p>
                        <div class="kval"><?= number_format($balita) ?></div>
                        <div class="ksub"><?= $pct($balita, $jiwa) ?> dari total jiwa</div>
                    </div>
                </div>
                <div class="pf-kpi" style="--pf-accent:#7c3aed;">
                    <div class="kico"><i class="fas fa-blind"></i></div>
                    <div>
                        <p class="klabel">Lansia</p>
                        <div class="kval"><?= number_format($lansia) ?></div>
                        <div class="ksub"><?= $pct($lansia, $jiwa) ?> dari total jiwa</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- ===== Kolom utama: panel bertab ===== -->
                <div class="col-lg-8">
                    <div class="pf-panel">
                        <div class="pf-tabs" role="tablist">
                            <button type="button" class="pf-tab <?= $kecActive ? '' : 'active' ?>" data-ptab="akun"><i class="fas fa-user-cog"></i> Profil &amp; Keamanan</button>
                            <button type="button" class="pf-tab" data-ptab="data"><i class="fas fa-chart-pie"></i> Visualisasi Data</button>
                            <?php if (isset($kec)): ?>
                                <button type="button" class="pf-tab <?= $kecActive ? 'active' : '' ?>" data-ptab="kecamatan"><i class="fas fa-map-marked-alt"></i> Data Kecamatan</button>
                            <?php endif; ?>
                        </div>
                        <div class="pf-body">

                            <!-- Tab: Profil & Keamanan -->
                            <div class="pf-pane <?= $kecActive ? '' : 'active' ?>" data-ppane="akun">
                                <div class="pf-grid2">
                                    <!-- Edit Profil -->
                                    <div class="pf-card">
                                        <div class="pf-card-head"><span class="ico" style="background:#2563eb;"><i class="fas fa-id-card"></i></span> Edit Profil</div>
                                        <form method="post" action="/profile/update">
                                            <?= csrf_field() ?>
                                            <div class="pf-card-body">
                                                <div class="pf-field">
                                                    <label for="inputNama">Nama Lengkap</label>
                                                    <input type="text" name="nama_lengkap" class="form-control" id="inputNama" placeholder="Nama Lengkap" required value="<?= old('nama_lengkap', esc($user['nama_lengkap'])) ?>">
                                                </div>
                                                <div class="pf-field">
                                                    <label for="inputUsername">Username</label>
                                                    <input type="text" name="username" class="form-control" id="inputUsername" placeholder="Username" required value="<?= old('username', esc($user['username'])) ?>">
                                                </div>
                                            </div>
                                            <div class="pf-card-foot">
                                                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Ganti Password -->
                                    <div class="pf-card" id="password">
                                        <div class="pf-card-head"><span class="ico" style="background:#d97706;"><i class="fas fa-lock"></i></span> Ganti Password</div>
                                        <form method="post" action="/profile/password">
                                            <?= csrf_field() ?>
                                            <div class="pf-card-body">
                                                <div class="pf-field">
                                                    <label for="currentPassword">Password Lama</label>
                                                    <div class="pf-pw"><input type="password" name="current_password" class="form-control" id="currentPassword" placeholder="Password saat ini" required><button type="button" class="pf-pw-toggle" data-target="currentPassword" title="Tampilkan / sembunyikan"><i class="fas fa-eye"></i></button></div>
                                                </div>
                                                <div class="pf-field">
                                                    <label for="newPassword">Password Baru</label>
                                                    <div class="pf-pw"><input type="password" name="new_password" class="form-control" id="newPassword" placeholder="Minimal 6 karakter" required><button type="button" class="pf-pw-toggle" data-target="newPassword" title="Tampilkan / sembunyikan"><i class="fas fa-eye"></i></button></div>
                                                </div>
                                                <div class="pf-field">
                                                    <label for="confirmPassword">Konfirmasi Password Baru</label>
                                                    <div class="pf-pw"><input type="password" name="new_password_confirm" class="form-control" id="confirmPassword" placeholder="Ulangi password baru" required><button type="button" class="pf-pw-toggle" data-target="confirmPassword" title="Tampilkan / sembunyikan"><i class="fas fa-eye"></i></button></div>
                                                </div>
                                                <p class="pf-note"><i class="fas fa-info-circle mr-1"></i> Setelah password diubah, Anda tetap masuk di sesi ini; perangkat lain perlu login ulang.</p>
                                            </div>
                                            <div class="pf-card-foot">
                                                <button type="submit" class="btn btn-warning"><i class="fas fa-key mr-1"></i> Ubah Password</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab: Visualisasi Data -->
                            <div class="pf-pane" data-ppane="data">
                                <div class="pf-charts">
                                    <div class="pf-chart-card span2">
                                        <div class="pf-chart-title"><i class="fas fa-chart-bar"></i> Piramida Penduduk (Kelompok Umur)</div>
                                        <div class="pf-chart-box"><div id="pfChartPiramida" style="height:360px;"></div></div>
                                    </div>
                                    <div class="pf-chart-card">
                                        <div class="pf-chart-title"><i class="fas fa-graduation-cap"></i> Tingkat Pendidikan KK</div>
                                        <div class="pf-chart-box"><div id="pfChartPendidikan" style="height:320px;"></div></div>
                                    </div>
                                    <div class="pf-chart-card">
                                        <div class="pf-chart-title"><i class="fas fa-heart"></i> Status Perkawinan KK</div>
                                        <div class="pf-chart-box"><div id="pfChartKawin" style="height:320px;"></div></div>
                                    </div>
                                    <div class="pf-chart-card span2">
                                        <div class="pf-chart-title"><i class="fas fa-briefcase"></i> Jenis Pekerjaan KK</div>
                                        <div class="pf-chart-box"><div id="pfChartPekerjaan" style="height:340px;"></div></div>
                                    </div>
                                    <div class="pf-chart-card">
                                        <div class="pf-chart-title"><i class="fas fa-id-card-alt"></i> Kepemilikan Dokumen Adminduk</div>
                                        <div class="pf-chart-box"><div id="pfChartDokumen" style="height:320px;"></div></div>
                                    </div>
                                    <div class="pf-chart-card">
                                        <div class="pf-chart-title"><i class="fas fa-notes-medical"></i> Cakupan JKN / BPJS</div>
                                        <div class="pf-chart-box"><div id="pfChartBPJS" style="height:320px;"></div></div>
                                    </div>
                                    <div class="pf-chart-card span2">
                                        <div class="pf-chart-title"><i class="fas fa-users-cog"></i> Kelompok Khusus (Balita · Remaja · Lansia · PUS)</div>
                                        <div class="pf-chart-box"><div id="pfChartKelompok" style="height:300px;"></div></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab: Data Kecamatan -->
                            <?php if (isset($kec)): ?>
                                <div class="pf-pane <?= $kecActive ? 'active' : '' ?>" data-ppane="kecamatan">
                                    <?= $this->include('auth/profile_kecamatan') ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>

                <!-- ===== Sidebar ringkasan ===== -->
                <div class="col-lg-4 pf-side">
                    <div class="pf-card">
                        <div class="pf-card-head"><span class="ico" style="background:#16a34a;"><i class="fas fa-clipboard-check"></i></span> Cakupan Pelaporan</div>
                        <div class="pf-card-body">
                            <div class="d-flex justify-content-between align-items-baseline">
                                <span class="text-muted" style="font-size:.82rem;"><?= esc($scopeLabel) ?></span>
                                <span style="font-weight:700; font-size:1.15rem;"><?= $covPersen ?>%</span>
                            </div>
                            <div class="pf-bullet-track"><div class="pf-bullet-fill <?= $covPersen < 100 ? 'warn' : '' ?>" style="width:<?= $covPersen ?>%;"></div></div>
                            <div class="d-flex justify-content-between" style="font-size:.8rem; color:var(--pf-muted);">
                                <span><i class="fas fa-check-circle text-success mr-1"></i><?= number_format($covLapor) ?> desa lapor</span>
                                <span><?= number_format($covTotal) ?> total desa</span>
                            </div>
                            <?php if (($cov['total_kecamatan'] ?? 0) > 0): ?>
                                <div style="font-size:.8rem; color:var(--pf-muted); margin-top:.4rem;"><i class="fas fa-map-marker-alt mr-1"></i><?= number_format((int)$cov['kecamatan_lapor']) ?> / <?= number_format((int)$cov['total_kecamatan']) ?> kecamatan melapor</div>
                            <?php endif; ?>
                            <?php if ($periodeLabel): ?>
                                <p class="pf-note"><i class="fas fa-clock mr-1"></i>Periode utama: <strong><?= esc($periodeLabel) ?></strong></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="pf-card">
                        <div class="pf-card-head"><span class="ico" style="background:#7c3aed;"><i class="fas fa-chart-simple"></i></span> Ringkasan Kependudukan</div>
                        <div class="pf-card-body">
                            <ul class="pf-facts">
                                <li><span class="lbl"><i class="fas fa-venus-mars"></i> Rasio L : P</span><span class="val"><?= $sexRatio === '—' ? '—' : $sexRatio . ' : 100' ?></span></li>
                                <li><span class="lbl"><i class="fas fa-child"></i> Balita</span><span class="val"><?= number_format($balita) ?> <small class="text-muted">(<?= $pct($balita, $jiwa) ?>)</small></span></li>
                                <li><span class="lbl"><i class="fas fa-blind"></i> Lansia</span><span class="val"><?= number_format($lansia) ?> <small class="text-muted">(<?= $pct($lansia, $jiwa) ?>)</small></span></li>
                                <li><span class="lbl"><i class="fas fa-people-arrows"></i> Pasangan Usia Subur</span><span class="val"><?= number_format($pus) ?></span></li>
                                <li><span class="lbl"><i class="fas fa-pills"></i> Peserta KB Aktif</span><span class="val"><?= number_format($kbAktif) ?> <small class="text-muted">(<?= $pct($kbAktif, $pus) ?> PUS)</small></span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.zingchart.com/zingchart.min.js"></script>
<script>
(function () {
    // ---- Tab switching ----
    var tabs  = document.querySelectorAll('.pf-tab');
    var panes = document.querySelectorAll('.pf-pane');
    var chartsDone = false;
    function renderCharts() { if (!chartsDone) { chartsDone = true; window.pfRenderCharts && window.pfRenderCharts(); } }
    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            tabs.forEach(function (x) { x.classList.remove('active'); });
            t.classList.add('active');
            var name = t.getAttribute('data-ptab');
            panes.forEach(function (p) { p.classList.toggle('active', p.getAttribute('data-ppane') === name); });
            if (name === 'data') { setTimeout(renderCharts, 30); }
        });
    });

    // ---- Password show/hide ----
    document.querySelectorAll('.pf-pw-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-target'));
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
        });
    });

    // ---- Data (dari server, sudah ter-scope) ----
    var D = {
        ageLabels: <?= json_encode($chart['ageLabels'] ?? []) ?>,
        piramidaL: <?= json_encode(array_map('intval', $chart['piramidaL'] ?? [])) ?>,
        piramidaP: <?= json_encode(array_map('intval', $chart['piramidaP'] ?? [])) ?>,
        pendidikan: <?= json_encode($chart['pendidikan'] ?? []) ?>,
        pekerjaan: <?= json_encode($chart['pekerjaan'] ?? []) ?>,
        kawin: <?= json_encode($chart['status_kawin'] ?? []) ?>,
        dokumen: <?= json_encode($chart['dokumen'] ?? []) ?>,
        bpjs: <?= json_encode($chart['jkn_bpjs'] ?? []) ?>,
        totals: <?= json_encode(['balita'=>(int)($t['balita'] ?? 0),'remaja'=>(int)($t['remaja'] ?? 0),'lansia'=>(int)($t['lansia'] ?? 0),'pus'=>(int)($t['pus'] ?? 0)]) ?>
    };

    window.pfRenderCharts = function () {
        if (typeof zingchart === 'undefined') { setTimeout(window.pfRenderCharts, 120); return; }
        // Hancurkan chart lama dulu agar palet tema benar-benar diterapkan ulang
        // (ZingChart tidak memperbarui warna teks/grid saat render pada id sama).
        ['pfChartPiramida','pfChartPendidikan','pfChartKawin','pfChartPekerjaan','pfChartDokumen','pfChartBPJS','pfChartKelompok'].forEach(function (id) {
            try { zingchart.exec(id, 'destroy'); } catch (e) {}
        });
        var isDark = document.body.classList.contains('dark-mode');
        var TEXT = isDark ? '#e2e8f0' : '#334155';
        var GRID = isDark ? 'rgba(148,163,184,.22)' : 'rgba(100,116,139,.16)';
        var MUTED = isDark ? '#94a3b8' : '#64748b';
        var BG = 'transparent';
        var FONT = { 'font-family': 'inherit', 'font-size': '12px', 'font-color': TEXT };
        var TIP  = { 'font-color': '#fff', 'background-color': '#1e293b', 'border-radius': '5px', padding: '6px' };
        var C = ['#2563eb','#16a34a','#f59e0b','#0d9488','#7c3aed','#dc2626','#0891b2','#4f46e5'];
        var maleNeg = D.piramidaL.map(function (v) { return -v; });

        // 1. Piramida
        zingchart.render({ id:'pfChartPiramida', height:'100%', width:'100%', data:{
            type:'hbar', 'background-color':BG, stacked:true, title:{visible:false},
            plot:{ animation:{effect:2,speed:600}, 'bar-width':'82%', tooltip:Object.assign({text:'%t Umur %scale-key-text: %node-value orang'},TIP) },
            'scale-x':{ values:D.ageLabels, item:Object.assign({},FONT), guide:{'line-color':GRID} },
            'scale-y':{ item:Object.assign({},FONT), guide:{'line-color':GRID}, format:'%v' },
            legend:{ layout:'x2','background-color':'none','border-width':0, item:Object.assign({},FONT) },
            series:[
                { text:'Laki-laki', values:maleNeg, 'background-color':'#2563eb','legend-marker':{'background-color':'#2563eb'} },
                { text:'Perempuan', values:D.piramidaP, 'background-color':'#db2777','legend-marker':{'background-color':'#db2777'} }
            ]
        }});

        // 2. Pendidikan (pie)
        var pendL = Object.keys(D.pendidikan), pendV = Object.values(D.pendidikan).map(Number);
        zingchart.render({ id:'pfChartPendidikan', height:'100%', width:'100%', data:{
            type:'pie','background-color':BG, title:{visible:false},
            plot:{ 'value-box':{text:'%v','font-size':'10px','font-color':'#fff',placement:'in'}, tooltip:Object.assign({text:'%t: %v KK (%npv%)'},TIP), animation:{effect:4,speed:600}, slice:72 },
            legend:{ layout:'x3','background-color':'none','border-width':0, item:Object.assign({},FONT) },
            series: pendV.map(function(v,i){ return { text:pendL[i], values:[v], 'background-color':C[i%C.length] }; })
        }});

        // 3. Status Kawin (ring)
        var kwL = Object.keys(D.kawin), kwV = Object.values(D.kawin).map(Number);
        zingchart.render({ id:'pfChartKawin', height:'100%', width:'100%', data:{
            type:'ring','background-color':BG, title:{visible:false},
            plot:{ 'value-box':{text:'%npv%','font-size':'10px','font-color':'#fff',placement:'out'}, tooltip:Object.assign({text:'%t: %v KK (%npv%)'},TIP), animation:{effect:4,speed:600}, slice:62 },
            legend:{ layout:'x2','background-color':'none','border-width':0, item:Object.assign({},FONT) },
            series: kwV.map(function(v,i){ return { text:kwL[i], values:[v], 'background-color':C[(i+2)%C.length] }; })
        }});

        // 4. Pekerjaan (hbar)
        var pkL = Object.keys(D.pekerjaan), pkV = Object.values(D.pekerjaan).map(Number);
        zingchart.render({ id:'pfChartPekerjaan', height:'100%', width:'100%', data:{
            type:'hbar','background-color':BG, title:{visible:false},
            plot:{ 'background-color':'#16a34a','border-radius':'3px', animation:{effect:2,speed:500}, 'value-box':{text:'%v','font-size':'10px','font-color':TEXT,placement:'top-out'}, tooltip:Object.assign({text:'%t: %v KK'},TIP) },
            'scale-x':{ values:pkL, item:Object.assign({},FONT), guide:{'line-color':GRID} },
            'scale-y':{ item:Object.assign({},FONT), guide:{'line-color':GRID} },
            series:[{ text:'Jumlah KK', values:pkV }]
        }});

        // 5. Dokumen (hbar)
        var dkL = ['KTP-el','Akta Lahir','Akta Nikah','KK Fisik'];
        var dkV = ['ktp_elektronik','akta_lahir','akta_nikah','kk_fisik'].map(function(k){ return Number(D.dokumen[k]||0); });
        zingchart.render({ id:'pfChartDokumen', height:'100%', width:'100%', data:{
            type:'hbar','background-color':BG, title:{visible:false},
            plot:{ 'background-color':'#0d9488','border-radius':'3px', animation:{effect:2,speed:500}, 'value-box':{text:'%v','font-size':'10px','font-color':TEXT,placement:'top-out'}, tooltip:Object.assign({text:'%t: %v orang'},TIP) },
            'scale-x':{ values:dkL, item:Object.assign({},FONT), guide:{'line-color':GRID} },
            'scale-y':{ item:Object.assign({},FONT), guide:{'line-color':GRID} },
            series:[{ text:'Pemilik Dokumen', values:dkV }]
        }});

        // 6. JKN/BPJS (ring)
        var bpL = Object.keys(D.bpjs), bpV = Object.values(D.bpjs).map(Number);
        zingchart.render({ id:'pfChartBPJS', height:'100%', width:'100%', data:{
            type:'ring','background-color':BG, title:{visible:false},
            plot:{ 'value-box':{text:'%npv%','font-size':'10px','font-color':'#fff',placement:'out'}, tooltip:Object.assign({text:'%t: %v orang (%npv%)'},TIP), animation:{effect:4,speed:600}, slice:66 },
            legend:{ layout:'x1','background-color':'none','border-width':0, item:Object.assign({},FONT) },
            series: bpV.map(function(v,i){ return { text:bpL[i], values:[v], 'background-color':[C[6],C[3],C[2]][i%3] }; })
        }});

        // 7. Kelompok khusus (bar)
        zingchart.render({ id:'pfChartKelompok', height:'100%', width:'100%', data:{
            type:'bar','background-color':BG, title:{visible:false},
            plot:{ 'bar-width':'46%','border-radius':'3px', animation:{effect:5,speed:500}, 'value-box':{text:'%v','font-size':'11px','font-color':TEXT,placement:'top'}, tooltip:Object.assign({text:'%t: %v orang'},TIP) },
            'scale-x':{ values:['Balita','Remaja','Lansia','PUS'], item:Object.assign({},FONT), guide:{'line-color':GRID} },
            'scale-y':{ item:Object.assign({},FONT), guide:{'line-color':GRID} },
            series:[{ text:'Jumlah', values:[D.totals.balita,D.totals.remaja,D.totals.lansia,D.totals.pus],
                      'background-color':'#2563eb' }]
        }});
    };

    document.addEventListener('DOMContentLoaded', function(){
        // Jika tab Data sudah aktif (mis. dipaksa), render setelah load.
        var active = document.querySelector('.pf-tab.active');
        if (active && active.getAttribute('data-ptab') === 'data') { setTimeout(renderCharts, 60); }

        // Re-render chart saat tema berubah — setup SETELAH tema awal diterapkan.
        var lastDark = document.body.classList.contains('dark-mode');
        try {
            new MutationObserver(function () {
                var isDark = document.body.classList.contains('dark-mode');
                if (isDark !== lastDark) {
                    lastDark = isDark;
                    if (chartsDone && window.pfRenderCharts) { setTimeout(window.pfRenderCharts, 60); }
                }
            }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
        } catch (e) {}
    });
})();
</script>
<?= $this->endSection() ?>
