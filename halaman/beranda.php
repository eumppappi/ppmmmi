<?php
get_header();
$login = is_user_logged_in();
$kunci = $login ? '' : ' 🔒';
$cu    = count_users();
$total = $cu['avail_roles']['subscriber'] ?? 0; ?>
<section class="hero">
  <?php if ($login): ?>
    <h1>Selamat Datang, <?= e(wp_get_current_user()->display_name) ?>!</h1>
    <p>Kenali Museum Musik Indonesia (MMI) Malang: Ruang Yang Merawat Jejak Sejarah Musik Indonesia.</p>
    <a class="btn" href="<?= esc_url(mmi_url('tentang')) ?>">Apa itu MMI?</a>
  <?php else: ?>
    <h1>Museum Musik Indonesia</h1>
    <p>Kenali MMI Malang: Ruang yang merawat jejak sejarah musik Indonesia. Daftar sebagai pengunjung untuk menjelajahi koleksi, audio, video, dan grafis visual.</p>
    <a class="btn" href="<?= esc_url(mmi_url('daftar')) ?>">Daftar</a>
    <a class="btn btn-garis" href="<?= esc_url(mmi_url('masuk')) ?>">Masuk</a>
  <?php endif; ?>
</section>

<!-- SLIDER FOTO KOLEKSI -->
<h2 class="judul-tengah">Sekilas Koleksi MMI</h2>
<?php require get_theme_file_path('halaman/slider.php'); ?>

<?php get_footer(); ?>