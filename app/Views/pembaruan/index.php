<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>
<?= $this->include('laporan/_style') ?>

<style>
    /* ===== Pembaruan aplikasi — timeline rilis (flat, design-system/erdekatala/MASTER.md) ===== */
    .pb-hero { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.05); padding: 1.1rem 1.2rem; margin-bottom: 1rem; display: flex; flex-wrap: wrap; gap: 1rem 2rem; align-items: center; justify-content: space-between; }
    .pb-hero .pb-ver { display: flex; align-items: center; gap: .85rem; }
    .pb-hero .pb-ver .v-ico { width: 46px; height: 46px; border-radius: 12px; background: #2563eb; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; flex: 0 0 auto; }
    .pb-hero .pb-ver .v-label { font-size: .7rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--ux-muted); }
    .pb-hero .pb-ver .v-num { font-size: 1.35rem; font-weight: 700; color: var(--ux-ink); line-height: 1.1; }
    .pb-hero .pb-ver .v-date { font-size: .8rem; color: var(--ux-muted); }
    .pb-hero .pb-meta { display: flex; flex-wrap: wrap; gap: .45rem; }
    .pb-hero .pb-meta .chip { display: inline-flex; align-items: center; gap: .35rem; background: var(--ux-soft); border: 1px solid var(--ux-border); border-radius: 999px; padding: .22rem .7rem; font-size: .78rem; font-weight: 600; color: var(--ux-ink); white-space: nowrap; }
    .pb-hero .pb-meta .chip i { color: #2563eb; }

    .pb-timeline { position: relative; padding-left: 1.55rem; }
    .pb-timeline::before { content: ""; position: absolute; left: .55rem; top: .4rem; bottom: .4rem; width: 2px; background: var(--ux-border); }
    .pb-item { position: relative; margin-bottom: 1rem; }
    .pb-item:last-child { margin-bottom: 0; }
    .pb-item::before { content: ""; position: absolute; left: -1.31rem; top: 1.15rem; width: 12px; height: 12px; border-radius: 50%; background: var(--ux-card); border: 3px solid var(--ux-border); }
    .pb-item.latest::before { border-color: #2563eb; }
    .pb-card { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.05); padding: .9rem 1.05rem; }
    .pb-card .pb-head { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem .75rem; }
    .pb-card .pb-date { font-size: .74rem; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; color: var(--ux-muted); background: var(--ux-soft); border: 1px solid var(--ux-border); border-radius: 999px; padding: .18rem .65rem; }
    .pb-card h3 { font-size: 1rem; font-weight: 700; margin: 0; color: var(--ux-ink); }
    .pb-card .pb-kat { display: inline-flex; align-items: center; gap: .3rem; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; border-radius: 6px; padding: .16rem .5rem; color: #fff; }
    .pb-card .pb-new { font-size: .66rem; font-weight: 800; text-transform: uppercase; letter-spacing: .05em; color: #2563eb; border: 1px solid #2563eb; border-radius: 999px; padding: .1rem .5rem; }
    .pb-card ul { margin: .6rem 0 0; padding-left: 1.1rem; }
    .pb-card li { font-size: .87rem; color: var(--ux-ink); margin-bottom: .3rem; line-height: 1.5; }
    .pb-card li:last-child { margin-bottom: 0; }
    .pb-card li::marker { color: #2563eb; }

    body.dark-mode .pb-hero .pb-ver .v-num,
    body.dark-mode .pb-card h3,
    body.dark-mode .pb-card li { color: var(--ux-ink); }
</style>

<div class="content-wrapper lap-page">
    <section class="content">
        <div class="container-fluid">

            <div class="lap-head d-flex justify-content-between align-items-start flex-wrap" style="gap:.5rem;">
                <div>
                    <h1><span class="h-ico"><i class="fas fa-rocket"></i></span><?= esc($title) ?></h1>
                    <div class="lap-sub">
                        <span class="chip"><i class="fas fa-code-branch"></i> <?= esc($versi) ?></span>
                        <span class="chip"><i class="fas fa-clock"></i> Terbaru <?= esc($rilisTerbaru) ?></span>
                    </div>
                </div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Pembaruan Aplikasi</li>
                </ol>
            </div>

            <div class="pb-hero">
                <div class="pb-ver">
                    <span class="v-ico"><i class="fas fa-code-branch"></i></span>
                    <div>
                        <div class="v-label">Versi aplikasi</div>
                        <div class="v-num">Erdekatala <?= esc($versi) ?></div>
                        <div class="v-date">Rilis terbaru: <?= esc($rilisTerbaru) ?></div>
                    </div>
                </div>
                <div class="pb-meta">
                    <span class="chip"><i class="fas fa-layer-group"></i> <?= (int) $totalRilis ?> rilis tercatat</span>
                    <span class="chip"><i class="fas fa-list-check"></i> <?= (int) $totalPerubahan ?> perubahan</span>
                    <span class="chip"><i class="fas fa-fire"></i> CodeIgniter <?= esc($ciVersion) ?></span>
                    <span class="chip"><i class="fab fa-php"></i> PHP <?= esc($phpVersion) ?></span>
                </div>
            </div>

            <div class="pb-timeline">
                <?php foreach ($rilis as $i => $r): $kat = $r['kategori_meta']; ?>
                    <div class="pb-item <?= $i === 0 ? 'latest' : '' ?>">
                        <article class="pb-card">
                            <div class="pb-head">
                                <span class="pb-date"><i class="far fa-calendar-alt mr-1"></i><?= esc($r['tanggal_label']) ?></span>
                                <h3><?= esc($r['judul']) ?></h3>
                                <span class="pb-kat" style="background:<?= esc($kat['color']) ?>;">
                                    <i class="fas <?= esc($kat['icon']) ?>"></i><?= esc($kat['label']) ?>
                                </span>
                                <?php if ($i === 0): ?><span class="pb-new">Terbaru</span><?php endif; ?>
                            </div>
                            <ul>
                                <?php foreach ($r['items'] as $item): ?>
                                    <li><?= esc($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <p class="mt-3 mb-0" style="font-size:.78rem;color:var(--ux-muted);">
                <i class="fas fa-info-circle mr-1"></i>
                Riwayat ini ditulis di kode (<code>app/Controllers/PembaruanController.php</code>), bukan dari database.
                Setiap rilis baru: tambah satu entri di <code>RILIS</code> dan naikkan <code>VERSI</code>.
            </p>

        </div>
    </section>
</div>

<?= $this->endSection() ?>
