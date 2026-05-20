<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Booking {{ $month->locale('id')->translatedFormat('F Y') }} - PT Berkah Karya Mansyur</title>
    <style>
        :root {
            --primary: #0f3f73;
            --primary-dark: #082643;
            --muted: #5b6678;
            --line: #dbe1ea;
            --soft: #f4f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
            background: #eef3f9;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #d4dbe6;
            box-shadow: 0 12px 28px rgba(8, 38, 67, 0.12);
            padding: 18mm 14mm;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid var(--line);
            padding-bottom: 14px;
            margin-bottom: 18px;
            gap: 14px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand h1 {
            margin: 0;
            font-size: 20px;
            line-height: 1.2;
            color: var(--primary-dark);
        }

        .brand p {
            margin: 3px 0 0;
            font-size: 12px;
            color: var(--muted);
        }

        .doc-meta {
            text-align: right;
        }

        .doc-meta .title {
            margin: 0;
            color: var(--primary);
            font-size: 18px;
            font-weight: 700;
        }

        .doc-meta .sub {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 14px;
        }

        .summary-card {
            border: 1px solid var(--line);
            background: var(--soft);
            border-radius: 10px;
            padding: 10px 12px;
        }

        .summary-card .label {
            margin: 0;
            font-size: 11px;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .summary-card .value {
            margin: 6px 0 0;
            font-size: 22px;
            font-weight: 700;
            color: #111827;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        thead th {
            border: 1px solid var(--line);
            background: #edf3fb;
            color: #334155;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .04em;
            text-align: left;
            padding: 8px;
        }

        tbody td {
            border: 1px solid var(--line);
            font-size: 12px;
            padding: 7px 8px;
            vertical-align: top;
        }

        .empty {
            border: 1px dashed var(--line);
            border-radius: 10px;
            text-align: center;
            padding: 20px;
            color: var(--muted);
            margin-top: 10px;
        }

        .footer-note {
            margin-top: 16px;
            font-size: 11px;
            color: #6b7280;
            display: flex;
            justify-content: space-between;
            border-top: 1px solid var(--line);
            padding-top: 10px;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
                background: #fff;
            }

            .page {
                width: auto;
                min-height: auto;
                margin: 0;
                border: 0;
                box-shadow: none;
                padding: 12mm 10mm;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <header class="header">
            <div class="brand">
                <img src="{{ asset('img/logo_pt_bkm.png') }}" alt="Logo PT Berkah Karya Mansyur">
                <div>
                    <h1>PT Berkah Karya Mansyur</h1>
                    <p>Infrastruktur dan Rental Alat</p>
                </div>
            </div>
            <div class="doc-meta">
                <p class="title">Laporan Booking Bulanan</p>
                <p class="sub">Periode: {{ $month->locale('id')->translatedFormat('F Y') }}</p>
                <p class="sub">Dibuat: {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </header>

        <section class="summary">
            <div class="summary-card">
                <p class="label">Total Booking</p>
                <p class="value">{{ $bookings->count() }}</p>
            </div>
            <div class="summary-card">
                <p class="label">Total Nilai Booking</p>
                <p class="value">Rp {{ number_format($totalNominal, 0, ',', '.') }}</p>
            </div>
        </section>

        @if($bookings->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 16%;">Nama</th>
                        <th style="width: 14%;">Perusahaan</th>
                        <th style="width: 16%;">Alamat</th>
                        <th style="width: 10%;">Tanggal</th>
                        <th style="width: 9%;">Durasi</th>
                        <th style="width: 14%;">Produk/Jasa</th>
                        <th style="width: 9%;">Harga</th>
                        <th style="width: 12%;">WhatsApp</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $booking->nama }}</td>
                            <td>{{ $booking->perusahaan ?: '-' }}</td>
                            <td>{{ $booking->alamat }}</td>
                            <td>{{ $booking->tanggal_booking->format('d-m-Y') }}</td>
                            <td>{{ $booking->durasi }}</td>
                            <td>{{ $booking->nama_produk_jasa }}</td>
                            <td>{{ $booking->formatted_harga }}</td>
                            <td>{{ $booking->nomer_whatsapp }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                Tidak ada data booking pada bulan {{ $month->locale('id')->translatedFormat('F Y') }}.
            </div>
        @endif

        <div class="footer-note">
            <span>Dokumen ini dibuat otomatis oleh sistem admin PT Berkah Karya Mansyur.</span>
            <span>Halaman 1</span>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
