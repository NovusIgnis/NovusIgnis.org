---
tytul: Jalur satu pesan
opis: Peta jalur pesan dalam Suveria versi percobaan, dari perangkat Anda hingga jawaban yang tersimpan: di mana percakapan dapat kehilangan sifat pribadinya, apa yang sudah kami periksa, apa yang harus diterima berdasarkan kepercayaan, dan apa yang belum kami selesaikan
grupa: suveria
kolejnosc: 2.5
menu: Jalur pesan
---
# Jalur satu pesan

Peta ini menunjukkan tempat-tempat yang saat ini dilalui satu pesan dalam Suveria versi percobaan: dari perangkat tempat Anda menulisnya, melalui model yang menjawab, hingga jawaban disimpan. Di setiap tempat, kami mencantumkan hal yang dapat membuat percakapan kehilangan sifat pribadinya dan status setiap persoalan tersebut.

Suveria versi percobaan adalah prototipe: halaman percakapan lokal dengan ingatan terenkripsi. Sejak 10 November 2026, prototipe ini berjalan di komputer agen milik yayasan dan hanya dapat diakses dari jaringan rumah. Penggunanya hanya satu orang, yaitu pendiri, dan hanya untuk konten tanpa data pribadi dan tanpa urusan rahasia. Ini adalah uji kegunaan, bukan layanan ataupun rilis konfidensial; saat ini tidak seorang pun selain pendiri dapat menggunakannya. Jalur yang dituju diuraikan dalam halaman [Privasi dan keamanan](suveria-prywatnosc.md) dan [whitepaper Suveria, bab 3](../whitepaper-suveria.md#s3). Catatan hasil dalam whitepaper menggambarkan keadaan pada 29 Oktober; percobaan sesudahnya kami uraikan dalam [arsip yayasan](acta.html).

Setiap persoalan pada peta memiliki salah satu dari tiga status:

- {sprawdzone} Kami memeriksanya sendiri, dengan cara yang kami sebutkan. Hasilnya berlaku untuk hari dan versi yang kami sebutkan, bukan untuk setiap versi mendatang, dan tidak menggantikan audit independen.
- {na-slowo} Kami mengetahuinya hanya dari pernyataan: pernyataan penyedia, produsen, atau kami sendiri. Ini kepercayaan, bukan bukti; saat ini kami belum dapat memeriksanya dari luar.
- {otwarte} Di tempat ini percakapan dapat kehilangan sifat pribadinya, dan kami belum mengamankannya.

Pada peta ada dua jenis tempat. Di tempat konten terlihat, seseorang atau sesuatu dapat membacanya. Di tempat konten terenkripsi, konten mengalir dalam bentuk yang tidak dapat dibaca tanpa kunci.

Status pada 12 November 2026.

{{droga}}

## 1. Perangkat Anda

{jawna} Di sini Anda menulis pesan dan membaca jawaban, sehingga konten di sini terlihat sepenuhnya.

Saat ini perangkat itu adalah komputer pendiri di jaringan rumah. Pendiri membuka halaman percakapan di peramban melalui terowongan, yaitu sambungan terenkripsi ke komputer agen.

- {otwarte} Perangkat lunak berbahaya pada perangkat melihat hal yang sama dengan yang Anda lihat: teks sebelum dikirim dan jawaban di layar. Begitu pula ekstensi peramban yang diizinkan membaca semua halaman. Tidak ada pengamanan di bagian jalur selanjutnya yang dapat memperbaiki hal ini, dan keamanan perangkat tetap berada di luar jangkauan Suveria.
- {sprawdzone} Halaman percakapan baru menampilkan data setelah rahasia akses, yaitu kata sandi panjang halaman ini, dimasukkan. Rahasia itu tetap berada di memori tab yang terbuka dan tidak masuk ke alamat, riwayat, ataupun berkas peramban. Diperiksa pada 9 November di peramban Firefox, sebelum penggunaan pertama.

## 2. Jaringan rumah

{szyfrowana} Pesan mengalir ke komputer agen melalui terowongan terenkripsi; di jaringan terlihat kapan dan berapa banyak data mengalir, tetapi kontennya tidak.

- {sprawdzone} Komputer agen hanya menerima sambungan terenkripsi untuk kerja jarak jauh (SSH) dari jaringan rumah dan hanya dengan kunci, yaitu berkas yang menggantikan kata sandi. Diperiksa saat pemasangan, 7 November.
- {otwarte} Untuk bekerja di layar komputer agen, pendiri menyalakan desktop jarak jauh selama beberapa jam, yang dapat dimasuki dari jaringan rumah dengan kata sandi. Selama desktop jarak jauh menyala, kata sandi itu menjadi jalan kedua menuju komputer.
- {otwarte} Komputer agen berbagi jaringan rumah dengan perangkat lain. Jika seseorang mengambil alih salah satunya, yang memisahkannya dari komputer agen hanyalah firewall, yaitu program di komputer ini yang menolak sambungan yang tidak diinginkan.

## 3. Komputer agen: halaman percakapan dan ingatan

{jawna} Di sini halaman percakapan berjalan. Konten terlihat di memori program, sedangkan percakapan yang tersimpan berada dalam kontainer terenkripsi.

Komputer agen adalah laptop yayasan. Di komputer ini juga bekerja para agen, yaitu program dengan kecerdasan digital yang menjalankan tugas yayasan, masing-masing di akun tersendiri. Kontainer adalah kumpulan terenkripsi tempat Suveria versi percobaan menyimpan catatan dan percakapan. Program menambahkan tanggal dan jam pada setiap pertanyaan, sehingga penyedia model mengetahui waktu di komputer ini.

- {sprawdzone} Yang sampai ke model hanya yang semestinya: pertanyaan dengan baris tanggal dan jam, pesan sebelumnya dalam percakapan yang sama, dan catatan yang Anda tandai sendiri. Kami memeriksanya dalam [uji penerimaan](acta.html#z-2026-11-09-proby-odbiorowe-suverii) pada 9 dan 10 November, dengan data rekaan dan pada versi sebelum perbaikan 11 November: catatan yang tidak ditandai tidak ada dalam satu pun permintaan yang disiapkan untuk penyedia. Versi dengan baris waktu diperiksa oleh pengujian saat pemasangan pada 11 November.
- {sprawdzone} Disk komputer terenkripsi. Tanpa kata sandi, disk hanya dapat dibuka oleh modul keamanan bawaan laptop (TPM), dan itu pun hanya jika pengaturan boot aman (secure boot) tidak berubah. Diperiksa pada 7 November: setelah kunci boot aman diperbarui, modul menolak, sebagaimana mestinya, dan disk baru terbuka dengan kata sandi.
- {otwarte} Sebagian berkas yang menjadi awal proses start sistem tidak terenkripsi dan tidak diperiksa, sedangkan pengaturan perangkat keras (BIOS) tidak dilindungi kata sandi. Siapa pun yang memegang laptop itu dapat mengubahnya.
- {sprawdzone} Akun para agen terpisah satu sama lain: akun-akun itu tidak memiliki hak administrator, dan foldernya hanya dapat diakses pemiliknya. Diperiksa pada 7 November, sebelum akun Suveria versi percobaan dibuat: dari setiap akun, upaya menggunakan hak administrator dan menulis di folder bersama ditolak.
- {otwarte} Setiap akun di komputer ini dapat melihat program apa yang berjalan di akun lain dan dapat tersambung ke halaman percakapan. Tanpa rahasia akses, akun itu tidak akan melihat data, jadi di sini hanya rahasia itulah yang melindungi.
- {otwarte} Kunci kontainer tersimpan dalam berkas di komputer yang sama, dan di dekatnya juga ada bagian-bagian kunci pemulihan akses. Siapa pun yang mengambil alih akun tempat Suveria versi percobaan berjalan, atau hak administrator, akan dapat membaca semua percakapan yang tersimpan. Sesuai rencana, kunci dimaksudkan hanya berada di perangkat Anda ([whitepaper, bagian 2.2](../whitepaper-suveria.md#s2-2)).
- {na-slowo} Administrator komputer, yaitu yayasan, termasuk pendiri, secara teknis dapat membaca percakapan yang tersimpan. Bahwa kami tidak melakukannya, saat ini harus diterima berdasarkan kepercayaan. Para agen bekerja di akun tanpa hak administrator. Setelah percakapan pertama, pada 10 November, kami menetapkan aturan bahwa agen tidak membuka kontainer dan tidak membaca percakapan, juga saat memperbaiki gangguan.
- {otwarte} Saat komputer menyala, disk sudah terbuka. Siapa pun yang membawa pergi laptop yang sedang berjalan hanya akan dipisahkan dari percakapan oleh layar masuk dan pengamanan sambungan jarak jauh.

## 4. OmniPortal

{jawna} OmniPortal adalah program kami di komputer yang sama. OmniPortal berada di antara halaman percakapan dan penyedia model: memeriksa penyedia, mengenkripsi pesan untuknya, dan menghitung biaya. Karena itu, OmniPortal melihat konten.

- {sprawdzone} Sebelum setiap pertanyaan, OmniPortal meminta server penyedia memberikan pengesahan baru (atestasi): keterangan yang ditandatangani prosesor server tentang program apa persisnya yang berjalan di sana. OmniPortal membandingkannya dengan nilai yang kami sematkan sendiri, dan jika salah satu pemeriksaan tidak cocok, pertanyaan tidak dikirim. Urutan "pengesahan dulu, baru pertanyaan" kami periksa secara langsung dalam [uji pertama jalur](acta.html#z-2026-11-02-pierwszy-test-drogi) pada 2 November, dengan program yang kemudian menjadi OmniPortal. Penolakan oleh OmniPortal kami periksa dalam uji penerimaan: pengesahan rekaman yang dirusak dengan enam cara selalu berakhir dengan penolakan, dan pertanyaan tidak dikirim.
- {otwarte} Pada setiap pertanyaan, OmniPortal tidak memeriksa apakah prosesor server masih memiliki semua tambalan keamanan atau apakah produsennya telah mencabut sertifikat. Hal itu kami periksa terpisah, sesekali (stasiun 6).
- {sprawdzone} Dalam pengesahan tercantum sambungan khusus ini dan kode sekali pakai yang kami berikan pada setiap pemeriksaan. Karena itu, pengesahan lama atau milik pihak lain tidak dapat disisipkan sebagai gantinya. Diperiksa pada 2 November dengan program kami sendiri, tanpa alat dari penyedia.
- {sprawdzone} Log program kami tidak memuat konten percakapan. Diperiksa dalam uji penerimaan 10 November, dengan data rekaan.
- {otwarte} Kami belum memeriksa rekaman otomatis isi memori setelah sistem mengalami gangguan, log sistem, ataupun laporan yang dikirim sistem tentang kerjanya. Semua itu bisa saja secara kebetulan memuat potongan percakapan.
- {otwarte} Saat ini yang memeriksa penyedia adalah OmniPortal kami, bukan aplikasi di perangkat orang yang bercakap. Orang itu harus memercayai bahwa OmniPortal melakukannya dengan semestinya. Dalam rancangan yang dituju, hal ini dimaksudkan dilakukan oleh aplikasi di perangkat Anda ([whitepaper, bab 3](../whitepaper-suveria.md#s3)).

## 5. Internet

{szyfrowana} Di antara OmniPortal dan penyedia, konten terenkripsi sampai ke dalam lingkungan konfidensial. Namun, tetap terlihat kapan dan seberapa banyak kami bercakap.

- {sprawdzone} Enkripsi baru berakhir di dalam lingkungan konfidensial penyedia, bukan lebih awal di server-servernya: sambungan tercantum dalam pengesahan yang telah diperiksa.
- {otwarte} Penyedia internet, penyedia model, dan siapa pun yang mengamati jaringan melihat data tentang percakapan, meskipun bukan kontennya: alamat jaringan, waktu, jumlah, dan ukuran pertanyaan. Penyedia model dapat menyimpannya. Dalam rancangan yang dituju, alamat dimaksudkan disembunyikan oleh perantara ([whitepaper, bab 3](../whitepaper-suveria.md#s3)); saat ini perantara itu belum ada.
- {otwarte} Enkripsi tidak menyembunyikan panjang pertanyaan dan jawaban, dan dari panjang itu topik terkadang dapat ditebak. Jawaban datang sekaligus, bukan kata demi kata, sehingga dari luar tidak terlihat bagaimana model "menulis". Penyeragaman panjang adalah rencana, bukan keadaan saat ini.

## 6. Penyedia model: lingkungan konfidensial

{jawna} Di sini, di dalam bagian server yang diisolasi oleh perangkat keras, konten didekripsi dan dibaca oleh model.

Saat ini penyedia itu adalah penyedia eksternal dengan server di AS dan El Salvador, tempat program kami mengirim pertanyaan, dan modelnya DeepSeek-V4.1-Flash. Lingkungan konfidensial adalah bagian server yang terisolasi, yang dimaksudkan tertutup bahkan bagi administratornya.

- {sprawdzone} Prosesor server bekerja dalam mode yang memisahkan memori dari administrator server (Intel TDX), dan pada hari pemeriksaan memiliki semua tambalan keamanan yang diakui produsennya. Diperiksa pada 2 dan 9 November dengan program kami sendiri, menggunakan data yang diunduh dari produsen prosesor.
- {sprawdzone} Server yang dihubungi OmniPortal berjalan pada citra sistem (image) dari rilis penyedia yang diterbitkan dan hanya mengizinkan program dari daftar yang diterbitkan, yang di dalamnya model disematkan. Diperiksa pada 2 November dan sekali lagi setelah pergantian rilis, 9 November; citra sistem juga pada 10 November. Jika penyedia mengubah citra sistem atau daftar itu, OmniPortal akan menolak mengirim: begitulah perilakunya dalam uji penerimaan ketika kami mengubah keduanya dalam pengesahan rekaman.
- {otwarte} Pengesahan berlaku untuk server yang dihubungi OmniPortal, bukan untuk satu pertanyaan. Karena itu, pengesahan tidak mengaitkan pertanyaan tertentu dengan mesin dan kartu grafis yang menghitungnya.
- {na-slowo} Model menghitung pada kartu grafis. Penyedia memeriksa kartu-kartu itu saat server dinyalakan dengan program yang termasuk dalam rilis yang kami periksa, tetapi hasil pemeriksaan itu sendiri tidak kami lihat.
- {na-slowo} Penyedia menyatakan bahwa ia tidak menyimpan konten pertanyaan dan jawaban. Penyedia sendiri mencatat bahwa pengesahan tidak membuktikan bahwa program tidak akan pernah menulis konten ke dalam log.
- {otwarte} Kami tidak tahu apakah data yang mengalir antarkartu grafis dienkripsi ([whitepaper, bab 5](../whitepaper-suveria.md#s5)).
- {otwarte} Menurut uraian penyedia, server mengingat awal pertanyaan agar dapat menjawab lebih cepat, secara bersama untuk semua pelanggan. Pelanggan lain tidak akan mendapatkan konten orang lain secara langsung, tetapi dari kecepatan jawaban ia dapat menguji dugaan tentang bagaimana pertanyaan orang lain dimulai.
- {otwarte} Mode konfidensial tidak melindungi dari orang yang memiliki akses fisik ke server. Pada 2025, peneliti menunjukkan bagaimana, dengan akses seperti itu, pengesahan dapat dipalsukan dengan perangkat murah: OmniPortal akan menganggapnya asli, padahal konten tidak terlindungi.
- {otwarte} Server berada di AS dan El Salvador, dan layanan ini belum memiliki wilayah layanan di Uni Eropa. Jalur ini tidak melindungi dari hukum tempat server berada dan penyedia beroperasi.

## 7. Jawaban dan penyimpanan

{szyfrowana} Jawaban kembali melalui jalur yang sama. Jawaban yang disimpan masuk ke kontainer terenkripsi, dan sinkronisasi hanya memindahkan data terenkripsi.

- {sprawdzone} Percakapan yang tersimpan tidak dapat dibaca tanpa kunci: salinan terbuka di perangkat kedua yang berwenang, sedangkan tanpa kunci pembacaan ditolak. Diperiksa dalam uji penerimaan 9 dan 10 November.
- {otwarte} Entri yang dihapus langsung hilang dari tampilan, tetapi salinan terenkripsinya di operator penyimpanan dan di cadangan lama dapat tetap ada. Tanpa kunci, salinan itu tidak terbaca; dengan kunci, terbaca.
- {otwarte} Salinan kontainer memuat kunci perangkat, sehingga siapa pun yang memiliki salinan dapat membaca percakapan. Salinan di komputer agen hanya dilindungi oleh penguncian dan akses administrator, sedangkan salinan di luar komputer itu hanya oleh kata sandi yang diketahui pendiri. Dalam salinan juga tetap ada entri yang kemudian dihapus.
- {na-slowo} Salinan dibuat oleh program yang hanya memindahkan berkas dan menghitung checksum. Bahwa tidak ada yang membuka salinan, harus diterima berdasarkan kepercayaan.

## 8. Apa yang menopang semua ini

{podstawa} Setiap jalur bertumpu pada hal-hal yang tidak dapat diperiksa sepenuhnya dan pada pekerjaan yang belum kami selesaikan.

- {na-slowo} Pengesahan server hanya senilai kejujuran produsen prosesor dan keamanan kuncinya.
- {na-slowo} Di komputer agen, kami menerima berdasarkan kepercayaan perangkat lunak produsen laptop dan prosesor yang berjalan di bawah sistem operasi, serta sistem Fedora dan pembaruannya.
- {otwarte} Kode Suveria versi percobaan ditulis dan dibaca silang oleh dua model kecerdasan digital. Belum ada manusia ataupun audit yang meninjaunya.
- {otwarte} Repositori Suveria belum publik, sehingga tidak seorang pun di luar yayasan dapat memeriksa kode apa yang berjalan di komputer agen. Dalam rancangan yang dituju, setiap orang dimaksudkan dapat membangun program sendiri dan membandingkan hasilnya dengan program yang berjalan ([whitepaper, bab 3](../whitepaper-suveria.md#s3)).
- {otwarte} Percobaan terpenting belum dilaksanakan: orang-orang dengan kewenangan operator mencari di dalam sistem rangkaian karakter rahasia yang disembunyikan dalam percakapan uji. Jika siapa pun menemukannya, termasuk kami, perlindungan tidak bekerja ([whitepaper, bab 9](../whitepaper-suveria.md#s9)).

## Apa artinya

Saat ini konten percakapan dapat dibaca di empat tempat: di perangkat Anda, di komputer agen, di OmniPortal, dan di dalam lingkungan konfidensial penyedia. Dalam perjalanan di antara tempat-tempat itu, konten terenkripsi. Yang sampai ke model hanya pertanyaan, percakapan, dan catatan yang ditandai, dan hanya ke lingkungan yang pengesahannya telah diperiksa sendiri oleh OmniPortal.

Saat ini kepercayaan tetap diperlukan: kepada yayasan, bahwa yayasan tidak membaca percakapan yang tersimpan; kepada penyedia, bahwa penyedia tidak menyimpan konten; kepada produsen prosesor. Suveria versi percobaan tidak melindungi dari siapa pun yang mengambil alih komputer agen, hak administrator, atau salinan kontainer, dan tidak menyembunyikan kapan dan seberapa banyak percakapan berlangsung. Kodenya belum diperiksa oleh pihak independen mana pun. Karena itu, Suveria versi percobaan hanya digunakan untuk konten tanpa data pribadi dan tanpa urusan rahasia.

Status suatu persoalan baru kami ubah setelah pemeriksaan, dan hasil percobaan, termasuk yang gagal, kami catat dalam [arsip yayasan](acta.html). Jika Anda melihat celah pada peta ini yang belum kami cantumkan, tandai bagiannya dan gunakan tombol "Saya punya masukan", atau tulis ke salve@novusignis.org.
