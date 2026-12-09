<!-- ============================================================= -->
<!-- CRUD / admin list pages — shared flat styles (design-system/erdekatala/MASTER.md) -->
<!-- Wrapped in .crud-page. No gradients, flat surfaces + 1px border + soft shadow. -->
<!-- Used by: data_tabel, and Master Wilayah lists (kecamatan/desa/dusun/rt). -->
<!-- ============================================================= -->
<style>
    .crud-page { --ux-ink:#1e293b; --ux-muted:#64748b; --ux-card:#ffffff; --ux-border:#e2e8f0; --ux-soft:#f1f5f9; --ux-soft2:#f8fafc; color: var(--ux-ink); }
    body.dark-mode .crud-page { --ux-ink:#e8eef6; --ux-muted:#94a3b8; --ux-card:#1f2a3a; --ux-border:#334155; --ux-soft:#243040; --ux-soft2:#1b2433; }
    .crud-page .content { padding-top: 1rem; }

    /* ---- Head ---- */
    .crud-head { margin-bottom: .85rem; }
    .crud-head h1 { font-size: 1.3rem; font-weight: 700; margin: 0; color: var(--ux-ink); display: flex; align-items: center; gap: .6rem; }
    .crud-head h1 .h-ico { width: 34px; height: 34px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: .95rem; color: #fff; background: #2563eb; flex: 0 0 auto; }
    .crud-page .breadcrumb { margin: 0; background: transparent; padding: 0; font-size: .82rem; }
    .crud-page .breadcrumb a { color: var(--ux-muted); }
    .crud-page .breadcrumb-item.active { color: var(--ux-ink); font-weight: 600; }
    .crud-sub { font-size: .84rem; color: var(--ux-muted); margin-top: .25rem; display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
    .crud-sub .chip { display: inline-flex; align-items: center; gap: .35rem; background: var(--ux-soft); border: 1px solid var(--ux-border); border-radius: 999px; padding: .15rem .6rem; color: var(--ux-ink); font-weight: 600; font-size: .78rem; }
    .crud-sub .chip.chip-desa { background: rgba(22,163,74,.12); border-color: rgba(22,163,74,.35); color: #15803d; }
    body.dark-mode .crud-sub .chip.chip-desa { color: #4ade80; }
    .crud-sub .chip.chip-filter { background: rgba(37,99,235,.12); border-color: rgba(37,99,235,.35); color: #1d4ed8; }
    body.dark-mode .crud-sub .chip.chip-filter { color: #93c5fd; }

    /* ---- KPI cards ---- */
    .crud-kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 1.1rem; }
    @media (max-width: 991px) { .crud-kpis { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 420px) { .crud-kpis { grid-template-columns: 1fr 1fr; gap: 10px; } }
    .crud-kpi { position: relative; background: var(--ux-card); border: 1px solid var(--ux-border); border-left: 4px solid var(--kpi-accent,#2563eb); border-radius: 12px; padding: .85rem .95rem; box-shadow: 0 2px 10px rgba(0,0,0,.05); display: flex; align-items: center; gap: .8rem; overflow: hidden; }
    .crud-kpi .k-ico { width: 42px; height: 42px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.02rem; color: #fff; background: var(--kpi-accent,#2563eb); flex: 0 0 auto; }
    .crud-kpi .k-body { min-width: 0; }
    .crud-kpi .k-label { font-size: .68rem; letter-spacing: .04em; text-transform: uppercase; font-weight: 700; color: var(--ux-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .crud-kpi .k-value { font-size: 1.45rem; font-weight: 800; line-height: 1.15; color: var(--ux-ink); font-variant-numeric: tabular-nums; }
    .crud-kpi .k-sub { font-size: .72rem; color: var(--ux-muted); }
    @media (max-width: 576px) { .crud-kpi .k-label { white-space: normal; } }

    /* ---- Toolbar ---- */
    .crud-toolbar { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.05); padding: .7rem .9rem; margin-bottom: 1rem; display: flex; flex-wrap: wrap; gap: .6rem .9rem; align-items: flex-end; }
    .crud-toolbar .tb-field { display: flex; flex-direction: column; gap: .2rem; min-width: 132px; }
    .crud-toolbar .tb-field.grow { flex: 1 1 160px; }
    .crud-toolbar label { font-size: .7rem; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; color: var(--ux-muted); margin: 0; display: flex; align-items: center; gap: .3rem; }
    .crud-toolbar .form-control { height: 36px; border-radius: 8px; border-color: var(--ux-border); background: var(--ux-card); color: var(--ux-ink); font-size: .86rem; }
    .crud-toolbar .form-control:focus { border-color: #93c5fd; box-shadow: 0 0 0 .12rem rgba(37,99,235,.15); }
    .crud-toolbar .tb-actions { display: flex; flex-wrap: wrap; gap: .4rem; align-items: center; margin-left: auto; }
    body.dark-mode .crud-toolbar .form-control { background: var(--ux-soft); }

    /* ---- Panel ---- */
    .crud-panel { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.05); overflow: hidden; margin-bottom: 1rem; }
    .crud-panel-head { display: flex; align-items: center; gap: .55rem; padding: .8rem 1rem; border-bottom: 1px solid var(--ux-border); background: var(--ux-soft2); font-weight: 700; font-size: .92rem; color: var(--ux-ink); }
    .crud-panel-head .ico { width: 28px; height: 28px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: .76rem; flex: 0 0 auto; }
    .crud-panel-head .head-tools { margin-left: auto; display: flex; gap: .4rem; align-items: center; }
    .crud-panel-body { padding: 1rem; }
    .crud-panel-body.p-0 { padding: 0; }

    /* ---- Buttons ---- */
    .crud-page .btn { border-radius: 8px; font-weight: 600; }
    .crud-page .btn-primary { background: #2563eb; border-color: #2563eb; }
    .crud-page .btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }
    .crud-page .btn-info { background: #0891b2; border-color: #0891b2; }
    .crud-page .btn-secondary { background: #64748b; border-color: #64748b; }
    .crud-page .btn-warning { background: #f59e0b; border-color: #f59e0b; color: #fff; }
    .crud-page .btn-danger { background: #dc2626; border-color: #dc2626; }
    .crud-page .btn-success { background: #16a34a; border-color: #16a34a; }
    .crud-page .btn-success:hover { background: #15803d; border-color: #15803d; }
    .crud-page .btn-default { background: var(--ux-card); border: 1px solid var(--ux-border); color: var(--ux-ink); }
    .crud-page .btn-default:hover { background: var(--ux-soft); color: var(--ux-ink); }
    .crud-page .btn-sm { font-size: .8rem; }
    .crud-page .btn-flat { box-shadow: none !important; }
    .crud-page .btn-group .btn { border-radius: 7px !important; margin: 0 1px; }

    /* ---- DataTables / tables (flat) ---- */
    .crud-page table.dataTable, .crud-page table.table { color: var(--ux-ink); }
    .crud-page table.dataTable thead th, .crud-page table.table thead th { background: var(--ux-soft2); color: var(--ux-muted); font-size: .68rem; text-transform: uppercase; letter-spacing: .04em; font-weight: 700; border-bottom: 1px solid var(--ux-border) !important; border-top: none; vertical-align: middle; }
    .crud-page table.dataTable tbody td, .crud-page table.table tbody td { color: var(--ux-ink); border-color: var(--ux-border); vertical-align: middle; }
    .crud-page table.dataTable.table-hover tbody tr:hover, .crud-page table.table-hover tbody tr:hover { background: var(--ux-soft2); }
    .crud-page table.dataTable tbody tr.odd, .crud-page table.table-striped tbody tr:nth-of-type(odd) { background: transparent; }
    .crud-page table.dataTable tbody tr.even, .crud-page table.table-striped tbody tr:nth-of-type(even) { background: rgba(148,163,184,.05); }
    .crud-page .table thead.thead-dark th { background: #1e293b; color: #e8eef6; }
    .crud-page .table-bordered td, .crud-page .table-bordered th { border-color: var(--ux-border); }
    .crud-page .dataTables_wrapper .dataTables_filter input,
    .crud-page .dataTables_wrapper .dataTables_length select { border: 1px solid var(--ux-border); border-radius: 8px; background: var(--ux-card); color: var(--ux-ink); padding: .25rem .5rem; }
    .crud-page .dataTables_wrapper .dataTables_length, .crud-page .dataTables_wrapper .dataTables_filter,
    .crud-page .dataTables_wrapper .dataTables_info, .crud-page .dataTables_wrapper .dataTables_paginate { color: var(--ux-muted); font-size: .82rem; }
    .crud-page .page-link { color: var(--ux-ink); border-color: var(--ux-border); background: var(--ux-card); }
    .crud-page .page-item.active .page-link { background: #2563eb; border-color: #2563eb; color: #fff; }
    .crud-page .table-responsive { border-radius: 10px; }
    .crud-page code, .crud-page .text-monospace { color: #64748b; }
    body.dark-mode .crud-page code, body.dark-mode .crud-page .text-monospace { color: #93c5fd; }

    /* ---- Badges / pills ---- */
    .crud-page .badge-light { background: var(--ux-soft); color: var(--ux-ink); border-color: var(--ux-border) !important; }
    .crud-pill { display: inline-flex; align-items: center; gap: .3rem; border-radius: 999px; padding: .18rem .55rem; font-size: .72rem; font-weight: 700; line-height: 1; white-space: nowrap; }
    .crud-pill.info { background: rgba(37,99,235,.12); color: #1d4ed8; }
    .crud-pill.ok { background: rgba(22,163,74,.12); color: #15803d; }
    .crud-pill.mute { background: var(--ux-soft); color: var(--ux-muted); }
    body.dark-mode .crud-pill.info { color: #93c5fd; }
    body.dark-mode .crud-pill.ok { color: #4ade80; }

    /* ---- Collapsible groups (data_tabel) ---- */
    .crud-group { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.05); margin-bottom: .7rem; overflow: hidden; }
    .crud-group-head { display: flex; align-items: center; gap: .65rem; width: 100%; text-align: left; padding: .78rem 1rem; background: var(--ux-card); border: none; color: var(--ux-ink); font-weight: 700; font-size: .92rem; }
    .crud-group-head:hover { background: var(--ux-soft2); }
    .crud-group-head .ico { width: 30px; height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: .8rem; flex: 0 0 auto; }
    .crud-group-head .g-count { margin-left: auto; font-size: .72rem; font-weight: 700; color: var(--ux-muted); background: var(--ux-soft); border: 1px solid var(--ux-border); border-radius: 999px; padding: .12rem .55rem; }
    .crud-group-head .g-chev { color: var(--ux-muted); transition: transform .2s ease; margin-left: .5rem; }
    .crud-group-head[aria-expanded="true"] .g-chev { transform: rotate(180deg); }
    .crud-group-body { border-top: 1px solid var(--ux-border); }

    /* ---- Empty state ---- */
    .crud-empty { text-align: center; padding: 2.6rem 1rem; }
    .crud-empty .e-ico { width: 60px; height: 60px; border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--ux-muted); background: var(--ux-soft); margin-bottom: .9rem; }
    .crud-empty h5 { color: var(--ux-ink); font-weight: 700; }
    .crud-empty p { color: var(--ux-muted); font-size: .86rem; }

    /* ---- Forms ---- */
    .crud-page .form-control { background: var(--ux-card); border: 1px solid var(--ux-border); color: var(--ux-ink); border-radius: 8px; }
    .crud-page .form-control:focus { border-color: #93c5fd; box-shadow: 0 0 0 .12rem rgba(37,99,235,.15); }
    body.dark-mode .crud-page .form-control { background: var(--ux-soft); color: var(--ux-ink); }
    .crud-page .form-control::placeholder { color: #94a3b8; }
    .crud-page .form-control:disabled, .crud-page .form-control[disabled] { background: var(--ux-soft); opacity: .8; }
    .crud-page .form-group > label, .crud-page .crud-field > label { font-size: .8rem; font-weight: 600; color: var(--ux-muted); margin-bottom: .3rem; }
    .crud-page .form-text { font-size: .74rem; }
    .crud-page textarea.form-control { min-height: 84px; }
    .crud-grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0 1rem; }
    @media (max-width: 767px) { .crud-grid2 { grid-template-columns: 1fr; } }
    /* permission checkbox grid */
    .crud-perm-group { margin-top: 1rem; }
    .crud-perm-group h6 { font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; color: var(--ux-muted); font-weight: 700; margin: 0 0 .55rem; border-bottom: 1px dashed var(--ux-border); padding-bottom: .35rem; }
    .crud-perm { display: grid; grid-template-columns: repeat(3, 1fr); gap: .35rem 1rem; }
    @media (max-width: 991px) { .crud-perm { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 575px) { .crud-perm { grid-template-columns: 1fr; } }
    .crud-perm .form-check { margin: 0 0 .25rem; }
    body.dark-mode .crud-page .form-check-label, body.dark-mode .crud-page .custom-control-label { color: var(--ux-ink); }
    .crud-page .form-check-input { margin-top: .2rem; }
    .crud-page .form-check-label code { font-size: .7rem; }
    /* sticky form footer */
    .crud-formfoot { position: sticky; bottom: 0; z-index: 5; display: flex; gap: .6rem; justify-content: flex-end; align-items: center; padding: .8rem 1rem; background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; box-shadow: 0 -2px 10px rgba(0,0,0,.06); }
    .crud-formfoot .hint { margin-right: auto; font-size: .78rem; color: var(--ux-muted); }
    /* file upload */
    .crud-page .custom-file-label { background: var(--ux-card); border-color: var(--ux-border); color: var(--ux-muted); border-radius: 8px; }
    body.dark-mode .crud-page .custom-file-label { background: var(--ux-soft); color: var(--ux-muted); }
    body.dark-mode .crud-page .custom-file-label::after { background: var(--ux-soft2); color: var(--ux-ink); border-left: 1px solid var(--ux-border); }
    /* alert */
    .crud-page .alert { border-radius: 10px; border: 1px solid transparent; }
    .crud-page .alert-danger { background: rgba(220,38,38,.08); border-color: rgba(220,38,38,.25); color: #b91c1c; }
    body.dark-mode .crud-page .alert-danger { color: #f87171; }
    .crud-page .alert-success { background: rgba(22,163,74,.08); border-color: rgba(22,163,74,.25); color: #15803d; }
    body.dark-mode .crud-page .alert-success { color: #4ade80; }
</style>
