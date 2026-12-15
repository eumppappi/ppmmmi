<?php
// DETAIL KOLEKSI: membuka halaman ini = tercatat 1 kali "dibuka" di database (untuk grafis visual)
$data = mmi_koleksi();
$id   = $_GET['item'] ?? '';
$it   = is_string($id) ? mmi_cari_item($id) : null;
if (!$it) { wp_safe_redirect(mmi_url('koleksi')); exit; }

[$namaKat, $ikon] = $data['kategori'][$it['kategori']];
mmi_catat_buka($it);                                  // ← dicatat ke tabel wp_mmi_views
$info   = $it['info'] ?? [];                          // keterangan tambahan (opsional), kosong = tidak ditampilkan
$audio  = (!empty($it['audio']) && ada_aset('audio/' . $it['audio'])) ? aset('audio/' . $it['audio']) : '';
get_header(); ?>

<p><a href="<?= esc_url(mmi_url('koleksi', ['kategori' => $it['kategori']])) ?>">← Kembali ke <?= e($namaKat) ?></a></p>
<div class="detail">
  <div>
    <?php if (!empty($it['gambar']) && ada_aset('img/' . $it['gambar'])): ?>
      <img src="<?= esc_url(aset('img/' . $it['gambar'])) ?>" alt="<?= e($it['judul']) ?>">
    <?php else: ?>
      <div class="tanpa-foto"><?= $ikon ?></div>
    <?php endif; ?>
  </div>
  <div>
    <div class="baris-badge">
      <span class="badge"><?= $ikon ?> <?= e($namaKat) ?></span>
    </div>
    <h1><?= e($it['judul']) ?></h1>

    <?php if ($audio): ?>
      <div class="kotak-audio">
        <div class="label-audio">🎵 Cuplikan Audio Koleksi</div>
        <audio controls preload="metadata">
          <source src="<?= esc_url($audio) ?>" type="audio/mpeg">
          Browser Anda tidak mendukung pemutar audio.
        </audio>
      </div>
    <?php endif; ?>

    <p><?= e($it['detail']) ?></p>
    <?php if ($info): ?>
      <dl class="info-list">
        <?php foreach ($info as $k => $v): ?><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd><?php endforeach; ?>
      </dl>
    <?php endif; ?>
  </div>
</div>

<?php get_footer(); ?>