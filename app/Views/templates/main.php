<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Erdekatala |
        <?= esc($title) ?>
    </title>

    <link rel="icon" type="image/png" href="<?= base_url('assets/') ?>dist/img/erdekatala.png">
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/fontawesome-free/css/all.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <style>
        /* ============================================================
           LIGHT MODE OVERRIDES
           Default AdminLTE dark-mode diaktifkan via JS berdasarkan
           preferensi yang disimpan di localStorage.
        ============================================================ */
        body.dark-mode {
            --lte-bg:        #1e2a38;
            --lte-card-bg:   #243040;
            --lte-text:      #e2e8f0;
            --lte-border:    #2d3748;
            --lte-muted:     #94a3b8;
        }

        body:not(.dark-mode) {
            --lte-bg:        #f4f6f9;
            --lte-card-bg:   #ffffff;
            --lte-text:      #212529;
            --lte-border:    #dee2e6;
            --lte-muted:     #6c757d;
        }

        /* Wrapper & content area */
        body:not(.dark-mode) .content-wrapper,
        body:not(.dark-mode) .main-footer {
            background-color: #f4f6f9;
            color: #212529;
        }

        /* Cards */
        body:not(.dark-mode) .card {
            background-color: #ffffff;
            border-color: #dee2e6;
            color: #212529;
        }
        body:not(.dark-mode) .card-header {
            background-color: #f8f9fa;
            border-bottom-color: #dee2e6;
            color: #212529;
        }
        body:not(.dark-mode) .card-body {
            color: #212529;
        }
        body:not(.dark-mode) .card-footer {
            background-color: #f8f9fa;
            border-top-color: #dee2e6;
        }

        /* Info boxes */
        body:not(.dark-mode) .info-box {
            background-color: #ffffff;
            color: #212529;
            box-shadow: 0 1px 3px rgba(0,0,0,.12);
        }
        body:not(.dark-mode) .info-box-text,
        body:not(.dark-mode) .info-box-number {
            color: #212529;
        }

        /* Tables */
        body:not(.dark-mode) .table {
            color: #212529;
        }
        body:not(.dark-mode) .table thead th {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #212529;
        }
        body:not(.dark-mode) .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0,0,0,.03);
        }
        body:not(.dark-mode) .table-hover tbody tr:hover {
            background-color: rgba(0,0,0,.05);
        }
        body:not(.dark-mode) .table-bordered,
        body:not(.dark-mode) .table-bordered td,
        body:not(.dark-mode) .table-bordered th {
            border-color: #dee2e6;
        }
        body:not(.dark-mode) .table-danger {
            background-color: #fff5f5 !important;
        }

        /* Navbar */
        body:not(.dark-mode) .main-header.navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
        }
        body:not(.dark-mode) .main-header .nav-link,
        body:not(.dark-mode) .main-header .nav-link i {
            color: #495057 !important;
        }
        body:not(.dark-mode) .main-header .nav-link:hover {
            color: #007bff !important;
        }

        /* Sidebar */
        body:not(.dark-mode) .main-sidebar {
            background-color: #343a40;
        }

        /* Dropdown menus */
        body:not(.dark-mode) .dropdown-menu {
            background-color: #ffffff;
            border-color: #dee2e6;
        }
        body:not(.dark-mode) .dropdown-item {
            color: #212529;
        }
        body:not(.dark-mode) .dropdown-item:hover {
            background-color: #f8f9fa;
        }
        body:not(.dark-mode) .dropdown-header {
            color: #6c757d;
        }

        /* Forms */
        body:not(.dark-mode) .form-control {
            background-color: #ffffff;
            border-color: #ced4da;
            color: #212529;
        }
        body:not(.dark-mode) .form-control:focus {
            border-color: #80bdff;
            background-color: #ffffff;
            color: #212529;
        }
        body:not(.dark-mode) .input-group-text {
            background-color: #e9ecef;
            border-color: #ced4da;
            color: #495057;
        }

        /* Select2 */
        body:not(.dark-mode) .select2-container--bootstrap4 .select2-selection {
            background-color: #ffffff;
            border-color: #ced4da;
            color: #212529;
        }
        body:not(.dark-mode) .select2-dropdown {
            background-color: #ffffff;
            border-color: #ced4da;
        }
        body:not(.dark-mode) .select2-results__option {
            color: #212529;
        }
        body:not(.dark-mode) .select2-results__option--highlighted {
            background-color: #007bff;
            color: #fff;
        }
        /* Select2 (dark) */
        body.dark-mode .select2-container .select2-selection {
            background-color: #1f2a3a !important;
            border-color: #334155 !important;
            color: #e8eef6 !important;
        }
        body.dark-mode .select2-container .select2-selection__rendered {
            color: #e8eef6 !important;
        }
        body.dark-mode .select2-container .select2-selection__placeholder {
            color: #94a3b8 !important;
        }
        body.dark-mode .select2-container .select2-selection__arrow b {
            border-color: #94a3b8 transparent transparent transparent !important;
        }
        body.dark-mode .select2-dropdown {
            background-color: #1f2a3a !important;
            border-color: #334155 !important;
        }
        body.dark-mode .select2-results__option {
            color: #e8eef6;
        }
        body.dark-mode .select2-results__option--highlighted[aria-selected] {
            background-color: #2563eb !important;
            color: #fff !important;
        }
        body.dark-mode .select2-search--dropdown .select2-search__field {
            background-color: #16202e;
            color: #e8eef6;
            border-color: #334155;
        }

        /* Modal */
        body:not(.dark-mode) .modal-content {
            background-color: #ffffff;
            color: #212529;
        }
        body:not(.dark-mode) .modal-header {
            border-bottom-color: #dee2e6;
        }
        body:not(.dark-mode) .modal-footer {
            border-top-color: #dee2e6;
        }

        /* Breadcrumb */
        body:not(.dark-mode) .breadcrumb {
            background-color: transparent;
        }
        body:not(.dark-mode) .breadcrumb-item a {
            color: #007bff;
        }
        body:not(.dark-mode) .breadcrumb-item.active {
            color: #6c757d;
        }

        /* Text utilities */
        body:not(.dark-mode) .text-muted {
            color: #6c757d !important;
        }
        body:not(.dark-mode) h1, body:not(.dark-mode) h2,
        body:not(.dark-mode) h3, body:not(.dark-mode) h4,
        body:not(.dark-mode) h5, body:not(.dark-mode) h6 {
            color: #212529;
        }

        /* Accordion / collapse card headers */
        body:not(.dark-mode) .card-header[data-toggle="collapse"] {
            background-color: #f8f9fa;
        }
        body:not(.dark-mode) .card-header[data-toggle="collapse"]:hover {
            background-color: #e9ecef;
        }

        /* Content header */
        body:not(.dark-mode) .content-header h1 {
            color: #212529;
        }

        /* Nav header in sidebar (tetap dark) */
        body:not(.dark-mode) .nav-sidebar .nav-header {
            color: #c2c7d0;
        }
        /* Submenu sidebar aktif (dark) — ganti pill putih AdminLTE dengan aksen biru */
        body.dark-mode .nav-sidebar .nav-treeview > .nav-item > .nav-link.active,
        body.dark-mode .nav-sidebar .nav-treeview .nav-link.active {
            background-color: rgba(37, 99, 235, .28) !important;
            color: #e8eef6 !important;
            border-left: 3px solid #3b82f6;
        }
        body.dark-mode .nav-sidebar .nav-treeview > .nav-item > .nav-link:hover:not(.active) {
            background-color: rgba(255, 255, 255, .06) !important;
            color: #e8eef6 !important;
        }

        /* DataTables */
        body:not(.dark-mode) .dataTables_wrapper .dataTables_length,
        body:not(.dark-mode) .dataTables_wrapper .dataTables_filter,
        body:not(.dark-mode) .dataTables_wrapper .dataTables_info,
        body:not(.dark-mode) .dataTables_wrapper .dataTables_paginate {
            color: #212529;
        }
        body:not(.dark-mode) .page-link {
            background-color: #fff;
            border-color: #dee2e6;
            color: #007bff;
        }
        body:not(.dark-mode) .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }
        /* Pagination (dark) */
        body.dark-mode .page-link {
            background-color: #1f2a3a;
            border-color: #334155;
            color: #cbd5e1;
        }
        body.dark-mode .page-item.disabled .page-link {
            background-color: #16202e;
            border-color: #334155;
            color: #64748b;
        }
        body.dark-mode .page-item.active .page-link {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }

        /* Toggle button style */
        #themeToggle i {
            font-size: 1rem;
            transition: transform 0.3s ease;
        }
        body.dark-mode #themeToggle i {
            color: #f6c90e;
        }
        body:not(.dark-mode) #themeToggle i {
            color: #495057;
        }
    </style>

    <style>
        /* Cursor follower */
        .cursor-follower {
            position: fixed;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid rgba(0, 123, 255, 0.6);
            pointer-events: none;
            z-index: 9999;
            top: 0;
            left: 0;
            opacity: 0;
        }
        .cursor-follower.active { opacity: 1; }
    </style>
    <style>
        /* Preloader styles */
        #preloader {
            position: fixed;
            inset: 0;
            background: #0b0f14;
            background: linear-gradient(180deg, #0b0f14 0%, rgba(11, 15, 20, 0.95) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            z-index: 2000;
            color: #fff;
            /* Jangan pernah menghalangi klik: bila preloader telat hilang
               (mis. resource eksternal lambat), UI tetap bisa dipakai. */
            pointer-events: none;
        }

        .preloader-logo {
            width: 120px;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.5);
            transform-origin: center;
            animation: preloader-bounce 1.6s infinite;
        }

        .preloader-spinner {
            border: 4px solid rgba(255, 255, 255, 0.08);
            border-top-color: #ffffff;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            margin-top: 16px;
            animation: spin 1s linear infinite;
        }

        .preloader-text {
            margin-top: 10px;
            font-size: 14px;
            opacity: 0.85;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes preloader-bounce {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-6px)
            }
        }

        /* hide preloader after loaded */
        body.preloader-done #preloader {
            display: none;
        }
    </style>
    <style>
        /* Styling agar input pencarian di header tidak terlalu besar */
        .search-row input {
            width: 100%;
            font-size: 12px;
            padding: 5px;
        }

        /* Mengatur loading spinner agar di tengah */
        div.dataTables_wrapper div.dataTables_processing {
            top: 10% !important;
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid #ddd;
        }

        /* SweetAlert2 — tema gelap (aplikasi default dark; tema bawaan hanya terang) */
        body.dark-mode .swal2-popup { background:#1f2a3a; color:#e8eef6; border:1px solid #334155; }
        body.dark-mode .swal2-title { color:#e8eef6; }
        body.dark-mode .swal2-html-container, body.dark-mode .swal2-content { color:#cbd5e1; }
        body.dark-mode .swal2-icon.swal2-question { border-color:#93c5fd; color:#93c5fd; }
        body.dark-mode .swal2-cancel { background:#334155 !important; color:#e8eef6 !important; }
        body.dark-mode .swal2-close { color:#94a3b8; }
        body.dark-mode .swal2-timer-progress-bar { background:rgba(255,255,255,.35); }
        body.dark-mode .swal2-toast { background:#1f2a3a; color:#e8eef6; }

        /* ============================================================
           NOTIFIKASI BELL (dropdown) — flat, 1px border, ikon status
        ============================================================ */
        .notif-dropdown { width: 380px; max-width: calc(100vw - 1.5rem); padding: 0; border: 1px solid var(--lte-border, #dee2e6); border-radius: 12px; box-shadow: 0 12px 32px rgba(0,0,0,.16); overflow: hidden; }
        .notif-head { display:flex; align-items:center; justify-content:space-between; gap:.5rem; padding:.7rem .9rem; border-bottom:1px solid var(--lte-border,#dee2e6); background:var(--lte-card-bg,#fff); }
        .notif-head-title { display:flex; align-items:center; gap:.5rem; min-width:0; }
        .notif-head-title strong { font-size:.92rem; color:var(--lte-text,#212529); }
        .notif-count { font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.03em; color:#005bac; background:rgba(0,91,172,.1); border:1px solid rgba(0,91,172,.25); border-radius:999px; padding:.08rem .5rem; white-space:nowrap; }
        .notif-head .notif-read-all { font-size:.76rem; font-weight:600; text-decoration:none; color:#005bac; white-space:nowrap; }
        .notif-list { max-height: min(420px, 70vh); overflow-y: auto; }
        .notif-item { display:flex; gap:.7rem; padding:.7rem .9rem; cursor:pointer; border-bottom:1px solid var(--lte-border,#dee2e6); transition:background .15s ease; }
        .notif-item:last-child { border-bottom:none; }
        .notif-item:hover, .notif-item:focus-visible { background:rgba(0,91,172,.06); outline:none; }
        .notif-item.notif-unread { background:rgba(0,91,172,.045); }
        .notif-item.notif-unread:hover { background:rgba(0,91,172,.09); }
        .notif-ico { flex:0 0 auto; width:34px; height:34px; border-radius:9px; display:inline-flex; align-items:center; justify-content:center; font-size:.85rem; color:#fff; }
        .notif-ico.amber { background:#f59e0b; } .notif-ico.blue { background:#2563eb; }
        .notif-ico.violet { background:#7c3aed; } .notif-ico.slate { background:#64748b; }
        .notif-body { min-width:0; flex:1; }
        .notif-title { display:flex; align-items:center; gap:.4rem; font-size:.84rem; font-weight:700; color:var(--lte-text,#212529); line-height:1.35; }
        .notif-dot { flex:0 0 auto; width:7px; height:7px; border-radius:50%; background:#005bac; }
        .notif-msg { margin:.15rem 0 .25rem; font-size:.78rem; line-height:1.45; color:var(--lte-muted,#6c757d); display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .notif-meta { display:flex; align-items:center; gap:.55rem; font-size:.7rem; color:var(--lte-muted,#6c757d); }
        .notif-meta .notif-kind { background:var(--lte-bg,#f4f6f9); border:1px solid var(--lte-border,#dee2e6); border-radius:999px; padding:.02rem .45rem; }
        .notif-meta .notif-delete { margin-left:auto; color:#dc2626; opacity:.65; font-size:.8rem; }
        .notif-meta .notif-delete:hover { opacity:1; }
        .notif-empty { text-align:center; padding:1.6rem 1rem; color:var(--lte-muted,#6c757d); }
        .notif-empty i { font-size:1.6rem; opacity:.55; }
        .notif-empty p { margin:.5rem 0 .1rem; font-weight:700; color:var(--lte-text,#212529); font-size:.86rem; }
        .notif-empty span { font-size:.76rem; }
        .notif-foot { display:flex; align-items:center; justify-content:center; gap:.4rem; padding:.6rem; font-size:.78rem; font-weight:600; color:#005bac; text-decoration:none; border-top:1px solid var(--lte-border,#dee2e6); background:var(--lte-card-bg,#fff); }
        .notif-foot:hover { background:rgba(0,91,172,.06); color:#004a8c; }
        body.dark-mode .notif-count { color:#6db4e8; background:rgba(58,150,221,.14); border-color:rgba(58,150,221,.35); }
        body.dark-mode .notif-head .notif-read-all, body.dark-mode .notif-foot { color:#6db4e8; }
        body.dark-mode .notif-item:hover, body.dark-mode .notif-item:focus-visible { background:rgba(58,150,221,.12); }
        body.dark-mode .notif-item.notif-unread { background:rgba(58,150,221,.08); }
        body.dark-mode .notif-dot { background:#6db4e8; }
        /* Di layar kecil, dropdown menjangkarkan kanan ke lonceng sehingga bisa
           keluar tepi kiri viewport; tempelkan ke tepi layar sebagai sheet. */
        @media (max-width: 575.98px) {
            .notif-dropdown,
            .notif-dropdown.dropdown-menu-right {
                position: fixed !important;
                top: 56px !important; left: .75rem !important; right: .75rem !important;
                width: auto; max-width: none; transform: none !important;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div id="preloader" aria-hidden="true">
            <img class="preloader-logo" src="<?= base_url('assets/') ?>dist/img/erdekatala.png" alt="Erdekatala Logo">
            <div class="preloader-spinner" role="status" aria-label="Loading"></div>
            <div class="preloader-text">Memuat…</div>
        </div>

        <?= $this->include('templates/navbar'); ?>

        <?= $this->include('templates/sidebar'); ?>

        <?= $this->renderSection('content'); ?>

        <?= $this->include('templates/footer'); ?>
    </div>
    <!-- ./wrapper -->

    <!-- REQUIRED SCRIPTS -->


    <!-- jQuery -->
    <script src="<?= base_url('assets/') ?>plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="<?= base_url('assets/') ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="<?= base_url('assets/') ?>plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/') ?>dist/js/adminlte.js"></script>

    <!-- Select2 -->
    <script src="<?= base_url('assets/') ?>plugins/select2/js/select2.full.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/sweetalert2/sweetalert2.min.js"></script>

    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="<?= base_url('assets/') ?>dist/js/pages/dashboard2.js"></script>

    <!-- DataTables  & Plugins -->
    <script src="<?= base_url('assets/') ?>plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/jszip/jszip.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/pdfmake/pdfmake.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/pdfmake/vfs_fonts.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "language": {
                    "search": "Cari Desa:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan _START_ s/d _END_ dari _TOTAL_ data",
                    "paginate": {
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    }
                },
                // Mengatur tata letak agar search bar dan length menu memiliki padding yang pas
                "dom": "<'row px-3 pt-3'<'col-sm-6'l><'col-sm-6 text-right'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row px-3 pb-3'<'col-sm-5'i><'col-sm-7'p>>",
                // mengatur tata letak paginasi di kanan bawah
            });
            $(document).ready(function () {
                // Inisialisasi DataTables
                $('#tableLaporan').DataTable({
                    "responsive": true,
                    "lengthChange": true,
                    "autoWidth": false,
                    "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" // Terjemahan Indo
                    },
                    // Mengatur tata letak agar search bar dan length menu memiliki padding yang pas
                    "dom": "<'row px-3 pt-3'<'col-sm-6'l><'col-sm-6 text-right'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row px-3 pb-3'<'col-sm-5'i><'col-sm-7'p>>",
                    // mengatur tata letak paginasi di kanan bawah

                }).buttons().container().appendTo('#tableLaporan_wrapper .col-md-6:eq(0)');
            });
            $("#example1").DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan _START_ s/d _END_ dari _TOTAL_ data",
                    "paginate": {
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "dom": "<'row px-3 pt-3'<'col-sm-6'l><'col-sm-6 text-right'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row px-3 pb-3'<'col-sm-5'i><'col-sm-7 text-right'p>>"
            }).buttons().container().appendTo('#example1_wrapper .col-sm-6:eq(0)');
        });
        $('.select2').select2()

        //Initialize Select2 Elements
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        })

        $(function () {
            // Inisialisasi Toast AdminLTE
            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            // Deteksi Flashdata Error dari CodeIgniter
            <?php if (session()->getFlashdata('error')): ?>
                Toast.fire({
                    icon: 'error',
                    title: <?= json_encode(session()->getFlashdata('error')) ?>
                });
            <?php endif; ?>

            // Deteksi Flashdata Success dari CodeIgniter
            <?php if (session()->getFlashdata('success')): ?>
                Toast.fire({
                    icon: 'success',
                    title: <?= json_encode(session()->getFlashdata('success')) ?>
                });
            <?php endif; ?>

            // Peringatan rotasi sandi (dari BaseController → $pwRotasi).
            // Kedaluwarsa: modal wajib (hanya tombol ganti). Segera: modal sekali per sesi.
            <?php $pwR = $pwRotasi ?? ['key' => 'off']; ?>
            <?php if (in_array($pwR['key'], ['expired', 'soon'], true) && uri_string() !== 'profile' && !session()->get('pw_default')): ?>
            (function () {
                var kunci = 'pw_warn_<?= $pwR['key'] ?>_<?= date('Ymd') ?>';
                var wajib = <?= $pwR['key'] === 'expired' ? 'true' : 'false' ?>;
                if (!wajib && sessionStorage.getItem(kunci)) { return; }
                if (!wajib) { sessionStorage.setItem(kunci, '1'); }
                Swal.fire({
                    icon: wajib ? 'error' : 'warning',
                    title: wajib ? 'Sandi Anda sudah kedaluwarsa' : 'Sandi hampir kedaluwarsa',
                    html: <?= json_encode($pwR['key'] === 'expired'
                        ? 'Demi keamanan akun, ganti sandi Anda sekarang di halaman Profil.'
                        : 'Sandi Anda akan kedaluwarsa dalam beberapa hari. Sebaiknya ganti sekarang.') ?>
                        + '<br><br><small class="text-muted">Setiap ganti sandi, masa berlakunya dimulai ulang.</small>',
                    showCancelButton: !wajib,
                    confirmButtonText: 'Ganti sekarang',
                    cancelButtonText: 'Nanti',
                    confirmButtonColor: '#d97706',
                    allowOutsideClick: !wajib,
                    allowEscapeKey: !wajib,
                    reverseButtons: true
                }).then(function (r) {
                    if (r.isConfirmed) { window.location.href = '<?= site_url('profile') ?>#password'; }
                });
            })();
            <?php endif; ?>

            // Sandi default (hasil reset admin): minta ganti atau lanjut untuk sesi ini.
            <?php if (session()->get('pw_default') && uri_string() !== 'profile'): ?>
            (function () {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perbarui Password Anda',
                    html: 'Anda masih menggunakan password default <code><?= esc(\App\Libraries\PasswordPolicy::DEFAULT_RESET) ?></code>.<br>Demi keamanan akun, segera ganti password Anda.',
                    showCancelButton: true,
                    confirmButtonText: 'Ganti Password',
                    cancelButtonText: 'Lanjut dengan password ini',
                    confirmButtonColor: '#3085d6',
                    reverseButtons: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(function (r) {
                    if (r.isConfirmed) {
                        window.location.href = '<?= site_url('profile') ?>#password';
                        return;
                    }
                    var form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '<?= site_url('profile/skip-default-password') ?>';
                    var inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = '<?= csrf_token() ?>';
                    inp.value = '<?= csrf_hash() ?>';
                    form.appendChild(inp);
                    document.body.appendChild(form);
                    form.submit();
                });
            })();
            <?php endif; ?>

            // Konfirmasi logout menggunakan SweetAlert2
            $('.logout-btn').on('click', function (e) {
                e.preventDefault();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Konfirmasi Logout',
                    text: 'Apakah Anda yakin ingin keluar?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.trigger('submit');
                    }
                });
            });

            // Konfirmasi generik untuk tombol hapus (atribut data-confirm) — pakai SweetAlert2
            $(document).on('click', '[data-confirm]', function (e) {
                var $btn = $(this), $form = $btn.closest('form');
                if (!$form.length) { return; } // tombol non-form ditangani handler khusus (mis. confirmDelete laporan)
                e.preventDefault();
                Swal.fire({
                    title: $btn.data('title') || 'Konfirmasi Hapus',
                    text: $btn.data('confirm'),
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: $btn.data('ok') || 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: true
                }).then(function (r) {
                    if (r.isConfirmed) { $form[0].submit(); }
                });
            });
        });

    </script>

    <script>
        // ============================================================
        // DARK / LIGHT MODE TOGGLE
        // ============================================================
        (function () {
            // Terapkan tema sesegera mungkin sebelum render untuk hindari flash
            var saved = localStorage.getItem('sikada_theme') || 'dark';
            if (saved === 'dark') {
                document.body.classList.add('dark-mode');
            } else {
                document.body.classList.remove('dark-mode');
            }
        })();

        $(document).ready(function () {
            function applyTheme(mode) {
                var $body = $('body');
                var $icon = $('#themeIcon');

                if (mode === 'dark') {
                    $body.addClass('dark-mode');
                    $icon.removeClass('fa-moon').addClass('fa-sun');
                    localStorage.setItem('sikada_theme', 'dark');
                } else {
                    $body.removeClass('dark-mode');
                    $icon.removeClass('fa-sun').addClass('fa-moon');
                    localStorage.setItem('sikada_theme', 'light');
                }
            }

            // Inisialisasi ikon sesuai mode tersimpan
            var currentTheme = localStorage.getItem('sikada_theme') || 'dark';
            applyTheme(currentTheme);

            // Klik toggle
            $('#themeToggle').on('click', function () {
                var isDark = $('body').hasClass('dark-mode');
                applyTheme(isDark ? 'light' : 'dark');
            });
        });
    </script>

    <!-- Cursor Follower -->
    <div class="cursor-follower" id="cursorFollower"></div>
    <script>
        (function() {
            var f = document.getElementById('cursorFollower');
            var mx = 0, my = 0, fx = 0, fy = 0;
            var speed = 0.08;
            document.addEventListener('mousemove', function(e) {
                mx = e.clientX;
                my = e.clientY;
                if (!f.classList.contains('active')) f.classList.add('active');
            });
            document.addEventListener('mouseleave', function() {
                f.classList.remove('active');
            });
            (function loop() {
                fx += (mx - fx) * speed;
                fy += (my - fy) * speed;
                f.style.left = (fx - 10) + 'px';
                f.style.top = (fy - 10) + 'px';
                requestAnimationFrame(loop);
            })();
        })();
    </script>

    <script>
        // Preloader: fade out when page fully loaded
        $(window).on('load', function () {
            // small delay for smoother effect
            setTimeout(function () {
                $('#preloader').fadeOut(400, function () {
                    $('body').addClass('preloader-done');
                });
            }, 250);
        });
        // Fallback independen dari window.load: jangan biarkan preloader menutupi
        // halaman bila ada resource eksternal (CDN font/script/gambar) yang lambat
        // atau gagal sehingga event 'load' tidak pernah terpicu.
        $(function () {
            setTimeout(function () {
                if (!$('body').hasClass('preloader-done')) {
                    $('#preloader').fadeOut(300, function () {
                        $('body').addClass('preloader-done');
                    });
                }
            }, 3500);
        });
    </script>

    <script>
        // ============================================================
        // NOTIFIKASI BELL
        // ============================================================
        $(document).ready(function () {
            var CSRF = { '<?= csrf_token() ?>': '<?= csrf_hash() ?>' };

            function loadNotif() {
                $.get('<?= base_url('notifikasi/list') ?>', function (res) {
                    $('#notifDropdown').html(res.html);
                    if (res.count > 0) {
                        // Lebih dari 9 unread: tampilkan "9+" agar badge tetap kecil.
                        $('#notifBadge').text(res.count > 9 ? '9+' : res.count).show();
                        $('#notifBell').attr('aria-label', res.count + ' notifikasi belum dibaca');
                    } else {
                        $('#notifBadge').hide();
                        $('#notifBell').attr('aria-label', 'Tidak ada notifikasi baru');
                    }
                });
            }

            loadNotif();

            function openNotif($item) {
                var url = $item.data('url');
                $.post('<?= base_url('notifikasi/read') ?>/' + $item.data('id'), CSRF);
                if (url) {
                    window.location.href = url;
                }
            }

            $('#notifDropdown').on('click', '.notif-item', function (e) {
                openNotif($(this));
            });

            // Akses keyboard: item notifikasi bisa difokus (tabindex=0).
            // Guard: event dari tombol hapus di dalam item ikut ter-bubble ke sini;
            // tanpa cek ini preventDefault() membatalkan hapus dan justru membuka notifikasi.
            $('#notifDropdown').on('keydown', '.notif-item', function (e) {
                if (e.target !== this) return;
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openNotif($(this));
                }
            });

            $('#notifDropdown').on('click', '.notif-delete', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var id = $(this).data('id');
                $.post('<?= base_url('notifikasi/delete') ?>/' + id, CSRF, function () {
                    loadNotif();
                });
            });

            $('#notifDropdown').on('click', '.notif-read-all', function (e) {
                e.preventDefault();
                $.post('<?= base_url('notifikasi/read_all') ?>', CSRF, function () {
                    loadNotif();
                });
            });
        });
    </script>

    <?= $this->renderSection('scripts') ?>

</body>

</html>