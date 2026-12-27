@php $ramai = collect($harian)->max('transaksi'); @endphp
<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white p-3">
    <h2 class="mb-2 font-semibold">Rekap harian</h2>
    <table class="min-w-full text-sm">
        <thead class="text-left"><tr><th>Tanggal</th><th>Transaksi</th><th>Omzet</th></tr></thead>
        <tbody>
        @forelse ($harian as $h)
            <tr class="border-t">
                <td>{{ \Illuminate\Support\Carbon::parse($h->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $h->transaksi }} @if ($h->transaksi == $ramai) <strong>(teramai)</strong> @endif</td>
                <td>Rp {{ number_format($h->omzet, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Belum ada transaksi selesai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white p-3">
    <h2 class="mb-2 font-semibold">Rekap per kategori</h2>
    <table class="min-w-full text-sm">
        <thead class="text-left"><tr><th>Kategori</th><th>Terjual</th><th>Omzet</th></tr></thead>
        <tbody>
        @forelse ($kategori as $k)
            <tr class="border-t">
                <td>{{ $k->kategori }}</td>
                <td>{{ (int) $k->item }}</td>
                <td>Rp {{ number_format($k->omzet, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Belum ada transaksi selesai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
