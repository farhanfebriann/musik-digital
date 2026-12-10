from docx.shared import Inches, Pt
from docx.enum.text import WD_ALIGN_PARAGRAPH
from report_helpers import (
    add_p, add_h1, add_h2, add_h3, add_bullet_p, 
    add_caption, create_styled_table
)

def build_bab3_part3(doc):
    # ─── 3.2.3 Implementation and Unit Testing ───────────────────────────────
    add_h3(doc, "3.2.3 Implementation and Unit Testing (Implementasi Program)")
    add_p(doc, "Tahap Implementation and Unit Testing merepresentasikan fase penerjemahan cetak biru perancangan arsitektur dan pemodelan data ke dalam baris-baris kode program nyata yang dapat dieksekusi oleh mesin peladen. Sistem SVARA dikembangkan mengadopsi arsitektur monolitik full-stack berbasis framework Laravel 12 pada lingkungan runtime PHP 8.2 dan sistem manajemen basis data relasional MySQL 8.0.")

    add_p(doc, "1. Implementasi Lapisan Presentasi (Frontend)\nLapisan antarmuka pengguna dibangun menggunakan Blade Templating Engine yang menyusun struktur halaman visual secara modular melalui mekanisme layout inheritance. Sistem mendefinisikan tiga berkas tata letak induk utama:")
    add_bullet_p(doc, "a. layouts/app.blade.php: ", "Mengatur tata letak halaman publik yang dapat diakses oleh Guest dan Pengunjung, memuat integrasi persistent bottom audio player berbasis HTML5 Audio API, sidebar navigasi kiri, bilah pencarian global atas, dan footer.")
    add_bullet_p(doc, "b. layouts/musician.blade.php: ", "Mengatur tata letak khusus portal studio musisi, menyediakan navigasi ke ringkasan studio, formulir pengajuan lagu baru, katalog karya saya, transaksi lisensi, dan sertifikat publikasi.")
    add_bullet_p(doc, "c. layouts/admin.blade.php: ", "Mengatur tata letak panel kendali administrator kurator, mencakup navigasi dashboard metrik, antrean kurasi, manajemen transaksi, pengguna, dan moderasi komentar.")
    add_p(doc, "Penataan gaya visual dikonfigurasi menggunakan Tailwind CSS yang diintegrasikan secara langsung ke dalam alur kerja kompilasi aset cepat berbasis Vite melalui plugin @tailwindcss/vite dan laravel-vite-plugin. Untuk kebutuhan interaktivitas dinamis tanpa memuat ulang halaman (asynchronous HTTP requests), aplikasi memanfaatkan pustaka Axios.")

    add_p(doc, "2. Implementasi Lapisan Logika Bisnis (Backend)\nBackend aplikasi dikembangkan dengan menerapkan pemisahan tugas secara terstruktur melalui sistem rute routes/web.php dan pengelompokan Controller ke dalam namespace yang terisolasi:")
    add_bullet_p(doc, "a. App\\Http\\Controllers\\Auth: ", "Menangani proses pendaftaran (RegisterController) dan autentikasi multi-peran terpadu (LoginController) dengan sistem pengalihan otomatis berdasarkan peran.")
    add_bullet_p(doc, "b. App\\Http\\Controllers\\PublicController: ", "Menangani fungsionalitas publik tanpa login, mencakup beranda, eksplorasi lagu, pencarian multikriteria, streaming audio, serta penerimaan rating dan komentar.")
    add_bullet_p(doc, "c. App\\Http\\Controllers\\Musician: ", "Menangani dashboard musisi (DashboardController), pengunggahan dan revisi karya (SongController), audit transaksi lisensi dan pengunduhan sertifikat (TransactionController), serta manajemen profil artis (ProfileController).")
    add_bullet_p(doc, "d. App\\Http\\Controllers\\Admin: ", "Menangani metrik platform (DashboardController), evaluasi antrean dan putusan kurasi (SongController), manajemen data pengguna (UserController), audit transaksi global (TransactionController), dan moderasi komentar (CommentController).")

    add_p(doc, "3. Implementasi Basis Data dan Eloquent ORM\nSkema tabel basis data musik_digital didefinisikan secara deklaratif melalui sistem migrasi Laravel (database/migrations). Hubungan antar-tabel dihubungkan melalui constraint kunci primer dan kunci asing untuk memastikan integritas referensial. Pada tingkat model kode program, relasi dipetakan menggunakan Eloquent ORM:")
    add_bullet_p(doc, "• User: ", "Mendefinisikan relasi hasOne(MusicianProfile), hasMany(Song), hasMany(Rating), dan hasMany(Comment).")
    add_bullet_p(doc, "• Song: ", "Mendefinisikan relasi belongsTo(User, 'user_id'), hasOne(LicenseTransaction), hasMany(SongReview), hasMany(Rating), dan hasMany(Comment).")
    add_bullet_p(doc, "• LicenseTransaction: ", "Mendefinisikan relasi belongsTo(Song), belongsTo(User, 'user_id'), dan belongsTo(User, 'curator_id').")

    add_p(doc, "4. Implementasi Keamanan dan Autentikasi Multi-Role\nKeamanan akun dikelola melalui Laravel Authentication Guard berbasis sesi (SESSION_DRIVER=database). Kata sandi pengguna diamankan dengan algoritma hashing satu arah Bcrypt dengan faktor beban 12 (BCRYPT_ROUNDS=12) yang diterapkan secara otomatis melalui casts = ['password' => 'hashed']. Otorisasi akses portal dikawal ketat oleh tiga kelas middleware kustom:")
    add_bullet_p(doc, "• EnsureAdmin: ", "Memastikan hanya pengguna dengan peran 'admin' yang dapat mengakses rute berawalan /admin/*.")
    add_bullet_p(doc, "• EnsureMusician: ", "Memastikan hanya pengguna dengan peran 'musisi' yang dapat mengakses rute berawalan /musician/*.")
    add_bullet_p(doc, "• EnsurePengunjung: ", "Memastikan hanya pengguna dengan peran 'pengunjung' yang dapat mengakses rute profil pendengar /pengunjung/*.")
    add_p(doc, "Upaya penyerangan login brute-force dicegah melalui pemanfaatan fasad RateLimiter bawaan Laravel yang membatasi percobaan login maksimal 5 kali per menit berdasarkan kombinasi alamat IP dan surel penyerang.")

    add_p(doc, "5. Implementasi Manajemen Unggah Berkas\nPengunggahan berkas audio dan gambar dikelola melalui Laravel Storage Facade yang diarahkan ke disk publik (storage/app/public). Nama berkas fisik digenerasi ulang secara unik menggunakan enkripsi UUID (Str::uuid()) guna menghindari konflik penamaan dan serangan directory traversal. Aturan validasi ketat diterapkan melalui Form Request Validation:")
    add_bullet_p(doc, "• Berkas Audio: ", "Mewajibkan format ekstensi MP3, WAV, FLAC, OGG, atau AAC dengan batasan ukuran berkas maksimal 50 MB, disimpan pada subdirektori songs/audio/.")
    add_bullet_p(doc, "• Berkas Cover & Avatar: ", "Mewajibkan format citra JPG, JPEG, PNG, atau WebP dengan batasan ukuran 5 MB untuk cover lagu dan 2 MB untuk foto profil avatar.")

    add_p(doc, "6. Implementasi Audio Streaming Byte-Range (HTTP 206)\nLayanan pemutaran musik daring ditangani oleh metode streamAudio pada PublicController. Sistem membaca berkas MP3 dari disk fisik peladen dan mengembalikannya ke peramban dengan menyuntikkan header Content-Type: audio/mpeg dan Accept-Ranges: bytes. Protokol HTTP 206 Partial Content memungkinkan pemutar audio melompat (seek) ke detik mana pun secara instan tanpa perlu mengunduh keseluruhan berkas audio, sekaligus menghemat alokasi lebar pita peladen.")

    add_p(doc, "7. Implementasi Engine Sertifikat Digital DomPDF\nKetika Admin Kurator menetapkan keputusan persetujuan (approval) terhadap karya lagu yang diajukan musisi, sistem secara otomatis memicu pembuatan sertifikat digital berformat PDF menggunakan paket library barryvdh/laravel-dompdf. Sistem menyuntikkan data dinamis lagu, nomor transaksi TRX, identitas artis, dan stempel persetujuan ke dalam template Blade pdf/certificate.blade.php. Berkas PDF yang dihasilkan secara otomatis diberi nomor unik berformat CERT-YYYYMMDD-XXXXX dan disimpan ke dalam direktori certificates pada disk publik.")

    add_p(doc, "8. Pengujian Unit (Unit Testing)\nSelama tahap konstruksi, pengujian unit dilakukan terhadap metode-metode kritis pada kelas Model dan Controller menggunakan kerangka kerja PHPUnit. Pengujian unit berfokus pada verifikasi logika perhitungan rata-rata rating (average_rating), pembentukan slug judul lagu secara otomatis, keabsahan hashing kata sandi, serta validasi hak akses metode helper pada model User (isPengunjung(), isMusician(), dan isAdmin()). Seluruh unit logika bisnis terbukti lulus uji secara mandiri sebelum digabungkan ke tahap pengujian sistem.")

    # ─── 3.2.4 Integration and System Testing ────────────────────────────────
    add_h3(doc, "3.2.4 Integration and System Testing (Pengujian Sistem)")
    add_p(doc, "Tahap Integration and System Testing merupakan fase pengujian menyeluruh di mana seluruh modul yang telah dikembangkan digabungkan ke dalam lingkungan terintegrasi. Pengujian fungsionalitas sistem dieksekusi menggunakan metodologi Black Box Testing, yang mengevaluasi kesesuaian antara masukan data (input) dengan luaran yang dihasilkan (output) tanpa perlu memeriksa struktur internal kode program.")
    add_p(doc, "Pengujian mencakup 23 skenario komprehensif yang mencakup seluruh proses bisnis dari empat entitas pengguna (Guest, Pengunjung, Musisi, dan Admin Kurator), sebagaimana tercantum pada Tabel 3.4.")

    add_caption(doc, "Tabel 3.4 Hasil Pengujian Sistem Menggunakan Metode Black Box Testing")
    headers_test = ["No.", "Fitur yang Diuji", "Skenario Pengujian", "Hasil yang Diharapkan", "Hasil Pengujian Aktual", "Kesimpulan"]
    data_test = [
        ["1", "Registrasi Pengunjung", "Mengisi formulir pendaftaran pengunjung dengan data valid (nama, username, email, password)", "Akun pengunjung berhasil dibuat dan pengguna diarahkan ke halaman login dengan notifikasi sukses", "Akun pengunjung berhasil dibuat dan pengguna diarahkan ke halaman login dengan notifikasi sukses", "Valid"],
        ["2", "Registrasi Musisi", "Mengisi formulir pendaftaran musisi lengkap beserta nama panggung dan bio", "Akun musisi beserta profil musisi berhasil terbuat dan pengguna diarahkan ke login", "Akun musisi beserta profil musisi berhasil terbuat dan pengguna diarahkan ke login", "Valid"],
        ["3", "Validasi Registrasi", "Mengisi username yang telah terdaftar pada akun lain", "Sistem menolak pendaftaran dan menampilkan pesan kesalahan bahwa username sudah digunakan", "Sistem menolak pendaftaran dan menampilkan pesan kesalahan bahwa username sudah digunakan", "Valid"],
        ["4", "Login Multi-Role", "Memasukkan email dan kata sandi akun yang benar", "Pengguna berhasil terautentikasi dan dialihkan ke dashboard portal sesuai peran akun masing-masing", "Pengguna berhasil terautentikasi dan dialihkan ke dashboard portal sesuai peran akun masing-masing", "Valid"],
        ["5", "Validasi Login", "Memasukkan kata sandi yang salah pada form login", "Sistem menolak autentikasi dan memunculkan pesan peringatan 'Email atau password salah'", "Sistem menolak autentikasi dan memunculkan pesan peringatan 'Email atau password salah'", "Valid"],
        ["6", "Rate Limiting Login", "Melakukan percobaan login gagal sebanyak lebih dari 5 kali berturut-turut", "Sistem mengunci proses login sementara dan memunculkan notifikasi pembatasan waktu (rate limiting)", "Sistem mengunci proses login sementara dan memunculkan notifikasi pembatasan waktu (rate limiting)", "Valid"],
        ["7", "Pengajuan Lagu", "Musisi mengisi formulir pengajuan lagu lengkap beserta berkas MP3 dan gambar cover", "Lagu berhasil diajukan dengan status pending_review dan transaksi lisensi tercatat otomatis", "Lagu berhasil diajukan dengan status pending_review dan transaksi lisensi tercatat otomatis", "Valid"],
        ["8", "Validasi Berkas Audio", "Musisi mengunggah berkas audio dengan ekstensi yang tidak didukung (misal berkas video MP4)", "Sistem menolak unggahan dan menampilkan pesan validasi bahwa berkas harus berformat audio yang diizinkan", "Sistem menolak unggahan dan menampilkan pesan validasi bahwa berkas harus berformat audio yang diizinkan", "Valid"],
        ["9", "Validasi Ukuran Cover", "Musisi mengunggah gambar cover dengan ukuran melebihi batas 5 MB", "Sistem menolak berkas dan menampilkan peringatan bahwa ukuran berkas melebihi batas maksimum", "Sistem menolak berkas dan menampilkan peringatan bahwa ukuran berkas melebihi batas maksimum", "Valid"],
        ["10", "Kurasi Persetujuan", "Admin Kurator menyetujui (approve) lagu yang berada pada antrean kurasi", "Status lagu berubah menjadi published, transaksi lisensi disetujui, dan sertifikat PDF resmi terbit", "Status lagu berubah menjadi published, transaksi lisensi disetujui, dan sertifikat PDF resmi terbit", "Valid"],
        ["11", "Kurasi Penolakan", "Admin Kurator menolak lagu dengan mengisikan catatan ulasan penolakan", "Status lagu berubah menjadi rejected dan catatan alasan penolakan tersimpan di riwayat kurasi", "Status lagu berubah menjadi rejected dan catatan alasan penolakan tersimpan di riwayat kurasi", "Valid"],
        ["12", "Permintaan Revisi", "Admin Kurator meminta revisi terhadap karya lagu yang belum memenuhi standar", "Status lagu menjadi revision_required dan musisi dapat melakukan pengajuan perbaikan (resubmit)", "Status lagu menjadi revision_required dan musisi dapat melakukan pengajuan perbaikan (resubmit)", "Valid"],
        ["13", "Streaming Audio Publik", "Pendengar (Guest/Terdaftar) memutar lagu publik yang telah berstatus published", "Audio berhasil dialirkan secara lancar via HTTP 206 dan metrik plays_count bertambah", "Audio berhasil dialirkan secara lancar via HTTP 206 dan metrik plays_count bertambah", "Valid"],
        ["14", "Proteksi Audio Ilegal", "Pengguna tanpa otorisasi mencoba memutar audio lagu yang belum berstatus published", "Sistem memblokir akses dan mengembalikan kode status keamanan HTTP 403 Forbidden", "Sistem memblokir akses dan mengembalikan kode status keamanan HTTP 403 Forbidden", "Valid"],
        ["15", "Rating Pengguna Terdaftar", "Pengunjung terdaftar memberikan penilaian bintang 1-5 pada halaman lagu", "Skor rating berhasil tersimpan dan nilai rata-rata rating lagu diperbarui secara instan", "Skor rating berhasil tersimpan dan nilai rata-rata rating lagu diperbarui secara instan", "Valid"],
        ["16", "Rating Pengunjung Tamu", "Guest tanpa login memberikan penilaian rating pada lagu publik", "Rating tamu berhasil disimpan berdasarkan session identifier dan tidak terjadi duplikasi", "Rating tamu berhasil disimpan berdasarkan session identifier dan tidak terjadi duplikasi", "Valid"],
        ["17", "Komentar Diskusi Publik", "Pengguna menuliskan apresiasi ulasan pada halaman rincian lagu", "Teks ulasan berhasil dibersihkan dari tag berbahaya dan diterbitkan pada linimasa komentar", "Teks ulasan berhasil dibersihkan dari tag berbahaya dan diterbitkan pada linimasa komentar", "Valid"],
        ["18", "Moderasi Komentar", "Admin Kurator mengubah status persetujuan (toggle approval) pada komentar", "Status visibilitas komentar berhasil diperbarui secara dinamis pada halaman publik", "Status visibilitas komentar berhasil diperbarui secara dinamis pada halaman publik", "Valid"],
        ["19", "Hapus Pengguna Non-Admin", "Admin Kurator menghapus akun pengguna (Pengunjung/Musisi) yang melanggar aturan", "Akun pengguna dan relasi datanya berhasil dihapus secara aman dari sistem", "Akun pengguna dan relasi datanya berhasil dihapus secara aman dari sistem", "Valid"],
        ["20", "Proteksi Akun Admin", "Admin Kurator mencoba menghapus akun admin kurator lainnya melalui panel kendali", "Sistem menolak tindakan penghapusan dan memunculkan peringatan proteksi akun administrator", "Sistem menolak tindakan penghapusan dan memunculkan peringatan proteksi akun administrator", "Valid"],
        ["21", "Pencarian Katalog", "Memasukkan kata kunci judul lagu atau nama artis pada kotak pencarian navbar", "Sistem menampilkan hasil penelusuran katalog lagu dan musisi yang cocok secara akurat", "Sistem menampilkan hasil penelusuran katalog lagu dan musisi yang cocok secara akurat", "Valid"],
        ["22", "Pembaruan Profil Musisi", "Musisi memperbarui nama panggung, biografi artistik, lokasi, dan foto avatar", "Data profil berhasil diperbarui di basis data dan perubahan visual langsung terlihat", "Data profil berhasil diperbarui di basis data dan perubahan visual langsung terlihat", "Valid"],
        ["23", "Unduh Sertifikat PDF", "Musisi mengunduh dokumen bukti persetujuan publikasi atas karyanya yang telah terbit", "Berkas dokumen resmi PDF berhasil diunduh secara utuh dan dapat dibuka secara luring", "Berkas dokumen resmi PDF berhasil diunduh secara utuh dan dapat dibuka secara luring", "Valid"]
    ]
    create_styled_table(doc, headers_test, data_test, [0.4, 1.2, 1.5, 1.7, 1.7, 0.7])

    add_p(doc, "Berdasarkan rekapitulasi data hasil pengujian Black Box Testing pada Tabel 3.4, sebanyak 23 skenario pengujian fungsional telah dieksekusi secara menyeluruh dan seluruhnya memperoleh hasil aktual yang identik dengan hasil yang diharapkan. Tingkat efektivitas keberhasilan sistem dihitung menggunakan formulasi matematis:")
    
    add_p(doc, "Persentase Keberhasilan = (Jumlah Pengujian Valid / Total Pengujian) × 100%\nPersentase Keberhasilan = (23 / 23) × 100% = 100%", align=WD_ALIGN_PARAGRAPH.CENTER, bold=True)
    
    add_p(doc, "Dengan capaian persentase validitas sebesar 100%, dapat disimpulkan secara ilmiah bahwa platform musik digital SVARA telah memenuhi seluruh spesifikasi kebutuhan fungsional yang dirumuskan pada tahap awal tanpa ditemukan adanya galat sistemik (systemic bug) yang menghambat proses operasional.")

    # ─── 3.2.5 Operation and Maintenance ─────────────────────────────────────
    add_h3(doc, "3.2.5 Operation and Maintenance (Operasi dan Pemeliharaan)")
    add_p(doc, "Tahap akhir dari siklus Waterfall adalah Operation and Maintenance. Fase ini bertujuan untuk menjamin ketersediaan (availability), integritas data, dan stabilitas performa sistem SVARA selama masa operasional aktif. Strategi pemeliharaan sistem dirumuskan ke dalam 8 (delapan) pilar utama:")
    
    add_bullet_p(doc, "1. Pemeliharaan Aplikasi: ", "Pemeriksaan fungsi perangkat lunak secara berkala dan pemanfaatan perintah pemeliharaan Laravel artisan, seperti php artisan cache:clear, php artisan config:cache, dan php artisan route:cache guna menjaga performa kompilasi rute dan view.")
    add_bullet_p(doc, "2. Pemeliharaan Basis Data: ", "Pelaksanaan pencadangan (database backup) harian terhadap basis data musik_digital, pemeriksaan berkala integritas constraint foreign key, pengindeksan kueri pencarian, dan pengelolaan skema melalui migrasi versi terpantau.")
    add_bullet_p(doc, "3. Pemeliharaan Keamanan: ", "Audit berkala terhadap kerentanan pustaka PHP via composer audit, pemantauan log otentikasi untuk mendeteksi anomali percobaan login tidak wajar, rotasi kunci aplikasi (APP_KEY) jika diperlukan, serta validasi sanitasi input formulir.")
    add_bullet_p(doc, "4. Pemeliharaan Penyimpanan Berkas: ", "Pemantauan kapasitas penyimpanan fisik disk pada /storage/app/public/ guna mengantisipasi penumpukan berkas audio dan PDF. Memastikan tautan simbolis (symbolic link storage:link) tetap aktif dan hak akses direktori (permissions) terkonfigurasi dengan aman.")
    add_bullet_p(doc, "5. Pemeliharaan Server dan Lingkungan Deployment: ", "Pemantauan penggunaan sumber daya komputasi peladen (konsumsi CPU, memori RAM, dan alokasi koneksi thread Apache/MySQL) pada lingkungan Laragon untuk memastikan tidak terjadi kebocoran memori saat melayani streaming multi-pengguna.")
    add_bullet_p(doc, "6. Pemeliharaan Mesin Sertifikat: ", "Pemeriksaan konsistensi template sertifikat pada pdf/certificate.blade.php, memastikan kepatuhan tata letak CSS terhadap batas halaman A4, dan validasi keunikan format penomoran sertifikat digital.")
    add_bullet_p(doc, "7. Pembaruan dan Tambalan Sistem: ", "Pembaruan berkala dependensi paket composer dan npm untuk menutup celah keamanan usang, serta penyempurnaan antarmuka secara berkala tanpa merusak arsitektur data.")
    add_bullet_p(doc, "8. Dukungan Layanan Pengguna: ", "Penyediaan panduan bantuan operasional (user manual guide) dan kanal aduan kendala teknis bagi pengguna publik, musisi, maupun kurator dalam menjalankan transaksi lisensi di platform.")

    doc.add_page_break()
