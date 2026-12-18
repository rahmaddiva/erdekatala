<?php
if (empty($notifikasi)): ?>
    <div class="notif-empty">
        <i class="far fa-bell-slash"></i>
        <p>Belum ada notifikasi</p>
        <span>Pengingat laporan dan rekap akan muncul di sini.</span>
    </div>
<?php else:
    $unread = count(array_filter($notifikasi, fn($n) => !$n['is_read']));
    $jenisMeta = [
        'pengingat_laporan' => ['icon' => 'fa-edit',     'cls' => 'amber',  'label' => 'Pengingat laporan'],
        'rekap_kecamatan'   => ['icon' => 'fa-building', 'cls' => 'blue',   'label' => 'Rekap kecamatan'],
        'rekap_dinas'       => ['icon' => 'fa-landmark', 'cls' => 'violet', 'label' => 'Rekap dinas'],
    ];
    // Waktu relatif singkat; hari lebih dari seminggu fallback ke tanggal.
    $relatif = static function (?string $createdAt): string {
        $ts = $createdAt ? strtotime($createdAt) : false;
        if (!$ts) {
            return '-';
        }
        $d = max(0, time() - $ts);
        if ($d < 60)     return 'baru saja';
        if ($d < 3600)   return floor($d / 60) . ' menit lalu';
        if ($d < 86400)  return floor($d / 3600) . ' jam lalu';
        if ($d < 604800) return floor($d / 86400) . ' hari lalu';
        return date('d M Y', $ts);
    };
?>
    <div class="notif-head">
        <div class="notif-head-title">
            <strong>Notifikasi</strong>
            <span class="notif-count"><?= $unread ?> belum dibaca</span>
        </div>
        <?php if ($unread > 0): ?>
            <button type="button" class="notif-read-all btn btn-link p-0">Tandai semua</button>
        <?php endif; ?>
    </div>
    <div class="notif-list">
        <?php foreach ($notifikasi as $n):
            $meta = $jenisMeta[$n['jenis']] ?? ['icon' => 'fa-bell', 'cls' => 'slate', 'label' => 'Notifikasi'];
        ?>
            <div class="notif-item <?= $n['is_read'] ? '' : 'notif-unread' ?>"
                 data-id="<?= (int) $n['id'] ?>" data-url="<?= esc($n['url']) ?>"
                 role="button" tabindex="0" aria-label="<?= esc($n['judul']) ?>">
                <span class="notif-ico <?= $meta['cls'] ?>" aria-hidden="true"><i class="fas <?= $meta['icon'] ?>"></i></span>
                <div class="notif-body">
                    <div class="notif-title">
                        <?= esc($n['judul']) ?>
                        <?php if (!$n['is_read']): ?><span class="notif-dot" title="Belum dibaca"></span><?php endif; ?>
                    </div>
                    <p class="notif-msg"><?= esc($n['pesan']) ?></p>
                    <div class="notif-meta">
                        <span><i class="far fa-clock mr-1"></i><?= esc($relatif($n['created_at'])) ?></span>
                        <span class="notif-kind"><?= esc($meta['label']) ?></span>
                        <button type="button" class="notif-delete btn btn-link p-0"
                                data-id="<?= (int) $n['id'] ?>" title="Hapus notifikasi" aria-label="Hapus notifikasi">
                            <i class="far fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <a href="#" class="notif-foot notif-read-all"><i class="fas fa-check-double"></i> Tandai semua sudah dibaca</a>
<?php endif; ?>
