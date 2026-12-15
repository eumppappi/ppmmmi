<?php
/* DATA KOLEKSI MMI
   Edit di sini untuk menambah / mengubah koleksi. Tidak perlu menyentuh file lain.
   - 'kategori' : kelompok koleksi  => [nama, ikon, keterangan]
   - 'item'     : daftar koleksi. 'id' harus unik (huruf kecil, tanpa spasi).
                  'gambar' = nama file di assets/img/ (kosongkan jika belum ada foto). */
return [
  'kategori' => [
    'alat-musik'  => ['Alat Musik',  '🥁', 'Alat musik tradisional dan modern dari berbagai daerah.'],
    'album'       => ['Album',       '💿', 'Album dan kaset musisi dunia.'],
    'single'      => ['Single',      '🎵', 'Rilisan single dan piringan hitam 7 inci.'],
    'memorabilia' => ['Memorabilia', '🎸', 'Poster, tiket, foto, dan benda kenangan musik.'],
  ],
  'item' => [

  //---------------------------------------------------------------------------------//
  //ALAT MUSIK//
    ['id' => 'angklung', 'kategori' => 'alat-musik', 'gambar' => 'angklung.PNG',
     'judul'   => 'Angklung Bambu',
     'ringkas' => 'Angklung adalah alat musik tradisional asal Jawa Barat (budaya Sunda) yang terbuat dari tabung-tabung bambu dan dibunyikan dengan cara digoyangkan atau digetarkan',
     'detail'  => 'Alat musik tradisional berbahan dasar bambu yang berasal dari Jawa Barat. Angklung dimainkan dengan cara digoyangkan sehingga menghasilkan bunyi dari tabung-tabung bambu yang saling bergetar. Instrumen ini biasanya dimainkan secara bersama-sama untuk menghasilkan susunan nada dan melodi.'],
    ['id' => 'gendang-jimbe', 'kategori' => 'alat-musik', 'gambar' => 'gendang jimbe.PNG',
     'judul'   => 'Gendang Jimbe',
     'ringkas' => 'Gendang Jimbe (atau djembe) adalah alat musik perkusi ritmis yang dimainkan dengan cara dipukul menggunakan telapak tangan dan jari',
     'detail'  => 'Gendang jimbe merupakan alat musik perkusi berbentuk seperti piala yang dimainkan dengan cara dipukul menggunakan telapak tangan. Instrumen ini berasal dari kawasan Afrika Barat dan memiliki karakter suara yang beragam, mulai dari nada rendah hingga tinggi. Gendang jimbe sering digunakan untuk mengiringi pertunjukan musik dan kegiatan kesenian.'],
    ['id' => 'siter', 'kategori' => 'alat-musik', 'gambar' => 'siter.PNG',
     'judul'   => 'Siter',
     'ringkas' => 'Siter adalah alat musik tradisional petik berdawai yang digunakan dalam ansambel gamelan Jawa.',
     'detail'  => 'Siter merupakan alat musik tradisional Jawa yang termasuk dalam perangkat gamelan. Alat musik ini memiliki bentuk menyerupai kotak dengan sejumlah senar yang direntangkan di atasnya. Siter dimainkan dengan cara dipetik menggunakan jari dan berfungsi menghasilkan rangkaian melodi dalam pertunjukan gamelan Jawa.'],

     //------------------------------------------------------------------------------//
     //ALBUM//
    ['id' => 'kaset-dewa', 'kategori' => 'album', 'gambar' => 'kasetdewa.PNG',
     'judul'   => 'Kaset Pita Dewa 19 - 19',
     'ringkas' => 'Album perdana legendaris dari grup band asal Surabaya, Dewa 19, yang menjadi tonggak kebangkitan musik pop-rock Indonesia di era 1990-an.',
     'detail'  => 'Dirilis pada tahun 1992, album 19 merupakan debut fenomenal dari Ahmad Dhani, Ari Lasso, Erwin Prasetya, Wawan Juniarso, dan Andra Junaidi. Nama "19" dipilih karena rata-rata usia para personelnya saat itu menginjak 19 tahun. Album ini sukses besar di pasaran dan melahirkan lagu-lagu hit abadi seperti "Kangen" dan "Kita Tidak Sedang Bercinta Lagi". Koleksi fisik kaset pita ini menjadi bukti sejarah penting bagaimana perpaduan musik pop, rock, dan sentuhan jazz dari musisi muda Surabaya mampu mengubah arah industri musik Tanah Air di dekade 90-an.',
     'audio'   => 'dewa19.mp3'],
    ['id' => 'kaset-queen', 'kategori' => 'album', 'gambar' => 'kasetqueen.PNG',
     'judul'   => 'Kaset Pita Queen - The Works 84',
     'ringkas' => 'Edisi rilis lokal Indonesia dari album studio ke-11 band rock legendaris asal Inggris, Queen, yang memuat lagu ikonik "Radio Ga Ga" dan "I Want to Break Free"',
     'detail'  => 'The Works menandai kembalinya Queen ke akar musik rock mereka setelah bereksperimen dengan musik funk dan disko pada album sebelumnya. Album ini melahirkan dua lagu paling ikonik dalam sejarah musik dunia, yakni "Radio Ga Ga" dan "I Want to Break Free". Koleksi yang tersimpan di Museum Musik Indonesia ini merupakan cetakan edisi lokal Indonesia yang didistribusikan oleh label Billboard pada era 1980-an—masa di mana musik Barat masuk dan dinikmati secara luas oleh masyarakat Indonesia melalui format kaset pita berlisensi lokal sebelum berlakunya regulasi hak cipta internasional secara penuh pada akhir dekade tersebut.',
     'audio'   => 'queen.mp3'],
    ['id' => 'kaset-nkotb', 'kategori' => 'album', 'gambar' => 'kasetnkotb.PNG',
     'judul'   => 'Kaset Pita New Kids On The Block - No More Games',
     'ringkas' => 'Album remix dari boyband fenomena global asal Amerika Serikat yang mendominasi budaya pop remaja Indonesia di awal tahun 1990-an.',
     'detail'  => 'Dirilis pada puncak popularitas mereka di tahun 1990, No More Games menghadirkan aransemen ulang (remix) bernuansa dance-pop dan hip-hop dari lagu-lagu hit NKOTB seperti "Step by Step" dan "Toasties". Kehadiran kaset ini di Indonesia merekam jejak demam boyband Barat pertama yang melanda generasi muda Tanah Air pada awal era 90-an. Sampul kaset dengan visual khas era tersebut menjadi artefak penting yang menggambarkan tren fesyen, gaya musik, dan budaya pop remaja pada masanya.',
     'audio'   => 'nkotb.mp3'],

     //----------------------------------------------------------------------------//
     //SINGLE//
    ['id' => 'vinyl-mj', 'kategori' => 'single', 'gambar' => 'mj.JPG',
     'judul'   => 'Vinyl Michael Jackson - Thriller',
     'ringkas' => 'Edisi spesial piringan hitam dari album terlaris sepanjang masa milik "King of Pop", Michael Jackson, yang mengubah wajah industri musik pop modern.',
     'detail'  => 'Dirilis pertama kali pada tahun 1982, Thriller merupakan mahakarya ikonik dari Michael Jackson yang diproduseri oleh Quincy Jones. Album ini memegang rekor sebagai album terlaris sepanjang masa di dunia dan sukses memborong delapan penghargaan Grammy dalam satu malam. Memuat deretan lagu legendaris seperti "Billie Jean", "Beat It", dan "Thriller", koleksi piringan hitam edisi spesial ini menjadi artefak penting yang merekam puncak revolusi musik pop, R&B, dan budaya visual video musik global pada era 1980-an.'],
    ['id' => 'vinyl-ts', 'kategori' => 'single', 'gambar' => 'ts.JPG',
     'judul'   => 'Vinyl Taylor Swift - Lover',
     'ringkas' => 'Piringan hitam berwarna merah muda pastel dari album studio ketujuh Taylor Swift yang menandai era baru kepemilikan penuh atas karya musiknya.',
     'detail'  => 'Dirilis pada tahun 2019, Lover adalah album studio ketujuh karya penyanyi-penulis lagu asal Amerika Serikat, Taylor Swift. Album bernuansa pop cerah dan romantis ini memuat lagu-lagu hit seperti "Cruel Summer", "Lover", dan "You Need To Calm Down". Koleksi piringan hitam dengan varian warna merah muda pastel (Pink Vinyl) ini memiliki nilai sejarah tersendiri dalam industri musik modern karena merupakan album pertama yang hak master rekamannya dimiliki sepenuhnya oleh Taylor Swift, sekaligus menjadi simbol kebangkitan tren koleksi vinyl di kalangan generasi muda.'],
    ['id' => 'vinyl-the1975', 'kategori' => 'single', 'gambar' => 'the1975.JPG',
     'judul'   => 'Vinyl The 1975 - Being Funny In A Foreign Language',
     'ringkas' => 'Edisi piringan hitam bermotif marmer biru-putih dari album kelima band pop-rock alternatif asal Inggris, The 1975.',
     'detail'  => 'Dirilis pada tahun 2022, Being Funny In A Foreign Language merupakan album studio kelima dari grup band pop-rock alternatif asal Manchester, Inggris, The 1975. Diproduseri bersama Jack Antonoff, album ini menampilkan pendekatan musik yang lebih organik dan hangat lewat lagu-lagu unggulan seperti "About You", "Oh Caroline", dan "Happiness". Koleksi fisik piringan hitam edisi khusus dengan motif marmer biru-putih (Liquid/Marble Vinyl) ini merepresentasikan estetika rilisan fisik era kontemporer yang memadukan kualitas audio analog dengan desain visual artistik bagi para kolektor.'],

     //---------------------------------------------------------------------------//
     //MEMORABILIA
    ['id' => 'memorabilia-tiket', 'kategori' => 'memorabilia', 'gambar' => 'tiket.PNG',
     'judul'   => 'Tiket Konser The Beatles - Atlantic City (1964)',
     'ringkas' => 'Tiket fisik asli pertunjukan bersejarah band legendaris asal Inggris, The Beatles, di Atlantic City Convention Hall pada 30 Agustus 1964.',
     'detail'  => 'Potongan tiket fisik berwarna jingga kemerahan ini merupakan bukti autentik tur pertama The Beatles di Amerika Utara pada puncak demam "Beatlemania" tahun 1964. Pertunjukan tersebut diselenggarakan oleh Steel Pier di Atlantic City Convention Hall pada Minggu, 30 Agustus 1964, dengan harga tiket masuk sebesar $4.90 untuk area Main Floor. Sebagai artefak memorabilia konser klasik, tiket ini merekam sejarah transformasi industri pertunjukan musik langsung berskala stadion di era 1960-an.'],
    ['id' => 'memorabilia-band', 'kategori' => 'memorabilia', 'gambar' => 'band.PNG',
     'judul'   => 'Foto Dokumentasi Awal Grup Band Peterpan',
     'ringkas' => 'Potret arsip formasi klasik enam personel grup band asal Bandung, Peterpan, pada awal masa kejayaan mereka di industri musik Tanah Air era 2000-an.',
     'detail'  => 'Foto dokumentasi ini menampilkan formasi lengkap enam personel awal grup band Peterpan—Ariel, Uki, Lukman, Reza, Andika, dan Indra—saat meniti karier dari panggung kafe di Bandung hingga menembus industri rekaman nasional di awal dekade 2000-an. Gaya berpakaian kasual khas anak muda era tersebut menjadi saksi bisu perjalanan musikal mereka sebelum merilis deretan album fenomenal seperti "Taman Langit" dan "Bintang di Surga" yang mengubah peta musik pop-rock Indonesia.'],
    ['id' => 'memorabilia-majalah', 'kategori' => 'memorabilia', 'gambar' => 'majalah.PNG',
     'judul'   => 'Majalah Rolling Stone Indonesia - Edisi Kolektor Iwan Fals',
     'ringkas' => 'Majalah musik edisi khusus kolektor yang mengulas perjalanan hidup, karya, dan pengaruh besar legenda musik balada Indonesia, Iwan Fals',
     'detail'  => 'Edisi khusus kolektor dari majalah musik Rolling Stone Indonesia ini mengangkat profil mendalam mengenai sosok Virgiawan Listanto atau Iwan Fals dengan tajuk "The Ultimate Guide to His Life, Music and Legend". Terbitan cetak ini mendokumentasikan perjalanan panjang sang musisi sejak era 1970-an hingga menjadi suara kritis rakyat melalui lagu-lagu balada dan folk-rock ikoniknya. Keberadaan majalah cetak ini menjadi arsip jurnalisme musik penting sebelum peralihan media musik ke era digital.'],
  ],
];