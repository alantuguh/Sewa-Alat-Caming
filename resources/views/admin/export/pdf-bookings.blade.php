<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Reservasi — {{ $siteName }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; margin: 24px; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        .meta { color: #555; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; text-align: left; vertical-align: top; }
        th { background: #f0f4f1; font-size: 9px; text-transform: uppercase; letter-spacing: .04em; }
        tr:nth-child(even) td { background: #fafafa; }
        .num { text-align: right; white-space: nowrap; }
        .footer { margin-top: 16px; font-size: 9px; color: #777; }
    </style>
</head>
<body>
    <h1>Laporan Reservasi — {{ $siteName }}</h1>
    <p class="meta">
        Periode: {{ $from ? \Illuminate\Support\Carbon::parse($from)->translatedFormat('d M Y') : 'Semua awal' }}
        — {{ $to ? \Illuminate\Support\Carbon::parse($to)->translatedFormat('d M Y') : 'Sekarang' }}
        · Dicetak {{ now()->translatedFormat('d M Y H:i') }} · {{ $bookings->count() }} baris (maks 2000)
    </p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Periode</th>
                <th>Status</th>
                <th>Bayar</th>
                <th class="num">Total</th>
                <th class="num">Deposit</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->code }}</td>
                    <td>{{ $booking->contact_name }}<br>{{ $booking->contact_email }}</td>
                    <td>{{ $booking->start_date?->format('d/m/Y') }} — {{ $booking->end_date?->format('d/m/Y') }}</td>
                    <td>{{ $booking->status->label() }}</td>
                    <td>{{ $booking->payment_status->label() }}</td>
                    <td class="num">Rp{{ number_format($booking->total_price) }}</td>
                    <td class="num">Rp{{ number_format($booking->deposit_total) }}</td>
                    <td>{{ $booking->created_at?->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada data pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Dokumen dihasilkan otomatis oleh {{ $siteName }}. Simpan sebagai arsip internal.</p>
</body>
</html>
