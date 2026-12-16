<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar API Key - Erdekatala</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --ink:#0a2a4a; --ink-2:#103a5c;
            --primary:#005bac; --primary-d:#004a8c;
            --paper:#f6f8fb; --paper-2:#ffffff;
            --line:#dbe4ef; --muted:#5b6b7f;
        }
        body.dark-mode{--line:#26364f;}
        *{box-sizing:border-box;}
        body{background:var(--paper);font-family:"Source Sans 3",sans-serif;color:var(--ink);font-size:16px;}

        /* --- Topbar (selaras /api/guide & /api/docs) --- */
        .docs-topbar{position:sticky;top:0;z-index:1030;background:var(--ink);border-bottom:3px solid var(--primary);box-shadow:0 2px 10px rgba(6,24,44,.25);}
        .docs-topbar-inner{max-width:1320px;margin:0 auto;padding:0 20px;height:60px;display:flex;align-items:center;justify-content:space-between;gap:16px;}
        .docs-brand{display:flex;align-items:center;gap:12px;color:#fff;text-decoration:none;}
        .docs-brand:hover{color:#fff;text-decoration:none;}
        .docs-brand img{height:38px;width:auto;}
        .docs-brand .t1{font-weight:700;font-size:1rem;line-height:1.15;}
        .docs-brand .t2{font-size:.74rem;color:rgba(255,255,255,.65);line-height:1.15;}
        .docs-topnav{display:flex;gap:8px;align-items:center;}
        .docs-topnav a{color:rgba(255,255,255,.82);font-size:.88rem;font-weight:600;padding:7px 13px;border-radius:7px;text-decoration:none;white-space:nowrap;}
        .docs-topnav a:hover{background:rgba(255,255,255,.12);color:#fff;text-decoration:none;}
        .docs-topnav a.cta{background:var(--primary);color:#fff;}
        .docs-topnav a.cta:hover{background:#0073d6;}
        @media(max-width:767px){
            .docs-brand .t2{display:none;}
            .docs-topnav a.lbl{display:none;}
        }

        .register-shell{max-width:640px;margin:0 auto;padding:36px 20px 48px;}
        .register-card{
            background:var(--paper-2);border:1px solid var(--line);border-radius:12px;
            padding:34px 36px;
            box-shadow:0 1px 4px rgba(15,25,35,.07);
        }
        .register-card h1{color:var(--ink);font-size:1.45rem;font-weight:700;margin:0 0 4px;letter-spacing:-.01em;}
        .register-card p.sub{color:var(--muted);font-size:.92rem;margin:0 0 22px;}
        .register-card label{color:var(--ink);font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;margin-bottom:5px;}
        .register-card small{color:var(--muted);}
        .form-control{background:var(--paper);border:1px solid var(--line);color:var(--ink);border-radius:8px;padding:10px 14px;font-size:.95rem;}
        .form-control::placeholder{color:#93a5b8;}
        .form-control:focus{background:#fff;border-color:var(--primary);color:var(--ink);box-shadow:0 0 0 3px rgba(0,91,172,.12);}
        .btn-register{background:var(--primary);border:none;color:#fff;font-weight:600;padding:12px 28px;border-radius:8px;width:100%;font-size:1rem;transition:background .15s;}
        .btn-register:hover{background:var(--primary-d);color:#fff;}
        .btn-register:disabled{opacity:.6;cursor:not-allowed;}
        .info-box{background:rgba(0,91,172,.05);border:1px solid var(--line);border-left:4px solid var(--primary);border-radius:8px;padding:12px 16px;margin-bottom:22px;color:var(--ink);font-size:.9rem;}
        .alert-danger{background:rgba(0,91,172,.08);border:1px solid rgba(0,91,172,.25);color:var(--ink);}
        .back-links{display:flex;justify-content:space-between;gap:12px;margin-top:20px;}
        .back-link{color:var(--muted);font-size:.88rem;font-weight:600;text-decoration:none;}
        .back-link:hover{color:var(--primary);text-decoration:none;}

        .api-footer{
            background:var(--ink);color:rgba(255,255,255,.6);text-align:center;
            padding:24px 16px;font-size:.85rem;border-top:3px solid var(--primary);line-height:1.8;
        }
        .api-footer a{color:#7db8ec;text-decoration:none;font-weight:600;}
        .api-footer a:hover{text-decoration:underline;}
    </style>
</head>
<body>

<header class="api-header docs-topbar">
  <div class="docs-topbar-inner">
    <a class="docs-brand" href="/">
      <img src="/assets/dist/img/erdekatala.png" alt="Erdekatala">
      <span><span class="t1">Erdekatala Public API</span><br><span class="t2">Data Agregat Kependudukan Kabupaten Tanah Laut</span></span>
    </a>
    <nav class="docs-topnav">
      <a class="lbl" href="/api/docs">Dokumentasi</a>
      <a class="lbl" href="/api/guide">Panduan</a>
      <a class="lbl" href="/">Beranda</a>
    </nav>
  </div>
</header>

<main class="register-shell">
<div class="register-card">
    <h1>Daftar API Key</h1>
    <p class="sub">Gratis. 1000 request/hari. Akses semua data agregat kependudukan.</p>

    <div class="info-box">
        <i class="fas fa-info-circle mr-1"></i>
        API key akan ditampilkan <strong>sekali saja</strong> setelah pendaftaran. Simpan dengan baik.
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger py-2" style="font-size:0.85rem;">
            <ul class="mb-0 pl-3">
                <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="/api/register" id="formRegister">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="owner_name">Nama Lengkap *</label>
            <input type="text" id="owner_name" name="owner_name" class="form-control" placeholder="Budi Santoso"
                   value="<?= esc($old['owner_name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="owner_email">Email *</label>
            <input type="email" id="owner_email" name="owner_email" class="form-control" placeholder="email@contoh.com"
                   value="<?= esc($old['owner_email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="owner_org">Instansi / Organisasi</label>
            <input type="text" id="owner_org" name="owner_org" class="form-control" placeholder="Universitas / Pemerintah / dll (opsional)"
                   value="<?= esc($old['owner_org'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="label">Label API Key *</label>
            <input type="text" id="label" name="label" class="form-control" placeholder="Misal: Website Desa Kurau"
                   value="<?= esc($old['label'] ?? '') ?>" required>
            <small>Nama pengingat untuk key ini</small>
        </div>

        <button type="submit" class="btn btn-register mt-2" id="btnRegister">
            <i class="fas fa-paper-plane mr-2"></i> Buat API Key Gratis
        </button>
    </form>

    <div class="back-links">
        <a href="/api/docs" class="back-link"><i class="fas fa-arrow-left mr-1"></i> Dokumentasi API</a>
        <a href="/api/guide" class="back-link">Panduan Integrasi <i class="fas fa-arrow-right ml-1"></i></a>
    </div>
</div>
</main>

<footer class="api-footer">
    Erdekatala &middot; Sistem Informasi Kependudukan Kabupaten Tanah Laut, Kalimantan Selatan<br>
    <a href="/api/docs">Dokumentasi</a> &middot; <a href="/api/guide">Panduan</a> &middot; <a href="/api/register">Daftar API Key</a> &middot; <a href="/">Beranda</a>
</footer>

<script>
document.getElementById('formRegister')?.addEventListener('submit', function () {
    var btn = document.getElementById('btnRegister');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Membuat API Key…';
});
</script>
    <?= $this->setVar('variant', 'bg')->include('templates/theme_toggle') ?>
</body>
</html>
