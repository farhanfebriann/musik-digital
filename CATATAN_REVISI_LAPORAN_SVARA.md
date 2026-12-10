# 📋 CATATAN REVISI LAPORAN AKADEMIK PROYEK REKAYASA PERANGKAT LUNAK (SVARA)

**Judul Penelitian:**  
*"Pengembangan Platform Musik Digital Berbasis Web dengan Sistem Transaksi Pengajuan Lisensi dan Kurasi Karya Musisi"*  
**Nama Sistem:** SVARA  
**Dosen Pengampu:** Ibu Khoirun Nisa, M.Kom.  
**Tim Pengembang:**
1. Muhammad Farhan Febrian (NIM: 17240338)
2. Achmad Aldi (NIM: 17240284)
3. Rasya Farrel Idris (NIM: 17240667)  
**Program Studi:** Teknologi Informasi, Fakultas Teknik dan Informatika, Universitas Bina Sarana Informatika (2026)

---

## 1. Ringkasan Eksekutif Perubahan Dokumen Laporan

Laporan project ini telah mengalami **revisi menyeluruh** dari Bab I hingga Bab IV untuk memenuhi kaidah akademik penulisan Rekayasa Perangkat Lunak (RPL), menghilangkan inkonsistensi internal, mengadopsi metodologi pengembangan linier **Waterfall** murni, memperbaharui pemodelan sistem berbasis UML, serta menerapkan standar sitasi ilmiah **IEEE Style**.

