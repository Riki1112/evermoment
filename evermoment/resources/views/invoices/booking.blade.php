<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $booking->booking_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            font-size: 12px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 3px solid #111;
            margin-bottom: 30px;
            padding-bottom: 15px;
        }
        .company-info h1 {
            font-size: 28px;
            color: #111;
            margin-bottom: 5px;
        }
        .company-info p {
            font-size: 11px;
            color: #666;
        }
        .invoice-info {
            text-align: right;
        }
        .invoice-info h2 {
            font-size: 14px;
            color: #111;
            margin-bottom: 10px;
        }
        .invoice-info p {
            font-size: 11px;
            margin: 3px 0;
        }
        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 20px;
        }
        .detail-block {
            flex: 1;
        }
        .detail-block h3 {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .detail-block p {
            font-size: 12px;
            margin: 3px 0;
        }
        table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        thead {
            background-color: #f5f5f5;
        }
        th {
            padding: 12px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
            border-bottom: 2px solid #111;
            text-transform: uppercase;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            font-size: 12px;
        }
        tr:last-child td {
            border-bottom: 2px solid #111;
        }
        .text-right {
            text-align: right;
        }
        .summary {
            margin-left: auto;
            width: 300px;
            margin-bottom: 30px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
            font-size: 12px;
        }
        .summary-row.total {
            border-bottom: 2px solid #111;
            font-weight: bold;
            font-size: 14px;
            padding: 10px 0;
            color: #111;
        }
        .summary-row span:first-child {
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
        .status-box {
            background-color: #f0f8ff;
            border-left: 4px solid #111;
            padding: 12px;
            margin-bottom: 20px;
        }
        .status-box p {
            font-size: 12px;
            margin: 3px 0;
        }
        .status-box strong {
            color: #111;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div class="company-info">
                <h1>EVERMOMENT</h1>
                <p>Editorial Photography · Jakarta · Indonesia</p>
                <p>www.evermoment.photo</p>
            </div>
            <div class="invoice-info">
                <h2>INVOICE</h2>
                <p><strong>{{ $booking->booking_code }}</strong></p>
                <p>Tanggal: {{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y') }}</p>
            </div>
        </div>

        {{-- Client & Event Info --}}
        <div class="invoice-details">
            <div class="detail-block">
                <h3>Klien</h3>
                <p>{{ $booking->client_name }}</p>
                <p>{{ $booking->email }}</p>
                <p>{{ $booking->whatsapp }}</p>
            </div>
            <div class="detail-block">
                <h3>Detail Acara</h3>
                <p><strong>Tanggal Acara:</strong> {{ \Carbon\Carbon::parse($booking->event_date)->format('d/m/Y') }}</p>
                <p><strong>Lokasi:</strong> {{ $booking->event_location }}</p>
                @if ($booking->concept_notes)
                    <p><strong>Konsep:</strong> {{ $booking->concept_notes }}</p>
                @endif
            </div>
        </div>

        {{-- Status --}}
        <div class="status-box">
            <p><strong>Status Pesanan:</strong> 
                @if ($booking->status === 'confirmed')
                    <span style="color: #008000;">✓ Dikonfirmasi</span>
                @elseif ($booking->status === 'dp_paid')
                    <span style="color: #ff8c00;">✓ DP Dibayar</span>
                @elseif ($booking->status === 'pending_payment')
                    <span style="color: #cc0000;">⊘ Menunggu Pembayaran</span>
                @endif
            </p>
        </div>

        {{-- Package Details --}}
        <table>
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $booking->package->name }}</strong><br>
                        {{ $booking->package->duration_minutes }} menit sesi
                        · {{ $booking->package->crew_count }} kru
                        · Estimasi {{ $booking->package->turnaround_days }} hari
                    </td>
                    <td class="text-right">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Summary --}}
        <div class="summary">
            <div class="summary-row">
                <span>Total Harga</span>
                <span>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>DP 50% (Dibayar)</span>
                <span>Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row total">
                <span>Sisa Pembayaran</span>
                <span>Rp {{ number_format($booking->balance_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>Invoice ini valid sebagai bukti pemesanan. Untuk pertanyaan, hubungi EVERMOMENT.</p>
            <p>Generated: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>
</body>
</html>