# Revisi Desain Basis Data & ERD Sistem SVARA

Dokumen ini merangkum revisi penamaan entitas pengguna dan skema lengkap **Entity Relationship Diagram (ERD)** untuk platform musik digital **SVARA** sesuai arahan dosen pembimbing/penguji.

---

## 1. Latar Belakang & Klasifikasi Pengguna Sistem

Dalam dokumen laporan dan perancangan sistem **SVARA**, pengguna sistem dibagi secara resmi menjadi **3 Pengguna yang Memiliki Akun di Basis Data** (ditambah 1 status publik tanpa akun):

### 👥 3 Nama Pengguna Resmi Sistem (Yang Menjadi Tabel di Basis Data)

| No | Nama Pengguna Sistem | Peran / Tugas Utama dalam Sistem |
|:---:|---|---|
| 1 | **Admin Kurator** (`admin`) | **Pengelola sistem & penilai kelayakan karya.**<br>Tugasnya: memeriksa antrean lagu yang masuk, melakukan kurasi (menyetujui atau menolak karya), menerbitkan nomor transaksi/sertifikat lisensi, mengelola data akun, dan memoderasi komentar publik. |
| 2 | **Musisi** (`musisi`) | **Pencipta karya musik / pemohon lisensi.**<br>Tugasnya: mengelola profil artistik (nama panggung, bio, kontak), mengunggah berkas audio MP3 & cover karya, mengajukan deklarasi lisensi hak cipta, memantau status kurasi, serta mengunduh sertifikat bukti publikasi (PDF). |
| 3 | **Pendengar** (`pendengar`) | **Pengguna umum / penikmat musik terdaftar.**<br>Tugasnya: menikmati katalog lagu (streaming audio), memberikan penilaian (rating bintang 1–5), menulis ulasan/komentar diskusi lagu, dan mengelola profil akun pribadinya. |

> **Catatan tambahan:** Ada juga **Guest / Tamu**, yaitu publik yang mengakses web tanpa login/tanpa membuat akun. Karena tidak mendaftar, Guest tidak membutuhkan tabel akun tersendiri di basis data.

---

## 2. Alasan Pemilihan Nama Tabel (`admin`, `musisi`, `pendengar`)

Kata *akun*, *user*, *pengguna*, dan *pengunjung* bersifat terlalu generik (umum) dan teknis, bukan istilah nyata dalam proses bisnis industri musik.

### 🌟 Opsi Penamaan yang Dipilih:
Kombinasi entitas aktor nyata dalam ekosistem musik digital:
1. **`admin`** — Pihak pengelola internal yang mengaudit kelayakan lagu dan transaksi lisensi.
2. **`musisi`** — Seniman/pencipta lagu yang mengunggah karya dan mengajukan lisensi.
3. **`pendengar`** — Penikmat musik (*listener*) yang melakukan streaming, memberi rating bintang, dan menulis ulasan.

### Alternatif Pilihan Nama Lainnya (Sebagai Referensi)

| Opsi | Nama Tabel 1 (Pemeriksa) | Nama Tabel 2 (Kreator) | Nama Tabel 3 (Penikmat Musik) | Keterangan |
|:---:|:---:|:---:|:---:|---|
| **Opsi A (Rekomendasi Utama)** | `kurator` / **`admin`** | **`musisi`** | **`pendengar`** | Istilah murni industri musik (*Curator/Admin, Musician, Listener*). |
| **Opsi B (Format Komunitas)** | `admin` | `musisi` | `anggota` / `member` | Menggambarkan bahwa penikmat musik adalah anggota resmi komunitas yang terdaftar. |
| **Opsi C (Format Kreator-Audiens)** | `kurator` | `kreator` | `audiens` | Menekankan hubungan antara pencipta (*creator*) dan penikmat karya (*audience*). |
| **Opsi D (Format Formal)** | `admin` | `musisi` | `penikmat_musik` | Sangat deskriptif dan langsung menjelaskan siapa pemilik data di tabel tersebut. |

