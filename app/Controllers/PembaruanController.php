<?php

namespace App\Controllers;

use App\Controllers\BaseController;

/**
 * Pembaruan aplikasi ("What's new") — cukup dari kode, tanpa database.
 *
 * Satu sumber kebenaran: const RILIS di bawah. Git log tidak dipakai karena
 * riwayat di server hasil unzip deploy tidak ada, sedangkan file ini selalu
 * ikut di setiap patch.
 */
class PembaruanController extends BaseController
{
    /** Nomor versi aplikasi yang tampil di halaman. Naikkan saat rilis. */
    public const VERSI = '1.19.2';

    /**
     * Riwayat rilis, terbaru di atas. Format per entri:
     * 'tanggal' => 'YYYY-MM-DD', 'judul' => …, 'kategori' => 'fitur|perbaikan|keamanan|dokumen',
     * 'items'   => list<string> (1 item = 1 perubahan yang bisa dibaca pengguna).
     */
    public const RILIS = [
        [
            'tanggal'  => '2026-12-26',
            'judul'    => 'Tanggal cache BKKBN saat penyegaran',
            'kategori' => 'perbaikan',
            'items'    => [
                'Data BKKBN tidak lagi tampil bertanggal 1 Januari 1970 selama penyegaran berjalan.',
            ],
        ],
        [
            'tanggal'  => '2026-12-26',
            'judul'    => 'Tahun laporan BKKBN mengikuti tahun berjalan',
            'kategori' => 'perbaikan',
            'items'    => [
                'Data BKKBN (KRS, YanKB, Dallap) tidak lagi terpaku pada tahun 2026.',
                'Selama Januari, data default yang tampil adalah Desember tahun sebelumnya.',
            ],
        ],
        [
            'tanggal'  => '2026-12-22',
            'judul'    => 'Salin data laporan tidak mengambil periode mendatang',
            'kategori' => 'perbaikan',
            'items'    => [
                'Tombol salin data bulan sebelumnya kini hanya mengambil laporan sebelum periode yang dipilih, bukan periode yang lebih baru.',
            ],
        ],
        [
            'tanggal'  => '2026-12-22',
            'judul'    => 'Keamanan sandi akun',
            'kategori' => 'keamanan',
            'items'    => [
                'Modal perbarui password setelah login bila sandi masih default (DivG@nt3ng): ganti sekarang atau lanjut untuk sesi ini.',
                'Kebijakan rotasi sandi berkala (1/2/3/6 bulan) serta reset sandi massal dan per akun dari halaman Pengguna.',
                'Mengubah sandi otomatis mengakhiri sesi aktif di perangkat lain.',
                'Kredit pengembang di footer: Development by Divcoding (rahmaddivasm.my.id).',
            ],
        ],
        [
            'tanggal'  => '2026-12-19',
            'judul'    => 'Menu Pembaruan Aplikasi',
            'kategori' => 'fitur',
            'items'    => [
                'Halaman Pembaruan baru: riwayat rilis, versi aplikasi, dan framework.',
                'Riwayat disimpan di kode (PembaruanController::RILIS) — tanpa tabel database.',
            ],
        ],
        [
            'tanggal'  => '2026-12-18',
            'judul'    => 'Landing page & halaman kecamatan: hero SaaS',
            'kategori' => 'fitur',
            'items'    => [
                'Hero landing page dua kolom: tombol Jelajahi Data & Dokumentasi API, plus panel pratinjau berisi total jiwa, KK, desa lapor, dan grafik mini piramida usia.',
                'Header halaman kecamatan dibuat datar (tanpa gradasi warna) sesuai design system.',
                'Anchor dalam halaman tidak lagi tertutup navbar saat diklik.',
                'Dukungan mode gelap untuk komponen hero baru.',
            ],
        ],
        [
            'tanggal'  => '2026-12-16',
            'judul'    => 'Halaman API docs dan chart PDF',
            'kategori' => 'fitur',
            'items'    => [
                'Redesain halaman dokumentasi, panduan integrasi, dan registrasi API key selaras dokumentasi API modern.',
                'Generate chart PDF per subjudul dari dashboard (dengan logo header).',
                'Tautan Dokumentasi tetap tampil di topbar mobile halaman register.',
            ],
        ],
        [
            'tanggal'  => '2026-12-15',
            'judul'    => 'BKKBN lebih cepat & status kawin Dukcapil',
            'kategori' => 'perbaikan',
            'items'    => [
                'Halaman publik tidak lagi menunggu server BKKBN: data dibaca dari cache 30 menit (dulu bisa 10-23 detik).',
                'Warm-up cache Dallap per kecamatan bergiliran lewat perintah CLI bkkbn:warmup.',
                'Rasio status kawin snapshot Dukcapil dinormalisasi, sehingga peringatan konsistensi A3 yang salah di 100% desa hilang.',
            ],
        ],
        [
            'tanggal'  => '2026-11-20',
            'judul'    => 'Role dinamis & penguatan keamanan',
            'kategori' => 'keamanan',
            'items'    => [
                'Role dan permission bisa dikelola dari halaman (role kustom, bukan hanya tiga role bawaan).',
                'Proteksi brute-force login (batas per username+IP dan batas global per username).',
                'Upload foto kecamatan lewat validasi isi file (SafeImageUpload), bukan hanya ekstensi.',
                'Pembaruan dependency (dompdf 3.1.6, PhpSpreadsheet 5.11.0).',
            ],
        ],
        [
            'tanggal'  => '2026-11-16',
            'judul'    => 'Kelompok umur & perbandingan wilayah',
            'kategori' => 'fitur',
            'items'    => [
                'Kelompok umur turunan piramida dan chart perbandingan wilayah di landing page.',
                'Dokumentasi API (OpenAPI) disinkronkan dengan perilaku API terkini.',
            ],
        ],
        [
            'tanggal'  => '2026-10-13',
            'judul'    => 'Data Dukcapil resmi',
            'kategori' => 'fitur',
            'items'    => [
                'Impor snapshot Dukcapil SM I 2026 (model, command dukcapil:import, API, halaman publik sadar sumber).',
                'Seeder laporan desa kini mencerminkan snapshot Dukcapil per desa.',
                'Peta sebaran tampil kembali dan jarak section Profil Kecamatan dirapikan.',
            ],
        ],
        [
            'tanggal'  => '2026-09-27',
            'judul'    => 'Landing page terstruktur & warm-up BKKBN',
            'kategori' => 'fitur',
            'items'    => [
                'Landing page direstrukturisasi jadi 3 grup bernomor dengan perbaikan aksesibilitas.',
                'Cakupan pelaporan ditampilkan sebagai agregasi di landing page.',
                'Perintah spark bkkbn:warmup untuk menyegarkan cache BKKBN.',
            ],
        ],
    ];

