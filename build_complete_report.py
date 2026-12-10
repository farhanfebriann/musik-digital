import docx
from docx.shared import Inches, Pt, Cm
import os

from report_content_front import build_front_matter
from report_content_bab1 import build_bab1
from report_content_bab2 import build_bab2
from report_content_bab3_part1 import build_bab3_part1
from report_content_bab3_part2 import build_bab3_part2
from report_content_bab3_part3 import build_bab3_part3
from report_content_bab4_back import build_bab4_back

def main():
    print("Mulai menyusun dokumen Laporan Project RPL SVARA...")
    doc = docx.Document()
    
    # Set page size to A4 and academic margins (Top 3cm, Left 4cm, Bottom 3cm, Right 3cm)
    for section in doc.sections:
        section.page_width = Cm(21.0)
        section.page_height = Cm(29.7)
        section.top_margin = Cm(3.0)
        section.bottom_margin = Cm(3.0)
        section.left_margin = Cm(4.0)
        section.right_margin = Cm(3.0)
        
    # Build chapters
    print("1. Membangun Cover, Kata Pengantar, dan Daftar Isi...")
    build_front_matter(doc)
    
    print("2. Membangun BAB I Pendahuluan...")
    build_bab1(doc)
    
    print("3. Membangun BAB II Landasan Teori...")
    build_bab2(doc)
    
    print("4. Membangun BAB III Pembahasan Bagian 1 (Organisasi, Waterfall, FR/NFR, Use Case)...")
    build_bab3_part1(doc)
    
    print("5. Membangun BAB III Pembahasan Bagian 2 (Activity, Class, Sequence, Component, Deployment, ERD, UI)...")
    build_bab3_part2(doc)
    
    print("6. Membangun BAB III Pembahasan Bagian 3 (Implementasi, Black Box Testing 23 Skenario, Maintenance)...")
    build_bab3_part3(doc)
    
    print("7. Membangun BAB IV Kesimpulan, Saran, Daftar Pustaka IEEE, dan Lampiran...")
    build_bab4_back(doc)
    
    output_filename = "LAPORAN_PROJECT_REKAYASA_PERANGKAT_LUNAK_SVARA_WATERFALL.docx"
    doc.save(output_filename)
    print(f"Berhasil menyimpan dokumen Word: {output_filename}")

if __name__ == "__main__":
    main()
