from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from report_helpers import add_p, add_h1, add_h2

def build_front_matter(doc):
    # ─── COVER PAGE ───────────────────────────────────────────────────────────
    title_p = doc.add_paragraph()
    title_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    title_p.paragraph_format.space_before = Pt(36)
    title_p.paragraph_format.space_after = Pt(12)
    title_p.paragraph_format.line_spacing = 1.3
    r_main = title_p.add_run("LAPORAN PROJECT REKAYASA PERANGKAT LUNAK\n")
    r_main.font.name = 'Times New Roman'
    r_main.font.size = Pt(14)
    r_main.bold = True
    r_main.font.color.rgb = RGBColor(0, 0, 0)

    sub_p = doc.add_paragraph()
    sub_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    sub_p.paragraph_format.space_before = Pt(6)
    sub_p.paragraph_format.space_after = Pt(24)
    sub_p.paragraph_format.line_spacing = 1.3
    r_sub = sub_p.add_run("PENGEMBANGAN PLATFORM MUSIK DIGITAL BERBASIS WEB DENGAN SISTEM TRANSAKSI PENGAJUAN LISENSI DAN KURASI KARYA MUSISI (SVARA)")
    r_sub.font.name = 'Times New Roman'
    r_sub.font.size = Pt(13)
    r_sub.bold = True
    r_sub.font.color.rgb = RGBColor(17, 24, 39)

    ket_p = doc.add_paragraph()
    ket_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    ket_p.paragraph_format.space_before = Pt(18)
    ket_p.paragraph_format.space_after = Pt(36)
    ket_p.paragraph_format.line_spacing = 1.2
    r_ket = ket_p.add_run("Diajukan untuk memenuhi salah satu syarat kelulusan mata kuliah Rekayasa Perangkat Lunak (RPL)\nProgram Studi Teknologi Informasi")
    r_ket.font.name = 'Times New Roman'
    r_ket.font.size = Pt(11)
    r_ket.italic = True
    r_ket.font.color.rgb = RGBColor(55, 65, 81)

    # Logo placeholder or note
    logo_p = doc.add_paragraph()
    logo_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    logo_p.paragraph_format.space_before = Pt(12)
    logo_p.paragraph_format.space_after = Pt(24)
    r_logo = logo_p.add_run("[ LOGO UNIVERSITAS BINA SARANA INFORMATIKA ]")
    r_logo.font.name = 'Times New Roman'
    r_logo.font.size = Pt(11)
    r_logo.bold = True
    r_logo.font.color.rgb = RGBColor(37, 99, 235)

    author_p = doc.add_paragraph()
    author_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    author_p.paragraph_format.space_before = Pt(18)
    author_p.paragraph_format.space_after = Pt(36)
    author_p.paragraph_format.line_spacing = 1.3
    r_auth_title = author_p.add_run("Disusun Oleh:\n")
    r_auth_title.font.name = 'Times New Roman'
    r_auth_title.font.size = Pt(11)
    r_auth_title.bold = True
    
    authors = [
        ("Muhammad Farhan Febrian", "17240338"),
        ("Achmad Aldi", "17240284"),
        ("Rasya Farrel Idris", "17240667")
    ]
    for name, nim in authors:
        r_author = author_p.add_run(f"{name:<30} (NIM: {nim})\n")
        r_author.font.name = 'Times New Roman'
        r_author.font.size = Pt(11)
        r_author.bold = True

    univ_p = doc.add_paragraph()
    univ_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    univ_p.paragraph_format.space_before = Pt(36)
    univ_p.paragraph_format.space_after = Pt(0)
    univ_p.paragraph_format.line_spacing = 1.2
    r_univ = univ_p.add_run("PROGRAM STUDI TEKNOLOGI INFORMASI\nFAKULTAS TEKNIK DAN INFORMATIKA\nUNIVERSITAS BINA SARANA INFORMATIKA\nJAKARTA\n2026")
    r_univ.font.name = 'Times New Roman'
    r_univ.font.size = Pt(12)
    r_univ.bold = True
    r_univ.font.color.rgb = RGBColor(0, 0, 0)

    doc.add_page_break()

    # ─── KATA PENGANTAR ───────────────────────────────────────────────────────
    add_h1(doc, "KATA PENGANTAR")
    add_p(doc, "Puji dan syukur penulis panjatkan ke hadirat Tuhan Yang Maha Esa atas segala rahmat, taufik, dan karunia-Nya, sehingga penulis dapat menyelesaikan laporan project mata kuliah Rekayasa Perangkat Lunak (RPL) dengan judul \"Pengembangan Platform Musik Digital Berbasis Web dengan Sistem Transaksi Pengajuan Lisensi dan Kurasi Karya Musisi (SVARA)\" dengan baik dan tepat waktu.")
    add_p(doc, "Laporan project ini disusun sebagai salah satu syarat akademis penilaian kelulusan pada mata kuliah Rekayasa Perangkat Lunak (RPL), Program Studi Teknologi Informasi, Fakultas Teknik dan Informatika, Universitas Bina Sarana Informatika. Ruang lingkup laporan ini mencakup penerapan metodologi rekayasa perangkat lunak menggunakan Model Waterfall, mulai dari tahap analisis kebutuhan (requirements definition), perancangan sistem dan perangkat lunak (system and software design), implementasi dan pengujian unit (implementation and unit testing), pengujian sistem terintegrasi (integration and system testing) menggunakan metode Black Box Testing, hingga strategi pemeliharaan perangkat lunak (operation and maintenance).")
    add_p(doc, "Dalam proses penyusunan laporan dan pengembangan platform SVARA ini, penulis mendapatkan banyak bimbingan, arahan, dukungan moral, serta ilmu yang sangat berharga dari berbagai pihak. Oleh karena itu, pada kesempatan ini penulis menyampaikan rasa terima kasih dan apresiasi yang setinggi-tingginya kepada:")
    
    add_p(doc, "1. Ibu Khoirun Nisa, M.Kom., selaku Dosen Pengampu mata kuliah Rekayasa Perangkat Lunak (RPL), yang telah dengan penuh kesabaran dan dedikasi memberikan bimbingan akademis, kritik membangun, serta transfer wawasan konseptual dan praktis selama proses perkuliahan dan penyusunan laporan ini.")
    add_p(doc, "2. Bapak/Ibu Dosen Program Studi Teknologi Informasi, Fakultas Teknik dan Informatika, Universitas Bina Sarana Informatika yang telah membekali penulis dengan dasar keilmuan teknologi informasi dan rekayasa piranti lunak yang kokoh.")
    add_p(doc, "3. Rekan-rekan satu kelompok kerja (Muhammad Farhan Febrian, Achmad Aldi, dan Rasya Farrel Idris) yang senantiasa solid, berdedikasi tinggi, dan saling melengkapi dalam menganalisis, merancang, mengimplementasikan kode, hingga mendokumentasikan sistem SVARA.")
    add_p(doc, "4. Orang tua dan keluarga tercinta yang senantiasa mengalirkan doa, dorongan moral, serta dukungan materiel demi kelancaran penyelesaian studi penulis.")
    
    add_p(doc, "Penulis menyadari sepenuhnya bahwa laporan ini masih memiliki keterbatasan dan ruang perbaikan. Oleh karena itu, penulis sangat mengharapkan saran, masukan, dan kritik konstruktif dari pembaca maupun dosen pembimbing guna penyempurnaan karya ilmiah dan pengembangan sistem perangkat lunak di masa yang akan datang. Semoga laporan ini dapat memberikan kontribusi nyata serta referensi bermanfaat bagi pengembangan ilmu rekayasa perangkat lunak, khususnya dalam tata kelola platform musik digital dan lisensi karya cipta.")
    
    sign_p = doc.add_paragraph()
    sign_p.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    sign_p.paragraph_format.space_before = Pt(24)
    sign_p.paragraph_format.space_after = Pt(0)
    sign_p.paragraph_format.line_spacing = 1.2
    r_sign = sign_p.add_run("Jakarta, Juni 2026\n\n\nPenulis (Tim SVARA)")
    r_sign.font.name = 'Times New Roman'
    r_sign.font.size = Pt(12)
    r_sign.bold = True

    doc.add_page_break()

    # ─── DAFTAR ISI ───────────────────────────────────────────────────────────
    add_h1(doc, "DAFTAR ISI")
    toc_items = [
        ("KATA PENGANTAR", "i"),
        ("DAFTAR ISI", "ii"),
        ("BAB I PENDAHULUAN", "1"),
        ("  1.1 Latar Belakang Masalah", "1"),
        ("  1.2 Analisis Masalah dan Solusi", "3"),
        ("  1.3 Tujuan dan Manfaat Perangkat Lunak", "4"),
        ("  1.4 Batasan Perangkat Lunak", "5"),
        ("BAB II LANDASAN TEORI", "7"),
        ("  2.1 Framework Laravel dan Arsitektur Model-View-Controller (MVC)", "7"),
        ("  2.2 Platform Musik Digital dan Ekosistem Distribusi Karya", "8"),
        ("  2.3 Hak Cipta, Lisensi Musik, dan Regulasi Digital", "9"),
        ("  2.4 Kurasi Karya Musik dan Tata Kelola Katalog", "11"),
        ("  2.5 Sistem Informasi Berbasis Web", "12"),
        ("  2.6 Rekayasa Perangkat Lunak dan Model Waterfall", "13"),
        ("  2.7 Unified Modeling Language (UML)", "16"),
        ("  2.8 Basis Data Relasional dan MySQL 8.0", "17"),
        ("  2.9 Metode Pengujian Black Box (Black Box Testing)", "18"),
        ("BAB III PEMBAHASAN", "20"),
        ("  3.1 Tinjauan Umum SVARA dan Analisis Pemangku Kepentingan", "20"),
        ("  3.2 Penerapan Metode Pengembangan Waterfall", "22"),
        ("    3.2.1 Requirements Definition (Analisis Kebutuhan)", "23"),
        ("    3.2.2 System and Software Design (Perancangan Sistem)", "27"),
        ("    3.2.3 Implementation and Unit Testing (Implementasi Program)", "55"),
        ("    3.2.4 Integration and System Testing (Pengujian Sistem)", "61"),
        ("    3.2.5 Operation and Maintenance (Operasi dan Pemeliharaan)", "66"),
        ("BAB IV KESIMPULAN DAN SARAN", "70"),
        ("  4.1 Kesimpulan", "70"),
        ("  4.2 Saran Pengembangan", "71"),
        ("DAFTAR PUSTAKA", "73"),
        ("LAMPIRAN: CATATAN REVISI LAPORAN AKADEMIK", "76"),
    ]
    for title, pg in toc_items:
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(3)
        p.paragraph_format.line_spacing = 1.15
        r1 = p.add_run(title)
        r1.font.name = 'Times New Roman'
        r1.font.size = Pt(11)
        if not title.startswith("  "):
            r1.bold = True
        dots = " " + "." * (85 - len(title) * 2) + " "
        r_dots = p.add_run(dots)
        r_dots.font.name = 'Times New Roman'
        r_dots.font.size = Pt(10)
        r_dots.font.color.rgb = RGBColor(156, 163, 175)
        r2 = p.add_run(pg)
        r2.font.name = 'Times New Roman'
        r2.font.size = Pt(11)
        r2.bold = True

    doc.add_page_break()
