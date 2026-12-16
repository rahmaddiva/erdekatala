<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panduan Integrasi API - Erdekatala</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@300;400;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{
    --ink:#0a2a4a; --ink-2:#103a5c; --primary:#005bac;
    --paper:#f6f8fb; --paper-2:#ffffff; --line:#dbe4ef;
    --muted:#5b6b7f; --code-bg:#0d2137; --green:#1f8a70; --amber:#b7791f; --red:#c0392b;
}
html{scroll-padding-top:84px;}
body{background:var(--paper);font-family:"Source Sans 3",sans-serif;color:var(--ink);font-size:16px;line-height:1.65;}
code{font-family:"JetBrains Mono",monospace;font-size:.86em;background:rgba(0,91,172,.07);padding:.1em .35em;border-radius:4px;color:var(--ink-2);}
pre{position:relative;background:var(--code-bg);border-radius:10px;padding:18px 20px;margin:14px 0 18px;overflow-x:auto;}
pre code{background:transparent;padding:0;color:#dbe9f7;font-size:.85rem;line-height:1.6;}
pre .hljs{background:transparent;padding:0;}
.copy-btn{position:absolute;top:8px;right:8px;background:rgba(255,255,255,.12);color:#dbe9f7;border:1px solid rgba(255,255,255,.25);border-radius:6px;font-size:.72rem;font-weight:600;padding:4px 10px;cursor:pointer;}
.copy-btn:hover{background:rgba(255,255,255,.25);}

/* --- Topbar --- */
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

/* --- Layout: sidebar | konten 760 | rail --- */
.docs-wrap{max-width:1320px;margin:0 auto;padding:28px 20px 8px;display:grid;grid-template-columns:250px minmax(0,760px);gap:40px;justify-content:center;}
@media(min-width:1280px){.docs-wrap{grid-template-columns:250px minmax(0,760px) 200px;}}
.docs-side{position:sticky;top:84px;align-self:start;max-height:calc(100vh - 104px);overflow-y:auto;}
.docs-side .grp{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin:16px 0 6px;}
.docs-side .grp:first-child{margin-top:0;}
.docs-side .nav-link{color:#41546b;padding:5px 10px;border-left:2px solid transparent;font-size:.9rem;font-weight:500;border-radius:0 6px 6px 0;}
.docs-side .nav-link:hover,.docs-side .nav-link.active{color:var(--primary);border-left-color:var(--primary);background:rgba(0,91,172,.06);}
.docs-rail{position:sticky;top:84px;align-self:start;font-size:.82rem;}
.docs-rail .grp{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin-bottom:8px;}
.docs-rail a{display:block;color:var(--muted);padding:3px 0;text-decoration:none;}
.docs-rail a:hover,.docs-rail a.active{color:var(--primary);}
@media(max-width:1279px){.docs-rail{display:none;}}
@media(max-width:767px){
    .docs-wrap{grid-template-columns:minmax(0,1fr);gap:18px;padding:18px 14px 4px;}
    .docs-side{position:static;max-height:none;}
    .docs-side nav{flex-direction:row!important;overflow-x:auto;flex-wrap:nowrap;padding-bottom:6px;}
    .docs-side .nav-link{white-space:nowrap;border-left:0;border-bottom:2px solid transparent;border-radius:6px;}
    .docs-side .nav-link.active{border-bottom-color:var(--primary);}
    .docs-brand .t2{display:none;}
    .docs-topnav a.lbl{display:none;}
}

/* --- Konten --- */
.docs-main{min-width:0;}
.docs-lead{font-size:1.08rem;color:var(--muted);margin:0 0 24px;}
.step-card{background:transparent;border:0;border-top:1px solid var(--line);padding:28px 0 4px;margin:0 0 8px;scroll-margin-top:84px;}
.step-card:first-of-type{border-top:0;padding-top:4px;}
.step-card .card-header{background:transparent;border:0;padding:0 0 12px;display:flex;align-items:center;gap:12px;}
.step-card .card-header h5{margin:0;font-weight:700;font-size:1.32rem;color:var(--ink);letter-spacing:-.01em;}
.step-badge{background:var(--primary);color:#fff;width:30px;height:30px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:.88rem;flex-shrink:0;}
.step-card .card-body{padding:0;}
.step-card p{margin-bottom:12px;}

.callout{border:1px solid var(--line);border-left:4px solid var(--primary);border-radius:8px;padding:12px 16px;font-size:.92rem;margin:14px 0 18px;background:rgba(0,91,172,.05);}
.callout-warn{border-left-color:var(--amber);background:rgba(183,121,31,.07);}
.callout i{margin-right:8px;color:var(--primary);}
.callout-warn i{color:var(--amber);}
.base-url-box,.key-box{background:var(--paper-2);border:1px solid var(--line);border-radius:8px;padding:12px 16px;font-size:.9rem;margin-bottom:14px;}
.base-url-box code,.key-box code{background:transparent;padding:0;}
.key-box code{word-break:break-all;}

.table-wrap{overflow-x:auto;margin-bottom:6px;}
.docs-table{width:100%;border-collapse:collapse;font-size:.9rem;margin-bottom:14px;}
.docs-table th{font-size:.74rem;text-transform:uppercase;letter-spacing:.04em;color:var(--muted);text-align:left;padding:9px 12px;border-bottom:2px solid var(--line);white-space:nowrap;}
.docs-table td{padding:9px 12px;border-bottom:1px solid var(--line);vertical-align:top;}
.badge{display:inline-block;font-size:.72rem;font-weight:700;padding:2px 9px;border-radius:999px;color:#fff;letter-spacing:.03em;}
.badge-get,.badge-200{background:var(--green);}
.badge-401{background:var(--amber);}
.badge-403,.badge-429,.badge-422{background:var(--red);}

.nav-lang{border-bottom:1px solid var(--line);gap:4px;margin-bottom:0!important;}
.nav-lang .nav-link{color:var(--muted);font-weight:600;font-size:.86rem;border:1px solid transparent;border-bottom:0;border-radius:8px 8px 0 0;padding:7px 14px;}
.nav-lang .nav-link.active{background:var(--code-bg);color:#fff;border-color:var(--code-bg);}
.tab-content{border:1px solid var(--line);border-top:0;border-radius:0 0 10px 10px;padding:14px;background:#fff;}
.tab-content pre{margin:0;}
.step-card .btn-primary{background:var(--primary);border-color:var(--primary);color:#fff;font-weight:600;border-radius:8px;padding:9px 18px;}
.step-card .btn-primary:hover{background:#004a8c;}
.guide-cta{display:flex;gap:12px;flex-wrap:wrap;padding:26px 0 8px;border-top:1px solid var(--line);margin-top:22px;}
.guide-cta .btn{border-radius:8px;font-weight:600;padding:9px 18px;}
.guide-cta .btn-cta{background:var(--primary);color:#fff;border:1px solid var(--primary);}
.guide-cta .btn-cta:hover{background:#004a8c;}
.guide-cta .btn-ghost{background:transparent;color:var(--primary);border:1px solid var(--line);}
.guide-footer{background:var(--ink);color:rgba(255,255,255,.6);text-align:center;padding:24px 16px;font-size:.85rem;border-top:3px solid var(--primary);line-height:1.8;margin-top:36px;}
.guide-footer a{color:#7db8ec;text-decoration:none;font-weight:600;}
.guide-footer a:hover{text-decoration:underline;}
body.dark-mode{--line:#26364f;}
</style>
</head>
<body>

<header class="docs-topbar">
  <div class="docs-topbar-inner">
    <a class="docs-brand" href="/">
      <img src="/assets/dist/img/erdekatala.png" alt="Erdekatala">
      <span><span class="t1">Erdekatala</span><br><span class="t2">Panduan Integrasi API</span></span>
    </a>
    <nav class="docs-topnav">
      <a class="lbl" href="/api/docs"><i class="fas fa-book mr-1"></i>Dokumentasi</a>
      <a class="lbl" href="/api/guide">Panduan</a>
      <a class="cta" href="/api/register"><i class="fas fa-key mr-1"></i>Dapatkan API Key</a>
    </nav>
  </div>
</header>

<div class="docs-wrap">
<aside class="docs-side">
<div class="grp">Mulai Cepat</div>
<nav class="nav flex-column" id="sidebar-nav">
<a class="nav-link" href="#step1">1. Dapatkan API Key</a>
<a class="nav-link" href="#step2">2. Base URL dan Endpoint</a>
</nav>
<div class="grp">Contoh Kode</div>
<nav class="nav flex-column" id="sidebar-nav2">
<a class="nav-link" href="#step3">3. Contoh PHP</a>
<a class="nav-link" href="#step4">4. Contoh JavaScript</a>
<a class="nav-link" href="#step5">5. Contoh Python</a>
<a class="nav-link" href="#step6">6. Contoh React</a>
<a class="nav-link" href="#step7">7. Contoh Vue.js</a>
</nav>
<div class="grp">Referensi</div>
<nav class="nav flex-column" id="sidebar-nav3">
<a class="nav-link" href="#step8">8. Error Handling</a>
</nav>
</aside>

<main class="docs-main">
<p class="docs-lead">Panduan lengkap mengambil dan menampilkan data kependudukan Tanah Laut ke website Anda — delapan langkah dari pendaftaran API key sampai penanganan error.</p>


<div class="step-card card" id="step1">
<div class="card-header"><span class="step-badge">1</span><h5>Dapatkan API Key</h5></div>
<div class="card-body">
<p>Sebelum menggunakan API, daftarkan diri untuk mendapatkan API key gratis dengan limit <strong>1000 request/hari</strong>.</p>
<ol>
<li>Buka halaman <a href="/api/register" target="_blank"><strong>/api/register</strong></a></li>
<li>Isi nama, email, dan label key Anda</li>
<li>Salin API key yang muncul dan simpan dengan aman</li>
</ol>
<div class="key-box">
<strong>Contoh API Key:</strong><br>
<code>a1b2c3d4e5f6a1b2c3d4e5f6a1b2c3d4e5f6a1b2c3d4e5f6a1b2c3d4e5f6a1b2</code>
</div>
<div class="callout callout-warn">
<i class="fas fa-exclamation-triangle mr-2"></i>API key hanya ditampilkan sekali. Jangan simpan di kode yang bersifat publik (GitHub, dll).
</div>
</div>
</div>

<div class="step-card card" id="step2">
<div class="card-header"><span class="step-badge">2</span><h5>Base URL dan Endpoint</h5></div>
<div class="card-body">
<div class="base-url-box mb-3"><strong>Base URL:</strong> https://erdekatala.test/api/v1</div>
<div class="table-wrap"><table class="docs-table">
<thead><tr><th>Method</th><th>Endpoint</th><th>Keterangan</th></tr></thead>
<tbody>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/kecamatan</code></td><td>Daftar semua kecamatan</td></tr>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/desa?id_kecamatan=1</code></td><td>Daftar desa (filter opsional)</td></tr>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/laporan</code></td><td>Data agregat per Desa (paginasi)</td></tr>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/laporan/rekap/kecamatan</code></td><td>Rekap total per kecamatan</td></tr>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/laporan/rekap/desa?id_kecamatan=1</code></td><td>Rekap per desa</td></tr>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/map/kecamatan</code></td><td><strong>PUBLIK (tanpa API key)</strong> &mdash; FeatureCollection GeoJSON batas kecamatan + indikator statistik gabungan (untuk peta tematik/choropleth)</td></tr>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/map/desa?id_kecamatan=1</code></td><td><strong>PUBLIK (tanpa API key)</strong> &mdash; FeatureCollection GeoJSON batas desa + indikator statistik gabungan (filter kecamatan opsional)</td></tr>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/bkkbn/krs?tahun=2026</code></td><td>Cermin Monitoring KRS BKKBN per kecamatan (cache 30 menit; <strong>bukan data Erdekatala</strong>)</td></tr>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/bkkbn/dallap?tahun=2026&amp;bulan=8</code></td><td>Cermin Rekap Bangga Kencana BKKBN per kecamatan (cache 30 menit; <strong>bukan data Erdekatala</strong>)</td></tr>
<tr><td><span class="badge badge-get">GET</span></td><td><code>/bkkbn/yankb?report=Tabel1&amp;tahun=2026&amp;bulan=8</code></td><td>Cermin YanKB BKKBN Tabel1/Tabel21 per kecamatan (cache 30 menit; <strong>bukan data Erdekatala</strong>)</td></tr>
</tbody>
</table></div>
<div class="callout callout-info">
<i class="fas fa-map mr-2"></i>Endpoint <code>/map/kecamatan</code> dan <code>/map/desa</code> bersifat <strong>publik &mdash; tidak memerlukan API key</strong> dan tidak dihitung dalam kuota harian. Keduanya mengembalikan FeatureCollection GeoJSON (<code>Content-Type: application/geo+json</code>) dengan indikator statistik gabungan (jiwa, KK, pendidikan, pekerjaan, JKN, dokumen, status kawin, umur, KB &amp; PUS) di <code>properties</code> tiap feature, siap dipakai langsung dengan Leaflet <code>L.geoJSON()</code>.
</div>
<p class="mb-1"><strong>Cara kirim API key (pilih salah satu):</strong></p>
<div class="row">
<div class="col-md-6">
<div class="key-box"><strong>Header (direkomendasikan):</strong><br><code>Authorization: Bearer YOUR_API_KEY</code></div>
</div>
<div class="col-md-6">
<div class="key-box"><strong>Query Parameter:</strong><br><code>?api_key=YOUR_API_KEY</code></div>
</div>
</div>
</div>
</div>

<div class="step-card card" id="step3">
<div class="card-header"><span class="step-badge">3</span><h5>Contoh PHP</h5></div>
<div class="card-body">
<ul class="nav nav-tabs nav-lang mb-3" id="phpTab">
<li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#php-curl">cURL</a></li>
<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#php-guzzle">Guzzle</a></li>
<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#php-display">Tampilkan di Halaman</a></li>
</ul>
<div class="tab-content">
<div class="tab-pane active" id="php-curl">
<pre><code class="language-php">&lt;?php
define('API_KEY', 'YOUR_API_KEY');
define('API_BASE', 'https://erdekatala.test/api/v1');

function apiGet(string $endpoint, array $params = []): array {
    $url = API_BASE . $endpoint;
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER =&gt; true,
        CURLOPT_HTTPHEADER     =&gt; ['Authorization: Bearer ' . API_KEY],
        CURLOPT_TIMEOUT        =&gt; 10,
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true) ?? [];
}

// Ambil daftar kecamatan
$kecamatan = apiGet('/kecamatan');
print_r($kecamatan);

// Ambil rekap per kecamatan
$rekap = apiGet('/laporan/rekap/kecamatan');
print_r($rekap);
?&gt;</code></pre>
</div>
<div class="tab-pane" id="php-guzzle">
<pre><code class="language-php">&lt;?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;

$client = new Client([
    'base_uri' =&gt; 'https://erdekatala.test/api/v1/',
    'headers'  =&gt; ['Authorization' =&gt; 'Bearer YOUR_API_KEY'],
    'timeout'  =&gt; 10,
]);

// Ambil kecamatan
$res  = $client-&gt;get('kecamatan');
$data = json_decode($res-&gt;getBody(), true);

foreach ($data['data'] as $kec) {
    echo $kec['nama_kecamatan'] . PHP_EOL;
}

// Ambil laporan dengan filter
$res  = $client-&gt;get('laporan', ['query' =&gt; ['id_kecamatan' =&gt; 1, 'tahun' =&gt; 2025]]);
$data = json_decode($res-&gt;getBody(), true);
echo "Total data: " . $data['total'];
?&gt;</code></pre>
</div>
<div class="tab-pane" id="php-display">
<pre><code class="language-php">&lt;?php
// Ambil dan tampilkan rekap kecamatan dalam tabel HTML
define('API_KEY', 'YOUR_API_KEY');
define('API_BASE', 'https://erdekatala.test/api/v1');

$ch = curl_init(API_BASE . '/laporan/rekap/kecamatan');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . API_KEY]);
$data = json_decode(curl_exec($ch), true);
curl_close($ch);
?&gt;
&lt;table&gt;
  &lt;thead&gt;
    &lt;tr&gt;&lt;th&gt;Kecamatan&lt;/th&gt;&lt;th&gt;Total Jiwa&lt;/th&gt;&lt;th&gt;Total KK&lt;/th&gt;&lt;/tr&gt;
  &lt;/thead&gt;
  &lt;tbody&gt;
    &lt;?php foreach ($data['data'] as $row): ?&gt;
    &lt;tr&gt;
      &lt;td&gt;&lt;?= htmlspecialchars($row['nama_kecamatan']) ?&gt;&lt;/td&gt;
      &lt;td&gt;&lt;?= number_format($row['total_jiwa']) ?&gt;&lt;/td&gt;
      &lt;td&gt;&lt;?= number_format($row['total_kk']) ?&gt;&lt;/td&gt;
    &lt;/tr&gt;
    &lt;?php endforeach; ?&gt;
  &lt;/tbody&gt;
&lt;/table&gt;</code></pre>
</div>
</div>
</div>
</div>

<div class="step-card card" id="step4">
<div class="card-header"><span class="step-badge">4</span><h5>Contoh JavaScript (Vanilla / jQuery)</h5></div>
<div class="card-body">
<ul class="nav nav-tabs nav-lang mb-3" id="jsTab">
<li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#js-fetch">Fetch API</a></li>
<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#js-jquery">jQuery Ajax</a></li>
</ul>
<div class="tab-content">
<div class="tab-pane active" id="js-fetch">
<pre><code class="language-javascript">const API_KEY  = 'YOUR_API_KEY';
const API_BASE = 'https://erdekatala.test/api/v1';

async function apiGet(endpoint, params = {}) {
    const url = new URL(API_BASE + endpoint);
    Object.entries(params).forEach(([k, v]) =&gt; url.searchParams.set(k, v));

    const res = await fetch(url, {
        headers: { 'Authorization': 'Bearer ' + API_KEY }
    });

    if (!res.ok) throw new Error('API Error: ' + res.status);
    return res.json();
}

// Tampilkan daftar kecamatan ke tabel
async function loadKecamatan() {
    const data = await apiGet('/kecamatan');
    const tbody = document.querySelector('#tabelKecamatan tbody');
    tbody.innerHTML = data.data.map(k =&gt; `
        &lt;tr&gt;
            &lt;td&gt;${k.id_kecamatan}&lt;/td&gt;
            &lt;td&gt;${k.nama_kecamatan}&lt;/td&gt;
            &lt;td&gt;${k.kode_kecamatan}&lt;/td&gt;
        &lt;/tr&gt;
    `).join('');
}

// Tampilkan rekap dengan chart
async function loadRekap() {
    const data = await apiGet('/laporan/rekap/kecamatan');
    const labels = data.data.map(d =&gt; d.nama_kecamatan);
    const values = data.data.map(d =&gt; parseInt(d.total_jiwa));

    // Render ke Chart.js
    new Chart(document.getElementById('chartJiwa'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{ label: 'Total Jiwa', data: values, backgroundColor: '#005bac' }]
        }
    });
}

loadKecamatan();
loadRekap();</code></pre>
</div>
<div class="tab-pane" id="js-jquery">
<pre><code class="language-javascript">const API_KEY  = 'YOUR_API_KEY';
const API_BASE = 'https://erdekatala.test/api/v1';

// Ambil rekap kecamatan
$.ajax({
    url: API_BASE + '/laporan/rekap/kecamatan',
    headers: { 'Authorization': 'Bearer ' + API_KEY },
    success: function(data) {
        let html = '';
        $.each(data.data, function(i, row) {
            html += `&lt;tr&gt;
                &lt;td&gt;${row.nama_kecamatan}&lt;/td&gt;
                &lt;td&gt;${parseInt(row.total_jiwa).toLocaleString()}&lt;/td&gt;
                &lt;td&gt;${parseInt(row.total_kk).toLocaleString()}&lt;/td&gt;
            &lt;/tr&gt;`;
        });
        $('#tabelRekap tbody').html(html);
    },
    error: function(xhr) {
        console.error('Error:', xhr.responseJSON.message);
    }
});

// Ambil desa berdasarkan kecamatan
function loadDesa(idKecamatan) {
    $.ajax({
        url: API_BASE + '/desa',
        data: { api_key: API_KEY, id_kecamatan: idKecamatan },
        success: function(data) {
            console.log('Total desa:', data.total);
        }
    });
}</code></pre>
</div>
</div>
</div>
</div>

<div class="step-card card" id="step5">
<div class="card-header"><span class="step-badge">5</span><h5>Contoh Python</h5></div>
<div class="card-body">
<pre><code class="language-python">import requests

API_KEY  = "YOUR_API_KEY"
API_BASE = "https://erdekatala.test/api/v1"
HEADERS  = {"Authorization": f"Bearer {API_KEY}"}

def api_get(endpoint, params=None):
    url = API_BASE + endpoint
    res = requests.get(url, headers=HEADERS, params=params, timeout=10)
    res.raise_for_status()
    return res.json()

# Ambil semua kecamatan
kecamatan = api_get("/kecamatan")
for k in kecamatan["data"]:
    print(f"{k['kode_kecamatan']} - {k['nama_kecamatan']}")

# Ambil laporan dengan filter
laporan = api_get("/laporan", params={"id_kecamatan": 1, "tahun": 2025, "per_page": 50})
print(f"Total data: {laporan['total']}, Halaman: {laporan['pages']}")

# Simpan ke DataFrame (pandas)
import pandas as pd

rekap = api_get("/laporan/rekap/kecamatan")
df = pd.DataFrame(rekap["data"])
df["total_jiwa"] = df["total_jiwa"].astype(int)
df["total_kk"]   = df["total_kk"].astype(int)
print(df[["nama_kecamatan", "total_jiwa", "total_kk"]])
df.to_csv("rekap_kependudukan.csv", index=False)
print("Data disimpan ke rekap_kependudukan.csv")</code></pre>
</div>
</div>

<div class="step-card card" id="step6">
<div class="card-header"><span class="step-badge">6</span><h5>Contoh React</h5></div>
<div class="card-body">
<pre><code class="language-jsx">import { useState, useEffect } from "react";

const API_KEY  = process.env.REACT_APP_ERDEKATALA_KEY;
const API_BASE = "https://erdekatala.test/api/v1";

async function apiGet(endpoint, params = {}) {
    const url = new URL(API_BASE + endpoint);
    Object.entries(params).forEach(([k, v]) =&gt; url.searchParams.set(k, v));
    const res = await fetch(url, {
        headers: { Authorization: "Bearer " + API_KEY },
    });
    if (!res.ok) throw new Error(await res.text());
    return res.json();
}

export function TabelKecamatan() {
    const [data, setData]     = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError]   = useState(null);

    useEffect(() =&gt; {
        apiGet("/laporan/rekap/kecamatan")
            .then(r =&gt; setData(r.data))
            .catch(e =&gt; setError(e.message))
            .finally(() =&gt; setLoading(false));
    }, []);

    if (loading) return &lt;p&gt;Memuat data...&lt;/p&gt;;
    if (error)   return &lt;p style={{color:"red"}}&gt;Error: {error}&lt;/p&gt;;

    return (
        &lt;table&gt;
            &lt;thead&gt;&lt;tr&gt;&lt;th&gt;Kecamatan&lt;/th&gt;&lt;th&gt;Total Jiwa&lt;/th&gt;&lt;th&gt;Total KK&lt;/th&gt;&lt;/tr&gt;&lt;/thead&gt;
            &lt;tbody&gt;
                {data.map(row =&gt; (
                    &lt;tr key={row.nama_kecamatan}&gt;
                        &lt;td&gt;{row.nama_kecamatan}&lt;/td&gt;
                        &lt;td&gt;{parseInt(row.total_jiwa).toLocaleString()}&lt;/td&gt;
                        &lt;td&gt;{parseInt(row.total_kk).toLocaleString()}&lt;/td&gt;
                    &lt;/tr&gt;
                ))}
            &lt;/tbody&gt;
        &lt;/table&gt;
    );
}</code></pre>
<div class="callout callout-info">
<i class="fas fa-info-circle mr-2"></i>Simpan API key di file <code>.env</code>: <code>REACT_APP_ERDEKATALA_KEY=your_key_here</code>
</div>
</div>
</div>

<div class="step-card card" id="step7">
<div class="card-header"><span class="step-badge">7</span><h5>Contoh Vue.js</h5></div>
<div class="card-body">
<pre><code class="language-html">&lt;template&gt;
  &lt;div&gt;
    &lt;div v-if="loading"&gt;Memuat data...&lt;/div&gt;
    &lt;div v-else-if="error" class="error"&gt;{{ error }}&lt;/div&gt;
    &lt;table v-else&gt;
      &lt;thead&gt;&lt;tr&gt;&lt;th&gt;Kecamatan&lt;/th&gt;&lt;th&gt;Total Jiwa&lt;/th&gt;&lt;th&gt;Total KK&lt;/th&gt;&lt;/tr&gt;&lt;/thead&gt;
      &lt;tbody&gt;
        &lt;tr v-for="row in rekap" :key="row.nama_kecamatan"&gt;
          &lt;td&gt;{{ row.nama_kecamatan }}&lt;/td&gt;
          &lt;td&gt;{{ Number(row.total_jiwa).toLocaleString() }}&lt;/td&gt;
          &lt;td&gt;{{ Number(row.total_kk).toLocaleString() }}&lt;/td&gt;
        &lt;/tr&gt;
      &lt;/tbody&gt;
    &lt;/table&gt;
  &lt;/div&gt;
&lt;/template&gt;

&lt;script&gt;
export default {
  data() {
    return { rekap: [], loading: true, error: null };
  },
  async created() {
    try {
      const res = await fetch("https://erdekatala.test/api/v1/laporan/rekap/kecamatan", {
        headers: { Authorization: "Bearer " + import.meta.env.VITE_API_KEY }
      });
      const json = await res.json();
      this.rekap = json.data;
    } catch (e) {
      this.error = e.message;
    } finally {
      this.loading = false;
    }
  }
};
&lt;/script&gt;</code></pre>
<div class="callout callout-info">
<i class="fas fa-info-circle mr-2"></i>Untuk Vite/Vue 3: simpan di <code>.env</code> sebagai <code>VITE_API_KEY=your_key_here</code>
</div>
</div>
</div>

<div class="step-card card" id="step8">
<div class="card-header"><span class="step-badge">8</span><h5>Error Handling dan Response Code</h5></div>
<div class="card-body">
<div class="table-wrap"><table class="docs-table">
<thead><tr><th>HTTP Code</th><th>Arti</th><th>Solusi</th></tr></thead>
<tbody>
<tr><td><span class="badge badge-200">200</span></td><td>Berhasil</td><td>Data tersedia di field <code>data</code></td></tr>
<tr><td><span class="badge badge-401">401</span></td><td>API key tidak valid / tidak ada</td><td>Periksa API key dan cara pengiriman</td></tr>
<tr><td><span class="badge badge-403">403</span></td><td>API key dinonaktifkan</td><td>Hubungi admin atau daftar key baru</td></tr>
<tr><td><span class="badge badge-429">429</span></td><td>Limit harian tercapai</td><td>Tunggu hingga esok hari (reset tengah malam)</td></tr>
<tr><td><span class="badge badge-422">422</span></td><td>Parameter tidak lengkap</td><td>Periksa parameter yang wajib diisi</td></tr>
</tbody>
</table></div>
<pre><code class="language-javascript">// Contoh error handling lengkap
async function safeApiGet(endpoint, params = {}) {
    try {
        const url = new URL("https://erdekatala.test/api/v1" + endpoint);
        Object.entries(params).forEach(([k, v]) =&gt; url.searchParams.set(k, v));

        const res = await fetch(url, {
            headers: { "Authorization": "Bearer YOUR_API_KEY" }
        });

        const json = await res.json();

        if (!res.ok) {
            if (res.status === 429) alert("Kuota harian habis. Coba lagi besok.");
            else if (res.status === 401) alert("API key tidak valid.");
            else alert("Error: " + json.message);
            return null;
        }

        return json;
    } catch (err) {
        console.error("Network error:", err);
        return null;
    }
}</code></pre>
</div>
</div>

<div class="guide-cta">
<a href="/api/docs" class="btn btn-ghost"><i class="fas fa-book mr-1"></i>Lihat Dokumentasi Lengkap</a>
<a href="/api/register" class="btn btn-cta"><i class="fas fa-key mr-1"></i>Daftar API Key Gratis</a>
</div>

</main>

<aside class="docs-rail">
<div class="grp">Di halaman ini</div>
<nav id="rail-nav">
<a href="#step1">1. Dapatkan API Key</a>
<a href="#step2">2. Base URL dan Endpoint</a>
<a href="#step3">3. Contoh PHP</a>
<a href="#step4">4. Contoh JavaScript</a>
<a href="#step5">5. Contoh Python</a>
<a href="#step6">6. Contoh React</a>
<a href="#step7">7. Contoh Vue.js</a>
<a href="#step8">8. Error Handling</a>
</nav>
</aside>
</div>

<div class="guide-footer">
    Erdekatala &middot; Sistem Informasi Kependudukan Kabupaten Tanah Laut, Kalimantan Selatan<br>
    <a href="/api/docs">Dokumentasi</a> &middot; <a href="/api/guide">Panduan</a> &middot; <a href="/api/register">Daftar API Key</a> &middot; <a href="/">Beranda</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
<script>
hljs.highlightAll();

// Tombol Salin di setiap blok kode
document.querySelectorAll('pre').forEach(function (pre) {
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'copy-btn';
    btn.textContent = 'Salin';
    btn.addEventListener('click', function () {
        var code = pre.querySelector('code');
        navigator.clipboard.writeText(code ? code.innerText : pre.innerText).then(function () {
            btn.textContent = 'Tersalin';
            setTimeout(function () { btn.textContent = 'Salin'; }, 1600);
        });
    });
    pre.appendChild(btn);
});

// Scroll-spy: sidebar + rail kanan
var spyLinks = document.querySelectorAll('#sidebar-nav .nav-link, #sidebar-nav2 .nav-link, #sidebar-nav3 .nav-link, #rail-nav a');
var spySections = ['step1','step2','step3','step4','step5','step6','step7','step8']
    .map(function (id) { return document.getElementById(id); }).filter(Boolean);
window.addEventListener('scroll', function () {
    var current = null;
    spySections.forEach(function (sec) {
        if (sec.getBoundingClientRect().top <= 140) { current = sec.id; }
    });
    spyLinks.forEach(function (link) {
        link.classList.toggle('active', link.getAttribute('href') === '#' + current);
    });
}, { passive: true });
</script>

    <?= $this->setVar('variant', 'bg')->include('templates/theme_toggle') ?>
</body>
</html>