    public function index()
    {
        // Gate sengaja: siapa pun yang sudah login boleh melihat pembaruan
        // (menu informasi, bukan data wilayah) — tidak ada cek permission baru.
        $kategori = [
            'fitur'     => ['label' => 'Fitur',     'icon' => 'fa-magic',        'color' => '#2563eb'],
            'perbaikan' => ['label' => 'Perbaikan', 'icon' => 'fa-wrench',       'color' => '#f59e0b'],
            'keamanan'  => ['label' => 'Keamanan',  'icon' => 'fa-shield-alt',   'color' => '#dc2626'],
            'dokumen'   => ['label' => 'Dokumen',   'icon' => 'fa-file-alt',     'color' => '#64748b'],
        ];

        $rilis = self::RILIS;
        $totalPerubahan = 0;
        foreach ($rilis as &$r) {
            $r['kategori_meta'] = $kategori[$r['kategori']] ?? $kategori['fitur'];
            $r['tanggal_label'] = date('d M Y', strtotime($r['tanggal']));
            $totalPerubahan += count($r['items']);
        }
        unset($r);

        return view('pembaruan/index', [
            'title'           => 'Pembaruan Aplikasi',
            'versi'           => self::VERSI,
            'phpVersion'      => PHP_VERSION,
            'rilis'           => $rilis,
            'rilisTerbaru'    => $rilis[0]['tanggal_label'] ?? '-',
            'totalRilis'      => count($rilis),
            'totalPerubahan'  => $totalPerubahan,
            'kategori'        => $kategori,
        ]);
    }
}
