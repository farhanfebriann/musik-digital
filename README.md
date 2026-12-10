# SVARA — Digital Music Platform

> **Platform Musik Digital & Kurasi Karya Musisi Independen**  
> Proyek Akademik Sistem Informasi / Rekayasa Perangkat Lunak.

---

## 1. Tentang Proyek

**SVARA** adalah aplikasi web monolitik berbasis **Laravel** dan **MySQL** yang dirancang sebagai ruang apresiasi dan distribusi musik digital bagi musisi independen. Platform ini menjembatani musisi dengan pendengar melalui proses kurasi karya yang transparan, modul transaksi pencatatan lisensi publikasi digital internal, penerbitan dokumen persetujuan (PDF), serta interaksi sosial pendengar melalui pemutar musik HTML5, sistem rating 1-5 bintang, dan komentar.

Aplikasi ini dibangun menggunakan arsitektur monolitik murni tanpa dependensi API pihak ketiga eksternal, layanan streaming berbayar, maupun bot AI otomatis, sehingga seluruh alur bisnis berjalan konsisten, aman, dan dapat dijalankan penuh di lingkungan lokal.

---

## 2. Stack Teknologi

| Komponen | Teknologi | Deskripsi |
| :--- | :--- | :--- |
| **Backend Framework** | **Laravel 12 (PHP 8.2+)** | Framework monolitik MVC dengan Eloquent ORM & Middleware |
| **Database** | **MySQL 8.0+** | RDBMS dengan Foreign Keys, Indexing, dan Transactions |
| **Frontend & UI** | **Blade Templates + Tailwind CSS** | Desain Dark Mode kustom (#0B0B12, #8B5CF6, #22D3EE) |
| **Ikon** | **Lucide Icons** | SVG icon modern berbobot ringan |
| **Audio Engine** | **HTML5 Audio API** | Pemutar musik persisten di bagian bawah layar |
| **Dokumen Bukti** | **barryvdh/laravel-dompdf** | Generator PDF bukti persetujuan publikasi dengan nomor unik |
| **Lingkungan Lokal** | **Laragon / XAMPP** | PHP CLI, Composer, MySQL Server, Apache/Nginx |

---

## 3. Konsep Desain UI/UX

Mengacu pada estetika platform musik modern (*Spotify*, *SoundCloud*, dan *Modern SaaS Dashboard*):

- **Background Utama**: `#0B0B12` (Deep Dark)
- **Sidebar & Navigasi**: `#12121C`
- **Kartu Konten (Cards)**: `#191925`
- **Aksen Ungu**: `#8B5CF6` / `#6D28D9`
- **Aksen Cyan**: `#22D3EE`
- **Teks Utama**: `#F8FAFC`
- **Teks Sekunder**: `#A1A1B5`
- **Status Berhasil**: Hijau Emerald (`#10B981`)
- **Status Menunggu/Kurasi**: Kuning Amber (`#F59E0B`)
- **Status Ditolak/Revisi**: Merah Rose (`#F43F5E`) / Indigo (`#6366F1`)
- **Audio Player**: Pemutar musik melayang persisten di bagian bawah layar (*sticky bottom player*) yang terhubung langsung dengan file audio server.

---

## 4. Diagram Relasi Database (ERD)

```mermaid
erDiagram
    users ||--o| musician_profiles : "has"
    users ||--o{ songs : "owns (musician)"
    users ||--o{ license_transactions : "submits"
    users ||--o{ song_reviews : "curates (admin)"
    users ||--o{ publication_certificates : "issues (admin)"
    users ||--o{ ratings : "gives"
    users ||--o{ comments : "writes"

    songs ||--o{ license_transactions : "has"
    songs ||--o{ song_reviews : "reviewed in"
    songs ||--o| publication_certificates : "awarded"
    songs ||--o{ ratings : "receives"
    songs ||--o{ comments : "has"

    license_transactions ||--o{ song_reviews : "records"
    license_transactions ||--o| publication_certificates : "generates"
```

### Struktur Tabel Relasional:

1. **`users`**: Akun pengguna, peran `role` (`admin` atau `musician`), password hash bcrypt.
2. **`musician_profiles`**: Profil tambahan musisi (bio, avatar, lokasi asal, tautan website, play count).
3. **`songs`**: Metadata karya musik (judul, slug unik, genre, deskripsi, artis, path audio, path cover, status kurasi, jenis lisensi, deklarasi kepemilikan, average rating, play count).
4. **`license_transactions`**: Pencatatan nomor transaksi lisensi unik (`TXN-YYYYMMDD-XXXXX`), status administrasi, relasi musisi dan lagu.
5. **`song_reviews`**: Rekam jejak kurasi admin (admin ID, keputusan status, catatan ulasan/alasan penolakan, timestamp keputusan).
6. **`publication_certificates`**: Bukti kelayakan publikasi dengan nomor sertifikat unik (`CERT-YYYYMMDD-XXXXX`), path PDF, tanggal terbit, dan admin penerbit.
7. **`ratings`**: Penilaian lagu nilai 1 sampai 5. Memiliki constraint unik `(user_id, song_id)` sehingga 1 pengguna hanya memiliki 1 rating aktif per lagu.
8. **`comments`**: Komentar pendengar pada lagu dengan status `is_approved` untuk moderasi komunitas.

---

## 5. Hak Akses & Matriks Pengguna

| Fitur / Halaman | Guest (Tamu) | Musisi Terdaftar | Admin Kurator |
| :--- | :---: | :---: | :---: |
| Membuka Landing Page & Eksplorasi Lagu | ✅ | ✅ | ✅ |
| Mendengarkan Lagu Berstatus Published | ✅ | ✅ | ✅ |
| Pencarian Musik, Genre, & Musisi | ✅ | ✅ | ✅ |
| Mengunggah & Mengajukan Karya Lagu | ❌ | ✅ | ❌ |
| Deklarasi Hak Cipta & Transaksi Lisensi | ❌ | ✅ | ❌ |
| Memantau Status Pengajuan & Histori Review | ❌ | ✅ | ❌ |
| Memperbaiki / Mengajukan Ulang Lagu Ditolak | ❌ | ✅ | ❌ |
| Mengunduh Bukti Persetujuan Publikasi (PDF) | ❌ | ✅ | ✅ |
| Memberikan Rating (1-5) & Menulis Komentar | ❌ | ✅ | ✅ |
| Mengakses Antrean & Memutar Audio Kurasi | ❌ | ❌ | ✅ |
| Menyetujui, Menolak, & Meminta Revisi Lagu | ❌ | ❌ | ✅ |
| Mengelola Pengguna & Moderasi Komentar | ❌ | ❌ | ✅ |

---

## 6. Alur Sistem Utama (Business Flow)

```
[Musisi Daftar Akun] 
       │
       ▼
[Isi Form Pengajuan] ──► (Audio, Cover, Metadata, Deklarasi Hak Cipta, Lisensi)
       │
       ▼
[DB Transaction] ──► Status Lagu: "pending_review" & Transaksi: "submitted"
       │
       ▼
[Antrean Kurasi Admin] ──► Admin mendengarkan audio & verifikasi metadata
       │
       ├─────────────────┬─────────────────┐
       ▼                 ▼                 ▼
[Setujui / Approve] [Minta Revisi]    [Tolak / Reject]
       │                 │                 │
       ▼                 ▼                 ▼
- Status "published"  - Status            - Status "rejected"
- Status Transaksi      "revision_        - Catatan alasan
  "approved"             required"          disimpan
- Terbitkan PDF       - Musisi dapat      - Musisi dapat
  Sertifikat            unggah ulang        melihat alasan
- Lagu tampil           koreksi             & ajukan ulang
  di publik
       │
       ▼
[Interaksi Pendengar] ──► Putar Musik, Beri Rating 1-5, Tulis Komentar
```

---

## 7. Kredensial Akun Demo (Pengujian Lokal)

Database telah disiapkan dengan data dummy realistis (seeder). Anda dapat langsung menguji menggunakan akun berikut:

| Peran (Role) | Alamat Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@svara.test` | `password` | Kurator dengan akses penuh dashboard admin |
| **Musisi 1** | `arjuna@svara.test` | `password` | Musisi pop/indie dengan lagu published & pending |
| **Musisi 2** | `dewi@svara.test` | `password` | Musisi akustik dengan lagu published & rejected |
| **Musisi 3** | `reza@svara.test` | `password` | Musisi jazz & elektronik |
| **Musisi 4** | `sari@svara.test` | `password` | Musisi dengan status revision_required |
| **Musisi 5** | `bimo@svara.test` | `password` | Musisi R&B dan folk |

> *Catatan: Pada halaman login `/login`, tersedia tombol cepat untuk mengisi akun demo hanya dengan satu klik.*

---

## 8. Panduan Menjalankan Aplikasi di Lingkungan Lokal

### Prasyarat:
- PHP versi 8.2 atau lebih baru
- MySQL Server (via Laragon atau XAMPP)
- Composer

### Langkah Instalasi:

1. **Pastikan MySQL berjalan** pada Laragon/XAMPP dan database `musik_digital` telah dibuat:
   ```sql
   CREATE DATABASE IF NOT EXISTS musik_digital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Periksa Konfigurasi `.env`**:
   Pastikan pengaturan koneksi database sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=musik_digital
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Jalankan Migrasi dan Seeder**:
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Pastikan Tautan Simbolik Storage Aktif**:
   ```bash
   php artisan storage:link
   ```

5. **Jalankan Web Server Lokal**:
   ```bash
   php artisan serve
   ```
   Buka peramban (*browser*) pada alamat:
   👉 **`http://127.0.0.1:8000`** (atau `http://musik-digital.test` jika menggunakan virtual host Laragon).

---

## 9. Hasil Pengujian Otomatis (Feature Test Suite)

Aplikasi dilengkapi pengujian unit & fitur otomatis (*automated feature testing*) yang memverifikasi seluruh lapisan autentikasi, otorisasi, pengajuan, transaksi lisensi, kurasi admin, dan interaksi rating:

```bash
php artisan test --filter=SvaraPlatformTest
```

**Hasil Pengujian:**
```
   PASS  Tests\Feature\SvaraPlatformTest
  ✓ guest can view homepage and explore
  ✓ published song can be viewed by guest
  ✓ guest cannot access musician or admin dashboard
  ✓ musician cannot access admin portal
  ✓ admin can access admin dashboard
  ✓ public registration forces musician role
  ✓ musician can submit song and creates license transaction
  ✓ admin can curate and approve song
  ✓ authenticated user can rate and comment on published song

  Tests:    9 passed (29 assertions)
  Duration: 100% Success
```

---

## 10. Pernyataan Akademik

Aplikasi web **SVARA** dibuat untuk keperluan tugas akademik / proyek portofolio rekayasa perangkat lunak. Seluruh sertifikat publikasi yang diterbitkan oleh sistem merupakan instrumen bukti kurasi internal platform dan bukan sertifikat pendaftaran hak cipta resmi yang dikeluarkan oleh Direktorat Jenderal Kekayaan Intelektual (DJKI) Kementerian Hukum dan HAM Republik Indonesia.
