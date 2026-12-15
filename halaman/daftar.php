<?php
if (is_user_logged_in()) {
  wp_safe_redirect(home_url('/'));
  exit;
}
$err = [];
$ok = false;
$v = [];
$lanjut = mmi_lanjut();
$linkMasuk = mmi_url('masuk', ['lanjut' => $lanjut]);
$tujuanList = ['Wisata', 'Penelitian', 'Pendidikan', 'Komunitas Musik', 'Lainnya'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && wp_verify_nonce($_POST['_mmi'] ?? '', 'mmi_daftar')) {
  $raw = wp_unslash($_POST);
  $v = array_map('trim', $raw);
  // validasi input
  if (strlen($v['nama'] ?? '') < 3) $err['nama'] = 'Nama wajib diisi (min. 3 karakter).';
  if (!is_email($v['email'] ?? '') || strlen($v['email']) > 60) $err['email'] = 'Format email tidak valid.';
  if (!preg_match('/^08[0-9]{8,12}$/', $v['no_hp'] ?? '')) $err['no_hp'] = 'Nomor HP harus diawali 08 dan 10–14 digit.';
  if (($v['asal'] ?? '') === '') $err['asal'] = 'Asal/instansi wajib diisi.';
  if (!in_array($v['tujuan'] ?? '', $tujuanList)) $err['tujuan'] = 'Pilih tujuan kunjungan.';
  if (strlen($raw['password'] ?? '') < 8) $err['password'] = 'Password minimal 8 karakter.';
  if (($raw['password'] ?? '') !== ($raw['password2'] ?? '')) $err['password2'] = 'Konfirmasi password tidak sama.';
  if (!$err && email_exists($v['email'])) $err['email'] = 'Email sudah terdaftar.';
  // simpan ke database WordPress
  if (!$err) {
    $id = wp_insert_user([
      'user_login' => $v['email'],
      'user_email' => $v['email'],
      'user_pass' => $raw['password'],
      'display_name' => $v['nama'],
      'first_name' => $v['nama'],
      'role' => 'subscriber'
    ]);
    if (is_wp_error($id)) $err['email'] = 'Pendaftaran gagal: ' . $id->get_error_message();
    else {
      update_user_meta($id, 'no_hp', $v['no_hp']);
      update_user_meta($id, 'asal', $v['asal']);
      update_user_meta($id, 'tujuan', $v['tujuan']);
      $ok = true;
    }
  }
}
$f = function ($k, $l, $t = 'text') use (&$v, &$err) {   // pembuat kolom form
  echo '<label>' . e($l) . '<input type="' . $t . '" name="' . $k . '" value="' . ($t === 'password' ? '' : esc_attr($v[$k] ?? '')) . '">';
  if (isset($err[$k])) echo '<small class="err">' . e($err[$k]) . '</small>';
  echo '</label>';
};
get_header(); ?>
<section class="card narrow">
  <h1>Daftar Pengunjung Baru</h1>
  <?php if (isset($_GET['perlu']) && !$ok): ?>
    <p class="alert info">Fitur ini khusus pengunjung terdaftar. Silakan daftar dulu, atau masuk kalau sudah punya akun.</p>
  <?php endif; ?>
  <?php if ($ok): ?>
    <p class="alert good">✔ Pendaftaran berhasil! Silakan <a href="<?= esc_url($linkMasuk) ?>">masuk</a>.</p>
  <?php else: ?>
    <form method="post" novalidate>
      <?php wp_nonce_field('mmi_daftar', '_mmi');
      $f('nama', 'Nama Lengkap');
      $f('email', 'Email', 'email');
      $f('no_hp', 'No. HP (08xxxxxxxxxx)', 'tel');
      $f('asal', 'Asal / Instansi'); ?>
      <label>Tujuan Kunjungan
        <select name="tujuan">
          <option value="">-- pilih --</option>
          <?php foreach ($tujuanList as $t): ?><option <?= ($v['tujuan'] ?? '') === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
        </select>
        <?php if (isset($err['tujuan'])): ?><small class="err"><?= e($err['tujuan']) ?></small><?php endif; ?>
      </label>
      <?php $f('password', 'Password (min. 8 karakter)', 'password');
      $f('password2', 'Ulangi Password', 'password'); ?>
      <button class="btn">Daftar</button>
      <p>Sudah punya akun? <a href="<?= esc_url($linkMasuk) ?>">Masuk</a></p>
    </form>
  <?php endif; ?>
</section>
<?php get_footer(); ?>