### 💬 Contoh Kalimat Penjelasan ke Dosen

> *"Baik Bu/Pak, terima kasih atas arahannya. Sesuai konteks proses bisnis platform musik digital SVARA, kami telah mengganti penamaan tabel pengguna menjadi istilah aktor nyata dalam ekosistem musik, yaitu:*
> 1. *Tabel **`admin`** (untuk pengelola yang memverifikasi kelayakan lagu dan mengaudit transaksi lisensi).*
> 2. *Tabel **`musisi`** (untuk seniman/pencipta lagu yang mengunggah karya dan mengajukan lisensi).*
> 3. *Tabel **`pendengar`** (untuk pengguna penikmat musik yang melakukan streaming, memberi skor rating, dan menulis ulasan).*
>
> *Dengan demikian, tidak ada lagi tabel umum bernama user, pengguna, akun, atau pengunjung."*

---

## 3. Skema Full Lengkap Tabel & Atribut (Sesuai ERD Revisi)

Dengan pemecahan menjadi **`admin`**, **`musisi`**, dan **`pendengar`**, kotak `MUSICIAN_PROFILES` yang sebelumnya terpisah langsung melebur ke dalam entitas **`musisi`**, sehingga ERD menjadi lebih logis, bersih, dan sesuai standar akademik.

### 1. Entitas `admin` (Pengganti akun admin kurator)
Mewakili pihak pengelola/kurator yang memeriksa dan mengaudit lisensi lagu.
* **`admin_id`** *(Primary Key / Garis Bawah)*
* `name`
* `username`
* `email`
* `password`
* `avatar`

### 2. Entitas `musisi` (Peleburan Akun Musisi + Musician Profiles)
Mewakili pencipta karya musik. Seluruh atribut profil musisi kini menyatu di sini.
* **`musisi_id`** *(Primary Key / Garis Bawah)*
* `name` *(Nama lengkap)*
* `stage_name` *(Nama panggung musisi)*
* `username`
* `email`
* `password`
* `bio`
* `contact_number`
* `social_links`
* `avatar`

### 3. Entitas `pendengar` (Pengganti pengunjung/user)
Mewakili penikmat musik yang mendengarkan lagu, memberi rating, dan komentar.
* **`pendengar_id`** *(Primary Key / Garis Bawah)*
* `name`
* `username`
* `email`
* `password`
* `avatar`

### 4. Entitas `SONGS`
Katalog lagu yang diunggah oleh musisi.
* **`song_id`** *(Primary Key / Garis Bawah)*
* `musisi_id` *(Foreign Key — menunjuk ke `musisi`)*
* `title`
* `genre`
* `duration`
* `release_year`
* `audio_path`
* `cover_path`
* `plays_count`
* `song_status`

### 5. Entitas `LICENSE_TRANSACTIONS`
Transaksi dan sertifikat pengajuan lisensi hak cipta lagu.
* **`license_id`** *(Primary Key / Garis Bawah)*
* `transaction_number`
* `song_id` *(Foreign Key — lagu yang dilisensikan)*
* `musisi_id` *(Foreign Key — musisi yang mengajukan)*
* `admin_id` *(Foreign Key — admin yang mengaudit)*
* `agreement_type`
* `license_status`
* `admin_notes`
* `certificate_number`
* `certificate_pdf_path`
* `agreed_at`
* `reviewed_at`
* `issued_at`

### 6. Entitas `RATINGS`
Penilaian bintang yang diberikan penikmat musik terhadap lagu (wajib login sebagai `pendengar`).
* **`rating_id`** *(Primary Key / Garis Bawah)*
* `song_id` *(Foreign Key — menunjuk ke lagu)*
* `pendengar_id` *(Foreign Key — penikmat musik yang menilai)*
* `score`

### 7. Entitas `COMMENTS`
Komentar dan ulasan diskusi pada lagu (wajib login sebagai `pendengar`).
* **`comment_id`** *(Primary Key / Garis Bawah)*
* `song_id` *(Foreign Key — menunjuk ke lagu)*
* `pendengar_id` *(Foreign Key — penikmat musik yang berkomentar)*
* `content`

