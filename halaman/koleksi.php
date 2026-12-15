<?php
// KOLEKSI: tanpa ?kategori= menampilkan kelompok koleksi, dengan ?kategori= menampilkan isinya
$data = mmi_koleksi();
$kat  = $_GET['kategori'] ?? '';
$kat  = (is_string($kat) && isset($data['kategori'][$kat])) ? $kat : '';
get_header(); ?>

<?php if (!$kat): ?>
  <h1 class="judul-tengah">Galeri Koleksi</h1>
  <p class="judul-tengah muted">Pilih kelompok koleksi untuk melihat isinya.</p>
  <div class="grid">
    <?php foreach ($data['kategori'] as $slug => [$nama, $ikon, $ket]):
      $jumlah = count(array_filter($data['item'], fn($i) => $i['kategori'] === $slug)); ?>
      <a class="card kat" href="<?= esc_url(mmi_url('koleksi', ['kategori' => $slug])) ?>">
        <span class="ikon"><?= $ikon ?></span>
        <h3><?= e($nama) ?></h3>
        <p><?= e($ket) ?></p>
        <small class="muted"><?= (int)$jumlah ?> koleksi</small>
      </a>
    <?php endforeach; ?>
  </div>

<?php else: [$nama, $ikon, $ket] = $data['kategori'][$kat]; ?>
  <p><a href="<?= esc_url(mmi_url('koleksi')) ?>">← Semua kelompok</a></p>
  <h1 class="judul-tengah"><?= $ikon ?> <?= e($nama) ?></h1>
  <p class="judul-tengah muted"><?= e($ket) ?></p>
  <div class="grid">
    <?php foreach ($data['item'] as $it): if ($it['kategori'] !== $kat) continue; ?>
      <a class="card koleksi-item" href="<?= esc_url(mmi_url('detail', ['item' => $it['id']])) ?>">
        <?php if (!empty($it['gambar']) && ada_aset('img/' . $it['gambar'])): ?>
          <img src="<?= esc_url(aset('img/' . $it['gambar'])) ?>" alt="<?= e($it['judul']) ?>" loading="lazy">
        <?php else: ?>
          <div class="tanpa-foto"><?= $ikon ?></div>
        <?php endif; ?>
        <h3><?= e($it['judul']) ?></h3>
        <p><?= e($it['ringkas']) ?></p>
        <small>Lihat detail →</small>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php get_footer(); ?>