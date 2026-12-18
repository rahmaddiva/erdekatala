# Panduan Deploy ERDEKATALA ke Hosting cPanel

Dokumen ini menjelaskan cara meng-upload aplikasi **ERDEKATALA** (CodeIgniter 4.6.5)
ke hosting cPanel. Paket deploy berisi:

> ## ⚠️ PAKET INI TIDAK MENYERTAKAN `.env`
>
> **Paket ini TIDAK menyertakan `.env`.** Konfigurasi lingkungan harus Anda
> **buat sendiri di server** (atau setel kredensial langsung di `app/Config/`).
> Tanpa salah satunya, aplikasi **tidak dapat menyambung ke database**.
> Lihat **[langkah 6](#6-konfigurasi-environment--kredensial-db)**:
> **Opsi 1 (disarankan)** — buat `.env` dari template `env`;
> **Opsi 2 (tanpa `.env`)** — edit `app/Config/Database.php` langsung.
>
> Yang **tetap disertakan** di paket: file template **`env`** (TANPA titik) sebagai
> contoh yang bisa disalin menjadi `.env`.

```
ci4_core/
├── app/            # kode aplikasi (Controllers, Models, Views, dst.)
├── public/         # SATU-SATUNYA folder yang boleh jadi webroot
│   ├── .htaccess
│   ├── index.php   # front controller
│   ├── assets/  geojson/  leaflet/  apisigajson/
│   └── ...
├── writable/       # cache, logs, session, uploads (harus writable)
├── vendor/         # dependency composer (sudah disertakan, tidak perlu composer install)
├── docs/  spark  preload.php  builds
├── composer.json  composer.lock
├── env             # TEMPLATE konfigurasi — salin jadi `.env`, lalu isi (lihat langkah 6)
├── README.md  LICENSE  AGENTS.md  PRD.md  SIGA_API.md
└── database.sql    # dump database, siap diimpor via phpMyAdmin
                    # (TIDAK ADA `.env` di dalam paket ini)
```

### Rilis terbaru — 2026-12-18

| Varian | Nama file | Ukuran | Isi |
|---|---|---|---|
| **Patch** | `ci4_core-patch-2026-12-18.zip` | ~1,1 MB (17 file: `app/` + `public/assets/img/logoheader.png`) | kumulatif sejak deploy 2026-12-09 (`ee21bfe`): BKKBN cache-only + warmup Dallap per-kecamatan, fix A3 status kawin, chart PDF dashboard, redesign halaman API docs, hero SaaS landingpage & halaman kecamatan |
| **Full** | `ci4_core-deploy-2026-12-18.zip` | ~73,7 MB (6.641 file) | seluruh aplikasi + `vendor/` (TANPA `writable/` lokal, `.env`, `database.sql`) |

- Rilis ini **tidak mengubah skema database** dan **tidak menambah migration** →
  patch **tidak** menyertakan `database.sql`; DB server tidak perlu diimpor ulang.
- **Baseline server sebelum rilis ini: 2026-12-16** (`ChartPdf.php` 16 Des 2026 di server);
  patch kumulatif karena itu aman ditimpa.
- **Metode yang dipakai 18 Des 2026:** cPanel **File Manager** via browser relay, tanpa SSH —
  upload patch ke `/home/erdekatala`, Extract ke `/home/erdekatala`, hapus zip.
  Verifikasi live: hero pratinjau landingpage (`378.190 · 132.030 · 135/135`) dan
  `/takisung` tanpa gradient.
- SHA-256 patch: `cf322442989aceae771aef3494d020d4a585831027d5b774d5879ece56f8b38e`
- SHA-256 full: `c96c6724befc51a628dc43336ffea74cb467162c040c0e3984181e60a41401cc`

### Rilis sebelumnya — 2026-12-09

| Varian | Nama file | Ukuran | Isi |
|---|---|---|---|
| **Patch** | `ci4_core-patch-2026-12-09.zip` | ~98 KB (28 file `app/`) | redesign UI lintas halaman + fix dark mode + fitur Data Tabel (lihat [§13b](#13b-catatan-rilis-2026-12-09-sudah-dieksekusi)) |

- Rilis ini **tidak mengubah skema database** dan **tidak menambah migration** →
  patch **tidak** menyertakan `database.sql`; DB server tidak perlu diimpor ulang.
- **Metode yang dipakai 9 Des 2026:** cPanel **File Manager** tanpa SSH —
  lihat [langkah 4B](#4b-update-rilis-berikutnya-patch-tanpa-db).
- SHA-256 patch: `63a180c4408334602b0a962fe6b39e896edf817733b08f6445485b183837269b`

### Rilis sebelumnya — 2026-11-16

| Varian | Nama file | Ukuran | Isi |
|---|---|---|---|
| **Full** | `ci4_core-deploy-2026-11-16.zip` | ~43,8 MiB (6.939 file) | seluruh aplikasi + `vendor/` + `database.sql` (12 tabel) |
| **Patch** | `ci4_core-patch-2026-11-16.zip` | ~101 KB (7 file) | hanya `app/` yang berubah sejak deploy 2026-10-13 |

- Rilis 2026-11-16 **tidak mengubah skema database** →
  patch **tidak** menyertakan `database.sql`; DB server tidak perlu diimpor ulang.
- **Metode yang dipakai 16 Nov 2026:** cPanel **File Manager** tanpa SSH —
  lihat [langkah 4B](#4b-update-rilis-berikutnya-patch-tanpa-db).
- SHA-256:
  full `f20da1cc6fdafd68149535078edd9da6d03af457b1c6609951c7a5b0485809dd`,
  patch `046eb16c14704803e8a72911c90de4b00368fa42225e3616d939dcb6bce5c98b`.

> **Catatan penting:** `.htaccess` adalah **dotfile** (berawalan titik). Saat meng-upload
> via File Manager cPanel, aktifkan opsi **"Show Hidden Files"** agar `public/.htaccess`
> dan `writable/.htaccess` ikut ter-upload. Kalau tidak, aplikasi akan error / tidak aman.
> File `.env` yang Anda buat nanti (langkah 6) juga dotfile — pastikan tidak terlewat.

---

## 1. Prasyarat di hosting

- **PHP >= 8.1** (disarankan 8.2 / 8.3). Cek di cPanel > *MultiPHP Manager*.
- Ekstensi PHP yang wajib aktif:
  - `intl`, `mbstring`, `json`, `mysqli`, `curl`
  - disarankan juga: `gd`, `zip`, `dom`, `xml`, `fileinfo`
- **MySQL >= 5.7 / MariaDB >= 10.3**.
- Akses cPanel (File Manager / FTP) dan phpMyAdmin.

---

## 2. Buat database & user MySQL (cPanel > MySQL Databases)

1. Buat database baru, mis. `namauser_ci4core`.
2. Buat user MySQL baru, mis. `namauser_erdeka`, dengan password kuat.
3. **Add User To Database** → centang **ALL PRIVILEGES**.
4. Catat: nama DB, username, password, dan host (`localhost`).

---

## 3. Pilih strategi document root

Aplikasi CodeIgniter **HARUS** hanya mengekspos folder `public/` sebagai webroot.
Jangan pernah menaruh `app/`, `vendor/`, `writable/`, atau `.env` di dalam `public_html`.

### Cara A (DISARANKAN) — arahkan Document Root ke `public/`

**A1. Ubah Document Root domain/subdomain**
1. Upload folder `ci4_core/` ke **luar** `public_html`, misalnya ke
   `/home/namauser/ci4_core/`.
2. cPanel > **Domains** (atau *Subdomains* / *Addon Domains*) → pilih domain →
   ubah **Document Root** menjadi:
   ```
   /home/namauser/ci4_core/public
   ```
3. Selesai. Akses `https://domain-anda.com/`.

**A2. Alternatif symlink (bila Document Root tidak bisa diubah)**
1. Upload `ci4_core/` ke `/home/namauser/ci4_core/` (di luar `public_html`).
2. Hapus `public_html` default, lalu buat symlink:
   ```bash
   rm -rf ~/public_html
   ln -s ~/ci4_core/public ~/public_html
   ```
   (Lewat Terminal cPanel; sebagian hosting membatasi `ln`. Kalau ditolak, pakai Cara A1 atau Cara B.)

> **JANGAN** memindahkan isi `app/`, `vendor/`, `writable/` ke dalam `public_html` —
> itu membocorkan kode, kredensial `.env`, dan file log ke publik.

### Cara B (cadangan) — tanpa mengubah Document Root

Dipakai hanya bila docroot tidak bisa diubah dan symlink tidak tersedia:

1. Extract seluruh isi `ci4_core/` ke `public_html/ci4_core/`:
   ```
   public_html/ci4_core/{app,public,vendor,writable,database.sql,...}
   ```
2. Aplikasi diakses lewat: `https://domain-anda.com/ci4_core/public/`
3. **Catatan keamanan Cara B (WAJIB dibaca):**
   - Folder `app/`, `vendor/`, `writable/`, dan `.env` **berada di dalam `public_html`**
     sehingga berpotensi dapat diakses langsung. Pastikan `.htaccess` bawaan CI4 di
     `app/.htaccess` dan `writable/.htaccess` aktif (jangan dihapus), dan **blokir akses
     ke `.env`** dengan menambahkan aturan berikut ke `public_html/ci4_core/.htaccess`:
     ```apache
     <Files ".env">
         Require all denied
     </Files>
     <FilesMatch "\.(sql|md|lock)$">
         Require all denied
     </FilesMatch>
     ```
   - `database.sql` ikut ter-upload — **hapus `database.sql` dari server setelah impor**.
   - Cara B tidak ideal untuk produksi. Upayakan Cara A.

---

## 4. Upload & extract

### 4A. Deploy pertama (zip full)

1. Upload `ci4_core-deploy-<tanggal>.zip` ke home (`/home/USER`, **bukan**
   `public_html` bila memakai Cara A), lewat File Manager > Upload atau FTP.
2. Di File Manager, pilih zip → **Extract** → isi tujuan `/home/USER`.
3. Pastikan struktur hasilnya: `<tujuan>/ci4_core/public/index.php`, dst.
4. Lanjut ke [langkah 5](#5-impor-database) (impor DB) dan [langkah 6](#6-konfigurasi-environment--kredensial-db) (`.env`).

### 4B. Update rilis berikutnya (patch, tanpa DB)

Dipakai bila server sudah pernah ter-deploy dan rilis hanya mengubah kode
(contoh: rilis 2026-11-16). **Tidak perlu** upload `vendor/`, `public/`, atau impor DB.

1. Upload `ci4_core-patch-<tanggal>.zip` ke home (`/home/USER`).
   Di halaman upload, centang **Overwrite existing files**.
2. File Manager → pilih zip → **Extract** → isi tujuan **`/home/USER`**
   (root project, sejajar folder `ci4_core/`). Zip berisi path
   `ci4_core/app/...`, sehingga otomatis menimpa file lama di tempat yang benar.
3. Setelah "Extraction Results" sukses, **hapus zip** dari server.
4. Tidak ada impor `database.sql` dan tidak ada `php spark migrate` untuk patch kode.
5. Verifikasi cepat tanpa SSH:
   - File Manager → `ci4_core/app/Views/public/landingpage.php` → **View**; cari teks
     yang baru (mis. `Perbandingan Wilayah`).
   - `ci4_core/writable/logs/log-<tanggal>.log` → tidak ada fatal error baru.
   - Buka aplikasi di browser untuk cek tampilan.
6. Bila memakai **cPanel Terminal**, patch juga bisa lewat:
   ```bash
   cd ~ && unzip -o ci4_core-patch-<tanggal>.zip -d ~/ && rm ci4_core-patch-<tanggal>.zip
   chmod -R 775 ~/ci4_core/writable
   ```

---

## 5. Impor database

1. cPanel > **phpMyAdmin** → pilih database yang sudah dibuat.
2. Tab **Import** → pilih `database.sql` dari paket → **Go**.
3. Verifikasi tabel terbentuk (12 tabel):
   `api_key_logs, api_keys, kecamatan, laporan_agregat, laporan_log, m_desa, m_dusun,
   m_rt, migrations, notifikasi, profil_dukcapil, users`.
4. **Hapus `database.sql` dari server** setelah impor berhasil.

---

## 6. Konfigurasi environment & kredensial DB

**Ingat: paket ini TIDAK menyertakan `.env`.** Pilih salah satu dari dua opsi berikut.

### Opsi 1 (DISARANKAN) — buat file `.env` dari template `env`

1. Di root project (folder `ci4_core/`, sejajar `app/` dan `public/`), **salin file
   template `env` menjadi `.env`**:
   ```bash
   cd ~/ci4_core
   cp env .env
   ```
   (Atau lewat File Manager: rename/copy `env` → `.env`, lalu klik kanan > **Edit**.)
2. Isi kredensial database dan environment di `.env`:
   ```ini
   CI_ENVIRONMENT = production
   database.default.hostname = localhost
   database.default.database = NAMA_DB_ANDA      # <- ganti
   database.default.username = USER_DB_ANDA      # <- ganti
   database.default.password = PASSWORD_DB_ANDA  # <- ganti
   database.default.DBDriver = MySQLi
   database.default.DBPrefix =
   database.default.port = 3306
   ```
3. Tambahkan **satu baris** di bawahnya bila ingin **basemap peta tampil**:
   ```ini
   carto.apiKey = KUNCI_CARTO_ANDA              # <- ganti dengan kunci Anda
   ```
   - Tanpa `carto.apiKey`, **peta dasar (basemap) bisa tampil kosong**, tetapi
     **poligon data tetap tampil** — aplikasi tidak error.
   - Kunci diperoleh dari <https://carto.com/basemaps/apikey>.

### Opsi 2 (tanpa `.env`) — edit `app/Config/Database.php` langsung

Dipakai bila Anda **tidak mau / tidak bisa** membuat `.env`:

1. Buka `app/Config/Database.php`.
2. Isi langsung pada array `$default`:
   ```php
   public array $default = [
       'hostname' => 'localhost',      // ganti bila DB bukan di localhost
       'username' => 'USER_DB_ANDA',   // <- ganti
       'password' => 'PASSWORD_DB_ANDA', // <- ganti
       'database' => 'NAMA_DB_ANDA',   // <- ganti
       'DBDriver' => 'MySQLi',
       'DBPrefix' => '',
       'port'     => 3306,
       // ...
   ];
   ```
   Bagian yang wajib diisi: **`$default['username']`**, **`$default['password']`**,
   **`$default['database']`** — serta **`hostname`** bila database tidak di `localhost`.
3. **Kunci Carto (`carto.apiKey`) tidak bisa diatur lewat Opsi 2** secara praktis,
   karena aplikasi membacanya lewat fungsi `env('carto.apiKey')`. Tanpa `.env`,
   nilai `env('carto.apiKey')` akan **kosong**. Akibatnya basemap peta tidak tampil,
   namun **poligon data tetap tampil**.
   Bila basemap wajib tampil, **tetap buat `.env`** (Opsi 1) walau minimal hanya
   berisi `CI_ENVIRONMENT` dan `carto.apiKey`.

### Catatan penting untuk kedua opsi

- **`app.baseURL` TIDAK PERLU di-set.** Aplikasi mendeteksi host secara otomatis dari
  request (localhost ↔ produksi). Biarkan default kecuali Anda punya alasan khusus.
- **`CI_ENVIRONMENT` tanpa `.env` sudah `production`** (default framework:
  `Boot::defineEnvironment()` → `?: 'production'`). Artinya error **tidak** ditampilkan
  ke publik dan `DBDebug` mati (`Database.php` memakai
  `DBDebug => (ENVIRONMENT !== 'production')`) — ini aman untuk produksi.
  Jadi `.env` **bukan** diperlukan untuk "keluar dari mode development"; alasan
  sebenarnya membuat `.env` adalah **kredensial DB** dan **`carto.apiKey`**.
  Kalau mau menegaskan, Anda tetap boleh menambahkan baris berikut ke `.env`:
  ```ini
  CI_ENVIRONMENT = production
  ```
  (File `.env` minimal ini tetap bisa dikombinasikan dengan kredensial DB di
  `app/Config/Database.php` Opsi 2.)

---

## 7. Permission folder `writable/`

Folder `writable/` harus bisa ditulis proses PHP:

```bash
chmod -R 775 writable
# bila hosting menolak 775, coba:
chmod -R 755 writable
```

(Pakai Terminal cPanel, atau File Manager > klik kanan folder > Change Permissions.)
Subfolder `writable/cache`, `writable/logs`, `writable/session`, `writable/uploads`,
`writable/debugbar` sudah disertakan (kosong, hanya `index.html`).

---

## 8. (Opsional) Migrasi/Seed via Terminal cPanel

Dipakai **hanya** jika Anda ingin membangun skema dari nol tanpa `database.sql`,
atau mengisi data awal. Butuh Terminal/SSH cPanel:

```bash
cd ~/ci4_core        # atau ~/public_html/ci4_core bila Cara B
php spark migrate
php spark db:seed DatabaseSeeder
```

> **PERINGATAN:** Seeder **men-truncate** tabel sebelum mengisi data
> (mis. `UserSeeder`, `WilayahSeeder`, `LaporanAgregatSeeder`, dll.).
> Di produksi, **JANGAN re-seed** bila sudah ada data resmi — data akan hilang.
> Untuk produksi, lebih aman memakai `database.sql` (langkah 5).

---

## 9. Akun default hasil seeding

Hanya berlaku bila Anda menjalankan seeder (langkah 8) atau bila `database.sql`
memang berisi data seed. **Ganti password ini segera setelah login pertama.**

| Username | Password | Role |
|---|---|---|
| `admin_dinas` | `password123` | Admin Kabupaten Tanah Laut (akses penuh) |
| `admin_kec_kurau` | `kecamatan123` | Admin Kecamatan Kurau |
| `admin_desa_kurau` | `desa123` | Admin Desa Kurau |

Pola username: `admin_kec_<namakecamatan>` dan `admin_desa_<namadesa>`
(tanpa spasi, huruf kecil).

---

## 10. Ganti `carto.apiKey` (bila perlu)

Kunci basemap CARTO untuk peta publik dibaca dari konfigurasi environment:

```ini
carto.apiKey = <KUNCI_CARTO_ANDA>
```

- Ingat: **paket ini TIDAK menyertakan `.env`**, sehingga baris ini belum ada di
  server sampai Anda menambahkannya sendiri.
- Bila Anda memakai **Opsi 1** (langkah 6): tambahkan baris `carto.apiKey` ke `.env`
  yang Anda buat, lalu ganti nilainya dengan kunci milik Anda.
- Bila Anda memakai **Opsi 2** (tanpa `.env`): nilai ini dibaca lewat
  `env('carto.apiKey')`, sehingga **akan kosong**. Basemap peta bisa tampil kosong,
  tetapi **poligon data tetap tampil**. Bila basemap wajib tampil, buat `.env`
  minimal berisi `CI_ENVIRONMENT = production` dan `carto.apiKey = <kunci Anda>`.
- Ganti dengan kunci milik Anda bila kunci di atas sudah tidak valid / ingin dipisah
  per-domain. Kunci diperoleh dari <https://carto.com/basemaps/apikey>.

---

## 11. Uji coba pasca-deploy

- [ ] `https://domain-anda.com/` menampilkan landing page tanpa error.
- [ ] Login admin berhasil, dashboard tampil.
- [ ] Peta tampil (cek `carto.apiKey` bila basemap kosong).
- [ ] Tidak ada file `.env` / `database.sql` yang bisa diakses lewat URL
      (mis. `https://domain-anda.com/.env` harus 403/404).
- [ ] `writable/logs/` terisi setelah ada aktivitas (menandakan permission benar).
- [ ] Hapus `database.sql` dari server.
- [ ] **Khusus rilis 2026-11-16:** landing page Bagian 2 memuat blok
      **Perbandingan Wilayah** (komposisi usia, rasio ketergantungan, cakupan KB,
      desa terbesar) dan tabel Data Pokok menampilkan baris **PUS (perempuan 15–49)**
      dengan kolom L/P terisi untuk balita/remaja/lansia.
- [ ] **Khusus rilis 2026-11-16:** `/api/docs` menampilkan versi **1.1.0** dan
      parameter `?sumber=` pada endpoint peta.
- [ ] Bila pengecekan otomatis tertahan halaman Cloudflare **"Verify you are human"**,
      itu proteksi Cloudflare — **bukan** error aplikasi. Selesaikan verifikasi di
      browser biasa, lalu ulangi pengecekan.

---

## 11b. Cache BKKBN — jadwal warm-up (WAJIB untuk data SIGA)

Landing page menampilkan data SIGA BKKBN dari **cache file 30 menit** di
`writable/cache/`. Gateway BKKBN lambat/flaky untuk laporan JasperReports
(YanKB & Dallap: terukur 35–50 detik per laporan), jadi halaman publik
mengandalkan cache yang dihangatkan lebih dulu — jangan biarkan pengunjung
memicu fetch dingin.

Jalankan dari Terminal cPanel:

```bash
cd ~/ci4_core        # atau ~/public_html/ci4_core bila Cara B
php spark bkkbn:warmup                  # KRS + YanKB + Dallap kab + 1 kecamatan (rotasi) Dallap
php spark bkkbn:warmup --only krs       # hanya KRS (cepat, ±20 dtk)
php spark bkkbn:warmup --only yankb --bulan 11
php spark bkkbn:warmup --only dallap --bulan 11
php spark bkkbn:warmup --only dallap-kec --kec all   # semua 11 kecamatan (seed awal, ±1–2 mnt/kec)
php spark bkkbn:warmup --only dallap-kec --kec 5847  # 1 kecamatan tertentu (id BKKBN / nama)
```

- **Jadwalkan tiap 15–20 menit** (cPanel > Cron Jobs):
  ```
  */20 * * * * cd /home/USER/ci4_core && /usr/local/bin/php spark bkkbn:warmup >/dev/null 2>&1
  ```
  Sesuaikan path `php` (`which php`) dan folder project.
- **Dallap per-kecamatan (rincian per desa, dipakai tombol ▶ di tab Dallap & PUS/KB)**:
  tiap kecamatan = 8 laporan JasperReports (±1–2 menit), jadi mode `all` dan
  `--only dallap-kec` tanpa `--kec` menarik **satu kecamatan bergiliran** per run
  (state di `writable/cache/dallap_kec_rotasi.txt`). Semua 11 kecamatan segar
  setelah ~11 putaran cron (±4 jam). Untuk seed awal sekaligus, jalankan manual
  `--only dallap-kec --kec all` (bisa lama dan kena timeout gateway — ulangi
  bila ada yang gagal; data yang sudah masuk cache tidak diulang).
- **Request web tidak pernah fetch ke SIGA** (cache-only, sejak 2026-12-15).
  Bila cache belum ada, halaman/expand menampilkan pesan untuk menjalankan
  `bkkbn:warmup`; cache basi tetap ditampilkan dengan badge `CACHE · <tanggal>`.
- Timeout CLI: **90 detik/laporan** untuk YanKB/Dallap — wajar bila satu putaran
  makan 2–4 menit (ditambah 1 kecamatan Dallap ±1–2 menit). Exit code non-zero =
  ada yang gagal; jalankan ulang, data yang sudah berhasil tidak perlu diulang.
- Kalau gateway benar-benar down, halaman tetap tampil memakai cache lama dan
  menampilkan badge **`CACHE · <tanggal>`** + banner "Data cache — API BKKBN
  tidak terjangkau". Ini disengaja: data tidak pernah ditampilkan sebagai
  "LIVE MIRROR" bila umurnya > 30 menit.
- Setelah deploy pertama, jalankan sekali `php spark bkkbn:warmup` lalu cek
  `writable/cache/krs_monitoring_2026_kab.json` berisi `"updated_at"` hari ini.

---

## 12. Deploy via SSH (opsional)

> **Bagian ini OPSIONAL.** Paket deploy sudah memuat `vendor/` dan `database.sql`,
> jadi deploy **bisa dilakukan sepenuhnya** lewat **File Manager + phpMyAdmin** tanpa
> SSH sama sekali (lihat Cara A/B, langkah 1–11 di atas). SSH hanya mempermudah
> pekerjaan tertentu.

**Kapan SSH diperlukan / tidak:**

- **Tidak perlu SSH** untuk: upload file (File Manager/FTP), impor database
  (phpMyAdmin), edit `.env` (File Manager > Edit), ubah permission (File Manager >
  Change Permissions).
- **SSH berguna untuk**: menjalankan `php spark`, membaca/memantau log, memperbaiki
  permission massal (`chmod -R`), membuat symlink, dan ekstraksi zip besar di server.

> **STATUS SSH — DIVERIFIKASI 16 NOV 2026.** Dari mesin developer, port **22, 2222,
> 2022, 22222, 2200, 2122, 2223–2225, 20022, 65022** pada `<SHARED_IP_SERVER>` **dan**
> `<IP_SERVER_2>` semuanya **timeout/filtered**; hanya **2083** (cPanel), **443**, dan
> **80** yang terbuka. `ssh -vv` berakhir `Connection timed out` (bukan
> `Connection refused`), jadi kemungkinan SSH dinonaktifkan atau dibatasi per-IP di
> firewall hosting. **Jangan mengandalkan SSH** sampai hosting mengaktifkannya atau
> memasukkan IP Anda ke allowlist.
>
> Jalur deploy yang **terbukti bekerja**: login cPanel di browser → **File Manager**
> (langkah 4/4B). cPanel **Terminal** juga bisa dipakai setelah login, tanpa port SSH.
>
> Kunci yang tersedia bila SSH dibuka: `~/.ssh/id_rsa` (RSA 2048,
> fingerprint `<FINGERPRINT_KUNCI>`) — public key
> perlu di-**Authorize** di cPanel > SSH Access.

**Konteks akun (dari informasi hosting Anda):**

- Domain aplikasi: `domain-anda.com`
- cPanel UI: `https://<HOST_CPANEL>:2083` (HTTPS; sertifikat self-signed
  sehingga muncul peringatan `DEPTH_ZERO_SELF_SIGNED_CERT` — ini **normal** untuk
  cPanel, bukan indikasi server bermasalah).
- Shared IP: `<SHARED_IP_SERVER>`
- Anda punya **private key RSA** (`-----BEGIN RSA PRIVATE KEY-----`).

> **CATATAN PORT:** **2083 adalah port UI cPanel (HTTPS), BUKAN port SSH.** Jangan
> mencoba `ssh -p 2083`. Port SSH biasanya **22** atau **2222** — pastikan dari cPanel.

### 12.1 Keamanan kunci (WAJIB dibaca)

- **JANGAN PERNAH** menempelkan isi **private key** ke chat, email, tiket support,
  screenshot, atau tempat tidak aman apa pun. Simpan **hanya di komputer lokal**.
- Private key yang bocor = siapa pun bisa login sebagai Anda. Bila diduga bocor,
  **hapus kunci itu di cPanel dan generate ulang** (cPanel > SSH Access > Manage SSH
  Keys).
- **Public key** (file `.pub`) memang untuk dibagikan/authorize di server — aman.
  Public key **wajib di-authorize** di cPanel (langkah 12.6) bila belum.

### 12.2 Siapkan private key di Windows

1. Simpan private key ke `%USERPROFILE%\.ssh\erdekatala_key` (mis.
   `C:\Users\NamaAnda\.ssh\erdekatala_key`). Pastikan file `BEGIN RSA PRIVATE KEY`.
2. Batasi permission file (PowerShell):
   ```powershell
   icacls "$env:USERPROFILE\.ssh\erdekatala_key" /inheritance:r /grant:r "$env:USERNAME:R"
   ```
3. Bila muncul error format kunci lama (mis. `invalid format` / `Permissions ... too
   open`), konversi ke format PEM:
   ```powershell
   ssh-keygen -p -f erdekatala_key -m PEM
   ```

### 12.3 Cek SSH aktif & port (cPanel + PowerShell)

1. Di cPanel, buka menu **SSH Access** dan/atau **Terminal** (biasanya di bagian
   *Advanced* / *Security*). Catat:
   - **username** SSH (umumnya = username cPanel),
   - **port** SSH.
   - **Perlu diverifikasi user** — kami tidak tahu nilainya.
2. Uji dari Windows PowerShell (ganti port sesuai temuan; coba 22 lalu 2222):
   ```powershell
   Test-NetConnection <SHARED_IP_SERVER> -Port 22
   Test-NetConnection <SHARED_IP_SERVER> -Port 2222
   ```
   `TcpTestSucceeded : True` berarti port terbuka. Bila **semua `False`**, kemungkinan
   SSH tidak aktif atau port lain — **ajukan tiket ke support hosting** untuk
   mengaktifkan SSH / meminta port yang benar.

### 12.4 Login

```bash
ssh -i "%USERPROFILE%\.ssh\erdekatala_key" -p 22 USERNAME_CPANEL@<SHARED_IP_SERVER>
```

- Ganti `-p 22` sesuai port SSH dari cPanel (mis. `-p 2222`), dan `USERNAME_CPANEL`
  sesuai username Anda.
- Alternatif GUI: **PuTTY** (set *Connection > SSH > Auth > Private key file*),
  atau **PuTTYgen** untuk mengimpor/mengonversi kunci (menu **Conversions > Import
  key**).

### 12.5 Bila "Permission denied (publickey)"

Artinya public key belum di-authorize di server. Lakukan salah satu:

- cPanel > **SSH Access** > **Manage SSH Keys** > **Import Key** → tempel isi file
  `.pub` → **Import** → lalu **Authorize** (Manage → *Authorize*).
- ATAU **Generate a New Key** di cPanel, unduh/salin public key-nya, lalu
  **Authorize** — dan sesuaikan private key lokal dengan yang baru.
- Ulangi perintah `ssh` di langkah 12.4.

### 12.6 Cek environment di server

Setelah login:

```bash
php -v
php -m | grep -Ei 'intl|mbstring|json|mysqli|curl|gd|zip|dom|xml|fileinfo'
pwd; ls -la ~; ls -la ~/public_html
```

- Pastikan **PHP >= 8.1** dan ekstensi wajib (`intl`, `mbstring`, `json`, `mysqli`,
  `curl`) aktif; `gd`, `zip`, `dom`, `xml`, `fileinfo` disarankan.
- `php` di SSH kadang menunjuk versi berbeda dari yang dipakai web — bila ragu,
  sebutkan path PHP spesifik dari cPanel (MultiPHP Manager) saat menjalankan spark,
  mis. `php8.2 spark ...`.

### 12.7 Upload + extract via terminal

1. Upload zip ke home (`~/`) — lewat File Manager/FTP, atau `scp`/`rsync` bila
   tersedia.
2. Ekstrak di server:
   ```bash
   unzip ~/ci4_core-deploy-<tanggal>.zip -d ~/
   ```
   Hasilnya: `~/ci4_core/...`.
3. Perbaiki permission folder writable:
   ```bash
   chmod -R 775 ~/ci4_core/writable
   ```

### 12.8 Opsi document root (pilih salah satu)

- **Cara A1 (disarankan):** ubah **Document Root** domain di cPanel > Domains
  (atau Subdomains) menjadi:
  ```
  /home/USER/ci4_core/public
  ```
- **Cara A2 (symlink):** arahkan `public_html` ke folder `public/`:
  ```bash
  rm -rf ~/public_html && ln -s ~/ci4_core/public ~/public_html
  ```
  (Sebagian hosting membatasi `ln`; kalau ditolak, pakai A1 atau Cara B.)

> **JANGAN** menaruh `app/`, `vendor/`, `writable/`, atau `.env` di dalam
> `public_html` — itu membocorkan kode, kredensial, dan log ke publik.

### 12.9 Impor DB via SSH (alternatif phpMyAdmin)

Setelah kredensial DB dikonfigurasi (langkah 6 — Opsi 1 `.env` **atau** Opsi 2
`app/Config/Database.php`), jalankan (host `localhost`):

```bash
mysql -u USER_DB -p NAMA_DB < ~/ci4_core/database.sql
```

- Ganti `USER_DB` dan `NAMA_DB` sesuai database Anda; password diminta interaktif
  (jangan ditulis di baris perintah).
- **Setelah impor berhasil, HAPUS `database.sql` dari server** (mis.
  `rm ~/ci4_core/database.sql`).
- Alternatif tanpa dump: bila Anda memilih membangun skema dari migrasi, jalankan
  `php spark migrate` (lihat langkah 8). Untuk produksi, memakai `database.sql` lebih
  aman/deterministik.

### 12.10 Peringatan seeder

> **JANGAN** menjalankan `php spark db:seed DatabaseSeeder` di **produksi**. Seeder
> **men-truncate** tabel sebelum mengisi data, sehingga **data resmi akan hilang**.
> Lihat peringatan yang sama di langkah 8.

### 12.11 Cek log

Pantau log aplikasi secara langsung:

```bash
tail -f ~/ci4_core/writable/logs/log-$(date +%Y-%m-%d).php
```

### 12.12 Catatan batas upload

- Ukuran zip deploy penuh (`ci4_core-deploy-2026-11-16.zip`) ≈ **43,8 MiB (~46 MB desimal)**,
  6.939 file.
- **Varian patch** `ci4_core-patch-2026-11-16.zip` (±101 KB, 7 file `app/`): hanya berisi
  file yang berubah pada rilis ini. Extract di atas folder `ci4_core/` yang sudah ada
  (menimpa 7 file). Pakai ini bila server sudah pernah deploy dan hanya perlu update
  kode — **tidak** menyertakan `vendor/`, `public/`, atau `database.sql`.
  File yang ditimpa:
  `app/Controllers/PublicController.php`,
  `app/Models/LaporanAgregatModel.php`, `app/Models/ProfilDukcapilModel.php`,
  `app/Views/api/docs.php`, `app/Views/dashboard/index.php`,
  `app/Views/public/kecamatan.php`, `app/Views/public/landingpage.php`.
- Rilis 2026-11-16 **tidak mengubah skema database** dan **tidak menambah migration** —
  cukup ganti file, tidak perlu impor ulang `database.sql` bila DB server sudah ada.
- Sebagian cPanel membatasi ukuran upload File Manager (sering **50 MB**, tapi bisa
  lebih kecil tergantung hosting). **Perlu diverifikasi user** — cek batas upload
  yang berlaku di akun Anda.
- Bila upload zip ditolak karena melebihi batas: pakai varian **patch** (bila server
  sudah ter-deploy), atau minta dibuatkan varian zip **tanpa `vendor/`** (jauh lebih
  kecil), lalu jalankan `composer install` di server lewat SSH
  (`cd ~/ci4_core && composer install --no-dev --optimize-autoloader`). Cara ini
  memerlukan SSH aktif + Composer tersedia di server.

---

## 13. Catatan rilis 2026-11-16 (sudah dieksekusi)

Deploy rilis ini **selesai 16 Nov 2026** memakai jalur **cPanel File Manager**,
tanpa SSH:

1. Login cPanel di browser → **File Manager** (home `/home/USER`).
2. Upload `ci4_core-patch-2026-11-16.zip` (100,55 KB) ke `/home/USER`,
   centang *Overwrite existing files*.
3. **Extract** ke `/home/USER`; hasil: 7 file `ci4_core/app/...` tertimpa.
4. Zip dihapus dari server setelah ekstraksi.
5. Verifikasi di server (tanpa membuka situs):
   - `app/Views/public/landingpage.php` memuat `Perbandingan Wilayah` dan label
     `PUS (perempuan 15–49)`;
   - `app/Models/LaporanAgregatModel.php` memuat `jml_anak_0_14` & `jml_usia_65_plus`;
   - `app/Views/api/docs.php` versi **1.1.0**;
   - mtime ketujuh file berubah ke 16 Nov 2026;
   - `writable/logs/log-2026-11-16.log` tidak memuat fatal error (hanya timeout
     API BKKBN, eksternal).
6. **Tidak** melakukan impor `database.sql` dan **tidak** menjalankan migration —
   rilis ini hanya mengubah kode.

File yang tertimpa:

```
app/Controllers/PublicController.php
app/Models/LaporanAgregatModel.php
app/Models/ProfilDukcapilModel.php
app/Views/api/docs.php
app/Views/dashboard/index.php
app/Views/public/kecamatan.php
app/Views/public/landingpage.php
```

Catatan: verifikasi HTTP otomatis lewat domain terhalang **Cloudflare Turnstile**
("Verify you are human"); selesaikan verifikasi di browser biasa lalu cek
checklist [langkah 11](#11-uji-coba-pasca-deploy).

---

## 13b. Catatan rilis 2026-12-09 (sudah dieksekusi)

Deploy rilis ini **selesai 9 Des 2026** memakai jalur **cPanel File Manager**,
tanpa SSH (via browser relay):

1. Login cPanel di browser → **File Manager** (home `/home/USER`).
2. Upload `ci4_core-patch-2026-12-09.zip` (99.899 byte / ~98 KB, 28 file `app/`)
   ke `/home/USER`, centang **Overwrite existing files**.
3. **Extract** ke `/home/USER`; hasil: **28 file `ci4_core/app/...`**
   tertimpa / dibuat, tanpa error ("Extraction Results" bersih).
4. Zip dihapus dari server setelah ekstraksi.
5. Verifikasi di server (via File Manager):
   - `ci4_core/app/Views/laporan/_style.php` (beserta `index_desa.php`,
     `index_kecamatan.php`, `index.php`, `form.php`, `aktivitas.php`) bertanggal
     **hari ini**;
   - `ci4_core/app/Views/_crud.php` (14,04 KB) dan
     `ci4_core/app/Libraries/DataTabelScope.php` (2,04 KB) ada, tanggal hari ini;
   - `ci4_core/app/Views/laporan/export_*.php` **tidak berubah** (memang tidak disentuh).
6. Uji situs live: `https://domain-anda.com/login` memuat
   normal (halaman login tampil, tanpa fatal error). Cloudflare Turnstile sempat
   tampil lalu lewat otomatis — normal.
7. **Tidak** melakukan impor `database.sql` dan **tidak** menjalankan migration —
   rilis ini hanya mengubah kode.

Ruang lingkup perubahan:
- **Redesign UI/UX** memakai design system bersama (`app/Views/_crud.php`,
  `app/Views/laporan/_style.php`): dashboard, laporan (index/input/aktivitas),
  data-tabel, manajemen user/role/kecamatan/desa/dusun/rt, profile, API key,
  serta toast + modal konfirmasi (hapus & logout).
- **Tombol "Tabel"** di kartu desa (role kecamatan) kini membuka Data Tabel
  ter-scope desa+periode; aturan scope dipusatkan di
  `App\Libraries\DataTabelScope` (+ unit test `DataTabelScopeTest`).
- **Fix dark mode:** Select2 (terbuka & tertutup), pagination, submenu sidebar
  aktif, serta kontras badge "Jiwa" & `pct` (kini WCAG AA di light & dark).
- Form input laporan: seluruh **79 field statistik `type=number`** + validasi
  server (`validateBasic`: bilangan bulat non-negatif).

File yang ditimpa/dibuat (28 file `app/`; **3 file baru** ditandai `*`):

```
app/Controllers/AuthController.php
app/Controllers/DashboardController.php
app/Controllers/DataTabelController.php
app/Controllers/LaporanAgregatController.php
app/Libraries/DataTabelScope.php            *
app/Views/_crud.php                         *
app/Views/api/admin_keys.php
app/Views/auth/profile.php
app/Views/dashboard/index.php
app/Views/data_tabel/index.php
app/Views/desa/index.php
app/Views/dusun/index.php
app/Views/kecamatan/form.php
app/Views/kecamatan/index.php
app/Views/laporan/_style.php                *
app/Views/laporan/aktivitas.php
app/Views/laporan/form.php
app/Views/laporan/index.php
app/Views/laporan/index_desa.php
app/Views/laporan/index_kecamatan.php
app/Views/role/form.php
app/Views/role/index.php
app/Views/rt/index.php
app/Views/templates/main.php
app/Views/templates/sidebar.php
app/Views/user/create.php
app/Views/user/edit.php
app/Views/user/index.php
```

> Catatan: file baru **wajib** ikut ter-upload — tanpa `_crud.php`/`_style.php`
> halaman hasil redesign akan kehilangan style & komponen, dan tanpa
> `DataTabelScope.php` tombol "Tabel" gagal. Patch di atas sudah memuat ketiganya.

Catatan: verifikasi HTTP otomatis lewat domain terhalang **Cloudflare Turnstile**
("Verify you are human"); selesaikan verifikasi di browser biasa lalu cek
checklist [langkah 11](#11-uji-coba-pasca-deploy).

---

## Ringkasan checklist

1. PHP >= 8.1 + ekstensi `intl/mbstring/json/mysqli/curl`.
2. Buat DB + user (ALL PRIVILEGES).
3. Webroot = `public/` (Cara A). Jangan ekspos `app/vendor/writable/.env`.
4. Upload & extract zip — **ingat: paket ini TIDAK menyertakan `.env`**.
5. Impor `database.sql` via phpMyAdmin.
6. Konfigurasi kredensial (langkah 6) — pilih salah satu:
   - **Opsi 1 (disarankan):** salin template `env` → `.env` di root project, isi
     hostname `localhost`, database, username, password, `DBDriver = MySQLi`,
     port `3306`, dan `CI_ENVIRONMENT = production`. Tambahkan
     `carto.apiKey = <kunci Anda>` bila ingin basemap peta tampil (tanpa itu basemap
     kosong, tetapi poligon data tetap tampil).
   - **Opsi 2 (tanpa `.env`):** edit `app/Config/Database.php` — isi
     `$default['username']`, `$default['password']`, `$default['database']` (dan
     `hostname` bila bukan `localhost`). `carto.apiKey` dibaca via `env()` sehingga
     nilainya kosong.
   - `app.baseURL` **tidak perlu** di-set (auto-detect host).
   - **Tanpa `.env`, `CI_ENVIRONMENT` tetap `production`** (default framework, BUKAN
     `development`) — error tidak ditampilkan ke publik dan `DBDebug` mati, jadi aman
     untuk produksi. `.env` diperlukan untuk **kredensial DB** dan **`carto.apiKey`**,
     bukan untuk mengubah environment.
7. `chmod -R 775 writable` (atau 755).
8. Hapus `database.sql` dari server setelah impor.
9. **(Opsional) SSH:** **tidak tersedia per 16 Nov 2026** (port 22/2222/2022/22222
   dkk. timeout dari mesin developer). Pakai **File Manager** atau cPanel
   **Terminal** setelah login; lihat bagian 12 untuk status & syarat mengaktifkan.
10. **Update rilis berikutnya:** upload zip **patch** → extract ke `/home/USER`
    (langkah 4B). Tidak perlu impor DB/migrasi bila rilis hanya mengubah kode.
