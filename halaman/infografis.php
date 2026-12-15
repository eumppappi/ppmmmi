<?php
// INFOGRAFIS / GRAFIS VISUAL: jumlah koleksi yang dibuka per minggu, per kelompok (area bertumpuk)
global $wpdb;
$data  = mmi_koleksi();
$tabel = $wpdb->prefix . 'mmi_views';
$jml   = 8;                                                     // jumlah minggu yang ditampilkan

// daftar tanggal Senin untuk 8 minggu terakhir
// daftar tanggal untuk 8 minggu mulai 16 November 2026
$tanggal_awal = strtotime('2026-11-16');
$minggu = [];

for ($i = 0; $i < $jml; $i++) {
  $minggu[] = date('Y-m-d', strtotime("+$i weeks", $tanggal_awal));
}

// ambil data dari database: jumlah dibuka per kelompok per minggu
$baris = $wpdb->get_results($wpdb->prepare(
  "SELECT kategori, DATE_SUB(DATE(dibuka_at), INTERVAL WEEKDAY(dibuka_at) DAY) AS mulai, COUNT(*) AS n
   FROM $tabel WHERE dibuka_at >= %s GROUP BY kategori, mulai",
  $minggu[0] . ' 00:00:00'
));
$seri = [];                                                     // $seri[kelompok][tanggal Senin] = jumlah
foreach ($data['kategori'] as $slug => $_) foreach ($minggu as $m) $seri[$slug][$m] = 0;
foreach ($baris as $b) if (isset($seri[$b->kategori][$b->mulai])) $seri[$b->kategori][$b->mulai] = (int)$b->n;

$total = (int)$wpdb->get_var("SELECT COUNT(*) FROM $tabel");
$top   = $wpdb->get_results("SELECT koleksi_id, COUNT(*) AS n FROM $tabel GROUP BY koleksi_id ORDER BY n DESC LIMIT 6");

// ukuran & skala grafik
$W = 720;
$H = 340;
$L = 44;
$R = 16;
$T = 16;
$B = 40;
$pw = $W - $L - $R;
$ph = $H - $T - $B;
$tot = array_fill(0, $jml, 0);                                  // total per minggu
foreach ($seri as $v) foreach (array_values($v) as $i => $n) $tot[$i] += $n;
$langkah = max(1, (int)ceil(max($tot) / 5));
$ymax    = $langkah * 5;
$px = fn($i) => $L + $i * $pw / ($jml - 1);
$py = fn($v) => $T + $ph - ($v / $ymax) * $ph;
$f  = fn($n) => sprintf('%.1F', $n);
$warna = ['var(--cerulean)', 'var(--mustard)', 'var(--red)', '#2e8b4a'];

// susun lapisan area bertumpuk (kelompok pertama di paling bawah)
$bawah = array_fill(0, $jml, 0);
$lapis = [];
foreach ($seri as $k => $v) {
  $v = array_values($v);
  $atas = [];
  $pts = [];
  for ($i = 0; $i < $jml; $i++) {
    $atas[$i] = $bawah[$i] + $v[$i];
    $pts[] = $f($px($i)) . ',' . $f($py($atas[$i]));
  }
  for ($i = $jml - 1; $i >= 0; $i--) $pts[] = $f($px($i)) . ',' . $f($py($bawah[$i]));
  $lapis[$k] = implode(' ', $pts);
  $bawah = $atas;
}
get_header(); ?>

<h1 class="judul-tengah">Grafis Visual Koleksi</h1>
<p class="judul-tengah muted">Berapa kali koleksi dibuka pengunjung setiap minggu, dikelompokkan menurut jenis koleksi.<br>
  Setiap kali detail koleksi dibuka, angkanya otomatis bertambah.</p>

<?php if ($total === 0): ?>
  <p class="alert info">Belum ada koleksi yang dibuka. Buka salah satu koleksi di menu <a href="<?= esc_url(mmi_url('koleksi')) ?>">Koleksi</a>, lalu kembali ke sini.</p>
<?php endif; ?>

<section class="card">
  <h3>Koleksi Dibuka Per Minggu (<?= $jml ?> minggu terakhir)</h3>
  <svg class="grafik" viewBox="0 0 <?= $W ?> <?= $H ?>" role="img" aria-label="Grafik jumlah koleksi dibuka per minggu">
    <?php for ($t = 0; $t <= 5; $t++): $yy = $py($t * $langkah); ?>
      <line class="garis" x1="<?= $L ?>" x2="<?= $W - $R ?>" y1="<?= $f($yy) ?>" y2="<?= $f($yy) ?>" />
      <text class="label" x="<?= $L - 8 ?>" y="<?= $f($yy + 4) ?>" text-anchor="end"><?= $t * $langkah ?></text>
    <?php endfor; ?>
    <?php $i = 0;
    foreach ($lapis as $pts): ?>
      <polygon points="<?= $pts ?>" fill="<?= $warna[$i % count($warna)] ?>" fill-opacity=".85" />
    <?php $i++;
    endforeach; ?>
    <?php foreach ($minggu as $i => $m): ?>
      <text class="label" x="<?= $f($px($i)) ?>" y="<?= $H - 14 ?>" text-anchor="middle"><?= date('d/m', strtotime($m)) ?></text>
    <?php endforeach; ?>
  </svg>
  <div class="legenda">
    <?php $i = 0;
    foreach ($data['kategori'] as [$nama, $ikon]): ?>
      <span><i style="background:<?= $warna[$i % count($warna)] ?>"></i><?= e($nama) ?></span>
    <?php $i++;
    endforeach; ?>
  </div>
  <p class="muted judul-tengah"><small>Sumbu Bawah = tanggal Hari Senin tiap minggu. Total dibuka sejauh ini: <strong><?= $total ?></strong> kali.</small></p>
</section>

<div class="grid">
  <section class="card">
    <h3>Rincian per minggu</h3>
    <div class="tabel-grafik">
      <table>
        <thead>
          <tr>
            <th>Minggu</th>
            <?php foreach ($data['kategori'] as [$nama]): ?><th><?= e($nama) ?></th><?php endforeach; ?>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (array_reverse($minggu, true) as $i => $m): ?>
            <tr>
              <td><?= date('d/m/Y', strtotime($m)) ?></td>
              <?php foreach ($seri as $v): ?><td><?= (int)$v[$m] ?></td><?php endforeach; ?>
              <td><strong><?= (int)$tot[$i] ?></strong></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="card">
    <h3>Koleksi Paling Banyak Dibuka</h3>
    <?php if ($top): ?>
      <ol>
        <?php foreach ($top as $t): $it = mmi_cari_item($t->koleksi_id);
          if (!$it) continue; ?>
          <li><a href="<?= esc_url(mmi_url('detail', ['item' => $it['id']])) ?>"><?= e($it['judul']) ?></a> — <strong><?= (int)$t->n ?></strong> kali</li>
        <?php endforeach; ?>
      </ol>
    <?php else: ?>
      <p class="muted">Belum Ada Data.</p>
    <?php endif; ?>
  </section>
</div>

<?php get_footer(); ?>