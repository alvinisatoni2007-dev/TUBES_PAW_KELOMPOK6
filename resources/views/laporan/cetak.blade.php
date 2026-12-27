<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan {{ $dari }} sd {{ $sampai }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 24px; color: #111; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: left; }
        h2 { font-size: 14px; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <button onclick="window.print()">Simpan sebagai PDF</button>
    <h1>Laporan Penjualan WanMoein</h1>
    <p>Periode {{ \Illuminate\Support\Carbon::parse($dari)->format('d/m/Y') }} sampai {{ \Illuminate\Support\Carbon::parse($sampai)->format('d/m/Y') }}</p>

    <table>
        <tr><th>Omzet</th><th>Modal (HPP)</th><th>Laba kotor</th><th>Transaksi selesai</th></tr>
        <tr>
            <td>Rp {{ number_format($ringkasan['omzet'], 0, ',', '.') }}</td>
            <td>Rp {{ number_format($ringkasan['modal'], 0, ',', '.') }}</td>
            <td>Rp {{ number_format($ringkasan['laba'], 0, ',', '.') }}</td>
            <td>{{ $ringkasan['transaksi'] }}</td>
        </tr>
    </table>

    @include('laporan.rekap')

    <h2>Daftar transaksi</h2>
    <table>
        <tr><th>Kode</th><th>Tanggal</th><th>Kasir</th><th>Status</th><th>Total</th></tr>
        @forelse ($penjualans as $p)
            <tr>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                <td>{{ $p->kasir->name }}</td>
                <td>{{ ucfirst($p->status) }}</td>
                <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada transaksi pada periode ini.</td></tr>
        @endforelse
    </table>
    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
