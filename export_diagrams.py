import os

diagrams = {
    "00_waterfall_flow.mmd": """flowchart TD
    A["1. Requirements Definition\n(Analisis Kebutuhan Sistem & Pengguna)"] --> B["2. System and Software Design\n(Perancangan UML, ERD, dan Antarmuka)"]
    B --> C["3. Implementation and Unit Testing\n(Pengkodean Laravel 12, MySQL, & Uji Unit)"]
    C --> D["4. Integration and System Testing\n(Integrasi Modul & Black Box Testing)"]
    D --> E["5. Operation and Maintenance\n(Deployment Laragon, Monitoring, & Bug Fixing)"]
    
    style A fill:#EEF2FF,stroke:#6366F1,stroke-width:2px;
    style B fill:#E0E7FF,stroke:#4F46E5,stroke-width:2px;
    style C fill:#C7D2FE,stroke:#4338CA,stroke-width:2px;
    style D fill:#A5B4FC,stroke:#3730A3,stroke-width:2px;
    style E fill:#818CF8,stroke:#312E81,stroke-width:2px;
""",
    "01_use_case_diagram.mmd": """graph LR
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
    UC12 -.->|<<extend>>| UC11
""",
    "02_activity_registrasi.mmd": """flowchart TD
    subgraph Pengguna["Pengguna Publik"]
        A((Start)) --> B["Buka halaman /register"]
        D["Pilih role & isi formulir pendaftaran"]
        E["Centang persetujuan syarat ketentuan"]
        F["Klik tombol 'Daftar'"]
        H["Periksa pesan galat & perbaiki data"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Tampilkan form registrasi multi-role"]
        C --> D
        D --> E --> F
        F --> G{"Validasi Data\n(Unik & Format)?"}
        G -- Tidak --> H
        H --> F
        G -- Ya --> I["Hash password dengan Bcrypt (12 rounds)"]
        I --> J["Simpan rekaman ke tabel users & inisialisasi profil"]
        J --> K["Tampilkan notifikasi sukses & alihkan ke /login"]
        K --> L(((End)))
    end
""",
    "03_activity_login.mmd": """flowchart TD
    subgraph Pengguna["Pengguna (Pengunjung / Musisi / Admin)"]
        A((Start)) --> B["Buka halaman /login"]
        D["Masukkan alamat email & kata sandi"]
        E["Klik tombol 'Masuk'"]
        G["Menerima pesan: 'Email atau password salah'"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Tampilkan form autentikasi email & sandi"]
        C --> D --> E
        E --> F{"Kredensial\nCocok & Valid?"}
        F -- Tidak --> G
        G --> D
        F -- Ya --> H["Regenerasi ID Sesi (Auth::login) & Reset Hit Counter"]
        H --> I{"Periksa Nilai\nRole Akun?"}
        I -- Admin Kurator --> J["Alihkan ke /admin/dashboard"]
        I -- Musisi --> K["Alihkan ke /musician/dashboard"]
        I -- Pengunjung --> L["Alihkan ke /pengunjung/profil"]
        J --> M(((End)))
        K --> M
        L --> M
    end
""",
    "04_activity_logout.mmd": """flowchart TD
    subgraph Pengguna["Pengguna Terautentikasi"]
        A((Start)) --> B["Klik tombol 'Keluar Akun' pada sidebar"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Kirim POST request /logout dengan token CSRF"]
        C --> D["Invalidasi sesi aktif (Auth::logout)"]
        D --> E["Regenerasi token CSRF & hapus data sesi"]
        E --> F["Tampilkan notifikasi 'Berhasil keluar dari akun'"]
        F --> G["Alihkan pengguna ke Beranda Publik (Status: Guest)"]
        G --> H(((End)))
    end
""",
    "05_activity_streaming.mmd": """flowchart TD
    subgraph Pengunjung["Pengguna (Guest / Terdaftar)"]
        A((Start)) --> B["Akses halaman Beranda atau Eksplorasi Musik"]
        D["Pilih kategori genre atau ketik judul pada search bar"]
        F["Pilih kartu lagu & klik tombol 'Play'"]
        J["Dengarkan musik, atur slider durasi / volume"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Ambil & tampilkan katalog lagu status 'published'"]
        C --> D
        D --> E["Filter katalog secara dinamis sesuai kueri"]
        E --> F
        F --> G{"Status Lagu\nPublished?"}
        G -- Tidak --> H["Kirim respons 403 Forbidden"] --> I(((End)))
        G -- Ya --> K["Inkrementasi plays_count (+1) di tabel songs"]
        K --> L["Alirkan byte audio MP3 (HTTP 206 Partial Content)"]
        L --> M["Aktifkan persistent bottom audio player di peramban"]
        M --> J
        J --> N(((End)))
    end
""",
    "06_activity_rating_komentar.mmd": """flowchart TD
    subgraph Pengguna["Pengguna (Pengunjung Terdaftar / Tamu)"]
        A((Start)) --> B["Buka halaman rincian lagu (/songs/{slug})"]
        C["Pilih skor rating bintang (1-5)"]
        D["Tulis teks ulasan / komentar pada kolom diskusi"]
        E["Klik tombol 'Kirim Ulasan'"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C --> D --> E
        E --> F{"Status Pengguna\nTerautentikasi?"}
        F -- Ya --> G["Ambil user_id dari sesi aktif"]
        F -- Tidak (Guest) --> H["Ambil session_id sebagai guest_identifier & nama samaran"]
        G --> I["Simpan / mutakhirkan skor rating (updateOrCreate)"]
        H --> I
        I --> J["Hitung ulang nilai rata-rata rating (average_rating) di songs"]
        J --> K["Sanitasi teks komentar (strip_tags) & simpan ke comments"]
        K --> L["Muat ulang halaman & tampilkan ulasan terbaru dengan badge peran"]
        L --> M(((End)))
    end
""",
    "07_activity_upload_lagu.mmd": """flowchart TD
    subgraph Musisi["Musisi Terautentikasi"]
        A((Start)) --> B["Buka menu 'Ajukan Karya Baru' di studio"]
        D["Isi metadata: judul, genre, tahun, lirik, & deskripsi"]
        E["Unggah berkas audio MP3 & gambar cover"]
        F["Pilih tipe lisensi & centang klausul integritas hak cipta"]
        G["Klik tombol 'Ajukan Lagu & Catat Lisensi'"]
        I["Terima pesan galat validasi & perbaiki berkas / form"]
        N["Lihat karya pada daftar 'Karya Saya' (Status: Kurasi)"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Tampilkan form pengajuan lagu & klausul lisensi"]
        C --> D --> E --> F --> G
        G --> H{"Validasi Berkas\n(MP3, <=50MB, Cover<=5MB)?"}
        H -- Tidak Valid --> I
        I --> G
        H -- Valid --> J["Simpan file MP3 ke storage/app/public/songs/audio/"]
        J --> K["Simpan file cover ke storage/app/public/songs/covers/"]
        K --> L["Simpan data ke tabel songs dengan status 'pending_review'"]
        L --> M["Bentuk nomor TRX unik & catat ke license_transactions (status: submitted)"]
        M --> N
        N --> O(((End)))
    end
""",
    "08_activity_kurasi.mmd": """flowchart TD
    subgraph Admin["Admin Kurator"]
        A((Start)) --> B["Buka menu 'Antrean Kurasi' (/admin/songs/queue)"]
        D["Pilih lagu & klik tombol 'Periksa & Kurasi'"]
        F["Dengarkan audio, periksa kelayakan suara & deklarasi HAKI"]
        G{"Tetapkan\nKeputusan Kurasi?"}
        H1["Pilih tombol 'Setujui Karya & Terbitkan'"]
        H2["Pilih tombol 'Tolak Karya' & wajib isi catatan revisi"]
        I2["Kirim keputusan penolakan"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Tampilkan daftar pengajuan berstatus 'pending_review'"]
        C --> D
        D --> E["Tampilkan ruang kerja kurator & putar audio via streaming"]
        E --> F --> G
        G -- Setujui --> H1
        H1 --> J1["Perbarui status lagu menjadi 'published'"]
        J1 --> K1["Perbarui status transaksi lisensi menjadi 'approved'"]
        K1 --> L1["Bangun sertifikat PDF via DomPDF (CERT-YYYYMMDD-XXXXX)"]
        L1 --> M1["Simpan PDF ke storage & catat path di basis data"]
        M1 --> N1["Tayangkan karya secara otomatis ke katalog publik"]
        N1 --> P1(((End)))
        
        G -- Tolak --> H2 --> I2
        I2 --> J2{"Catatan Revisi\nDiisi?"}
        J2 -- Tidak --> K2["Tampilkan alert wajib isi alasan penolakan"] --> H2
        J2 -- Ya --> L2["Perbarui status lagu menjadi 'rejected'"]
        L2 --> M2["Catat ulasan penolakan ke tabel song_reviews"]
        M2 --> N2["Kirim status revisi ke dashboard musisi pengaju"]
        N2 --> P2(((End)))
    end
""",
    "09_activity_download_pdf.mmd": """flowchart TD
    subgraph Musisi["Musisi Terautentikasi"]
        A((Start)) --> B["Buka menu 'Bukti Publikasi (PDF)' di studio"]
        D["Pilih sertifikat lagu & klik 'Unduh Bukti PDF'"]
        H["Berkas sertifikat resmi PDF tersimpan di perangkat lokal"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Ambil data lisensi berstatus 'approved' milik musisi"]
        C --> D
        D --> E{"Periksa Keberadaan\nBerkas PDF di Storage?"}
        E -- Berkas Tidak Ada --> F["Tampilkan pesan galat 'Berkas tidak ditemukan'"] --> G(((End)))
        E -- Berkas Ada --> I["Baca berkas biner dari /storage/app/public/certificates/"]
        I --> J["Kirim aliran biner dengan header Content-Type: application/pdf"]
        J --> H
        H --> K(((End)))
    end
""",
    "10_activity_kelola_user.mmd": """flowchart TD
    subgraph Admin["Admin Kurator"]
        A((Start)) --> B["Buka menu 'Pengguna & Musisi' (/admin/users)"]
        D["Pilih filter peranan (Pengunjung / Musisi / Admin)"]
        F["Pilih akun pengguna yang melanggar & klik 'Hapus Pengguna'"]
        H["Konfirmasi dialog penghapusan akun"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Ambil seluruh rekaman data dari tabel users"]
        C --> D
        D --> E["Sajikan data tabel pengguna terfilter"]
        E --> F --> H
        H --> I{"Apakah Akun\nBertipe Admin?"}
        I -- Ya --> J["Batalkan aksi & tampilkan pesan: 'Admin tidak dapat dihapus'"] --> K(((End)))
        I -- Tidak --> L["Hapus rekaman user, profil, & relasi data terkait di basis data"]
        L --> M["Tampilkan notifikasi sukses penghapusan akun"]
        M --> N(((End)))
    end
""",
    "11_activity_kelola_transaksi.mmd": """flowchart TD
    subgraph Admin["Admin Kurator"]
        A((Start)) --> B["Buka menu 'Transaksi Lisensi' (/admin/transactions)"]
        D["Cari nomor transaksi TRX atau filter status lisensi"]
        F["Klik tombol 'Lihat Detail' pada transaksi yang dipilih"]
        H["Periksa nomor sertifikat, waktu putusan, & data musisi"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Query tabel license_transactions beserta relasi song, user, & certificate"]
        C --> D
        D --> E["Tampilkan tabel ringkasan transaksi lisensi global"]
        E --> F
        F --> G["Ambil rincian data transaksi & tautan dokumen sertifikat"]
        G --> H
        H --> I(((End)))
    end
""",
    "12_activity_moderasi_komentar.mmd": """flowchart TD
    subgraph Admin["Admin Kurator"]
        A((Start)) --> B["Buka menu 'Moderasi Komentar' (/admin/comments)"]
        D["Evaluasi isi teks komentar terhadap ujaran kebencian / spam"]
        E{"Tindakan\nModerasi?"}
        F1["Klik tombol 'Sembunyikan / Toggle Persetujuan'"]
        F2["Klik tombol 'Hapus Komentar'"]
    end
    
    subgraph Sistem["Sistem SVARA (Server)"]
        B --> C["Ambil seluruh rekaman komentar beserta relasi user & lagu"]
        C --> D --> E
        E -- Toggle Status --> F1
        F1 --> G1["Perbarui kolom is_approved (0 atau 1) pada tabel comments"]
        G1 --> H1["Perbarui visibilitas komentar pada halaman detail lagu"]
        H1 --> I1(((End)))
        
        E -- Hapus Permanen --> F2
        F2 --> G2["Hapus baris data terpilih dari tabel comments"]
        G2 --> H2["Tampilkan notifikasi 'Komentar berhasil dihapus'"]
        H2 --> I2(((End)))
    end
""",
    "13_class_diagram.mmd": """classDiagram
    class User {
        +int id
        +string name
        +string username
        +string email
        +string password
        +string role
        +string avatar
        +datetime created_at
        +datetime updated_at
        +isPengunjung() bool
        +isMusician() bool
        +isAdmin() bool
        +musicianProfile() MusicianProfile
        +songs() List~Song~
        +ratings() List~Rating~
        +comments() List~Comment~
    }

    class MusicianProfile {
        +int id
        +int user_id
        +string stage_name
        +text bio
        +string location
        +datetime created_at
        +datetime updated_at
        +user() User
    }

    class Song {
        +int id
        +int user_id
        +string title
        +string slug
        +string genre
        +int release_year
        +string duration
        +string audio_path
        +string cover_path
        +text description
        +text lyrics
        +string status
        +int plays_count
        +float average_rating
        +datetime created_at
        +datetime updated_at
        +musician() User
        +licenseTransaction() LicenseTransaction
        +reviews() List~SongReview~
        +ratings() List~Rating~
        +comments() List~Comment~
    }

    class LicenseTransaction {
        +int id
        +string transaction_number
        +int song_id
        +int user_id
        +int curator_id
        +string license_type
        +text copyright_claim
        +string status
        +text admin_notes
        +string certificate_number
        +string certificate_pdf_path
        +datetime reviewed_at
        +datetime certificate_issued_at
        +datetime created_at
        +datetime updated_at
        +song() Song
        +musician() User
        +curator() User
    }

    class SongReview {
        +int id
        +int song_id
        +int curator_id
        +string decision
        +text review_notes
        +datetime created_at
        +datetime updated_at
        +song() Song
        +curator() User
    }

    class Rating {
        +int id
        +int song_id
        +int user_id
        +string guest_identifier
        +int rating
        +datetime created_at
        +datetime updated_at
        +song() Song
        +user() User
    }

    class Comment {
        +int id
        +int song_id
        +int user_id
        +string guest_name
        +text comment
        +bool is_approved
        +datetime created_at
        +datetime updated_at
        +song() Song
        +user() User
    }

    User "1" --> "0..1" MusicianProfile : memiliki
    User "1" --> "0..*" Song : mengunggah (musisi)
    Song "1" --> "1" LicenseTransaction : memiliki
    User "1" --> "0..*" LicenseTransaction : memproses (admin)
    Song "1" --> "0..*" SongReview : memiliki riwayat
    Song "1" --> "0..*" Rating : menerima
    Song "1" --> "0..*" Comment : memuat
    User "1" --> "0..*" Rating : memberikan
    User "1" --> "0..*" Comment : menulis
""",
    "14_component_diagram.mmd": """graph TB
    subgraph Client["Lapisan Klien (Web Browser)"]
        UI["Aplikasi Antarmuka Pengguna\n(Blade HTML5 + Tailwind CSS)"]
        AP["Svara Persistent Audio Player\n(JavaScript Client Engine)"]
    end

    subgraph Server["Peladen Aplikasi (Laravel 12 / PHP 8.2)"]
        RM["Routes & Security Middleware\n(EnsureAdmin, EnsureMusician, EnsurePengunjung)"]
        
        subgraph Controllers["Lapisan Controller (Logika Bisnis)"]
        AuthController["Auth\\Login & RegisterController"]
        PublicController["PublicController (Explore, Stream, Rate)"]
        MusicianController["Musician\\Song & TransactionController"]
        AdminController["Admin\\Song, User, & CommentController"]
        end
        
        subgraph Services["Modul Layanan Spesifik"]
        PDFGen["Certificate Generator Engine\n(barryvdh/laravel-dompdf)"]
        AudioStream["Audio Byte-Range Streamer\n(HTTP 206 Partial Content)"]
        end
        
        subgraph Models["Lapisan Model (Eloquent ORM)"]
        M_User["User & MusicianProfile"]
        M_Song["Song & SongReview"]
        M_License["LicenseTransaction"]
        M_Interact["Rating & Comment"]
        end
        
        V_Blade["Lapisan Presentasi\n(Blade Templating Engine)"]
    end

    subgraph DataStore["Lapisan Penyimpanan Data"]
        DB[(MySQL 8.0 Server\nDatabase: musik_digital\nPort: 3306 TCP/IP)]
        Storage[(Local Storage Disk\n/storage/app/public/\nAudio .mp3, Cover, PDF)]
    end

    UI -->|HTTP / HTTPS Request| RM
    AP -->|Stream Request /audio/{id}| RM
    RM --> Controllers
    Controllers --> Models
    Controllers --> Services
    Controllers --> V_Blade
    V_Blade -->|HTML Response| UI
    
    Models -->|SQL Query via PDO| DB
    PDFGen -->|Simpan Berkas PDF| Storage
    AudioStream -->|Baca Aliran MP3| Storage
    PDFGen -.->|Pustaka Vendor| V_Vendor["vendor/dompdf/dompdf"]
""",
    "15_deployment_diagram.mmd": """graph TB
    subgraph ClientNode["<<device>> Perangkat Klien (PC / Ponsel Cerdas)"]
        subgraph BrowserEnv["<<execution environment>> Web Browser (Chrome / Safari / Firefox)"]
            AplikasiUI["Aplikasi Klien Antarmuka\n(HTML5, Tailwind CSS, Lucide Icons)"]
            AudioEngine["Svara Audio Player Engine (JS)"]
        end
    end

    subgraph AppServerNode["<<device>> Web & Application Server (Laragon Environment)"]
        subgraph WebServerEnv["<<execution environment>> Apache Web Server 2.4"]
            Port80["HTTP Port 80 / HTTPS Port 443"]
        end
        
        subgraph PHPEnv["<<execution environment>> PHP 8.2 Runtime + Laravel 12"]
            CoreApp["Svara Core Web Application\n(MVC Logic & Middleware Security)"]
            DomPDFLib["DomPDF Engine Component"]
        end
        
        subgraph DiskEnv["<<execution environment>> Local Physical Storage"]
            AudioFiles["<<artifact>> Berkas Audio (*.mp3)\nstorage/app/public/songs/audio/"]
            CoverFiles["<<artifact>> Berkas Cover (*.jpg, *.png)\nstorage/app/public/songs/covers/"]
            PDFFiles["<<artifact>> Berkas Sertifikat (*.pdf)\nstorage/app/public/certificates/"]
        end
    end

    subgraph DBServerNode["<<device>> Database Server Node"]
        subgraph MySQLEnv["<<execution environment>> MySQL Server 8.0"]
            DBData["<<database>> musik_digital\n(users, songs, transactions, ratings, comments)"]
            Port3306["TCP/IP Port 3306"]
        end
    end

    BrowserEnv -- "HTTP / HTTPS Protocol (Port 80/443)" --> Port80
    Port80 --> CoreApp
    CoreApp --> DomPDFLib
    CoreApp -- "File I/O Stream" --> DiskEnv
    CoreApp -- "TCP/IP Connection (Port 3306 PDO)" --> Port3306
    Port3306 --> DBData
""",
    "16_erd_diagram.mmd": """erDiagram
    USERS ||--o| MUSICIAN_PROFILES : "memiliki (1:0..1)"
    USERS ||--o{ SONGS : "mengunggah (1:N)"
    USERS ||--o{ RATINGS : "memberikan (1:N)"
    USERS ||--o{ COMMENTS : "menulis (1:N)"
    USERS ||--o{ LICENSE_TRANSACTIONS : "memeriksa_admin (1:N)"
    
    SONGS ||--|| LICENSE_TRANSACTIONS : "memiliki_lisensi (1:1)"
    SONGS ||--o{ SONG_REVIEWS : "memiliki_riwayat_kurasi (1:N)"
    SONGS ||--o{ RATINGS : "menerima_rating (1:N)"
    SONGS ||--o{ COMMENTS : "memuat_komentar (1:N)"

    USERS {
        bigint id PK
        string name
        string username UK
        string email UK
        string password
        enum role "pengunjung, musisi, admin"
        string avatar
        datetime created_at
        datetime updated_at
    }

    MUSICIAN_PROFILES {
        bigint id PK
        bigint user_id FK
        string stage_name
        text bio
        string location
        datetime created_at
        datetime updated_at
    }

    SONGS {
        bigint id PK
        bigint user_id FK
        string title
        string slug UK
        string genre
        int release_year
        string duration
        string audio_path
        string cover_path
        text description
        text lyrics
        enum status "pending_review, under_review, published, rejected"
        int plays_count
        decimal average_rating
        datetime created_at
        datetime updated_at
    }

    LICENSE_TRANSACTIONS {
        bigint id PK
        string transaction_number UK
        bigint song_id FK
        bigint user_id FK
        bigint curator_id FK
        string license_type
        text copyright_claim
        enum status "submitted, under_review, approved, rejected"
        text admin_notes
        string certificate_number UK
        string certificate_pdf_path
        datetime reviewed_at
        datetime certificate_issued_at
        datetime created_at
        datetime updated_at
    }

    SONG_REVIEWS {
        bigint id PK
        bigint song_id FK
        bigint curator_id FK
        enum decision "approved, rejected, revision_required"
        text review_notes
        datetime created_at
        datetime updated_at
    }

    RATINGS {
        bigint id PK
        bigint song_id FK
        bigint user_id FK
        string guest_identifier
        tinyint rating "1-5"
        datetime created_at
        datetime updated_at
    }

    COMMENTS {
        bigint id PK
        bigint song_id FK
        bigint user_id FK
        string guest_name
        text comment
        boolean is_approved
        datetime created_at
        datetime updated_at
    }
"""
}

os.makedirs("diagrams", exist_ok=True)
for filename, code in diagrams.items():
    filepath = os.path.join("diagrams", filename)
    with open(filepath, "w", encoding="utf-8") as f:
        f.write(code.strip())
    print(f"Exported: {filepath}")

print("All Mermaid diagrams exported successfully.")
