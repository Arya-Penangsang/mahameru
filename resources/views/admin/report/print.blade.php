<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Pelayanan & Pemanfaatan Arsip - {{ $periodeLabel }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon/favicon-32x32.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 20mm 15mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background-color: #fff;
            font-size: 11pt;
            line-height: 1.35;
        }

        .header-kop {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 18px;
            position: relative;
        }

        .logo-pemkab {
            position: absolute;
            left: 5px;
            top: 2px;
            width: 75px;
            height: auto;
        }

        .kop-text h4 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-text h3 {
            font-size: 16pt;
            font-weight: bold;
            margin: 2px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kop-text p {
            font-size: 9pt;
            margin: 0;
            font-style: italic;
        }

        .report-title {
            text-align: center;
            margin-bottom: 18px;
        }

        .report-title h5 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0;
        }

        .report-title p {
            font-size: 10.5pt;
            margin: 3px 0 0 0;
            font-weight: bold;
        }

        .section-header {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 14px;
            margin-bottom: 6px;
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            padding-bottom: 2px;
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            margin-bottom: 12px;
        }

        .table-custom th, .table-custom td {
            border: 1px solid #000;
            padding: 5px 8px;
            vertical-align: middle;
        }

        .table-custom th {
            background-color: #f2f2f2 !important;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .kpi-box {
            border: 1px solid #000;
            padding: 8px 12px;
            background-color: #fafafa;
            margin-bottom: 14px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .signature-section {
            margin-top: 28px;
            page-break-inside: avoid;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Action Bar (Hanya Muncul di Layar Monitor, Otomatis Hilang Saat Print/PDF) -->
    <div class="no-print bg-dark text-white p-3 mb-4 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <strong><i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i> Pratinjau Cetak / Ekspor PDF</strong>
                <span class="text-white-50 ms-2">| {{ $periodeLabel }}</span>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-primary btn-sm px-3 fw-bold" onclick="window.print()">
                    <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
                </button>
                <button type="button" class="btn btn-outline-light btn-sm px-3" onclick="window.close()">
                    <i class="bi bi-x-circle me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- KERTAS LAPORAN RESMI (A4) -->
    <div class="container" style="max-width: 800px;">

        <!-- KOP SURAT DINAS RESMI PEMKAB WONOSOBO -->
        <div class="header-kop">
            <img src="{{ asset('assets/images/logo-wonosobo.png') }}" class="logo-pemkab" alt="Logo Pemkab" onerror="this.style.display='none'">
            <div class="kop-text">
                <h4>PEMERINTAH KABUPATEN WONOSOBO</h4>
                <h3>DINAS KEARSIPAN DAN PERPUSTAKAAN DAERAH</h3>
                <p>Jl. Pemuda No. 2, Wonosobo, Jawa Tengah, Kode Pos 56311 | Telp: (0286) 321xxx</p>
                <p>Laman: arpusda.wonosobokab.go.id &bull; Pos-el: arpusda@wonosobokab.go.id</p>
            </div>
        </div>

        <!-- JUDUL LAPORAN -->
        <div class="report-title">
            <h5>LAPORAN REKAPITULASI PELAYANAN & PEMANFAATAN ARSIP DAERAH</h5>
            <p>PERIODE: {{ strtoupper($periodeLabel) }}</p>
            <small style="font-size: 8.5pt; color: #444;">Rentang Tanggal: {{ date('d F Y', strtotime($startDate)) }} s/d {{ date('d F Y', strtotime($endDate)) }} ({{ $daysCount }} Hari Kalender)</small>
        </div>

        <!-- 1. RINGKASAN EKSEKUTIF PELAYANAN -->
        <div class="section-header">1. Ringkasan Eksekutif Kinerja Pelayanan</div>
        <div class="kpi-box">
            <div class="row text-center">
                <div class="col-3 border-end">
                    <small class="text-muted d-block" style="font-size: 8.5pt;">Pengunjung Buku Tamu</small>
                    <strong style="font-size: 13pt;">{{ number_format($visitorCount) }}</strong> Orang
                </div>
                <div class="col-3 border-end">
                    <small class="text-muted d-block" style="font-size: 8.5pt;">Trafik Akses Portal (Hits)</small>
                    <strong style="font-size: 13pt;">{{ number_format($hitsCount) }}</strong> Hits
                </div>
                <div class="col-3 border-end">
                    <small class="text-muted d-block" style="font-size: 8.5pt;">Rata-rata Akses</small>
                    <strong style="font-size: 13pt;">{{ $avgHitsPerDay }}</strong> / Hari
                </div>
                <div class="col-3">
                    <small class="text-muted d-block" style="font-size: 8.5pt;">Aduan Ditanggapi</small>
                    <strong style="font-size: 13pt;">{{ $aduanSelesai }}/{{ $aduanCount }}</strong> Selesai
                </div>
            </div>
        </div>

        <!-- 2. DAFTAR ARSIP PALING BANYAK DIAKSES -->
        <div class="section-header">2. Daftar Arsip Paling Banyak Diakses & Diminati Publik</div>
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th style="width: 100px;">Nomor Arsip</th>
                    <th>Uraian Informasi Berkas Naskah</th>
                    <th style="width: 110px;">Klasifikasi</th>
                    <th style="width: 110px;">Lokasi Depo</th>
                    <th style="width: 70px;">Dilihat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topArsip as $idx => $arsip)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="font-monospace"><strong>#{{ $arsip->nomor ?? '-' }}</strong></td>
                        <td>
                            <div>{{ $arsip->informasi }}</div>
                            <small style="font-size: 7.5pt; color: #555;">Pencipta: {{ $arsip->pencipta ?? 'Pemerintah Kab. Wonosobo' }}</small>
                        </td>
                        <td>{{ $arsip->klasifikasi->kode ?? '-' }} ({{ Str::limit($arsip->klasifikasi->nama ?? '-', 15) }})</td>
                        <td><small>{{ $arsip->keterangan_fisik ?: 'Boks Standar Depo' }}</small></td>
                        <td class="text-center font-monospace"><strong>{{ number_format($arsip->viewers_count) }}x</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-2">Tidak ada data arsip tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- 3. DISTRIBUSI ARSIP PER KELOMPOK KLASIFIKASI -->
        <div class="section-header">3. Distribusi Pemanfaatan Berdasarkan Kode Klasifikasi</div>
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 80px;">Kode</th>
                    <th>Nama Urusan / Kategori Klasifikasi</th>
                    <th style="width: 120px;" class="text-center">Jumlah Arsip Terdata</th>
                </tr>
            </thead>
            <tbody>
                @foreach($klasifikasiStats as $k)
                    <tr>
                        <td class="text-center font-monospace"><strong>{{ $k->kode }}</strong></td>
                        <td>{{ $k->nama }}</td>
                        <td class="text-center font-monospace">{{ number_format($k->arsips_count) }} berkas</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- LEMBAR TANDA TANGAN RESMI KEARSIPAN -->
        <div class="signature-section">
            <div class="row">
                <div class="col-6 text-center">
                    <p class="mb-1">Mengetahui,</p>
                    <p class="fw-bold mb-5">Kepala Dinas Kearsipan dan Perpustakaan Daerah<br>Kabupaten Wonosobo</p>
                    <p class="fw-bold text-decoration-underline mb-0">( _________________________________ )</p>
                    <p class="mb-0" style="font-size: 9pt;">NIP. ..................................................</p>
                </div>
                <div class="col-6 text-center">
                    <p class="mb-1">Wonosobo, {{ date('d F Y') }}</p>
                    <p class="fw-bold mb-5">Pejabat Pengelola Sistem / Arsiparis<br>Dinas Arpusda Kab. Wonosobo</p>
                    <p class="fw-bold text-decoration-underline mb-0">{{ auth()->user()->name ?? 'Administrator' }}</p>
                    <p class="mb-0" style="font-size: 9pt;">NIP. ..................................................</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
