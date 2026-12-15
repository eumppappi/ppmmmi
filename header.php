<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <header class="top">

    <!-- BAR ATAS: slogan + akun pengunjung -->
    <div class="topbar">
      <div class="wrap">
        <span class="topbar-teks">♪ Merawat jejak sejarah musik Indonesia</span>
        <div class="topbar-akun">
          <?php if (is_user_logged_in()): ?>
            <span>Halo, <strong><?= e(wp_get_current_user()->display_name) ?></strong></span>
            <a href="<?= esc_url(wp_logout_url(home_url('/'))) ?>">Keluar</a>
          <?php else: ?>
            <a href="<?= esc_url(mmi_url('masuk')) ?>">Masuk</a>
            <a href="<?= esc_url(mmi_url('daftar')) ?>" class="topbar-daftar">Daftar</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- NAVBAR UTAMA: logo + menu -->
    <div class="wrap navbar">
      <a class="logo" href="<?= esc_url(mmi_url()) ?>"><img src="<?= esc_url(aset('img/logo-mmi.jpg')) ?>" alt="Logo Museum Musik Indonesia"></a>
      <?php $menu = [
        'beranda'    => ['🏠', 'Beranda'],
        'tentang'    => ['🏛', 'Tentang MMI'],
        'koleksi'    => ['🖼', 'Koleksi'],
        'infografis' => ['📊', 'Grafis Visual'],
      ]; ?>
      <button type="button" class="menu-tombol" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-utama">☰</button>
      <nav id="menu-utama">
        <?php foreach ($menu as $slug => [$ikon, $nama]): ?>
          <a href="<?= esc_url(mmi_url($slug)) ?>" class="<?= (mmi_halaman() === $slug || ($slug === 'koleksi' && mmi_halaman() === 'detail')) ? 'on' : '' ?>"><span class="ikon-menu"><?= $ikon ?></span> <?= e($nama) ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </header>
  <script>
    // Tombol menu (HP): buka/tutup daftar menu
    const tombol = document.querySelector('.menu-tombol');
    const menu = document.getElementById('menu-utama');
    tombol.addEventListener('click', () => {
      const buka = menu.classList.toggle('terbuka');
      tombol.setAttribute('aria-expanded', buka);
      tombol.textContent = buka ? '✕' : '☰';
    });
  </script>
  <main class="wrap">