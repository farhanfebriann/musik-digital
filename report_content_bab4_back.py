from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from report_helpers import (
    add_p, add_h1, add_h2, add_h3, add_bullet_p, 
    add_caption, create_styled_table
)

def build_bab4_back(doc):
    # ─── BAB IV KESIMPULAN DAN SARAN ─────────────────────────────────────────
    add_h1(doc, "BAB IV\nKESIMPULAN DAN SARAN")

    add_h2(doc, "4.1 Kesimpulan")
    add_p(doc, "Berdasarkan keseluruhan tahapan rekayasa perangkat lunak yang telah dilaksanakan dalam proyek pengembangan sistem SVARA, mulai dari fase analisis kebutuhan, perancangan arsitektur, konstruksi kode program, hingga pengujian sistem, dapat ditarik beberapa kesimpulan fundamental sebagai berikut:")
    
    add_bullet_p(doc, "1. Ketercapaian Tujuan Sistem: ", "Platform SVARA telah berhasil dibangun sebagai sistem informasi platform musik digital berbasis web terintegrasi yang berhasil memecahkan permasalahan fragmentasi distribusi karya, ketiadaan kanal pengajuan lisensi formal, dan ketiadaan rekam jejak kurasi pada ekosistem musisi independen.")
    add_bullet_p(doc, "2. Efektivitas Penerapan Metode Waterfall: ", "Penerapan model Waterfall dengan mengadopsi kerangka kerja lima tahapan (Requirements Definition, System and Software Design, Implementation and Unit Testing, Integration and System Testing, serta Operation and Maintenance) terbukti sangat efektif dalam menjaga keteraturan alur kerja, kejelasan spesifikasi fungsi, dan kekokohan dokumentasi teknis sistem SVARA, sehingga tidak terjadi pembengkakan ruang lingkup (scope creep) selama masa pengembangan.")
    add_bullet_p(doc, "3. Ketepatan Arsitektur dan Pemisahan Peran: ", "Sistem berhasil memetakan hak akses secara presisi bagi empat entitas pengguna: Guest (akses katalog publik dan ulasan non-login), Pengunjung (profil personal, rating, dan komentar terautentikasi), Musisi (pengelolaan karya, pengajuan lisensi, dan unduh sertifikat), serta Admin Kurator (kendali antrean kurasi, persetujuan karya, audit transaksi, dan moderasi komunitas) dengan perlindungan middleware Laravel yang teruji aman.")
    add_bullet_p(doc, "4. Kinerja Teknis dan Otomatisasi Lisensi: ", "Implementasi streaming audio berbasis protokol HTTP 206 Partial Content berhasil menghadirkan pemutaran audio yang responsif dan hemat lebar pita. Alur kerja kurasi terbukti mampu mengotomatisasi pencatatan transaksi lisensi dan penerbitan sertifikat Bukti Publikasi PDF resmi berpenomoran unik (CERT-YYYYMMDD-XXXXX) menggunakan pustaka DomPDF.")
    add_bullet_p(doc, "5. Validitas Hasil Pengujian: ", "Pengujian sistem menggunakan metode Black Box Testing terhadap 23 skenario pengujian fungsional menghasilkan tingkat keberhasilan 100% valid, yang membuktikan bahwa seluruh fungsi perangkat lunak berjalan bebas dari galat sistemik dan memenuhi seluruh spesifikasi kebutuhan fungsional yang dirancang.")

    add_h2(doc, "4.2 Saran Pengembangan")
    add_p(doc, "Meskipun platform SVARA telah beroperasi secara andal dan memenuhi seluruh target fungsionalitas yang ditetapkan, penulis menyadari adanya ruang inovasi dan penyempurnaan lebih lanjut untuk pengembangan sistem di masa mendatang:")
    
    add_bullet_p(doc, "1. Integrasi Gerbang Pembayaran Finansial (Payment Gateway): ", "Pada pengembangan berikutnya disarankan untuk mengintegrasikan layanan gerbang pembayaran digital (seperti Midtrans atau Xendit) guna mengotomatisasi transaksi komersial royalti dan pembayaran biaya lisensi secara langsung di dalam platform.")
    add_bullet_p(doc, "2. Penerapan Algoritma Audio Fingerprinting Otomatis: ", "Mengintegrasikan kecerdasan buatan berbasis penjejakan sidik jari audio (seperti teknologi AcoustID atau Chromaprint) pada gerbang pengunggahan musisi guna mendeteksi potensi duplikasi audio atau pelanggaran hak cipta secara otomatis sebelum memasuki tahap kurasi manusia.")
    add_bullet_p(doc, "3. Dukungan Pengajuan Lisensi Multi-Karya (Album Bundling): ", "Mengembangkan fungsionalitas pengajuan lisensi karya secara kolektif dalam bentuk album ganda (Extended Play / Long Play) dalam satu paket nomor transaksi tunggal guna memudahkan musisi yang memiliki volume karya tinggi.")
    add_bullet_p(doc, "4. Sistem Notifikasi Otomatis Multi-Saluran: ", "Mengintegrasikan layanan pengiriman notifikasi otomatis berbasis surel (SMTP) dan perpesanan instan (WhatsApp Gateway) untuk memberikan pemberitahuan seketika kepada musisi saat status kurasi karyanya disetujui, ditolak, atau memerlukan revisi.")
    add_bullet_p(doc, "5. Pengembangan Aplikasi Klien Bergerak (Mobile Client App): ", "Membangun antarmuka aplikasi seluler berbasis teknologi multiplatform (seperti Flutter) guna mendukung pengalaman pemutaran audio luring (offline playback caching) terenkripsi bagi pengguna perangkat bergerak.")

    doc.add_page_break()

    # ─── DAFTAR PUSTAKA (IEEE FORMAT) ────────────────────────────────────────
    add_h1(doc, "DAFTAR PUSTAKA")
    add_p(doc, "Seluruh sumber referensi berikut disusun menggunakan gaya sitasi standar Institute of Electrical and Electronics Engineers (IEEE) dengan pengurutan numerik sesuai kemunculan pertama kali dalam naskah laporan:")

    refs = [
        "[1] L. Rahmawati dan S. Sumarsono, \"Desain Pengembangan Website dengan Arsitektur Model View Controller pada Framework Laravel,\" Jurnal Teknologi Dan Sistem Informasi Bisnis, vol. 6, no. 4, hlm. 785–790, Okt. 2024. doi: 10.47233/jteksis.v6i4.1497.",
        "[2] A. Lai dan I. Ramadhan, \"Rancang Bangun Aplikasi Manajemen Proyek Berbasis Web Menggunakan Framework Laravel dan Livewire (Studi Kasus: PT Digital Otoma Solusi),\" Jurnal Ilmu Komputer (JIK), vol. 9, no. 1, hlm. 9–18, Jun. 2024.",
        "[3] E. Priest, \"The Future of Music Copyright Collectives in the Digital Streaming Age,\" Columbia Journal of Law & the Arts, vol. 45, no. 1, hlm. 1–45, 2021. [Daring]. Tersedia: https://journals.library.columbia.edu/index.php/lawandarts/",
        "[4] Z. F. Attamimi, A. A. Tajudin, dan F. Umar, \"The Role of Music Aggregator Distribution Toward Music Performers in View of the Three Pillars of the Copyright System,\" Journal of Law and Legal Reform, vol. 5, no. 1, hlm. 361–382, 2024. doi: 10.15294/jllr.vol5i1.2201.",
        "[5] A. Prayogi dan I. G. Kurniawan, \"Existence of Performing Rights: An Analysis of Implications and Orientations for Café Singers,\" SASI, vol. 29, no. 3, hlm. 605–615, 2023. doi: 10.47268/sasi.v29i3.1529.",
        "[6] I. Farukhi, \"The Next Verse: Challenges for Mechanical Licensing in the Metaverse,\" MEIEA Journal, vol. 23, no. 1, hlm. 157–182, 2023. doi: 10.25101/23.5.",
        "[7] L. Zhang dan Y. Zhang, \"Protection in DRM and pricing strategies for digital products considering quality degradation,\" Economic Analysis Letters, vol. 2, no. 1, hlm. 13–24, 2023. doi: 10.58567/eal02010003.",
        "[8] E. Effendi, S. Harahap, dan H. M. Rambe, \"Komponen Sistem Informasi,\" Jurnal Pendidikan dan Konseling (JPDK), vol. 5, no. 2, hlm. 5076–5080, 2023. doi: 10.31004/jpdk.v5i2.14317.",
        "[9] V. Ilhadi, D. Yulisda, I. Sahputra, dan M. Habib, \"Penerapan Sistem Informasi Website Desa Paya Gaboh sebagai Media Informasi Desa,\" SISFO: Jurnal Ilmiah Sistem Informasi, vol. 7, no. 2, hlm. 112–120, 2023.",
        "[10] N. Nizamiyati, \"Analisis Simulasi Pengembangan Perangkat Lunak Menggunakan Metode Rational Unified Process (RUP),\" SEAT: Software Engineering and Technology, vol. 3, no. 2, hlm. 45–52, Agu. 2023.",
        "[11] R. M. Qolbi, R. M. Putra, dan W. Nugroho, \"Analisis Pengembangan Sistem Informasi Dengan Metode Waterfall: Systematic Literature Review,\" Infoman's : Jurnal Ilmu-ilmu Informatika dan Manajemen, vol. 18, no. 2, hlm. 1–10, Nov. 2024. [Daring]. ISSN: 1978-3310, E-ISSN: 2615-3467.",
        "[12] C. A. Ayu Binangkit, A. Voutama, dan N. Heryana, \"Pemanfaatan UML (Unified Modeling Language) dalam Perencanaan Sistem Pengelolaan Sewa Alat Musik Berbasis Website,\" Jurnal Mahasiswa Teknik Informatika (JATI), vol. 7, no. 2, hlm. 1429–1436, Sep. 2023. doi: 10.36040/jati.v7i2.6858.",
        "[13] B. Alturas, \"Connection between UML use case diagrams and UML class diagrams: A matrix proposal,\" International Journal of Computer Applications in Technology, vol. 72, no. 3, hlm. 161–168, 2023. doi: 10.1504/IJCAT.2023.133294.",
        "[14] J. Wahyudi, M. Asbari, I. Sasono, T. Pramono, dan D. Novitasari, \"Database Management in MYSQL,\" Edumaspul: Jurnal Pendidikan, vol. 6, no. 2, hlm. 2413–2417, 2022.",
        "[15] M. Choina dan M. Skublewska-Paszkowska, \"Performance analysis of relational databases MySQL, PostgreSQL and Oracle using Doctrine libraries,\" Journal of Computer Sciences Institute, vol. 24, hlm. 250–257, 2022.",
        "[16] D. N. Ayyasy dan A. Voutama, \"Pengujian Fungsional Sistem Rental Mobil Berbasis Web Menggunakan Metode Black Box Testing,\" Jurnal Sistem Rekayasa dan Cerdas Sistem (JSRCS), vol. 7, no. 1, hlm. 1–12, 2026.",
        "[17] J. S. Putri M, A. T. Priandika, dan Y. Rahmanto, \"Sistem Informasi Administrasi Surat Menyurat Pada Kantor Balai Desa Jatimulyo,\" CHAIN: Journal of Computer Technology, Computer Engineering and Informatics, vol. 1, no. 1, hlm. 1–6, Jan. 2023.",
        "[18] A. Maulana dkk., \"Analisis dan Praktik Pemodelan Sistem menggunakan Draw.io (Diagrams.net),\" Journal of Global Informatics and Technology, vol. 1, no. 1, hlm. 15–24, Jun. 2026.",
        "[19] T. Wahyudi dan H. Faqih, \"Pengembangan Sistem Informasi Presensi Menggunakan Metode Waterfall,\" Indonesian Journal on Software Engineering (IJSE), vol. 7, no. 2, hlm. 120–129, 2021.",
        "[20] W. Erawati, \"Perancangan Sistem Informasi Penjualan Dengan Pendekatan Metode Waterfall,\" Jurnal Media Informatika Budidarma, vol. 3, no. 1, hlm. 1–8, Mar. 2019. doi: 10.30865/mib.v3i1.987.",
        "[21] D. Andrian, \"Penerapan Metode Waterfall Dalam Perancangan Sistem Informasi Pengawasan Proyek Berbasis Web,\" Jurnal Informatika dan Rekayasa Perangkat Lunak (JATIKA), vol. 2, no. 1, hlm. 85–93, 2021.",
        "[22] P. Juventauricula, B. T. Hanggara, dan D. Pramono, \"Pengembangan Sistem Informasi Point of Sale (POS) berbasis Web menggunakan Pendekatan Metode Waterfall (Studi Kasus: Restoran Altari),\" Jurnal Pengembangan Teknologi Informasi dan Ilmu Komputer, vol. 8, no. 3, 2024."
    ]

    for ref in refs:
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(6)
        p.paragraph_format.line_spacing = 1.15
        p.paragraph_format.left_indent = Inches(0.35)
        p.paragraph_format.first_line_indent = Inches(-0.35)
        r = p.add_run(ref)
        r.font.name = 'Times New Roman'
        r.font.size = Pt(10.5)

    doc.add_page_break()

    # ─── LAMPIRAN: CATATAN REVISI LAPORAN AKADEMIK ───────────────────────────
    add_h1(doc, "LAMPIRAN\nCATATAN REVISI LAPORAN AKADEMIK")
    add_p(doc, "Bagian lampiran ini menyajikan rekam jejak evaluasi akademik dan audit perbaikan yang dilakukan terhadap dokumen laporan asli proyek rekayasa perangkat lunak SVARA, guna memastikan keselarasan konsep, ketelitian notasi UML, penghapusan kontradiksi isi, dan kepatuhan terhadap kaidah metodologi Waterfall:")

    add_caption(doc, "Tabel Lampiran 1. Matriks Komparatif Audit dan Revisi Dokumen Laporan SVARA")
    headers_rev = ["Aspek / Bagian", "Kondisi Dokumen Awal (Sebelum Revisi)", "Tindakan Koreksi & Penyempurnaan (Setelah Revisi)", "Rasionalisasi Akademik"]
    data_rev = [
        ["Metodologi Pengembangan", "Subbab 3.2 mencantumkan penggunaan model Prototype dengan siklus pembuatan prototipe cepat yang kontradiktif dengan sifat sistem.", "Mengganti total model Prototype menjadi Model Waterfall 5 fase terstruktur (Requirements Definition, Design, Implementation & Unit Testing, System Testing, Maintenance) merujuk SLR Qolbi dkk. (2024).", "Menyelaraskan laporan dengan ketentuan pengembangan linier sekuensial dan menghapus ketidakkonsistenan metodologi."],
        ["Batasan Pengguna (Bab I)", "Menyatakan keliru: 'Semua pengguna memiliki peran yang sama, dan platform tidak memiliki peran admin atau kurator yang terpisah.'", "Memperbaiki definisi klasifikasi pengguna menjadi 4 entitas: Guest (tamu), Pengunjung (terdaftar), Musisi (pemilik karya), dan Admin Kurator (verifikator & pengelola sistem).", "Menghapus kontradiksi fatal di Bab I karena sistem SVARA memiliki portal Admin Kurator yang sangat aktif dan esensial."],
        ["Use Case Diagram", "Hanya menampilkan relasi kasar, tidak membedakan Guest dan Pengunjung, serta memasukkan 'Sistem Otomatis' sebagai aktor stick figure.", "Merekonstruksi Use Case dengan 4 aktor manusia formal (Guest, Pengunjung, Musisi, Admin), 18 use case berstandar UML, dan relasi <<include>> / <<extend>> yang presisi.", "Sistem merupakan subjek yang dimodelkan (boundary), bukan aktor eksternal. Peran Guest dan Pengunjung memiliki hak akses berbeda."],
        ["Activity Diagram", "Hanya berupa ringkasan alur tunggal yang disatukan dan tidak memiliki notasi formal decision node Ya/Tidak yang tegas.", "Membangun 11 Activity Diagram terpisah dengan swimlane ganda (Aktor vs Sistem), initial node, action, decision node dengan cabang Ya/Tidak, merge node, dan final node.", "Memberikan ketertelusuran logika bisnis per proses secara spesifik dan mudah diverifikasi."],
        ["Class Diagram", "Hanya berupa diagram kotak sederhana tanpa metode operasional dan ada ketidaksesuaian penamaan entitas dengan database fisik.", "Menyinkronkan 7 kelas entitas (User, MusicianProfile, Song, LicenseTransaction, SongReview, Rating, Comment) lengkap dengan tipe data, method Eloquent, dan multiplisitas presisi.", "Menjamin konsistensi antara cetak biru desain struktural dengan skema basis data MySQL 8.0 dan model Laravel."],
        ["Landasan Teori Waterfall", "Menjelaskan Waterfall secara sekilas dan tidak mendalam serta menyandingkannya dengan Prototype.", "Mengulas secara komprehensif karakteristik, kelebihan, keterbatasan, dan justifikasi Waterfall berdasarkan temuan SLR Qolbi, Putra, dan Nugroho (2024).", "Menyediakan landasan teoretis mutakhir dari jurnal bereputasi tinggi yang membahas 20 artikel sistem informasi."],
        ["Daftar Pustaka & Sitasi", "Menggunakan format acak yang belum terstandardisasi dan sitasi tidak berurutan secara numerik.", "Menata ulang seluruh sitasi menggunakan gaya IEEE standar berurutan [1] hingga [22], serta memastikan setiap kutipan memiliki pasangan bibliografi yang valid.", "Memenuhi standar baku penulisan karya ilmiah teknik informatika dan memudahkan manajemen referensi di Mendeley."]
    ]
    create_styled_table(doc, headers_rev, data_rev, [1.3, 1.8, 2.3, 1.8])
