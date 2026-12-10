from docx.shared import Inches, Pt
from docx.enum.text import WD_ALIGN_PARAGRAPH
from report_helpers import (
    add_p, add_h1, add_h2, add_h3, add_bullet_p, 
    add_code_block, add_caption, create_styled_table
)

def build_bab3_part2(doc):
    # ─── B. Activity Diagram ─────────────────────────────────────────────────
    add_h3(doc, "B. Activity Diagram")
    add_p(doc, "Activity Diagram menggambarkan aliran kerja prosedural (workflow) dari suatu proses bisnis dalam sistem SVARA. Guna memenuhi standar ketelitian rekayasa perangkat lunak, sistem tidak dimodelkan ke dalam satu diagram tunggal yang rumit, melainkan dipecah ke dalam 11 (sebelas) Activity Diagram terpisah yang merepresentasikan proses-proses kunci. Setiap diagram dirancang dengan notasi formal yang mencakup titik awal (initial node), aksi (action states), titik percabangan (decision node) dengan kondisi Ya/Tidak yang tegas, titik penggabungan (merge node), titik akhir (activity final node), serta pembagian peran menggunakan jalur renang (swimlane).")

    act_diagrams = [
        ("1. Activity Diagram Registrasi Akun",
         """sequenceDiagram
    autonumber
    Pengguna Publik->>Sistem SVARA: 1. Buka halaman /register
    Sistem SVARA-->>Pengguna Publik: 2. Tampilkan form pilihan role (Pengunjung/Musisi)
    Pengguna Publik->>Sistem SVARA: 3. Isi identitas & centang syarat ketentuan, klik Daftar
    Note over Sistem SVARA: Validasi Format Email, Unik Username, & Sandi >= 8
    alt Validasi Gagal
        Sistem SVARA-->>Pengguna Publik: 4a. Tampilkan pesan kesalahan form
        Pengguna Publik->>Sistem SVARA: 4b. Perbaiki isian data
    else Validasi Berhasil
        Sistem SVARA->>Sistem SVARA: 5. Hash kata sandi (Bcrypt) & simpan ke users
        Sistem SVARA-->>Pengguna Publik: 6. Tampilkan notifikasi sukses & arahkan ke login
    end""",
         """flowchart TD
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
    end"""),

        ("2. Activity Diagram Login Sistem",
         "",
         """flowchart TD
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
    end"""),

        ("3. Activity Diagram Logout Sistem",
         "",
         """flowchart TD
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
    end"""),

        ("4. Activity Diagram Menjelajahi dan Mendengarkan Musik",
         "",
         """flowchart TD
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
    end"""),

        ("5. Activity Diagram Memberikan Rating dan Komentar",
         "",
         """flowchart TD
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
    end"""),

        ("6. Activity Diagram Mengunggah Karya dan Mengajukan Lisensi",
         "",
         """flowchart TD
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
    end"""),

        ("7. Activity Diagram Kurasi Karya (Approval & Rejection)",
         "",
         """flowchart TD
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
    end"""),

        ("8. Activity Diagram Mengunduh Bukti Persetujuan Publikasi (PDF)",
         "",
         """flowchart TD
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
    end"""),

        ("9. Activity Diagram Mengelola Pengguna",
         "",
         """flowchart TD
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
    end"""),

        ("10. Activity Diagram Mengelola Transaksi Lisensi Global",
         "",
         """flowchart TD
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
    end"""),

        ("11. Activity Diagram Mengelola Musik dan Moderasi Komentar",
         "",
         """flowchart TD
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
    end""")
    ]

    for title, seq_code, act_code in act_diagrams:
        add_h3(doc, title)
        add_code_block(doc, act_code)
        add_caption(doc, f"Gambar {title}")
        add_p(doc, f"Penjelasan Alur: Diagram di atas memodelkan alur eksekusi sekuensial dan titik kendali keputusan logika bisnis pada modul {title}. Seluruh cabang keputusan Ya dan Tidak digambarkan secara terisolasi guna menjamin ketertelusuran proses pada tahap implementasi kode program.")

    # ─── C. Class Diagram ────────────────────────────────────────────────────
    add_h3(doc, "C. Class Diagram")
    add_p(doc, "Class Diagram menggambarkan struktur statis sistem perangkat lunak berorientasi objek yang memetakan kelas-kelas entitas domain pada platform SVARA. Struktur kelas ini mencerminkan representasi model Eloquent pada framework Laravel 12 dan tabel basis data relasional MySQL 8.0, lengkap dengan nama atribut, tipe data, metode pengendali (methods), serta derajat multiplisitas relasi antarkelas.")

    mermaid_class = """classDiagram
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
    User "1" --> "0..*" Comment : menulis"""
    add_code_block(doc, mermaid_class)
    add_caption(doc, "Gambar 3.14 Class Diagram Struktur Entitas Domain Platform SVARA")

    add_p(doc, "Penjelasan Multiplisitas dan Keterhubungan Relasi:\n1. User ke MusicianProfile (1 ke 0..1): Satu pengguna hanya dapat memiliki paling banyak satu profil musisi, di mana profil ini secara spesifik hanya diinisialisasi bagi pengguna bertipe peran musisi.\n2. User ke Song (1 ke 0..*): Satu pengguna dengan peran musisi dapat mengunggah nol hingga banyak karya lagu ke sistem.\n3. Song ke LicenseTransaction (1 ke 1): Setiap satu karya musik terikat secara tunggal dan terpadu pada satu rekaman transaksi lisensi publikasi platform.\n4. Song ke SongReview (1 ke 0..*): Satu karya lagu dapat memiliki banyak catatan riwayat kurasi, terutama jika lagu tersebut pernah mengalami siklus revisi dan penolakan sebelum akhirnya disetujui.\n5. Song ke Rating dan Comment (1 ke 0..*): Setiap karya musik publik dapat menerima banyak skor penilaian bintang dan komentar diskusi baik dari pengguna terdaftar maupun tamu.")

    # ─── D. Sequence Diagram ─────────────────────────────────────────────────
    add_h3(doc, "D. Sequence Diagram")
    add_p(doc, "Sequence Diagram memodelkan interaksi pertukaran pesan dinamis (message sequence) antarobjek perangkat lunak berdasarkan kronologi waktu. Pemodelan difokuskan pada tujuh interaksi sistem paling krusial dalam platform SVARA:")

    seq_list = [
        ("1. Sequence Diagram Registrasi Akun",
         """sequenceDiagram
    autonumber
    actor U as Calon Pengguna
    boundary RF as RegisterForm (View)
    control RC as RegisterController
    entity DB as Database (MySQL: users)

    U->>RF: Buka /register & pilih jenis peran
    U->>RF: Isi form nama, email, sandi, klik 'Daftar'
    RF->>RC: POST /register (Form Data)
    activate RC
    RC->>RC: Validasi format email, keunikan, & konfirmasi sandi
    alt Validasi Gagal
        RC-->>RF: Kembalikan pesan galat validasi
        RF-->>U: Tampilkan peringatan perbaikan data
    else Validasi Berhasil
        RC->>RC: Hash kata sandi via Bcrypt (12 rounds)
        RC->>DB: INSERT INTO users & musician_profiles
        DB-->>RC: Konfirmasi rekaman tersimpan
        RC-->>RF: Redirect /login dengan notifikasi sukses
        RF-->>U: Tampilkan pesan 'Akun berhasil dibuat, silakan masuk'
    end
    deactivate RC"""),

        ("2. Sequence Diagram Login Sistem (Multi-Role Redirect)",
         """sequenceDiagram
    autonumber
    actor U as Pengguna (Pengunjung/Musisi/Admin)
    boundary LF as LoginForm (View)
    control LC as LoginController
    entity DB as Database (MySQL: users)

    U->>LF: Masukkan email & kata sandi, klik 'Masuk'
    LF->>LC: POST /login (Credentials, Remember)
    activate LC
    LC->>DB: SELECT * FROM users WHERE email = :email LIMIT 1
    DB-->>LC: Rekaman data akun pengguna
    LC->>LC: Hash::check(password, user.password)
    alt Kredensial Salah
        LC-->>LF: Respons galat 'Email atau password salah'
        LF-->>U: Tampilkan alert kesalahan & catat rate limiter
    else Kredensial Cocok
        LC->>LC: Session::regenerate() & simpan sesi login
        alt Peran = Admin Kurator
            LC-->>LF: Redirect /admin/dashboard
        else Peran = Musisi
            LC-->>LF: Redirect /musician/dashboard
        else Peran = Pengunjung
            LC-->>LF: Redirect /pengunjung/profil
        end
        LF-->>U: Sajikan dashboard portal sesuai hak akses
    end
    deactivate LC"""),

        ("3. Sequence Diagram Streaming Audio (HTTP 206 Partial Content)",
         """sequenceDiagram
    autonumber
    actor P as Pengunjung (Guest / Terdaftar)
    boundary UI as BottomPlayerUI (Frontend JS)
    control PC as PublicController (streamAudio)
    entity DB as Database (MySQL: songs)
    boundary FS as FileStorage (Local Disk)

    P->>UI: Klik tombol 'Play' pada kartu lagu
    UI->>PC: GET /audio/{id} (Header Range: bytes=0-)
    activate PC
    PC->>DB: SELECT * FROM songs WHERE id = :id AND status = 'published'
    DB-->>PC: Metadata lagu & audio_path
    PC->>FS: Baca aliran berkas audio (songs/audio/xxx.mp3)
    FS-->>PC: Aliran byte audio biner
    PC->>DB: UPDATE songs SET plays_count = plays_count + 1 WHERE id = :id
    PC-->>UI: Respons HTTP 206 Partial Content (Accept-Ranges: bytes)
    deactivate PC
    UI->>UI: HTML5 Audio API memproses buffer & memutar musik
    UI-->>P: Musik terdengar, slider durasi bergerak secara persisten"""),

        ("4. Sequence Diagram Pengajuan Lagu dan Transaksi Lisensi",
         """sequenceDiagram
    autonumber
    actor M as Musisi
    boundary UF as UploadSongForm (View)
    control SC as Musician\\SongController
    boundary FS as FileStorage (Disk Public)
    entity DB as Database (songs & license_transactions)

    M->>UF: Isi metadata lagu, unggah MP3 & cover, centang lisensi
    M->>UF: Klik tombol 'Ajukan Lagu & Catat Lisensi'
    UF->>SC: POST /musician/songs (Multipart Form Data)
    activate SC
    SC->>SC: Validasi format berkas (MP3<=50MB, Cover<=5MB)
    alt Berkas Tidak Sesuai Ketentuan
        SC-->>UF: Kembalikan respons galat validasi
        UF-->>M: Tampilkan alert perbaikan berkas
    else Berkas Valid
        SC->>FS: Simpan audio ke songs/audio/ & cover ke songs/covers/
        FS-->>SC: Jalur penyimpanan berkas (file path)
        SC->>DB: INSERT INTO songs (status: pending_review)
        DB-->>SC: id_lagu baru
        SC->>DB: INSERT INTO license_transactions (status: submitted, nomor TRX unik)
        DB-->>SC: Konfirmasi penyimpanan transaksi
        SC-->>UF: Redirect ke katalog musisi dengan notifikasi sukses
        UF-->>M: Tampilkan pesan 'Karya berhasil diajukan ke antrean kurasi'
    end
    deactivate SC"""),

        ("5. Sequence Diagram Kurasi Karya dan Penerbitan Sertifikat PDF",
         """sequenceDiagram
    autonumber
    actor A as Admin Kurator
    boundary CW as CuratorWorkspace (View)
    control AC as Admin\\SongController
    entity DB as Database (songs, license_transactions, song_reviews)
    boundary DP as DomPDF Engine (Library)
    boundary FS as FileStorage (Local Disk)

    A->>CW: Buka ruang kurasi lagu & dengarkan audio
    A->>CW: Klik 'Setujui Karya & Terbitkan'
    CW->>AC: POST /admin/songs/{id}/approve
    activate AC
    AC->>DB: UPDATE songs SET status = 'published'
    AC->>DB: UPDATE license_transactions SET status = 'approved'
    AC->>DB: INSERT INTO song_reviews (decision: approved)
    AC->>DP: Render view template pdf/certificate.blade.php dengan data lagu
    activate DP
    DP->>DP: Kompilasi HTML/CSS menjadi format biner PDF
    DP-->>AC: Berkas biner PDF tersusun
    deactivate DP
    AC->>FS: Simpan berkas ke /storage/app/public/certificates/
    FS-->>AC: Path lokasi sertifikat PDF
    AC->>DB: UPDATE license_transactions SET certificate_number, certificate_pdf_path
    AC-->>CW: Redirect antrean kurasi dengan notifikasi sukses
    CW-->>A: Tampilkan konfirmasi 'Lagu disetujui, sertifikat PDF berhasil terbit'
    deactivate AC"""),

        ("6. Sequence Diagram Mengunduh Bukti Persetujuan Publikasi (PDF)",
         """sequenceDiagram
    autonumber
    actor M as Musisi
    boundary CP as CertificatePage (View)
    control TC as Musician\\TransactionController
    boundary FS as FileStorage (Local Disk)

    M->>CP: Buka menu 'Bukti Publikasi (PDF)'
    CP->>TC: GET /musician/certificates
    TC-->>CP: Tampilkan daftar sertifikat lisensi lagu published
    M->>CP: Klik tombol 'Unduh Bukti PDF' pada lagu
    CP->>TC: GET /musician/certificates/{id}/download
    activate TC
    TC->>FS: Cek keberadaan file di certificate_pdf_path
    alt Berkas Ditemukan
        FS-->>TC: Stream biner berkas PDF
        TC-->>M: Kirim file dengan header Content-Type: application/pdf
    else Berkas Tidak Ada
        TC-->>CP: Tampilkan notifikasi berkas fisik tidak ditemukan
    end
    deactivate TC"""),

        ("7. Sequence Diagram Pemberian Rating dan Komentar",
         """sequenceDiagram
    autonumber
    actor U as Pengguna (Pengunjung / Tamu)
    boundary DP as SongDetailPage (View)
    control PC as PublicController (rateSong & commentSong)
    entity DB as Database (ratings, comments, songs)

    U->>DP: Pilih bintang 1-5 & ketik komentar diskusi
    U->>DP: Klik tombol 'Kirim Ulasan'
    DP->>PC: POST /songs/{id}/rate & /songs/{id}/comment
    activate PC
    PC->>PC: Identifikasi identitas (user_id sesi atau guest_identifier)
    PC->>DB: UPDATE/INSERT INTO ratings (skor bintang)
    PC->>DB: Hitung ulang rata-rata skor & simpan ke songs.average_rating
    PC->>PC: Bersihkan teks ulasan via strip_tags()
    PC->>DB: INSERT INTO comments (komentar, is_approved = 1)
    DB-->>PC: Konfirmasi penyimpanan data
    PC-->>DP: Redirect refresh halaman rincian lagu
    deactivate PC
    DP-->>U: Tampilkan skor rata-rata baru & ulasan komentar terbit""")
    ]

    for title, code in seq_list:
        add_h3(doc, title)
        add_code_block(doc, code)
        add_caption(doc, f"Gambar {title}")
        add_p(doc, f"Penjelasan Kronologis: Diagram di atas merincikan pertukaran pesan antar-komponen Model-View-Controller dan lapisan penyimpanan fisik peladen secara berurutan pada skenario {title}.")

    # ─── E. Component Diagram ────────────────────────────────────────────────
    add_h3(doc, "E. Component Diagram")
    add_p(doc, "Component Diagram menggambarkan arsitektur modular fisik perangkat lunak SVARA pada lingkungan server Laravel 12 dan relasi ketergantungannya terhadap pustaka eksternal serta basis data. Sistem diorganisasikan ke dalam komponen klien peramban, router & middleware pelindung akses, pengendali logika bisnis (Controller), model entitas data (Eloquent Model), mesin penghasil sertifikat (DomPDF), komponen streaming audio, basis data relasional MySQL 8.0, dan disk penyimpanan berkas lokal.")

    mermaid_comp = """graph TB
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
    PDFGen -.->|Pustaka Vendor| V_Vendor["vendor/dompdf/dompdf"]"""
    add_code_block(doc, mermaid_comp)
    add_caption(doc, "Gambar 3.22 Component Diagram Arsitektur Modular Platform SVARA")

    # ─── F. Deployment Diagram ───────────────────────────────────────────────
    add_h3(doc, "F. Deployment Diagram")
    add_p(doc, "Deployment Diagram memvisualisasikan konfigurasi topologi fisik perangkat keras (hardware nodes) dan lingkungan eksekusi perangkat lunak (execution environments) tempat sistem SVARA dijalankan. Arsitektur sistem membagi pemrosesan ke dalam tiga simpul utama: Perangkat Klien (Client Device), Web & Application Server (Laragon/Apache + PHP 8.2), dan Database Server (MySQL 8.0):")

    mermaid_dep = """graph TB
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
    Port3306 --> DBData"""
    add_code_block(doc, mermaid_dep)
    add_caption(doc, "Gambar 3.23 Deployment Diagram Topologi Fisik Infrastruktur Platform SVARA")

    # ─── G. Desain Pemodelan Data (ERD) ──────────────────────────────────────
    add_h3(doc, "G. Desain Pemodelan Data (Entity Relationship Diagram - ERD)")
    add_p(doc, "Entity Relationship Diagram (ERD) memodelkan relasi konseptual dan logis antar-entitas data dalam basis data musik_digital. Struktur basis data dinormalisasi hingga bentuk normal ketiga (3NF) guna mengeliminasi redundansi data dan mencegah terjadinya anomali penyisipan, pembaruan, maupun penghapusan data.")

    mermaid_erd = """erDiagram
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
    }"""
    add_code_block(doc, mermaid_erd)
    add_caption(doc, "Gambar 3.24 Entity Relationship Diagram (ERD) Basis Data SVARA (Notasi Crow's Foot)")

    # ─── H. Desain User Interface ────────────────────────────────────────────
    add_h3(doc, "H. Desain Antarmuka Pengguna (User Interface)")
    add_p(doc, "Perancangan antarmuka visual platform SVARA mengadopsi estetika bertema modern dark mode dengan sentuhan palet warna premium dark navy (#0B0B12), charcoal (#12121C), aksen neon purple (#8B5CF6), dan cyan electric (#22D3EE). Pendekatan antarmuka mengedepankan prinsip kejelasan hierarki informasi, ergonomi navigasi, serta konsistensi elemen visual di seluruh halaman aplikasi. Berikut adalah spesifikasi 9 rancangan layar utama antarmuka SVARA:")

    ui_screens = [
        ("1. Halaman Login Terpadu (Unified Modern Login)",
         "Halaman gerbang masuk utama sistem SVARA yang telah dirancang ulang secara menyeluruh. Terdiri atas dua panel utama yang seimbang: Sisi kiri merupakan panel branding visual dengan logo monogram 'S' berbasis audio waveform, headline 'Music Beyond Boundaries', equalizer bergerak, vinyl record berputar, dan headphone neon. Sisi kanan merupakan kartu login glassmorphism modern berisikan formulir tunggal (email dan kata sandi) untuk seluruh peranan (tanpa pemilih peran/role selector yang membingungkan), fitur show/hide password, checkbox 'Ingat Saya', tombol aksi bergradasi dengan status loading dinamis, serta tombol pendaftaran terpisah untuk Pengunjung dan Musisi."),
        
        ("2. Halaman Registrasi Akun Multi-Role",
         "Halaman pendaftaran mandiri bagi calon pengguna publik. Dilengkapi dengan pemilih jenis akun interaktif di bagian atas: 'Pengunjung' (akses dengar, rating, dan komentar) beraksen cyan dan 'Musisi' (hak unggah karya dan lisensi) beraksen purple. Formulir memuat masukan Nama Lengkap, Username, Email, Kata Sandi, Konfirmasi Sandi, foto profil, serta isian khusus Musisi berupa Nama Panggung dan Kota Asal, diakhiri dengan persetujuan klausul syarat dan ketentuan platform."),

        ("3. Halaman Beranda Publik (Landing Page)",
         "Halaman etalase utama yang menyajikan hero banner 'Karya Musikmu, Ruang untuk Berkarya' dengan tombol aksi cepat Jelajahi Musik dan Ajukan Karya Musik. Memuat statistik platform terkurasi, daftar rilis lagu terbaru, rekomendasi genre musik, sidebar kiri navigasi persisten, navbar pencarian global, dan persistent bottom player di bagian bawah layar."),

        ("4. Halaman Dashboard Studio Musisi (Ringkasan Studio)",
         "Pusat kendali operasional bagi musisi yang menyajikan kartu statistik karya: Total Karya, Lagu Terbit, Dalam Kurasi, dan Tindakan/Revisi. Dilengkapi daftar karya terbaru yang diajukan beserta status kurasi real-time (badge kuning: Kurasi, hijau: Terbit, merah: Ditolak) serta riwayat transaksi lisensi terkini."),

        ("5. Halaman Formulir Pengajuan Lagu & Lisensi Musisi",
         "Formulir bertahap 3-langkah (Three-step Wizard): Langkah 1 Pengunggahan Berkas Karya (area drag-and-drop audio MP3 maksimal 50 MB dan cover seni maksimal 5 MB); Langkah 2 Pengisian Metadata Lagu (judul, genre, tahun rilis, deskripsi, dan lirik); Langkah 3 Deklarasi Lisensi & Legalitas (pemilihan varian lisensi dan persetujuan pernyataan integritas hak cipta orisinal)."),

        ("6. Halaman Dashboard Admin Kurator (Ringkasan Kurasi & Platform)",
         "Pusat kendali eksekutif bagi administrator/kurator untuk memantau performa katalog global. Menampilkan kartu metrik Total Karya, Karya Terbit, Antrean Kurasi mendesak, dan Karya Ditolak/Blokir, visualisasi batang distribusi kelayakan karya, tabel antrean kurasi masuk, dan tabel transaksi lisensi terkini."),

        ("7. Halaman Antrean Kurasi Pengajuan Lagu Masuk",
         "Tabel terstruktur yang mengompilasi seluruh karya lagu baru berstatus pending_review yang menunggu tindakan kurator. Memuat kolom Karya Musik & Nomor Transaksi, Musisi Pengaju (nama KTP dan surel), Genre Musik, Jenis Lisensi yang Diajukan, Tanggal Pengajuan Masuk, serta tombol aksi cepat 'Periksa & Kurasi'."),

        ("8. Halaman Ruang Kerja Kurator (Curator Audit Workspace)",
         "Antarmuka peninjauan mendalam per karya lagu. Menyediakan pemutar audio kurasi pra-rilis dengan visualizer gelombang suara, panel evaluasi metadata teknis, panel verifikasi deklarasi hak dan orisinalitas ciptaan, tombol keputusan 'Setujui Karya & Terbitkan', serta modal keputusan 'Tolak Karya' yang mewajibkan kurator mengetikkan catatan revisi konstruktif bagi musisi."),

        ("9. Dokumen Sertifikat Digital Bukti Persetujuan Publikasi (PDF)",
         "Tata letak dokumen resmi berformat A4 PDF yang dikompilasi secara otomatis oleh engine DomPDF. Memuat bingkai resmi bernuansa dark navy dan aksen ungu, nomor dokumen unik (CERT-YYYYMMDD-XXXXX), detail karya, identitas artis dan surel, nomor transaksi lisensi, tipe lisensi yang disahkan, pernyataan hak cipta, stempel status kurasi 'DISETUJUI & DIPUBLIKASIKAN', tanggal keputusan, tanda tangan digital Admin Kurator, serta klausul catatan dan pernyataan hukum (disclaimer).")
    ]

    for title, desc in ui_screens:
        add_h3(doc, title)
        add_p(doc, desc)
        add_caption(doc, f"Gambar Desain Antarmuka: {title}")

    doc.add_page_break()