Dokumen hasil revisi final telah disimpan dalam format Word:
📄 **[LAPORAN_PROJECT_REKAYASA_PERANGKAT_LUNAK_SVARA_WATERFALL.docx](file:///c:/laragon/www/musik-digital/LAPORAN_PROJECT_REKAYASA_PERANGKAT_LUNAK_SVARA_WATERFALL.docx)**

---

## 2. Matriks Komparatif Audit Sebelum dan Sesudah Revisi

| Bagian Laporan | Kelemahan / Kesalahan Dokumen Asli (Sebelum Revisi) | Tindakan Koreksi & Penyempurnaan (Setelah Revisi) |
|---|---|---|
| **Metodologi Pengembangan** | Subbab 3.2 secara eksplisit menyatakan menggunakan model **Prototype** dengan iterasi model awal, yang bertentangan dengan kebutuhan dan struktur sistem sekuensial. | **Diganti total menjadi Model Waterfall** dengan 5 fase standar: *Requirements Definition*, *System & Software Design*, *Implementation & Unit Testing*, *Integration & System Testing*, dan *Operation & Maintenance*. Menjadikan jurnal Systematic Literature Review (SLR) Qolbi, Putra, dan Nugroho (2024) sebagai rujukan utama. |
| **Batasan Pengguna (Bab I)** | Terdapat klaim keliru: *"Semua pengguna memiliki peran yang sama, dan platform tidak memiliki peran admin atau kurator yang terpisah."* Hal ini merupakan kontradiksi fatal terhadap isi Bab III dan fitur aplikasi nyata. | **Direvisi total.** Menegaskan bahwa SVARA memiliki 4 (empat) kategori pengguna: **Guest** (tamu publik), **Pengunjung** (terdaftar), **Musisi** (pemilik karya), dan **Admin Kurator** (verifikator & pengelola sistem). |
| **Bab II Landasan Teori** | Pembahasan teori Waterfall sangat minim dan masih mencampuradukkan dengan model Prototype. Sitasi belum terstruktur. | Menghapus seluruh pembahasan Prototype. Membahas secara mendalam karakteristik sekuensial, kontrol manajemen, kelebihan, keterbatasan, dan data empiris Waterfall (95% diterapkan pada web) dari jurnal Qolbi dkk. (2024). |
| **Use Case Diagram** | Menggabungkan interaksi pengguna tanpa membedakan hak akses Guest vs Pengunjung, memasukkan "Sistem Otomatis" sebagai aktor eksternal (kesalahan notasi UML), relasi include/extend tidak tepat. | **Direkonstruksi.** 4 aktor manusia formal, 18 Use Case fungsional, relasi `<<include>>` dan `<<extend>>` yang tepat, serta dilengkapi 18 tabel skenario use case lengkap. |
| **Activity Diagram** | Alur proses digabung menjadi narasi umum dan tidak memiliki notasi formal decision node (cabang Ya/Tidak yang tegas). | **Dibuat 11 Activity Diagram terpisah** dengan swimlane ganda (Aktor vs Sistem), initial node, action states, decision node berkondisi Ya/Tidak, merge node, dan final node. |
| **Class Diagram** | Struktur kelas tidak memiliki metode operasional (methods) dan penamaan atribut tidak sinkron dengan skema basis data MySQL dan Eloquent. | **Disinkronkan secara presisi.** 7 kelas entitas (*User, MusicianProfile, Song, LicenseTransaction, SongReview, Rating, Comment*) lengkap dengan atribut, tipe data, method Eloquent, dan multiplisitas relasi. |
| **Component & Deployment Diagram** | Belum memetakan detail arsitektur Laravel 12 dan lingkungan Laragon secara presisi. | Memetakan komponen fisik Laravel (Routes/Middleware, Controller, Model Eloquent, DomPDF, Streaming HTTP 206) dan deployment pada node Client Browser, App Server Laragon/Apache, dan Database Server MySQL 8.0. |
| **Pengujian Sistem (Testing)** | Hanya menampilkan tabel umum tanpa persentase ketercapaian fungsionalitas yang terukur. | Menyajikan pengujian sistem berbasis **Black Box Testing pada 23 skenario komprehensif** dengan tingkat validitas 100%. |
| **Daftar Pustaka & Sitasi** | Format sitasi acak, nomor tidak berurutan, rujukan literatur kurang mutakhir. | Ditata ulang menggunakan format **IEEE Style numerik berurutan [1] hingga [22]**, memastikan semua sitasi berpasangan di daftar pustaka dan siap dikelola di Mendeley Reference Manager. |

---

## 3. Rujukan Utama Metodologi Waterfall

Jurnal yang menjadi rujukan primer pada revisi ini adalah:
> **Ramdhan Maulana Qolbi, Reza Maulana Putra, dan Wahyu Nugroho**, *"Analisis Pengembangan Sistem Informasi Dengan Metode Waterfall: Systematic Literature Review,"* **Infoman's : Jurnal Ilmu-ilmu Informatika dan Manajemen**, Vol. 18, No. 2, hlm. 1–10, November 2024. ISSN: 1978-3310, E-ISSN: 2615-3467.

### Poin Analisis Kunci dari Jurnal yang Diterapkan pada SVARA:
1. **Dominasi Platform Website (95%):** Hasil SLR membuktikan bahwa dari 20 artikel pengembangan sistem informasi terkini yang dianalisis, 19 di antaranya menggunakan platform website. Hal ini memperkuat justifikasi pemilihan platform berbasis web pada SVARA.
2. **Kesesuaian dengan Karakteristik Proyek:** Waterfall sangat ideal untuk proyek di mana kebutuhan fungsional dan spesifikasi arsitektur telah terdefinisi dan stabil sejak tahap awal (predictable requirements), sehingga meminimalkan risiko pembengkakan biaya dan deviasi jadwal.
3. **Dokumentasi yang Kuat:** Setiap transisi fase menghasilkan artefak terukur: fase analisis menghasilkan dokumen spesifikasi kebutuhan (SRS), fase perancangan menghasilkan diagram UML/ERD, fase implementasi menghasilkan basis data dan kode program, dan fase pengujian menghasilkan laporan Black Box Testing.

---

## 4. Berkas Sumber Diagram UML (Mermaid Format)

Seluruh diagram UML telah diekspor dan dapat diakses pada direktori `diagrams/`:
- `diagrams/00_waterfall_flow.mmd` : Diagram Alur 5 Fase Waterfall Model
- `diagrams/01_use_case_diagram.mmd` : Use Case Diagram SVARA (18 Use Case & 4 Aktor)
- `diagrams/02_activity_registrasi.mmd` : Activity Diagram Registrasi Akun
- `diagrams/03_activity_login.mmd` : Activity Diagram Login Sistem (Multi-Role)
- `diagrams/04_activity_logout.mmd` : Activity Diagram Logout Sistem
- `diagrams/05_activity_streaming.mmd` : Activity Diagram Jelajah & Streaming Audio
- `diagrams/06_activity_rating_komentar.mmd` : Activity Diagram Rating & Komentar
- `diagrams/07_activity_upload_lagu.mmd` : Activity Diagram Unggah Lagu & Pengajuan Lisensi
- `diagrams/08_activity_kurasi.mmd` : Activity Diagram Kurasi Karya (Approval & Rejection)
- `diagrams/09_activity_download_pdf.mmd` : Activity Diagram Unduh Sertifikat PDF
- `diagrams/10_activity_kelola_user.mmd` : Activity Diagram Pengelolaan Pengguna
- `diagrams/11_activity_kelola_transaksi.mmd` : Activity Diagram Pengelolaan Transaksi Lisensi
- `diagrams/12_activity_moderasi_komentar.mmd` : Activity Diagram Moderasi Komentar
- `diagrams/13_class_diagram.mmd` : Class Diagram Struktur Domain SVARA
- `diagrams/14_component_diagram.mmd` : Component Diagram Arsitektur Fisik Laravel 12
- `diagrams/15_deployment_diagram.mmd` : Deployment Diagram Topologi Server Laragon
- `diagrams/16_erd_diagram.mmd` : Entity Relationship Diagram Basis Data MySQL

Kode sumber di atas siap dibuka langsung pada peramban melalui [Mermaid Live Editor](https://mermaid.live) atau diimpor ke perangkat lunak pemodelan seperti Draw.io.
