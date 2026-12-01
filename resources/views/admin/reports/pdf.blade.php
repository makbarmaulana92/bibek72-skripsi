<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi & Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin-bottom: 2px; }
        .subtitle { font-size: 10px; color: #64748b; margin-bottom: 12px; }
        .meta { margin-bottom: 14px; }
        .meta span { display: inline-block; margin-right: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: left; }
        th { background-color: #f1f5f9; font-size: 10px; text-transform: uppercase; }
        td { font-size: 10px; }
        .text-right { text-align: right; }
        .summary { margin-top: 14px; font-size: 11px; }
        .footer { margin-top: 18px; font-size: 9px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <h1>Laporan Transaksi &amp; Penjualan</h1>
    <div class="subtitle">Bibek72 - Sistem Pemesanan Restoran Berbasis QR Code</div>

    <div class="meta">
        <span><strong>Periode:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
        <span><strong>Metode Bayar:</strong> {{ $paymentMethod ? \App\Enums\PaymentMethod::from($paymentMethod)->label() : 'Semua Metode' }}</span>
        <span><strong>Status:</strong> {{ $status ? \App\Enums\OrderStatus::from($status)->label() : 'Semua Status' }}</span>
        <span><strong>Dicetak:</strong> {{ now()->format('d/m/Y H:i') }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pesanan</th>
                <th>Tanggal &amp; Waktu</th>
                <th>Meja</th>
                <th>Pelanggan</th>
                <th>Status</th>
                <th>Metode Bayar</th>
                <th>Kasir</th>
                <th class="text-right">Total (Rp)</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $order->table->table_number ?? '-' }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->status->label() }}</td>
                    <td>{{ $order->payment?->payment_method?->label() ?? 'Belum Dibayar' }}</td>
                    <td>{{ $order->payment?->cashier?->name ?? '-' }}</td>
                    <td class="text-right">{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td>{{ $order->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <strong>Total Pesanan:</strong> {{ $orders->count() }} &nbsp;&nbsp;
        <strong>Total Pendapatan:</strong> Rp {{ number_format($totalRevenue, 0, ',', '.') }}
    </div>

    <div class="footer">Sistem Pemesanan Restoran Berbasis QR Code &copy; {{ now()->year }}</div>
</body>
</html>