---

## 4. Daftar Relasi & Kardinalitas (Notasi Belah Ketupat / Diamond)

| Entitas Asal | Simbol Belah Ketupat (Relasi) | Entitas Tujuan | Kardinalitas | Penjelasan Bisnis |
|---|:---:|---|:---:|---|
| **`admin`** | ◇ **mengaudit** | `LICENSE_TRANSACTIONS` | **1 : M** | 1 Admin dapat mengaudit banyak transaksi lisensi lagu. |
| **`musisi`** | ◇ **mengunggah** | `SONGS` | **1 : M** | 1 Musisi dapat mengunggah banyak karya lagu. |
| **`musisi`** | ◇ **mengajukan** | `LICENSE_TRANSACTIONS` | **1 : M** | 1 Musisi dapat mengajukan banyak permohonan lisensi. |
| **`SONGS`** | ◇ **dilisensi** | `LICENSE_TRANSACTIONS` | **1 : 1** | 1 Lagu terikat pada 1 rekaman lisensi publikasi. |
| **`SONGS`** | ◇ **dinilai** | `RATINGS` | **1 : M** | 1 Lagu dapat menerima banyak rating bintang. |
| **`SONGS`** | ◇ **dikomentari** | `COMMENTS` | **1 : M** | 1 Lagu dapat memuat banyak ulasan/komentar. |
| **`pendengar`** | ◇ **menilai** | `RATINGS` | **1 : M** | 1 Pendengar dapat memberikan banyak rating. |
| **`pendengar`** | ◇ **berkomentar** | `COMMENTS` | **1 : M** | 1 Pendengar dapat menulis banyak komentar. |

---

## 5. Diagram Visual ERD (Mermaid)

```mermaid
erDiagram
    ADMIN ||--o{ LICENSE_TRANSACTIONS : "mengaudit (1:N)"
    
    MUSISI ||--o{ SONGS : "mengunggah (1:N)"
    MUSISI ||--o{ LICENSE_TRANSACTIONS : "mengajukan (1:N)"
    
    SONGS ||--|| LICENSE_TRANSACTIONS : "dilisensi (1:1)"
    SONGS ||--o{ RATINGS : "dinilai (1:N)"
    SONGS ||--o{ COMMENTS : "dikomentari (1:N)"
    
    PENDENGAR ||--o{ RATINGS : "menilai (1:N)"
    PENDENGAR ||--o{ COMMENTS : "berkomentar (1:N)"

    ADMIN {
        bigint admin_id PK
        string name
        string username UK
        string email UK
        string password
        string avatar
    }

    MUSISI {
        bigint musisi_id PK
        string name
        string stage_name
        string username UK
        string email UK
        string password
        text bio
        string contact_number
        text social_links
        string avatar
    }

    PENDENGAR {
        bigint pendengar_id PK
        string name
        string username UK
        string email UK
        string password
        string avatar
    }

    SONGS {
        bigint song_id PK
        bigint musisi_id FK
        string title
        string genre
        string duration
        int release_year
        string audio_path
        string cover_path
        int plays_count
        string song_status
    }

    LICENSE_TRANSACTIONS {
        bigint license_id PK
        string transaction_number UK
        bigint song_id FK
        bigint musisi_id FK
        bigint admin_id FK
        string agreement_type
        string license_status
        string certificate_number UK
        string certificate_pdf_path
        text admin_notes
        datetime agreed_at
        datetime reviewed_at
        datetime issued_at
    }

    RATINGS {
        bigint rating_id PK
        bigint song_id FK
        bigint pendengar_id FK
        tinyint score
    }

    COMMENTS {
        bigint comment_id PK
        bigint song_id FK
        bigint pendengar_id FK
        text content
    }
```

---

## 6. Berkas Diagram Notasi Chen Terkait

* File Draw.io: `diagrams/erd_chen_svara.drawio`
* File Gambar Vektor SVG: `diagrams/erd_chen_svara.svg`
