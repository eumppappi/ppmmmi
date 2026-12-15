<?php
if (is_user_logged_in()) {
  wp_safe_redirect(home_url('/'));
  exit;
}
$err = '';
$lanjut = mmi_lanjut();                                  // halaman tujuan setelah login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && wp_verify_nonce($_POST['_mmi'] ?? '', 'mmi_masuk')) {
  $raw = wp_unslash($_POST);
  $u = wp_signon(['user_login' => sanitize_text_field($raw['email'] ?? ''), 'user_password' => $raw['password'] ?? '', 'remember' => true], is_ssl());
  if (!is_wp_error($u)) {
    wp_safe_redirect(mmi_url($lanjut));
    exit;
  }
  $err = 'Email atau password salah.';
}
get_header(); ?>
<section class="card narrow">
  <h1>Masuk Sebagai Pengunjung</h1>
  <p>Silakan masuk agar kunjungan Anda tercatat di buku tamu digital MMI.</p>
  <?php if ($err): ?><p class="alert bad"><?= e($err) ?></p><?php endif; ?>
  <form method="post">
    <?php wp_nonce_field('mmi_masuk', '_mmi'); ?>
    <label>Email<input type="email" name="email" required></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="btn">Masuk</button>
    <p>Belum terdaftar? <a href="<?= esc_url(mmi_url('daftar', ['lanjut' => $lanjut])) ?>">Daftar di sini</a></p>
  </form>
</section>
<?php get_footer(); ?>