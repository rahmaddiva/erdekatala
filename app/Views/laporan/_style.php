<!-- ============================================================= -->
<!-- Laporan — shared flat styles (per design-system/erdekatala/MASTER.md) -->
<!-- Wrapped in .lap-page. No gradients, no glassmorphism. Solid + 1px border + soft shadow only. -->
<!-- ============================================================= -->
<style>
    .lap-page { --ux-ink:#1e293b; --ux-muted:#64748b; --ux-card:#ffffff; --ux-border:#e2e8f0; --ux-soft:#f1f5f9; --ux-soft2:#f8fafc; color: var(--ux-ink); }
    body.dark-mode .lap-page { --ux-ink:#e8eef6; --ux-muted:#94a3b8; --ux-card:#1f2a3a; --ux-border:#334155; --ux-soft:#243040; --ux-soft2:#1b2433; }
    .lap-page .content { padding-top: 1rem; }

    /* ---- Head ---- */
    .lap-head { margin-bottom: .85rem; }
    .lap-head h1 { font-size: 1.3rem; font-weight: 700; margin: 0; color: var(--ux-ink); display: flex; align-items: center; gap: .6rem; }
    .lap-head h1 .h-ico { width: 34px; height: 34px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: .95rem; color: #fff; background: #2563eb; flex: 0 0 auto; }
    .lap-page .breadcrumb { margin: 0; background: transparent; padding: 0; font-size: .82rem; }
    .lap-page .breadcrumb a { color: var(--ux-muted); }
    .lap-page .breadcrumb-item.active { color: var(--ux-ink); font-weight: 600; }
    .lap-sub { font-size: .84rem; color: var(--ux-muted); margin-top: .25rem; display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
    .lap-sub .chip { display: inline-flex; align-items: center; gap: .35rem; background: var(--ux-soft); border: 1px solid var(--ux-border); border-radius: 999px; padding: .15rem .6rem; color: var(--ux-ink); font-weight: 600; font-size: .78rem; }

    /* ---- Toolbar (filters + actions) ---- */
    .lap-toolbar { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.05); padding: .7rem .9rem; margin-bottom: 1rem; display: flex; flex-wrap: wrap; gap: .6rem .9rem; align-items: flex-end; }
    .lap-toolbar .tb-field { display: flex; flex-direction: column; gap: .2rem; min-width: 132px; }
    .lap-toolbar .tb-field.grow { flex: 1 1 160px; }
    .lap-toolbar label { font-size: .7rem; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; color: var(--ux-muted); margin: 0; display: flex; align-items: center; gap: .3rem; }
    .lap-toolbar .form-control { height: 36px; border-radius: 8px; border-color: var(--ux-border); background: var(--ux-card); color: var(--ux-ink); font-size: .86rem; }
    .lap-toolbar select.form-control { padding-right: 1.6rem; }
    .lap-toolbar .form-control:focus { border-color: #93c5fd; box-shadow: 0 0 0 .12rem rgba(37,99,235,.15); }
    .lap-toolbar .tb-actions { display: flex; flex-wrap: wrap; gap: .4rem; align-items: center; margin-left: auto; }
    .lap-toolbar .btn { border-radius: 8px; height: 36px; display: inline-flex; align-items: center; gap: .35rem; font-weight: 600; font-size: .84rem; }
    .lap-toolbar .btn-sm { height: 36px; }
    body.dark-mode .lap-toolbar .form-control { background: var(--ux-soft); }
    body.dark-mode .lap-page .btn-outline-secondary { color: #cbd5e1; border-color: var(--ux-border); }
    /* Select2 inside toolbar: match control height/radius */
    .lap-toolbar .tb-field { min-width: 0; }
    .lap-toolbar .select2-container { width: 100% !important; }
    .lap-toolbar .select2-container--bootstrap4 .select2-selection {
        height: 36px; border-radius: 8px; border-color: var(--ux-border);
        background: var(--ux-card); display: flex; align-items: center;
    }
    .lap-toolbar .select2-container--bootstrap4 .select2-selection__rendered { line-height: 34px; color: var(--ux-ink); font-size: .86rem; padding-left: .5rem; }
    .lap-toolbar .select2-container--bootstrap4 .select2-selection__arrow { height: 34px; }
    .lap-toolbar .select2-container--bootstrap4.select2-container--focus .select2-selection,
    .lap-toolbar .select2-container--bootstrap4.select2-container--open .select2-selection { border-color: #93c5fd; box-shadow: 0 0 0 .12rem rgba(37,99,235,.15); }
    body.dark-mode .lap-toolbar .select2-container--bootstrap4 .select2-selection { background: var(--ux-soft); }
    body.dark-mode .lap-toolbar .select2-container--bootstrap4 .select2-selection__rendered { color: var(--ux-ink); }

    /* ---- KPI cards ---- */
    .lap-kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 1.1rem; }
    @media (max-width: 991px) { .lap-kpis { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 420px) { .lap-kpis { grid-template-columns: 1fr 1fr; gap: 10px; } }
    .lap-kpi { position: relative; background: var(--ux-card); border: 1px solid var(--ux-border); border-left: 4px solid var(--kpi-accent,#2563eb); border-radius: 12px; padding: .85rem .95rem; box-shadow: 0 2px 10px rgba(0,0,0,.05); display: flex; align-items: center; gap: .8rem; overflow: hidden; }
    .lap-kpi .k-ico { width: 42px; height: 42px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.02rem; color: #fff; background: var(--kpi-accent,#2563eb); flex: 0 0 auto; }
    .lap-kpi .k-body { min-width: 0; }
    .lap-kpi .k-label { font-size: .68rem; letter-spacing: .04em; text-transform: uppercase; font-weight: 700; color: var(--ux-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lap-kpi .k-value { font-size: 1.45rem; font-weight: 800; line-height: 1.15; color: var(--ux-ink); font-variant-numeric: tabular-nums; }
    .lap-kpi .k-sub { font-size: .72rem; color: var(--ux-muted); }

    /* ---- Panels & cards ---- */
    .lap-panel { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.05); overflow: hidden; }
    .lap-panel-head { display: flex; align-items: center; gap: .55rem; padding: .8rem 1rem; border-bottom: 1px solid var(--ux-border); background: var(--ux-soft2); font-weight: 700; font-size: .92rem; color: var(--ux-ink); }
    .lap-panel-head .ico { width: 28px; height: 28px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: .76rem; flex: 0 0 auto; }
    .lap-panel-body { padding: 1rem; }

    /* ---- Desa cards (kecamatan) ---- */
    .lap-cardgrid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    @media (max-width: 991px) { .lap-cardgrid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 575px) { .lap-cardgrid { grid-template-columns: 1fr; } }
    .lap-desa-card { background: var(--ux-card); border: 1px solid var(--ux-border); border-left: 4px solid var(--dc-accent,#16a34a); border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.05); display: flex; flex-direction: column; }
    .lap-desa-card .dc-head { display: flex; align-items: flex-start; justify-content: space-between; gap: .5rem; padding: .8rem .9rem .5rem; }
    .lap-desa-card .dc-title { font-weight: 700; font-size: .95rem; color: var(--ux-ink); display: flex; align-items: center; gap: .45rem; min-width: 0; }
    .lap-desa-card .dc-title i { color: var(--ux-muted); }
    .lap-desa-card .dc-title span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lap-desa-card .dc-body { padding: .1rem .9rem .6rem; flex: 1; }
    .lap-desa-card .dc-stats { display: flex; gap: 1.2rem; margin-top: .55rem; }
    .lap-desa-card .dc-stat .n { font-weight: 800; font-size: 1.05rem; font-variant-numeric: tabular-nums; }
    .lap-desa-card .dc-stat .t { font-size: .68rem; text-transform: uppercase; letter-spacing: .03em; color: var(--ux-muted); font-weight: 600; }
    .lap-desa-card .dc-foot { display: flex; gap: .4rem; justify-content: flex-end; padding: .55rem .9rem; border-top: 1px dashed var(--ux-border); flex-wrap: wrap; }
    .lap-desa-card .dc-foot .btn { border-radius: 8px; font-size: .8rem; font-weight: 600; }

    /* ---- Status pill ---- */
    .lap-pill { display: inline-flex; align-items: center; gap: .3rem; border-radius: 999px; padding: .18rem .55rem; font-size: .72rem; font-weight: 700; line-height: 1; white-space: nowrap; }
    .lap-pill.ok { background: rgba(22,163,74,.12); color: #15803d; }
    .lap-pill.warn { background: rgba(245,158,11,.14); color: #b45309; }
    .lap-pill.bad { background: rgba(220,38,38,.12); color: #b91c1c; }
    .lap-pill.info { background: rgba(37,99,235,.12); color: #1d4ed8; }
    .lap-pill.mute { background: var(--ux-soft); color: var(--ux-muted); }
    body.dark-mode .lap-pill.ok { color: #4ade80; }
    body.dark-mode .lap-pill.warn { color: #fbbf24; }
    body.dark-mode .lap-pill.bad { color: #f87171; }
    body.dark-mode .lap-pill.info { color: #93c5fd; }

    /* ---- Progress ---- */
    .lap-prog { height: 8px; border-radius: 8px; background: var(--ux-soft); overflow: hidden; }
    .lap-prog > span { display: block; height: 100%; border-radius: 8px; transition: width .3s ease; }

    /* ---- Year divider (desa timeline) ---- */
    .lap-year { display: flex; align-items: center; gap: .75rem; margin: 1.4rem 0 .8rem; }
    .lap-year .y-badge { background: #2563eb; color: #fff; font-weight: 800; border-radius: 9px; padding: .2rem .7rem; font-size: .9rem; font-variant-numeric: tabular-nums; }
    .lap-year .y-line { flex: 1; height: 1px; background: var(--ux-border); }
    .lap-year .y-count { font-size: .78rem; color: var(--ux-muted); font-weight: 600; }

    /* ---- Month accordion (desa) ---- */
    .lap-acc { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.05); margin-bottom: .6rem; overflow: hidden; }
    .lap-acc .acc-head { display: flex; align-items: center; gap: .8rem; padding: .7rem .9rem; cursor: pointer; user-select: none; }
    .lap-acc .acc-head:hover { background: var(--ux-soft2); }
    .lap-acc .m-badge { flex: 0 0 auto; min-width: 92px; text-align: center; border-radius: 9px; padding: .32rem .6rem; font-weight: 700; font-size: .84rem; }
    .lap-acc .acc-meta { flex: 1; min-width: 0; display: flex; align-items: center; gap: .6rem; flex-wrap: wrap; color: var(--ux-muted); font-size: .82rem; }
    .lap-acc .acc-right { display: flex; align-items: center; gap: .6rem; }
    .lap-acc .acc-right .pct { font-weight: 800; font-variant-numeric: tabular-nums; }
    .lap-acc .acc-right .pct.ok { color: #15803d; }
    .lap-acc .acc-right .pct.bad { color: #dc2626; }
    body.dark-mode .lap-acc .acc-right .pct.ok { color: #4ade80; }
    body.dark-mode .lap-acc .acc-right .pct.bad { color: #f87171; }

    /* Badge "… Jiwa" di tabel laporan (AdminLTE badge-info) — theme-aware.
       Default #17a2b8 + putih hanya ~3.04:1; ini menaikkan kontras light & dark. */
    .lap-page .badge.badge-info { background: #1d4ed8; color: #fff; }
    body.dark-mode .lap-page .badge.badge-info { background: rgba(59, 130, 246, .28); color: #93c5fd; }
    .lap-acc .chev { color: var(--ux-muted); transition: transform .2s ease; }
    .lap-acc .acc-head[aria-expanded="true"] .chev { transform: rotate(180deg); }

    /* ---- Tables ---- */
    .lap-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
    .lap-table thead th { background: var(--ux-soft2); color: var(--ux-muted); font-size: .68rem; text-transform: uppercase; letter-spacing: .04em; font-weight: 700; padding: .55rem .7rem; border-bottom: 1px solid var(--ux-border); white-space: nowrap; }
    .lap-table tbody td { padding: .55rem .7rem; border-bottom: 1px solid var(--ux-border); color: var(--ux-ink); vertical-align: middle; }
    .lap-table tbody tr:hover { background: var(--ux-soft2); }
    .lap-table tbody tr:last-child td { border-bottom: none; }
    .lap-table .num { font-variant-numeric: tabular-nums; text-align: right; }
    .lap-table .ctr { text-align: center; }
    body.dark-mode .lap-table thead th { background: var(--ux-soft); }
    .lap-tablewrap { overflow-x: auto; border: 1px solid var(--ux-border); border-radius: 10px; background: var(--ux-card); }

    /* ---- DataTables flat overrides (dinas) ---- */
    .lap-page .dataTables_wrapper .dataTables_filter input,
    .lap-page .dataTables_wrapper .dataTables_length select { border: 1px solid var(--ux-border); border-radius: 8px; background: var(--ux-card); color: var(--ux-ink); padding: .25rem .5rem; }
    .lap-page .dataTables_wrapper .dataTables_length, .lap-page .dataTables_wrapper .dataTables_filter, .lap-page .dataTables_wrapper .dataTables_info, .lap-page .dataTables_wrapper .dataTables_paginate { color: var(--ux-muted); font-size: .82rem; }
    .lap-page table.dataTable thead th { background: var(--ux-soft2); color: var(--ux-muted); font-size: .68rem; text-transform: uppercase; letter-spacing: .04em; border-bottom: 1px solid var(--ux-border) !important; }
    .lap-page table.dataTable tbody td { color: var(--ux-ink); border-color: var(--ux-border); vertical-align: middle; }
    .lap-page table.dataTable.table-hover tbody tr:hover { background: var(--ux-soft2); }
    .lap-page table.dataTable tbody tr.odd { background: transparent; }
    .lap-page table.dataTable tbody tr.even { background: rgba(148,163,184,.04); }
    .lap-page .page-link { color: var(--ux-ink); border-color: var(--ux-border); background: var(--ux-card); }
    .lap-page .page-item.active .page-link { background: #2563eb; border-color: #2563eb; color: #fff; }
    .lap-page .table thead th.search-th { padding: .35rem .45rem; }
    .lap-page .search-input { height: 30px !important; font-size: .8rem; border-radius: 7px !important; border-color: var(--ux-border) !important; background: var(--ux-card) !important; color: var(--ux-ink) !important; }
    body.dark-mode .lap-page .search-input { background: var(--ux-soft) !important; }

    /* ---- Buttons (flat) ---- */
    .lap-page .btn { border-radius: 8px; font-weight: 600; }
    .lap-page .btn-primary { background: #2563eb; border-color: #2563eb; }
    .lap-page .btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }
    .lap-page .btn-info { background: #0891b2; border-color: #0891b2; }
    .lap-page .btn-success { background: #16a34a; border-color: #16a34a; }
    .lap-page .btn-xs { padding: .18rem .4rem; font-size: .74rem; border-radius: 6px; }

    /* ---- Empty state ---- */
    .lap-empty { text-align: center; padding: 2.6rem 1rem; }
    .lap-empty .e-ico { width: 60px; height: 60px; border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--ux-muted); background: var(--ux-soft); margin-bottom: .9rem; }
    .lap-empty h5 { color: var(--ux-ink); font-weight: 700; }
    .lap-empty p { color: var(--ux-muted); font-size: .86rem; }

    /* ---- Polish ---- */
    /* Keep row action buttons on one line in the DataTable "Aksi" column */
    .lap-page table.dataTable th:last-child, .lap-page table.dataTable td:last-child { white-space: nowrap; }
    .lap-page #tableLaporanServerSide th:last-child { width: 132px; }
    .lap-page table.dataTable td:last-child .btn { margin: 0 1px; padding-left: .38rem; padding-right: .38rem; }
    /* Hide sort arrows inside the search-row header cells */
    .lap-page table.dataTable thead th.search-th::before,
    .lap-page table.dataTable thead th.search-th::after { display: none !important; content: none !important; }
    .lap-page table.dataTable thead th.search-th { cursor: default; }
    /* Let KPI labels wrap on small screens instead of truncating */
    @media (max-width: 576px) { .lap-kpi .k-label { white-space: normal; } }

    /* ---- Small util ---- */
    .lap-page .text-mono { font-variant-numeric: tabular-nums; }
</style>
