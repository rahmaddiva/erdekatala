<?= $this->extend('templates/main') ?>
<?= $this->section('content') ?>

<style>
    /* ============ CHART GENERATOR (selaras dashboard ds-*) ============ */
    .ds-page { --ux-ink:#1e293b; --ux-muted:#64748b; --ux-card:#ffffff; --ux-border:#e2e8f0; --ux-soft:#f1f5f9; --ux-soft2:#f8fafc; }
    body.dark-mode .ds-page { --ux-ink:#e8eef6; --ux-muted:#94a3b8; --ux-card:#1f2a3a; --ux-border:#334155; --ux-soft:#243040; --ux-soft2:#1b2433; }
    .ds-page { color: var(--ux-ink); }
    .ds-page .content { padding-top: 1rem; }

    .ds-head h1 { font-size: 1.3rem; font-weight: 700; color: var(--ux-ink); margin: 0; }
    .ds-head p { color: var(--ux-muted); font-size: .86rem; margin: .25rem 0 0; }

    .ds-card { background: var(--ux-card); border: 1px solid var(--ux-border); border-radius: 12px; overflow: hidden; margin-bottom: 1rem; }
    .ds-card-head { display: flex; align-items: center; gap: .55rem; font-weight: 700; font-size: .92rem; color: var(--ux-ink); padding: .75rem 1.05rem; border-bottom: 1px solid var(--ux-border); background: var(--ux-soft2); }
    .ds-card-head .ico { width: 28px; height: 28px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: .76rem; flex: 0 0 auto; background: #dc2626; }
    .ds-card-body { padding: 1.05rem; }
    .ds-card-body .text-muted { color: var(--ux-muted) !important; font-size: .86rem; }

    .ds-alert { display: flex; align-items: center; gap: .8rem; padding: .85rem 1.1rem; border-radius: 11px; border: 1px solid; margin-bottom: 1rem; }
    .ds-alert .aico { width: 38px; height: 38px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: .95rem; flex: 0 0 auto; }
    .ds-alert .abody { flex: 1; min-width: 0; }
    .ds-alert .atitle { font-weight: 700; font-size: .9rem; margin: 0 0 1px; }
    .ds-alert .atext { font-size: .84rem; color: var(--ux-muted); margin: 0; }
    .ds-alert.warn { background: #fffbeb; border-color: #fde68a; }
    .ds-alert.warn .aico { background: #f59e0b; }
    body.dark-mode .ds-alert.warn { background: #2a2410; border-color: #5c4718; }
    body.dark-mode .ds-alert .atext { color: #cbd5e1; }

    .ds-filter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: .8rem; align-items: end; }
    .ds-filter-grid label { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; color: var(--ux-muted); margin-bottom: .3rem; }
    .ds-btn { display: inline-flex; align-items: center; gap: .45rem; background: #dc2626; color: #fff; border: 0; border-radius: 9px; padding: .55rem 1.1rem; font-weight: 700; font-size: .88rem; cursor: pointer; }
    .ds-btn:hover { background: #b91c1c; color: #fff; }
    .ds-btn:disabled { opacity: .55; cursor: not-allowed; }

    .ds-topic-list { display: flex; flex-wrap: wrap; gap: .35rem .9rem; margin: .9rem 0 0; padding: .8rem 1rem; background: var(--ux-soft2); border: 1px solid var(--ux-border); border-radius: 10px; font-size: .8rem; color: var(--ux-muted); }
    .ds-topic-list span::before { content: "•"; margin-right: .35rem; color: #dc2626; font-weight: 700; }
    .ds-locked { background: var(--ux-soft2); color: var(--ux-muted); font-weight: 600; display: flex; align-items: center; }
    .ds-locked .fa-lock { color: #94a3b8; font-size: .78rem; }
</style>

<div class="content-wrapper ds-page">
    <section class="content">
        <div class="container-fluid">
            <div class="ds-head mb-3">
                <h1>Generate Chart PDF per Subjudul</h1>
                <p>PDF ukuran 1414×1000 — satu halaman per subjudul berdata untuk desa terpilih.</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="ds-alert warn">
                    <span class="aico"><i class="fas fa-exclamation-triangle"></i></span>
                    <div class="abody">
                        <p class="atitle">Gagal generate</p>
                        <p class="atext"><?= esc(session()->getFlashdata('error')) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="ds-card">
                <div class="ds-card-head">
                    <span class="ico"><i class="fas fa-file-pdf"></i></span>
                    Pilih Wilayah
                    <span class="tools text-muted" style="font-weight:400;font-size:.78rem;">sesuai scope role Anda</span>
                </div>
                <div class="ds-card-body">
                    <form action="<?= base_url('dashboard/chart/generate') ?>" method="post" id="formChart">
                        <?= csrf_field() ?>
                        <div class="ds-filter-grid">
                            <?php if ($scope === 'dinas'): ?>
                            <div>
                                <label for="chart_kecamatan">Kecamatan</label>
                                <select name="id_kecamatan" id="chart_kecamatan" class="form-control">
                                    <option value="">— Pilih Kecamatan —</option>
                                    <?php foreach ($listKecamatan as $k): ?>
                                        <option value="<?= esc($k['id_kecamatan']) ?>" <?= ($selKec == $k['id_kecamatan']) ? 'selected' : '' ?>><?= esc($k['nama_kecamatan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for="chart_desa">Desa</label>
                                <select name="id_desa" id="chart_desa" class="form-control" required>
                                    <option value="">— Pilih Desa —</option>
                                    <?php foreach ($listDesa as $d): ?>
                                        <option value="<?= esc($d['id_desa']) ?>" <?= ($selDesa == $d['id_desa']) ? 'selected' : '' ?>><?= esc($d['nama_desa']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php else: ?>
                            <div>
                                <label>Kecamatan</label>
                                <div class="form-control ds-locked"><i class="fas fa-lock mr-1"></i><?= esc($listKecamatan[0]['nama_kecamatan'] ?? '-') ?></div>
                                <input type="hidden" name="id_kecamatan" value="<?= esc($selKec) ?>">
                            </div>
                            <?php if ($scope === 'kecamatan'): ?>
                            <div>
                                <label for="chart_desa">Desa (Kecamatan Anda)</label>
                                <select name="id_desa" id="chart_desa" class="form-control" required>
                                    <option value="">— Pilih Desa —</option>
                                    <?php foreach ($listDesa as $d): ?>
                                        <option value="<?= esc($d['id_desa']) ?>" <?= ($selDesa == $d['id_desa']) ? 'selected' : '' ?>><?= esc($d['nama_desa']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php else: ?>
                            <div>
                                <label>Desa</label>
                                <div class="form-control ds-locked"><i class="fas fa-lock mr-1"></i><?= esc($listDesa[0]['nama_desa'] ?? '-') ?></div>
                                <input type="hidden" name="id_desa" value="<?= esc($selDesa) ?>">
                            </div>
                            <?php endif; ?>
                            <?php endif; ?>
                            <div>
                                <button type="submit" class="ds-btn" id="btnGenerate">
                                    <i class="fas fa-file-pdf"></i> Generate PDF
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="ds-topic-list">
                        <span>Jiwa &amp; KK per JK</span><span>Piramida</span><span>Pendidikan</span><span>Pekerjaan</span>
                        <span>Status Kawin</span><span>PUS &amp; KB</span><span>BPJS</span><span>Dokumen</span>
                        <span>Hubungan Keluarga</span><span>Kelompok Umur</span><span>Bangga Kencana (SIGA)</span>
                    </div>
                    <p class="text-muted mt-3 mb-0">
                        Sumber data: snapshot Dukcapil terbaru per desa, fallback laporan desa; PUS KB diutamakan dari SIGA BKKBN
                        (cache Dallap) bila tersedia. Topik tanpa data dilewati otomatis — bukan halaman placeholder.
                    </p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.getElementById('chart_kecamatan')?.addEventListener('change', function () {
    var idKec = this.value;
    var selDesa = document.getElementById('chart_desa');
    selDesa.innerHTML = '<option value="">— Pilih Desa —</option>';
    if (!idKec) return;
    $.get('<?= base_url('dashboard/getDesaByKecamatan') ?>/' + idKec, function (data) {
        (data || []).forEach(function (d) {
            var o = document.createElement('option');
            o.value = d.id_desa; o.textContent = d.nama_desa;
            selDesa.appendChild(o);
        });
    });
});
document.getElementById('formChart')?.addEventListener('submit', function () {
    var btn = document.getElementById('btnGenerate');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat PDF…';
});
</script>
<?= $this->endSection() ?>
