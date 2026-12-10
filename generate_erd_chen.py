import xml.etree.ElementTree as ET
import html

def build_drawio_and_svg():
    # We will define nodes and connections
    # Scale canvas: width=1900, height=1300
    
    # Entities:
    # 1. MUSISI at (320, 260)
    # 2. SONGS at (820, 430)
    # 3. PENDENGAR at (1520, 430)
    # 4. RATINGS at (1180, 240)
    # 5. COMMENTS at (1180, 620)
    # 6. LICENSE_TRANSACTIONS at (480, 840)
    # 7. ADMIN at (140, 1080)

    entities = {
        "musisi": {"label": "MUSISI", "x": 320, "y": 260, "w": 130, "h": 50, "color": "#d5e8d4", "stroke": "#82b366"},
        "songs": {"label": "SONGS", "x": 800, "y": 420, "w": 130, "h": 50, "color": "#dae8fc", "stroke": "#6c8ebf"},
        "pendengar": {"label": "PENDENGAR", "x": 1500, "y": 420, "w": 140, "h": 50, "color": "#ffe6cc", "stroke": "#d79b00"},
        "ratings": {"label": "RATINGS", "x": 1160, "y": 250, "w": 120, "h": 50, "color": "#fff2cc", "stroke": "#d6b656"},
        "comments": {"label": "COMMENTS", "x": 1160, "y": 610, "w": 120, "h": 50, "color": "#fff2cc", "stroke": "#d6b656"},
        "license": {"label": "LICENSE_TRANSACTIONS", "x": 480, "y": 820, "w": 190, "h": 55, "color": "#e1d5e7", "stroke": "#9673a6"},
        "admin": {"label": "ADMIN", "x": 140, "y": 1050, "w": 130, "h": 50, "color": "#f8cecc", "stroke": "#b85450"},
    }

    # Relationships (Diamonds):
    relationships = {
        "rel_mengunggah": {"label": "mengunggah", "x": 580, "y": 320, "w": 100, "h": 60, "c1": "1", "c2": "M", "from": "musisi", "to": "songs"},
        "rel_mengajukan": {"label": "mengajukan", "x": 340, "y": 550, "w": 100, "h": 60, "c1": "1", "c2": "M", "from": "musisi", "to": "license"},
        "rel_dilisensi": {"label": "dilisensi", "x": 670, "y": 640, "w": 90, "h": 60, "c1": "1", "c2": "1", "from": "songs", "to": "license"},
        "rel_mengaudit": {"label": "mengaudit", "x": 280, "y": 940, "w": 100, "h": 60, "c1": "1", "c2": "M", "from": "admin", "to": "license"},
        
        "rel_dinilai": {"label": "dinilai", "x": 1000, "y": 320, "w": 90, "h": 55, "c1": "1", "c2": "M", "from": "songs", "to": "ratings"},
        "rel_dikomentari": {"label": "dikomentari", "x": 1000, "y": 530, "w": 100, "h": 55, "c1": "1", "c2": "M", "from": "songs", "to": "comments"},
        
        "rel_menilai": {"label": "menilai", "x": 1360, "y": 320, "w": 90, "h": 55, "c1": "M", "c2": "1", "from": "ratings", "to": "pendengar"},
        "rel_berkomentar": {"label": "berkomentar", "x": 1350, "y": 530, "w": 100, "h": 55, "c1": "M", "c2": "1", "from": "comments", "to": "pendengar"},
    }

    # Attributes (Ovals):
    # Each attribute attaches to its entity
    attributes = {
        # Musisi (top-left fan)
        "musisi": [
            ("musisi_id", True, 220, 150),
            ("name", False, 140, 210),
            ("stage_name", False, 130, 280),
            ("username", False, 150, 350),
            ("email", False, 230, 390),
            ("password", False, 320, 150),
            ("bio", False, 410, 140),
            ("contact_number", False, 490, 170),
            ("social_links", False, 530, 230),
            ("avatar", False, 330, 390),
        ],
        # Songs (center top and bottom fan)
        "songs": [
            ("song_id", True, 710, 310),
            ("musisi_id (FK)", False, 800, 310),
            ("title", False, 890, 310),
            ("genre", False, 950, 380),
            ("duration", False, 950, 470),
            ("release_year", False, 900, 520),
            ("audio_path", False, 820, 530),
            ("cover_path", False, 730, 530),
            ("plays_count", False, 690, 480),
            ("song_status", False, 690, 380),
        ],
        # Pendengar (far-right fan)
        "pendengar": [
            ("pendengar_id", True, 1680, 350),
            ("name", False, 1720, 410),
            ("username", False, 1720, 470),
            ("email", False, 1690, 530),
            ("password", False, 1620, 570),
            ("avatar", False, 1530, 570),
        ],
        # Ratings (top-right fan)
        "ratings": [
            ("rating_id", True, 1070, 160),
            ("song_id (FK)", False, 1150, 140),
            ("pendengar_id (FK)", False, 1240, 140),
            ("score", False, 1310, 180),
        ],
        # Comments (bottom-right fan)
        "comments": [
            ("comment_id", True, 1080, 720),
            ("song_id (FK)", False, 1160, 740),
            ("pendengar_id (FK)", False, 1250, 740),
            ("content", False, 1320, 710),
        ],
        # License Transactions (bottom-center fan)
        "license": [
            ("license_id", True, 370, 750),
            ("transaction_number", False, 450, 730),
            ("song_id (FK)", False, 550, 730),
            ("musisi_id (FK)", False, 360, 890),
            ("admin_id (FK)", False, 430, 930),
            ("agreement_type", False, 520, 940),
            ("license_status", False, 610, 930),
            ("admin_notes", False, 680, 900),
            ("certificate_number", False, 720, 850),
            ("certificate_pdf_path", False, 720, 790),
            ("agreed_at", False, 500, 1000),
            ("reviewed_at", False, 600, 1000),
            ("issued_at", False, 690, 970),
        ],
        # Admin (bottom-left fan)
        "admin": [
            ("admin_id", True, 40, 990),
            ("name", False, 30, 1060),
            ("username", False, 40, 1130),
            ("email", False, 90, 1180),
            ("password", False, 180, 1180),
            ("avatar", False, 260, 1160),
        ]
    }

    # Generate draw.io XML
    root = ET.Element("mxfile", host="app.diagrams.net")
    diagram = ET.SubElement(root, "diagram", id="svara_erd_chen", name="ERD Chen SVARA")
    graph_model = ET.SubElement(diagram, "mxGraphModel", dx="1600", dy="1000", grid="1", gridSize="10", guides="1", tooltips="1", connect="1", arrows="1", fold="1", page="1", pageScale="1", pageWidth="2000", pageHeight="1400", math="0", shadow="0")
    g_root = ET.SubElement(graph_model, "root")
    
    ET.SubElement(g_root, "mxCell", id="0")
    ET.SubElement(g_root, "mxCell", id="1", parent="0")

    cell_id = 100

    # Map entity id in xml
    entity_cell_ids = {}

    # 1. Add Entities
    for e_key, e in entities.items():
        cell_id += 1
        e_id = str(cell_id)
        entity_cell_ids[e_key] = e_id
        cell = ET.SubElement(g_root, "mxCell", id=e_id, value=f"<b>{e['label']}</b>", style=f"rounded=0;whiteSpace=wrap;html=1;fontFamily=Helvetica;fontSize=13;fontStyle=1;fillColor={e['color']};strokeColor={e['stroke']};strokeWidth=2;", vertex="1", parent="1")
        ET.SubElement(cell, "mxGeometry", x=str(e['x']), y=str(e['y']), width=str(e['w']), height=str(e['h']), **{"as": "geometry"})

    # 2. Add Relationships & Connection Edges
    for r_key, r in relationships.items():
        cell_id += 1
        r_id = str(cell_id)
        cell = ET.SubElement(g_root, "mxCell", id=r_id, value=f"<b>{r['label']}</b>", style="rhombus;whiteSpace=wrap;html=1;fontFamily=Helvetica;fontSize=11;fillColor=#fff2cc;strokeColor=#d6b656;strokeWidth=1.5;", vertex="1", parent="1")
        ET.SubElement(cell, "mxGeometry", x=str(r['x']), y=str(r['y']), width=str(r['w']), height=str(r['h']), **{"as": "geometry"})

        # Edge from entity1 to rel
        cell_id += 1
        edge1 = ET.SubElement(g_root, "mxCell", id=str(cell_id), value=r['c1'], style="endArrow=none;html=1;rounded=0;strokeWidth=1.5;strokeColor=#333333;fontStyle=1;fontSize=12;", edge="1", parent="1", source=entity_cell_ids[r['from']], target=r_id)
        ET.SubElement(edge1, "mxGeometry", relative="1", **{"as": "geometry"})

        # Edge from rel to entity2
        cell_id += 1
        edge2 = ET.SubElement(g_root, "mxCell", id=str(cell_id), value=r['c2'], style="endArrow=none;html=1;rounded=0;strokeWidth=1.5;strokeColor=#333333;fontStyle=1;fontSize=12;", edge="1", parent="1", source=r_id, target=entity_cell_ids[r['to']])
        ET.SubElement(edge2, "mxGeometry", relative="1", **{"as": "geometry"})

    # 3. Add Attributes & Edges to Entities
    for e_key, attr_list in attributes.items():
        parent_e_id = entity_cell_ids[e_key]
        for attr_name, is_pk, ax, ay in attr_list:
            cell_id += 1
            a_id = str(cell_id)
            font_style = "4" if is_pk else "0"
            fill_c = "#e1d5e7" if is_pk else "#ffffff"
            stroke_c = "#9673a6" if is_pk else "#666666"
            label_val = f"<u><b>{attr_name}</b></u>" if is_pk else attr_name

            cell = ET.SubElement(g_root, "mxCell", id=a_id, value=label_val, style=f"ellipse;whiteSpace=wrap;html=1;fontFamily=Helvetica;fontSize=11;fontStyle={font_style};fillColor={fill_c};strokeColor={stroke_c};", vertex="1", parent="1")
            ET.SubElement(cell, "mxGeometry", x=str(ax), y=str(ay), width="105", height="40", **{"as": "geometry"})

            # Edge
            cell_id += 1
            a_edge = ET.SubElement(g_root, "mxCell", id=str(cell_id), style="endArrow=none;html=1;rounded=0;strokeColor=#999999;", edge="1", parent="1", source=parent_e_id, target=a_id)
            ET.SubElement(a_edge, "mxGeometry", relative="1", **{"as": "geometry"})

    # Save to drawio file
    tree = ET.ElementTree(root)
    tree.write("diagrams/erd_chen_svara.drawio", encoding="utf-8", xml_declaration=True)
    print("Saved diagrams/erd_chen_svara.drawio successfully!")

    # Now let's also generate a clean standalone SVG file for direct viewing/embedding
    svg_lines = []
    svg_lines.append('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1900 1300" width="100%" height="100%" style="background-color: #fafbfc; font-family: Helvetica, Arial, sans-serif;">')
    svg_lines.append('<defs>')
    svg_lines.append('  <filter id="shadow" x="-5%" y="-5%" width="115%" height="115%"><feDropShadow dx="2" dy="2" stdDeviation="3" flood-opacity="0.15"/></filter>')
    svg_lines.append('</defs>')

    # Grid background pattern
    svg_lines.append('<pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="#e5e7eb" stroke-width="1"/></pattern>')
    svg_lines.append('<rect width="100%" height="100%" fill="url(#grid)" />')

    # Draw Title
    svg_lines.append('<text x="950" y="50" font-size="24" font-weight="bold" text-anchor="middle" fill="#1e293b">ENTITY RELATIONSHIP DIAGRAM (ERD) - NOTASI CHEN</text>')
    svg_lines.append('<text x="950" y="80" font-size="14" text-anchor="middle" fill="#64748b">Platform Musik Digital SVARA (Bebas Garis Bertabrakan / Planar Layout)</text>')

    # 1. Draw attribute connection lines
    for e_key, attr_list in attributes.items():
        ex = entities[e_key]['x'] + entities[e_key]['w'] / 2
        ey = entities[e_key]['y'] + entities[e_key]['h'] / 2
        for attr_name, is_pk, ax, ay in attr_list:
            atx = ax + 52
            aty = ay + 20
            svg_lines.append(f'<line x1="{ex}" y1="{ey}" x2="{atx}" y2="{aty}" stroke="#94a3b8" stroke-width="1.2" />')

    # 2. Draw relationship connection lines & cardinalities
    for r_key, r in relationships.items():
        # center of entity 1
        e1 = entities[r['from']]
        e1x = e1['x'] + e1['w'] / 2
        e1y = e1['y'] + e1['h'] / 2
        # center of rel
        rx = r['x'] + r['w'] / 2
        ry = r['y'] + r['h'] / 2
        # center of entity 2
        e2 = entities[r['to']]
        e2x = e2['x'] + e2['w'] / 2
        e2y = e2['y'] + e2['h'] / 2

        # line e1 to rel
        svg_lines.append(f'<line x1="{e1x}" y1="{e1y}" x2="{rx}" y2="{ry}" stroke="#334155" stroke-width="2" />')
        # cardinality 1 label (at 30% from e1)
        c1x = e1x + (rx - e1x) * 0.4
        c1y = e1y + (ry - e1y) * 0.4 - 8
        svg_lines.append(f'<rect x="{c1x-10}" y="{c1y-12}" width="20" height="18" fill="#ffffff" rx="3" stroke="#cbd5e1" stroke-width="1"/>')
        svg_lines.append(f'<text x="{c1x}" y="{c1y+1}" font-size="12" font-weight="bold" fill="#0f172a" text-anchor="middle">{r["c1"]}</text>')

        # line rel to e2
        svg_lines.append(f'<line x1="{rx}" y1="{ry}" x2="{e2x}" y2="{e2y}" stroke="#334155" stroke-width="2" />')
        # cardinality 2 label (at 60% from rel)
        c2x = rx + (e2x - rx) * 0.6
        c2y = ry + (e2y - ry) * 0.6 - 8
        svg_lines.append(f'<rect x="{c2x-10}" y="{c2y-12}" width="20" height="18" fill="#ffffff" rx="3" stroke="#cbd5e1" stroke-width="1"/>')
        svg_lines.append(f'<text x="{c2x}" y="{c2y+1}" font-size="12" font-weight="bold" fill="#0f172a" text-anchor="middle">{r["c2"]}</text>')

    # 3. Draw Attribute Ovals
    for e_key, attr_list in attributes.items():
        for attr_name, is_pk, ax, ay in attr_list:
            bg_col = "#f3e8ff" if is_pk else "#ffffff"
            str_col = "#9333ea" if is_pk else "#64748b"
            svg_lines.append(f'<g transform="translate({ax}, {ay})">')
            svg_lines.append(f'<ellipse cx="52" cy="20" rx="52" ry="20" fill="{bg_col}" stroke="{str_col}" stroke-width="{1.8 if is_pk else 1.2}" filter="url(#shadow)"/>')
            if is_pk:
                svg_lines.append(f'<text x="52" y="24" font-size="11" font-weight="bold" text-decoration="underline" text-anchor="middle" fill="#581c87">{attr_name}</text>')
            elif "(FK)" in attr_name:
                svg_lines.append(f'<text x="52" y="24" font-size="11" font-weight="bold" text-anchor="middle" fill="#0369a1">{attr_name}</text>')
            else:
                svg_lines.append(f'<text x="52" y="24" font-size="11" text-anchor="middle" fill="#334155">{attr_name}</text>')
            svg_lines.append('</g>')

    # 4. Draw Relationships (Diamonds)
    for r_key, r in relationships.items():
        rx, ry, rw, rh = r['x'], r['y'], r['w'], r['h']
        points = f"{rx + rw/2},{ry} {rx + rw},{ry + rh/2} {rx + rw/2},{ry + rh} {rx},{ry + rh/2}"
        svg_lines.append(f'<polygon points="{points}" fill="#fef3c7" stroke="#d97706" stroke-width="2" filter="url(#shadow)"/>')
        svg_lines.append(f'<text x="{rx + rw/2}" y="{ry + rh/2 + 4}" font-size="11" font-weight="bold" text-anchor="middle" fill="#92400e">{r["label"]}</text>')

    # 5. Draw Entities (Rectangles)
    for e_key, e in entities.items():
        ex, ey, ew, eh = e['x'], e['y'], e['w'], e['h']
        svg_lines.append(f'<rect x="{ex}" y="{ey}" width="{ew}" height="{eh}" fill="{e["color"]}" stroke="{e["stroke"]}" stroke-width="2.5" rx="4" filter="url(#shadow)"/>')
        svg_lines.append(f'<text x="{ex + ew/2}" y="{ey + eh/2 + 5}" font-size="13" font-weight="bold" text-anchor="middle" fill="#0f172a">{e["label"]}</text>')

    # Legend / Info Box at bottom right
    svg_lines.append('<g transform="translate(1450, 1050)">')
    svg_lines.append('<rect width="380" height="170" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5" rx="8" filter="url(#shadow)"/>')
    svg_lines.append('<text x="20" y="30" font-size="14" font-weight="bold" fill="#0f172a">Keterangan Notasi Chen:</text>')
    svg_lines.append('<rect x="25" y="45" width="40" height="20" fill="#d5e8d4" stroke="#82b366" stroke-width="1.5" rx="2"/>')
    svg_lines.append('<text x="75" y="60" font-size="12" fill="#334155">Persegi Panjang : Entitas Utama</text>')
    svg_lines.append('<polygon points="45,75 65,85 45,95 25,85" fill="#fef3c7" stroke="#d97706" stroke-width="1.5"/>')
    svg_lines.append('<text x="75" y="90" font-size="12" fill="#334155">Belah Ketupat : Relasi Antar-Entitas</text>')
    svg_lines.append('<ellipse cx="45" cy="115" rx="22" ry="10" fill="#ffffff" stroke="#64748b" stroke-width="1.2"/>')
    svg_lines.append('<text x="75" y="120" font-size="12" fill="#334155">Oval : Atribut Biasa</text>')
    svg_lines.append('<ellipse cx="45" cy="145" rx="22" ry="10" fill="#f3e8ff" stroke="#9333ea" stroke-width="1.5"/>')
    svg_lines.append('<text x="75" y="150" font-size="12" fill="#581c87"><u>Oval Bergaris Bawah</u> : Primary Key (PK)</text>')
    svg_lines.append('</g>')

    svg_lines.append('</svg>')

    with open("diagrams/erd_chen_svara.svg", "w", encoding="utf-8") as f:
        f.write("\n".join(svg_lines))
    print("Saved diagrams/erd_chen_svara.svg successfully!")

if __name__ == "__main__":
    build_drawio_and_svg()
