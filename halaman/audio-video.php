<?php get_header(); ?>
<h1>Audio & Video</h1>
<section class="card">
  <h2>🎧 Audio</h2>
  <p>[Judul & keterangan audio, cantumkan sumber/lisensi]</p>
  <audio controls preload="none">
    <source src="<?= esc_url(aset('audio/arsip.mp3')) ?>" type="audio/mpeg">Browser tidak mendukung audio.
  </audio>
</section>
<section class="card">
  <h2>🎬 Video</h2>
  <p>[Judul & keterangan video, cantumkan sumber/lisensi]</p>
  <video controls preload="metadata" poster="<?= esc_url(aset('img/poster.jpg')) ?>">
    <source src="<?= esc_url(aset('sejarah mmi.mp4')) ?>" type="video/mp4">Browser tidak mendukung video.
  </video>
</section>
<?php get_footer(); ?>