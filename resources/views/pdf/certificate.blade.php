<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Persetujuan Publikasi - {{ $cert->certificate_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1a1a24;
            margin: 0;
            padding: 0;
            line-height: 1.5;
            background: #ffffff;
        }
        .container {
            border: 8px double #4C1D95;
            padding: 30px;
            position: relative;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #8B5CF6;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .brand-title {
            font-size: 32px;
            font-weight: bold;
            color: #4C1D95;
            letter-spacing: 4px;
            margin: 0;
        }
        .brand-sub {
            font-size: 13px;
            color: #6D28D9;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 4px;
        }
        .doc-title {
            text-align: center;
            margin: 20px 0;
        }
        .doc-title h2 {
            font-size: 20px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #1e1b4b;
            margin: 0;
        }
        .cert-number {
            font-size: 13px;
            color: #64748b;
            font-family: monospace;
            margin-top: 5px;
        }
        .content {
            margin: 25px 0;
            font-size: 14px;
        }
        .intro-text {
            text-align: justify;
            margin-bottom: 20px;
        }
        table.meta-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table.meta-table th, table.meta-table td {
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
            font-size: 13px;
        }
        table.meta-table th {
            background-color: #f8fafc;
            color: #475569;
            text-align: left;
            width: 32%;
        }
        table.meta-table td {
            color: #0f172a;
            font-weight: 500;
        }
        .status-badge {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .disclaimer {
            background-color: #f1f5f9;
            border-left: 4px solid #8B5CF6;
            padding: 12px 16px;
            font-size: 11px;
            color: #475569;
            margin-top: 25px;
            line-height: 1.5;
        }
        .signatures {
            margin-top: 40px;
            width: 100%;
        }
        .sig-block {
            float: right;
            width: 240px;
            text-align: center;
        }
        .sig-seal {
            border: 2px dashed #8B5CF6;
            border-radius: 8px;
            padding: 15px;
            color: #6D28D9;
            font-weight: bold;
            font-size: 12px;
            margin: 15px auto;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: #faf5ff;
        }
        .footer-note {
            clear: both;
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="brand-title">SVARA</h1>
            <div class="brand-sub">Digital Music Platform & Licensing System</div>
        </div>

        <div class="doc-title">
            <h2>Bukti Persetujuan Publikasi Karya</h2>
            <div class="cert-number">Nomor Dokumen: {{ $cert->certificate_number }}</div>
        </div>

        <div class="content">
            <p class="intro-text">
                Dengan ini platform digital <strong>SVARA</strong> menerbitkan surat persetujuan publikasi musik berdasarkan proses kurasi dan verifikasi kepemilikan karya yang telah dilakukan oleh tim kurator platform:
            </p>

            <table class="meta-table">
                <tr>
                    <th>Judul Karya / Lagu</th>
                    <td><strong>{{ $cert->song->title }}</strong></td>
                </tr>
                <tr>
                    <th>Nama Artis / Musisi</th>
                    <td>{{ $cert->song->artist_name }} ({{ $cert->song->musician->email ?? '-' }})</td>
                </tr>
                <tr>
                    <th>Genre Musik</th>
                    <td>{{ $cert->song->genre }}</td>
                </tr>
                <tr>
                    <th>Nomor Transaksi Lisensi</th>
                    <td><code>{{ $cert->transaction->transaction_number ?? '-' }}</code></td>
                </tr>
                <tr>
                    <th>Jenis Lisensi Pengajuan</th>
                    <td>{{ $cert->song->license_type ?? 'Lisensi Publikasi Platform' }}</td>
                </tr>
                <tr>
                    <th>Pernyataan Hak Cipta</th>
                    <td>{{ $cert->song->copyright_info ?? 'Karya original pencipta' }}</td>
                </tr>
                <tr>
                    <th>Status Kurasi</th>
                    <td><span class="status-badge">DISETUJUI & DIPUBLIKASIKAN</span></td>
                </tr>
                <tr>
                    <th>Tanggal Keputusan</th>
                    <td>{{ $cert->issued_at ? $cert->issued_at->translatedFormat('d F Y H:i') : now()->translatedFormat('d F Y H:i') }} WIB</td>
                </tr>
                <tr>
                    <th>Kurator / Disetujui Oleh</th>
                    <td>{{ $cert->issuer->name ?? 'Tim Kurator Svara' }}</td>
                </tr>
            </table>

            <div class="disclaimer">
                <strong>Catatan & Pernyataan Hukum:</strong><br>
                Dokumen ini merupakan bukti persetujuan internal kurasi dan transaksi lisensi publikasi platform SVARA, bukan merupakan sertifikat resmi pendaftaran hak cipta dari Kementerian Hukum dan HAM Republik Indonesia atau lembaga resmi negara lainnya. Segala tanggung jawab atas orisinalitas karya berada pada musisi pendaftar sesuai dengan pernyataan kepemilikan yang telah disetujui.
            </div>

            <div class="signatures">
                <div class="sig-block">
                    <div>Ditetapkan secara digital di Jakarta</div>
                    <div class="sig-seal">
                        TERVERIFIKASI DIGITAL<br>
                        SVARA CURATION TEAM<br>
                        <small style="font-size: 9px; color: #7c3aed;">ID: {{ substr($cert->certificate_number, -8) }}</small>
                    </div>
                    <div><strong>{{ $cert->issuer->name ?? 'Admin Svara' }}</strong></div>
                    <div style="font-size: 11px; color: #64748b;">Kurator Platform Svara</div>
                </div>
            </div>
        </div>

        <div class="footer-note">
            Svara Digital Music Platform &copy; {{ date('Y') }}. Dokumen digital ini sah tanpa tanda tangan basah.
        </div>
    </div>
</body>
</html>
