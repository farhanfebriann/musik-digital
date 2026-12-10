from docx.shared import Inches, Pt
from docx.enum.text import WD_ALIGN_PARAGRAPH
from report_helpers import (
    add_p, add_h1, add_h2, add_h3, add_bullet_p, 
    add_code_block, add_caption, create_styled_table
)

def build_bab3_part1(doc):
    add_h1(doc, "BAB III\nPEMBAHASAN")

    # ─── 3.1 Tinjauan Organisasi & Stakeholders ──────────────────────────────
    add_h2(doc, "3.1 Tinjauan Umum SVARA dan Analisis Pemangku Kepentingan")
    add_p(doc, "SVARA merupakan platform musik digital berbasis web yang dikembangkan sebagai proyek akademik terapan pada mata kuliah Rekayasa Perangkat Lunak (RPL), Program Studi Teknologi Informasi, Fakultas Teknik dan Informatika, Universitas Bina Sarana Informatika, Jakarta. Proyek ini diinisiasi dan dibangun oleh tim pengembang yang terdiri atas tiga mahasiswa, yaitu Muhammad Farhan Febrian, Achmad Aldi, dan Rasya Farrel Idris, di bawah arahan akademis Dosen Pengampu Ibu Khoirun Nisa, M.Kom.")
    add_p(doc, "Meskipun dikonstruksi dalam lingkup proyek rekayasa perangkat lunak akademik, sistem SVARA dirancang dengan mengadopsi standar arsitektur dan tata kelola platform industri musik profesional. SVARA ditujukan untuk mengurai kebuntuan birokrasi dan fragmentasi distribusi karya yang dialami oleh musisi independen, sekaligus menyediakan media legal yang transparan bagi pemohon lisensi. Sistem memetakan pemangku kepentingan secara presisi ke dalam empat entitas pengguna manusia dan satu entitas sistem otomatis, sebagaimana dijabarkan pada Tabel 3.1.")

    add_caption(doc, "Tabel 3.1 Matriks Pemangku Kepentingan Platform SVARA")
    headers_31 = ["Pemangku Kepentingan", "Kategori Akses", "Peran & Tanggung Jawab dalam Sistem", "Kebutuhan Utama"]
    data_31 = [
        ["Guest (Tamu)", "Publik (Tanpa Akun)", "Menjelajahi katalog publik, mencari lagu, mendengarkan streaming audio, serta memberikan penilaian rating dan komentar menggunakan identitas anonim.", "Akses katalog musik cepat tanpa kewajiban registrasi, pemutaran audio lancar."],
        ["Pengunjung Terdaftar", "Autentikasi (Role: pengunjung)", "Mengelola profil akun pendengar, menikmati streaming audio, memberikan rating bintang 1–5 terautentikasi, dan berpartisipasi dalam diskusi komentar.", "Personalisasi profil, rekam jejak ulasan karya musik."],
        ["Musisi Independen", "Autentikasi (Role: musisi)", "Mengelola profil musisi dan nama panggung, mengunggah karya musik beserta metadata dan cover, mengajukan lisensi publikasi platform, memantau status kurasi lagu, serta mengunduh sertifikat Bukti Publikasi PDF.", "Wadah arsip karya mandiri, transparansi kurasi, bukti legalitas publikasi digital."],
        ["Admin Kurator", "Autentikasi (Role: admin)", "Mengawasi antrean kurasi, mengevaluasi mutu rekaman audio dan orisinalitas karya, memberikan keputusan kurasi (setujui, tolak, atau revisi), mengelola transaksi lisensi, mengelola akun pengguna, dan memoderasi komentar publik.", "Instrumen kendali kurasi terpusat, audit transaksi lisensi, moderasi komunitas."],
        ["Sistem Otomatis SVARA", "Internal Server & Daemon", "Mengeksekusi streaming byte-range, menghitung rata-rata rating dan pemutaran lagu, mencatat transaksi lisensi, menghasilkan sertifikat PDF otomatis (DomPDF), dan menerapkan proteksi keamanan middleware.", "Keandalan transaksi ACID, efisiensi I/O storage, dan integritas data basis data."]
    ]
    create_styled_table(doc, headers_31, data_31, [1.5, 1.3, 2.2, 1.8])

    # ─── 3.2 Metode Pengembangan Waterfall ───────────────────────────────────
    add_h2(doc, "3.2 Penerapan Metode Pengembangan Waterfall")
    add_p(doc, "Berdasarkan rujukan hasil Systematic Literature Review (SLR) oleh Qolbi, Putra, dan Nugroho (2024) [11], metode Waterfall dipilih sebagai metodologi rekayasa perangkat lunak dalam pengembangan platform SVARA. Waterfall menawarkan kerangka kerja yang teratur, sekuensial, dan terdokumentasi secara ketat pada setiap fase transisi, sehingga meminimalkan risiko deviasi fungsionalitas dan kegagalan integrasi modul.")
    add_p(doc, "Penerapan Waterfall pada sistem SVARA dieksekusi melalui lima tahapan berurutan, di mana setiap fase menghasilkan artefak keluaran (deliverables) yang menjadi landasan bagi fase berikutnya. Representasi alur sekuensial metode Waterfall diilustrasikan melalui diagram berikut:")

    mermaid_wf = """flowchart TD
    A["1. Requirements Definition\n(Analisis Kebutuhan Sistem & Pengguna)"] --> B["2. System and Software Design\n(Perancangan UML, ERD, dan Antarmuka)"]
    B --> C["3. Implementation and Unit Testing\n(Pengkodean Laravel 12, MySQL, & Uji Unit)"]
    C --> D["4. Integration and System Testing\n(Integrasi Modul & Black Box Testing)"]
    D --> E["5. Operation and Maintenance\n(Deployment Laragon, Monitoring, & Bug Fixing)"]
    
    style A fill:#EEF2FF,stroke:#6366F1,stroke-width:2px;
    style B fill:#E0E7FF,stroke:#4F46E5,stroke-width:2px;
    style C fill:#C7D2FE,stroke:#4338CA,stroke-width:2px;
    style D fill:#A5B4FC,stroke:#3730A3,stroke-width:2px;
    style E fill:#818CF8,stroke:#312E81,stroke-width:2px;"""
    add_code_block(doc, mermaid_wf)
    add_caption(doc, "Gambar 3.1 Alur Tahapan Metode Waterfall pada Pengembangan Platform SVARA (Adopsi Qolbi dkk., 2024)")

    # ─── 3.2.1 Requirements Definition ───────────────────────────────────────
    add_h3(doc, "3.2.1 Requirements Definition (Analisis Kebutuhan)")
    add_p(doc, "Tahap Requirements Definition berfokus pada pengidentifikasian permasalahan sistem, analisis profil pemangku kepentingan, serta elisitasi spesifikasi kebutuhan fungsional dan non-fungsional perangkat lunak secara komprehensif.")

    add_p(doc, "A. Analisis Kebutuhan Fungsional (Functional Requirements)\nKebutuhan fungsional merincikan kapabilitas, proses bisnis, dan layanan operasional yang wajib disediakan oleh sistem SVARA untuk mengakomodasi seluruh skenario operasional dari empat entitas pengguna:")

    add_caption(doc, "Tabel 3.2 Spesifikasi Kebutuhan Fungsional Platform SVARA")
    headers_fr = ["Kode FR", "Deskripsi Kebutuhan Fungsional", "Aktor Terkait"]
    data_fr = [
        ["FR-01", "Sistem menyediakan formulir registrasi akun publik dengan pilihan role Pengunjung atau Musisi, disertai validasi keunikan email dan username, serta konfirmasi kata sandi minimal 8 karakter.", "Pengguna Publik"],
        ["FR-02", "Sistem menyediakan fitur autentikasi login terpadu menggunakan alamat email dan kata sandi, dengan pengalihan otomatis (redirect) menuju portal peran masing-masing setelah autentikasi berhasil.", "Pengunjung, Musisi, Admin"],
        ["FR-03", "Sistem menyediakan fungsi logout untuk mengakhiri sesi aktif pengguna, meregenerasi token CSRF, dan mengembalikan status pengguna menjadi Guest.", "Pengunjung, Musisi, Admin"],
        ["FR-04", "Sistem menampilkan katalog karya musik berstatus published, dilengkapi fitur pencarian multikriteria (judul, artis, genre) dan pengelompokan berdasarkan genre musik.", "Guest, Pengunjung, Musisi, Admin"],
        ["FR-05", "Sistem menyediakan pemutar audio streaming (persistent bottom player) yang memutar berkas MP3 secara bertahap (byte-range) tanpa memutus pemutaran saat pengguna berpindah halaman.", "Guest, Pengunjung, Musisi, Admin"],
        ["FR-06", "Sistem mencatat metrik jumlah pemutaran lagu (plays_count) secara inkremental setiap kali berkas audio mulai dialirkan kepada pendengar.", "Sistem Otomatis"],
        ["FR-07", "Sistem menyediakan modul manajemen profil pengguna terdaftar (Pengunjung dan Musisi) untuk memperbarui nama, foto avatar, serta bio dan nama panggung khusus bagi musisi.", "Pengunjung, Musisi"],
        ["FR-08", "Sistem menyediakan formulir pengajuan karya lagu baru bagi musisi, mencakup pengunggahan berkas MP3, gambar cover, metadata lagu, pemilihan tipe lisensi, dan persetujuan pernyataan hak cipta.", "Musisi"],
        ["FR-09", "Sistem mencatat setiap pengajuan lagu ke dalam basis data dengan status pending_review serta membuat entri transaksi lisensi baru berstatus submitted berisikan nomor TRX unik.", "Sistem Otomatis"],
        ["FR-10", "Sistem menyediakan dashboard studio musisi untuk memantau status kurasi lagu (pending, under_review, published, rejected), melihat catatan revisi, dan mengaudit riwayat transaksi lisensi.", "Musisi"],
        ["FR-11", "Sistem memungkinkan musisi mengajukan perbaikan (resubmit) terhadap karya musik yang ditolak atau diminta revisi oleh kurator.", "Musisi"],
        ["FR-12", "Sistem menyediakan fitur bagi musisi untuk mengunduh dokumen sertifikat Bukti Persetujuan Publikasi Karya berformat PDF yang telah berstatus published.", "Musisi"],
        ["FR-13", "Sistem menampilkan antrean kurasi karya lagu masuk secara real-time pada dashboard administrator, disertai tombol akses menuju ruang kerja telaah karya.", "Admin Kurator"],
        ["FR-14", "Sistem menyediakan audio player kurasi bagi Admin Kurator untuk mendengarkan lagu pra-rilis, memeriksa kelayakan metadata, dan meninjau deklarasi orisinalitas hak cipta.", "Admin Kurator"],
        ["FR-15", "Sistem memungkinkan Admin Kurator menetapkan keputusan kurasi: menyetujui (approve), menolak (reject), atau meminta revisi (revision_required) yang disertai catatan ulasan tertulis.", "Admin Kurator"],
        ["FR-16", "Sistem secara otomatis mengubah status lagu menjadi published, memutakhirkan status transaksi lisensi menjadi approved, dan menerbitkan sertifikat PDF saat lagu disetujui.", "Sistem Otomatis"],
        ["FR-17", "Sistem memfasilitasi interaksi pemberian rating bintang 1–5 dan komentar diskusi pada halaman detail lagu untuk pengunjung terdaftar maupun tamu (menggunakan session identifier).", "Guest, Pengunjung"],
        ["FR-18", "Sistem menyediakan modul kendali admin untuk mengelola pengguna (melihat dan menghapus akun non-admin), mengaudit riwayat transaksi lisensi global, dan memoderasi komentar publik.", "Admin Kurator"]
    ]
    create_styled_table(doc, headers_fr, data_fr, [1.0, 4.4, 1.4])

    add_p(doc, "B. Analisis Kebutuhan Non-Fungsional (Non-Functional Requirements)\nKebutuhan non-fungsional menetapkan batasan mutu, kinerja teknis, dan lingkungan operasional sistem SVARA:")

    add_caption(doc, "Tabel 3.3 Spesifikasi Kebutuhan Non-Fungsional Platform SVARA")
    headers_nfr = ["Kategori Mutu", "Parameter Spesifikasi Teknis", "Kriteria Kinerja"]
    data_nfr = [
        ["Keamanan (Security)", "Hashing kata sandi menggunakan algoritma bcrypt (12 rounds). Proteksi formulir web dengan token CSRF. Pembatasan akses halaman privat melalui Middleware (EnsureAdmin, EnsureMusician, EnsurePengunjung). Perlindungan brute-force via RateLimiter.", "Sistem menolak akses tidak terotorisasi dengan kode respons HTTP 403 Forbidden dan membatasi percobaan login maksimal 5 kali per menit."],
        ["Kinerja (Performance)", "Layanan streaming audio menggunakan mekanisme HTTP 206 Partial Content (Accept-Ranges: bytes). Kompilasi aset frontend menggunakan Vite module bundler.", "Audio mulai terdengar dalam waktu kurang dari 2 detik pada kecepatan koneksi minimal 2 Mbps tanpa kewajiban mengunduh berkas utuh."],
        ["Ketersediaan (Availability)", "Aplikasi web dapat diakses selama 24 jam sehari secara daring melalui peramban web modern.", "Uptime sistem teruji stabil pada lingkungan peladen lokal Laragon/Apache."],
        ["Kompatibilitas", "Antarmuka dibangun dengan pendekatan mobile-first responsive menggunakan Tailwind CSS.", "Tampilan tata letak adaptif dan beroperasi mulus pada resolusi layar ponsel cerdas (360px), tablet (768px), hingga monitor desktop (1920px)."],
        ["Penyimpanan (Storage)", "Data relasional diisolasi pada database MySQL 8.0. Berkas statis (audio MP3, gambar cover, avatar, dan dokumen PDF) dikelola melalui disk publik Laravel Storage (/storage/app/public/).", "Pemisahan antara basis data tekstual dengan penyimpanan fisik berkas audio menjamin efisiensi I/O basis data."],
        ["Keterawatan (Maintainability)", "Penerapan pola arsitektur MVC murni berbasis framework Laravel 12.", "Tingkat ketergantungan antar-lapisan rendah (low coupling, high cohesion), memudahkan penambahan fitur baru di masa depan."]
    ]
    create_styled_table(doc, headers_nfr, data_nfr, [1.5, 2.5, 2.8])

    # ─── 3.2.2 System and Software Design ────────────────────────────────────
    add_h3(doc, "3.2.2 System and Software Design (Perancangan Sistem)")
    add_p(doc, "Tahap perancangan sistem menerjemahkan spesifikasi kebutuhan ke dalam representasi cetak biru teknis sebelum proses konstruksi kode dilakukan. Pemodelan sistem direalisasikan melalui diagram Unified Modeling Language (UML), Entity Relationship Diagram (ERD), dan perancangan antarmuka visual.")

    add_h3(doc, "A. Use Case Diagram dan Skenario Use Case")
    add_p(doc, "Use Case Diagram menggambarkan interaksi fungsional antara empat entitas aktor (Guest, Pengunjung, Musisi, dan Admin Kurator) dengan 18 use case yang berada di dalam batas sistem platform SVARA. Seluruh relasi ketergantungan <<include>> dan <<extend>> diterapkan secara ketat berdasarkan kaidah formal rekayasa berorientasi objek:")

    mermaid_uc = """graph LR
    subgraph Aktor Eksternal
        G["fa:fa-user Guest"]
        P["fa:fa-user-check Pengunjung"]
        M["fa:fa-music Musisi"]
        A["fa:fa-shield-alt Admin Kurator"]
    end

    subgraph SVARA Platform Boundary
        UC01((UC-01 Registrasi Akun))
        UC02((UC-02 Login Sistem))
        UC03((UC-03 Logout Sistem))
        UC04((UC-04 Menjelajahi Musik))
        UC05((UC-05 Mendengarkan Musik))
        UC06((UC-06 Memberi Rating))
        UC07((UC-07 Memberi Komentar))
        UC08((UC-08 Mengelola Profil))
        UC09((UC-09 Mengunggah Karya Lagu))
        UC10((UC-10 Mengajukan Lisensi))
        UC11((UC-11 Melihat Status Pengajuan))
        UC12((UC-12 Mengajukan Revisi Karya))
        UC13((UC-13 Mengunduh Bukti Persetujuan PDF))
        UC14((UC-14 Memeriksa Antrean Kurasi))
        UC15((UC-15 Memutuskan Kurasi Karya))
        UC16((UC-16 Menerbitkan Sertifikat PDF))
        UC17((UC-17 Mengelola Pengguna))
        UC18((UC-18 Mengelola Transaksi Lisensi))
        UC19((UC-19 Memoderasi Komentar))
    end

    G --- UC01
    G --- UC02
    G --- UC04
    G --- UC05
    G --- UC06
    G --- UC07

    P --- UC02
    P --- UC03
    P --- UC04
    P --- UC05
    P --- UC06
    P --- UC07
    P --- UC08

    M --- UC02
    M --- UC03
    M --- UC04
    M --- UC05
    M --- UC08
    M --- UC09
    M --- UC11
    M --- UC12
    M --- UC13

    A --- UC02
    A --- UC03
    A --- UC14
    A --- UC15
    A --- UC17
    A --- UC18
    A --- UC19

    UC09 -.->|<<include>>| UC10
    UC15 -.->|<<include>>| UC16
    UC12 -.->|<<extend>>| UC11"""
    add_code_block(doc, mermaid_uc)
    add_caption(doc, "Gambar 3.2 Use Case Diagram Platform Musik Digital SVARA")

    add_p(doc, "Penjelasan Relasi Use Case:\n1. Relasi <<include>> dari UC-09 (Mengunggah Karya Lagu) ke UC-10 (Mengajukan Lisensi) menandakan bahwa setiap kali musisi mengunggah berkas musik, sistem secara wajib dan otomatis mengikutsertakan pencatatan klausul transaksi lisensi publikasi.\n2. Relasi <<include>> dari UC-15 (Memutuskan Kurasi Karya) ke UC-16 (Menerbitkan Sertifikat PDF) menandakan bahwa ketika admin menyetujui karya, sistem secara otomatis mengeksekusi pembuatan dokumen PDF sertifikat lisensi.\n3. Relasi <<extend>> dari UC-12 (Mengajukan Revisi Karya) ke UC-11 (Melihat Status Pengajuan) bersifat kondisional, di mana opsi perbaikan karya hanya dapat dipicu apabila status karya dinyatakan rejected atau revision_required oleh kurator.")

    # 18 Scenarios
    add_p(doc, "Guna melengkapi spesifikasi fungsional, berikut disajikan skenario rinci dari 18 Use Case utama:")

    scenarios = [
        ("UC-01", "Registrasi Akun", "Pengguna Publik (Calon Pengunjung atau Calon Musisi)",
         "Pengguna membuka formulir pendaftaran akun dan belum masuk ke sistem.",
         "Akun baru tersimpan di tabel users, kata sandi ter-hash bcrypt, profil inisialisasi dibuat, dan pengguna diarahkan ke login.",
         "1. Pengguna membuka URL /register.\n2. Memilih jenis akun (Pengunjung atau Musisi).\n3. Mengisi nama lengkap, username, email, kata sandi, dan konfirmasi sandi (musisi mengisi nama panggung).\n4. Mencentang persetujuan syarat ketentuan.\n5. Menekan tombol 'Daftar'.\n6. Sistem memvalidasi keunikan data dan menyimpan akun.\n7. Sistem menampilkan notifikasi sukses dan mengarahkan pengguna ke halaman login.",
         "4a. Validasi Gagal (Email/Username telah terdaftar atau sandi kurang dari 8 karakter):\nSistem membatalkan pendaftaran, menampilkan pesan kesalahan spesifik pada form, dan meminta pengguna memperbarui data."),
        
        ("UC-02", "Login Sistem", "Pengunjung, Musisi, Admin Kurator",
         "Pengguna telah memiliki akun terdaftar dan berada di antarmuka login (/login).",
         "Sesi login aktif terbuat pada server, token sesi tersimpan, dan pengguna diarahkan ke portal sesuai perannya.",
         "1. Pengguna mengakses halaman login.\n2. Memasukkan alamat email dan kata sandi.\n3. (Opsional) Mencentang checkbox 'Ingat Saya'.\n4. Menekan tombol 'Masuk'.\n5. Sistem memverifikasi kredensial data dan kecocokan hash sandi.\n6. Sistem meregenerasi session ID dan mengidentifikasi peran pengguna.\n7. Sistem mengarahkan admin ke /admin/dashboard, musisi ke /musician/dashboard, dan pengunjung ke /pengunjung/profil.",
         "5a. Kredensial Salah: Sistem menampilkan alert 'Email atau password salah' dan mencatat hitungan percobaan pada rate limiter.\n5b. Percobaan Melebihi Batas (Rate Limit): Sistem mengunci form login selama 60 detik."),

        ("UC-03", "Logout Sistem", "Pengunjung, Musisi, Admin Kurator",
         "Pengguna sedang dalam kondisi sesi login aktif.",
         "Sesi pengguna dihapus dari tabel sessions, token CSRF di-reset, dan status pengguna kembali menjadi Guest di halaman beranda.",
         "1. Pengguna menekan tombol 'Keluar Akun' pada sidebar navigasi.\n2. Permintaan POST dikirimkan menuju endpoint /logout disertai token CSRF.\n3. Sistem menginvalidasi sesi dan menghapus data otentikasi Auth::logout().\n4. Sistem mengarahkan pengguna ke halaman beranda publik dengan notifikasi sukses logout.",
         "-"),

        ("UC-04", "Menjelajahi Musik", "Guest, Pengunjung, Musisi, Admin Kurator",
         "Pengguna membuka halaman beranda publik atau halaman eksplorasi (/explore).",
         "Katalog lagu publik berstatus published ditampilkan secara rapi berdasarkan genre atau hasil pencarian.",
         "1. Pengguna mengakses halaman beranda atau jelajahi musik.\n2. Pengguna memilih filter genre musik atau memasukkan kata kunci pada search bar.\n3. Sistem mengambil data lagu berstatus published yang cocok dari basis data.\n4. Sistem menampilkan kartu lagu lengkap dengan cover, judul, nama artis, dan genre.",
         "3a. Lagu Tidak Ditemukan: Sistem menampilkan pesan informatif bahwa karya musik dengan kata kunci terkait belum tersedia di katalog."),

        ("UC-05", "Mendengarkan Musik (Streaming Audio)", "Guest, Pengunjung, Musisi, Admin Kurator",
         "Pengguna berada pada halaman yang memuat kartu lagu terbitan.",
         "Audio lagu diputar secara langsung melalui persistent player di bagian bawah layar tanpa memuat ulang halaman web.",
         "1. Pengguna menekan tombol 'Play' pada kartu lagu publik.\n2. Sistem membaca atribut data-audio-url dan menghubungi endpoint streaming /audio/{id}.\n3. Sistem memeriksa status publikasi lagu (published).\n4. Sistem mengalirkan byte data audio MP3 secara bertahap (HTTP 206).\n5. Sistem menambahkan jumlah pemutaran (plays_count + 1).\n6. Audio player memainkan musik dan menampilkan progres durasi.",
         "3a. Lagu Belum Dipublikasikan (Pending/Rejected): Sistem mengembalikan respons HTTP 403 Forbidden dan memblokir akses streaming bagi publik."),

        ("UC-06", "Memberi Rating Bintang", "Guest, Pengunjung Terdaftar",
         "Pengguna berada pada halaman detail lagu publik (/songs/{slug}).",
         "Skor rating (1-5) tersimpan di tabel ratings dan rata-rata skor lagu di tabel songs terbarui secara otomatis.",
         "1. Pengguna memilih skor bintang (1 hingga 5) pada panel rating detail lagu.\n2. Sistem mendeteksi status login pengguna:\n   - Jika terdaftar: mengambil user_id dari sesi.\n   - Jika guest: mengambil session_id sebagai guest_identifier.\n3. Sistem menyimpan atau memperbarui skor rating (metode updateOrCreate).\n4. Sistem menghitung ulang rata-rata skor lagu dan menyimpannya pada kolom average_rating.\n5. Halaman memuat pembaruan skor visual bintang.",
         "-"),

        ("UC-07", "Memberi Komentar Diskusi", "Guest, Pengunjung Terdaftar",
         "Pengguna berada pada halaman rincian lagu yang terbuka untuk diskusi.",
         "Teks komentar tersimpan di tabel comments dan langsung tampil pada daftar diskusi karya.",
         "1. Pengguna menuliskan ulasan apresiasi pada area teks komentar (tamu memasukkan nama samaran opsional).\n2. Pengguna menekan tombol 'Kirim Komentar'.\n3. Sistem melakukan sanitasi input teks (strip_tags) guna menangkal serangan XSS.\n4. Sistem menyimpan komentar dengan status is_approved = 1.\n5. Ulasan baru langsung muncul pada lini masa diskusi lagu.",
         "1a. Kolom Komentar Kosong: Sistem memvalidasi input wajib diisi dan menahan proses kirim."),

        ("UC-08", "Mengelola Profil Pengguna", "Pengunjung Terdaftar, Musisi",
         "Pengguna telah login dan mengakses halaman pengaturan profil masing-masing.",
         "Data profil akun (nama, avatar, bio, lokasi) terbarui secara konsisten di basis data.",
         "1. Pengguna membuka menu 'Profil Saya' atau 'Profil & Pengaturan'.\n2. Memperbarui informasi personal (nama lengkap, bio, foto avatar baru).\n3. Menekan tombol 'Simpan Perubahan'.\n4. Sistem memvalidasi ukuran gambar avatar (maksimal 2 MB).\n5. Sistem mengunggah foto baru ke disk publik dan memperbarui tabel users/musician_profiles.\n6. Notifikasi sukses pembaruan profil ditampilkan.",
         "4a. Ukuran Berkas Melebihi Batas: Sistem membatalkan unggahan dan meminta pengguna memilih berkas di bawah 2 MB."),

        ("UC-09", "Mengunggah Karya Musik", "Musisi",
         "Musisi telah login dan membuka halaman pengajuan lagu baru (/musician/songs/create).",
         "Berkas audio MP3 dan cover lagu tersimpan di storage lokal, data lagu tercatat di tabel songs dengan status pending_review.",
         "1. Musisi membuka formulir 'Ajukan Karya Baru'.\n2. Mengisi judul lagu, genre, tahun rilis, deskripsi, dan lirik.\n3. Mengunggah berkas audio MP3 (maks 50 MB) dan cover visual (maks 5 MB).\n4. Melanjutkan ke pemilihan klausa lisensi (UC-10).\n5. Menekan tombol 'Ajukan Lagu & Catat Lisensi'.\n6. Sistem memvalidasi integritas berkas, menyimpan file, dan mencatat lagu berstatus pending_review.",
         "3a. Format Berkas Tidak Sesuai: Sistem menampilkan pesan peringatan 'Berkas audio harus berformat MP3' dan menghentikan pengajuan."),

        ("UC-10", "Mengajukan Transaksi Lisensi", "Musisi",
         "Musisi sedang berada pada tahap akhir formulir pengajuan karya musik.",
         "Nomor transaksi lisensi unik (TRX) terbuat di tabel license_transactions dengan status submitted.",
         "1. Musisi memilih skema lisensi publikasi yang diinginkan (Creative Commons atau Lisensi Publikasi Platform).\n2. Musisi mencentang klausul persetujuan legalitas orisinalitas hak cipta ciptaan.\n3. Sistem membentuk kode transaksi lisensi unik dengan format TXN-YYYYMMDD-XXXXX.\n4. Sistem menautkan transaksi lisensi ke id_lagu dan id_musisi.\n5. Status transaksi ditetapkan submitted dan diteruskan ke antrean kurasi.",
         "2a. Klausul Hak Cipta Tidak Dicentang: Sistem memblokir pengajuan dan mewajibkan musisi menyetujui pernyataan orisinalitas."),

        ("UC-11", "Melihat Status Pengajuan Lagu", "Musisi",
         "Musisi login dan membuka dashboard studio atau menu 'Karya Saya'.",
         "Daftar karya musik milik musisi ditampilkan lengkap beserta badge status kurasi terkini (Kurasi, Terbit, Ditolak).",
         "1. Musisi mengakses menu 'Karya Saya' pada sidebar studio musisi.\n2. Sistem mengambil koleksi lagu milik musisi terautentikasi.\n3. Sistem menampilkan tabel daftar lagu, tanggal pengajuan, status kurasi, dan nomor lisensi.\n4. Musisi dapat melihat detail penolakan jika karya berstatus ditolak.",
         "-"),

        ("UC-12", "Mengajukan Revisi Karya (Resubmit)", "Musisi",
         "Karya musik musisi dinyatakan berstatus rejected atau revision_required oleh kurator.",
         "Data berkas lagu dan informasi hak cipta diperbarui, status lagu kembali menjadi pending_review di antrean kurasi.",
         "1. Musisi membuka detail lagu yang ditolak pada dashboard studio.\n2. Musisi membaca catatan revisi yang diberikan oleh Admin Kurator.\n3. Musisi menekan tombol 'Ajukan Ulang / Perbaiki Karya'.\n4. Musisi mengganti berkas audio atau memperbarui deskripsi dan klausa hak cipta yang diminta.\n5. Menekan tombol 'Kirim Revisi'.\n6. Sistem mengubah status lagu menjadi pending_review dan memutakhirkan riwayat kurasi.",
         "-"),

        ("UC-13", "Mengunduh Bukti Persetujuan Publikasi (PDF)", "Musisi",
         "Lagu musisi telah disetujui (published) dan sertifikat PDF telah diterbitkan oleh sistem.",
         "Berkas sertifikat berformat PDF terunduh ke perangkat penyimpanan lokal musisi.",
         "1. Musisi membuka menu 'Bukti Publikasi (PDF)' pada sidebar studio musisi.\n2. Sistem menampilkan daftar sertifikat lisensi karya yang telah disetujui.\n3. Musisi menekan tombol 'Unduh Bukti PDF' pada lagu yang dipilih.\n4. Sistem mengambil berkas fisik PDF dari direktori storage/app/public/certificates/.\n5. Sistem mengirimkan aliran berkas biner dengan header Content-Type: application/pdf ke peramban musisi.",
         "4a. Berkas Fisik Hilang: Sistem menampilkan pemberitahuan kesalahan berkas dan meminta musisi menghubungi administrator."),

        ("UC-14", "Memeriksa Antrean Kurasi", "Admin Kurator",
         "Admin Kurator login dan membuka menu 'Antrean Kurasi' (/admin/songs/queue).",
         "Daftar pengajuan karya baru berstatus pending_review disajikan lengkap beserta data musisi pengaju.",
         "1. Admin Kurator mengakses menu 'Antrean Kurasi' pada panel navigasi admin.\n2. Sistem menampilkan tabel lagu yang memerlukan peninjauan kurator.\n3. Admin melihat informasi judul karya, musisi pengaju, genre, lisensi diajukan, dan tanggal masuk.\n4. Admin menekan tombol 'Periksa & Kurasi' untuk membuka ruang kerja telaah karya.",
         "-"),

        ("UC-15", "Memutuskan Kurasi Karya Lagu", "Admin Kurator",
         "Admin Kurator berada di ruang kerja pemeriksaan detail lagu (/admin/songs/{id}).",
         "Status lagu dimutakhirkan (published atau rejected), riwayat kurasi tercatat di tabel song_reviews.",
         "1. Admin mendengarkan audio melalui pemutar kurasi dan memeriksa kelayakan teknis.\n2. Admin meninjau kesesuaian metadata dan keabsahan pernyataan hak cipta pencipta.\n3. Admin menetapkan salah satu keputusan:\n   a. Opsi Setujui: Memilih 'Setujui Karya & Terbitkan', sistem mengubah status lagu menjadi published dan lisensi menjadi approved (memicu UC-16).\n   b. Opsi Tolak: Memilih 'Tolak Karya', wajib mengisi kolom catatan alasan penolakan, sistem mengubah status lagu menjadi rejected.\n4. Sistem memperbarui data dan mengalihkan admin ke dashboard antrean.",
         "3b-1. Alasan Penolakan Kosong: Sistem menolak penyimpanan keputusan dan mewajibkan kurator menuliskan justifikasi penolakan."),

        ("UC-16", "Menerbitkan Sertifikat Lisensi PDF", "Sistem Otomatis (Demicu oleh Admin Kurator)",
         "Admin Kurator mengonfirmasi persetujuan kurasi terhadap karya lagu.",
         "Dokumen sertifikat digital PDF terkompilasi, tersimpan di direktori storage, dan nomor sertifikat tercatat di basis data.",
         "1. Sistem membentuk nomor sertifikat digital unik dengan pola CERT-YYYYMMDD-XXXXX.\n2. Sistem merender view template Blade pdf/certificate.blade.php dengan menyuntikkan data lagu, nomor transaksi, nama musisi, tanggal putusan, dan nama admin kurator.\n3. Engine DomPDF mengompilasi representasi HTML/CSS menjadi berkas biner PDF.\n4. Sistem menyimpan berkas biner ke direktori /storage/app/public/certificates/.\n5. Sistem memperbarui kolom certificate_number dan certificate_pdf_path pada tabel license_transactions.",
         "-"),

        ("UC-17", "Mengelola Data Pengguna", "Admin Kurator",
         "Admin Kurator login dan membuka menu 'Pengguna & Musisi' (/admin/users).",
         "Daftar seluruh pengguna sistem ditampilkan dan admin dapat meninjau detail atau menonaktifkan akun yang melanggar ketentuan.",
         "1. Admin membuka menu 'Pengguna & Musisi'.\n2. Sistem menyajikan tabel pengguna dengan filter peran (Pengunjung, Musisi, Admin).\n3. Admin dapat meninjau detail karya yang dimiliki oleh musisi terkait.\n4. Admin dapat melakukan penghapusan akun non-admin yang terbukti melakukan pelanggaran etika.",
         "4a. Admin Mencoba Menghapus Akun Admin Lain: Sistem memblokir aksi dan menampilkan pesan kesalahan hak akses."),

        ("UC-18", "Mengelola Transaksi Lisensi Global", "Admin Kurator",
         "Admin Kurator login dan membuka menu 'Transaksi Lisensi' (/admin/transactions).",
         "Seluruh rekam jejak transaksi pengajuan lisensi di platform disajikan secara komprehensif untuk keperluan audit.",
         "1. Admin membuka menu 'Transaksi Lisensi' pada panel kurator.\n2. Sistem menampilkan daftar transaksi lengkap dengan nomor TRX, judul lagu, musisi pengaju, status transaksi, dan tanggal persetujuan.\n3. Admin dapat membuka rincian transaksi untuk memeriksa kesesuaian data dengan dokumen sertifikat yang diterbitkan.",
         "-")
    ]

    for code, name, actor, pre, post, main, alt in scenarios:
        add_caption(doc, f"Tabel Skenario Use Case — {code}: {name}")
        sc_headers = ["Elemen Skenario", "Uraian Spesifikasi"]
        sc_data = [
            ["Nomor & Nama Use Case", f"{code} — {name}"],
            ["Aktor Terlibat", actor],
            ["Deskripsi Singkat", f"Menjelaskan alur kerja fungsional operasional pada modul {name}."],
            ["Prasyarat (Pre-Condition)", pre],
            ["Kondisi Akhir (Post-Condition)", post],
            ["Alur Utama (Main Flow)", main],
            ["Alur Alternatif (Alternative Flow)", alt]
        ]
        create_styled_table(doc, sc_headers, sc_data, [2.0, 5.0])

    doc.add_page_break()
