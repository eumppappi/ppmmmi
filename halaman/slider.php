<?php
// SLIDER FOTO (dipakai di Beranda): foto aktif di tengah, foto sebelum & sesudahnya terlihat di samping
// DAFTAR SLIDE: [nama file di assets/img/, judul, penjelasan]
$slides = [
    [
        'mmi1.JPG',
        'Ruang Alat Musik Nusantara',
    ],
    [
        'mmi4.PNG',
        'Alat Musik Kayu dan Bambu',
    ],
    [
        'mmi2.JPG',
        'Ragam Gendang dan Perkusi',
    ],
    [
        'mmi5.PNG',
        'Jejak Dara Puspita (1965–1973)',
    ],
    [
        'mmi3.JPG',
        'Sampul Album Musik Indonesia',
    ],
];
$slides = array_filter($slides, fn($s) => ada_aset('img/' . $s[0]));
?>
<div class="slider">
    <div class="slider-track">
        <?php foreach ($slides as [$file, $judulSlide]): ?>
            <figure class="slide">
                <img src="<?= esc_url(aset('img/' . $file)) ?>" alt="<?= e($judulSlide) ?>">
                <figcaption>
                    <h3><?= e($judulSlide) ?></h3>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
    <div class="slider-nav">
        <button type="button" class="btn prev" aria-label="Foto sebelumnya">‹</button>
        <button type="button" class="btn next" aria-label="Foto berikutnya">›</button>
    </div>

    <div class="slider-cta">
        <a href="<?= esc_url(mmi_url('koleksi')) ?>" class="btn">
            Jelajahi Semua Koleksi →
        </a>
    </div>
</div>

<script>
    const slides = [...document.querySelectorAll('.slide')];
    const n = slides.length;
    let aktif = 0,
        jeda = false;

    function tampil() {
        slides.forEach((s, i) => {
            let d = ((i - aktif) % n + n) % n; // jarak ke foto aktif (0..n-1)
            if (d > n / 2) d -= n; // jadi negatif kalau lebih dekat dari kiri
            s.style.setProperty('--d', d);
            s.classList.toggle('aktif', d === 0);
            s.classList.toggle('kiri', d === -1);
            s.classList.toggle('kanan', d === 1);
        });
    }

    function pindah(i) {
        aktif = (i + n) % n; // dari foto terakhir langsung ke foto pertama
        tampil();
    }

    if (n) {
        tampil();
        document.querySelector('.prev').onclick = () => pindah(aktif - 1);
        document.querySelector('.next').onclick = () => pindah(aktif + 1);
        slides.forEach((s, i) => s.onclick = () => pindah(i)); // klik foto samping = pindah ke situ

        // geser dengan jari di HP
        const area = document.querySelector('.slider-track');
        let awalX = null;
        area.addEventListener('touchstart', e => awalX = e.touches[0].clientX, {
            passive: true
        });
        area.addEventListener('touchend', e => {
            if (awalX === null) return;
            const selisih = e.changedTouches[0].clientX - awalX;
            if (Math.abs(selisih) > 40) pindah(aktif + (selisih < 0 ? 1 : -1));
            awalX = null;
        });

        // otomatis pindah tiap 5 detik, berhenti saat kursor di atas slider
        area.onmouseenter = () => jeda = true;
        area.onmouseleave = () => jeda = false;
        setInterval(() => {
            if (!jeda) pindah(aktif + 1);
        }, 5000);
    }
</script>