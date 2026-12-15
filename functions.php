<?php
/* FUNCTIONS.PHP — tema PPM MMI (Museum Musik Indonesia)
   Cara kerja: satu pintu masuk (index.php). Halaman dipilih lewat alamat ?hal=nama-halaman,
   jadi TIDAK perlu membuat halaman di WordPress dan TIDAK perlu mengatur tautan permanen.

   1. Pengaturan dasar      4. Database (kunjungan & koleksi dibuka)
   2. Fungsi bantu          5. Aturan akses (halaman awal bebas, fitur lain wajib daftar)
   3. Daftar halaman        6. Catat kunjungan saat login */

// 1. PENGATURAN DASAR
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');                 // judul tab browser diatur WordPress
});
add_filter('show_admin_bar', '__return_false');   // sembunyikan toolbar WP agar header tidak tertutup
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('mmi-style', get_stylesheet_uri(), [], filemtime(get_stylesheet_directory() . '/style.css'));
});

// 2. FUNGSI BANTU
if (!function_exists('e')) {
  function e($s)
  {
    return esc_html($s);
  }
}            // aman dari XSS
function aset($path)
{
  return get_theme_file_uri('assets/' . $path);
}        // URL file di assets/
function ada_aset($path)
{
  return file_exists(get_theme_file_path('assets/' . $path));
}

// 3. DAFTAR HALAMAN
const MMI_HALAMAN = ['beranda', 'tentang', 'koleksi', 'detail', 'audio-video', 'infografis', 'masuk', 'daftar'];
const MMI_PUBLIK  = ['beranda', 'masuk', 'daftar'];       // boleh dibuka tanpa login

function mmi_halaman()
{                                  // halaman yang diminta (default: beranda)
  $h = $_GET['hal'] ?? 'beranda';
  return (is_string($h) && in_array($h, MMI_HALAMAN, true)) ? $h : 'beranda';
}
function mmi_lanjut()
{                                   // halaman tujuan setelah login/daftar
  $l = $_GET['lanjut'] ?? '';
  return (is_string($l) && in_array($l, MMI_HALAMAN, true) && !in_array($l, ['masuk', 'daftar'], true)) ? $l : 'beranda';
}
function mmi_url($hal = 'beranda', $args = [])
{          // membuat alamat halaman
  if ($hal !== 'beranda') $args = ['hal' => $hal] + $args;
  return add_query_arg($args, home_url('/'));
}

// 4. DATABASE
//    wp_mmi_visit_log = catatan login pengunjung
//    wp_mmi_views     = catatan setiap detail koleksi dibuka (sumber data grafis visual)
function mmi_buat_tabel()
{
  global $wpdb;
  require_once ABSPATH . 'wp-admin/includes/upgrade.php';
  $cs = $wpdb->get_charset_collate();
  dbDelta("CREATE TABLE {$wpdb->prefix}mmi_visit_log (
    id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    user_id bigint(20) unsigned NOT NULL,
    login_at datetime NOT NULL,
    ip varchar(45) DEFAULT '' NOT NULL,
    PRIMARY KEY  (id)
  ) $cs;");
  dbDelta("CREATE TABLE {$wpdb->prefix}mmi_views (
    id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    koleksi_id varchar(60) NOT NULL,
    kategori varchar(40) NOT NULL,
    user_id bigint(20) unsigned NOT NULL,
    dibuka_at datetime NOT NULL,
    PRIMARY KEY  (id),
    KEY dibuka_at (dibuka_at)
  ) $cs;");
}
add_action('after_switch_theme', 'mmi_buat_tabel');
add_action('init', function () {
  if (get_option('mmi_tabel_v2') !== '1') {
    mmi_buat_tabel();
    update_option('mmi_tabel_v2', '1');
  }
});

// Catat 1 kali "dibuka" untuk koleksi $it (dipanggil dari halaman detail)
function mmi_catat_buka($it)
{
  global $wpdb;
  $wpdb->insert(
    $wpdb->prefix . 'mmi_views',
    ['koleksi_id' => $it['id'], 'kategori' => $it['kategori'], 'user_id' => get_current_user_id(), 'dibuka_at' => current_time('mysql')],
    ['%s', '%s', '%d', '%s']
  );
}
// Berapa kali koleksi tertentu sudah dibuka
function mmi_hitung_buka($id)
{
  global $wpdb;
  return (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->prefix}mmi_views WHERE koleksi_id = %s", $id));
}

// DATA KOLEKSI (diedit di data/koleksi.php)
function mmi_koleksi()
{
  static $d = null;
  if ($d === null) $d = require get_theme_file_path('data/koleksi.php');
  return $d;
}
function mmi_cari_item($id)
{
  foreach (mmi_koleksi()['item'] as $it) if ($it['id'] === $id) return $it;
  return null;
}

// 5. ATURAN AKSES
//    - Alamat lain selain halaman utama dikembalikan ke Beranda.
//    - Beranda, Masuk, dan Daftar bebas dibuka. Halaman lain wajib login:
//      yang belum login diarahkan ke Daftar (dengan pesan), lalu kembali ke halaman tujuan.
add_action('template_redirect', function () {
  if (!is_front_page()) {
    wp_safe_redirect(home_url('/'));
    exit;
  }
  $hal = mmi_halaman();
  if (!is_user_logged_in() && !in_array($hal, MMI_PUBLIK, true)) {
    wp_safe_redirect(mmi_url('daftar', ['perlu' => 1, 'lanjut' => ($hal === 'detail' ? 'koleksi' : $hal)]));
    exit;
  }
});

// 6. CATAT KUNJUNGAN setiap kali ada yang login
add_action('wp_login', function ($login, $user) {
  global $wpdb;
  $wpdb->insert(
    $wpdb->prefix . 'mmi_visit_log',
    ['user_id' => $user->ID, 'login_at' => current_time('mysql'), 'ip' => $_SERVER['REMOTE_ADDR'] ?? ''],
    ['%d', '%s', '%s']
  );
}, 10, 2);
