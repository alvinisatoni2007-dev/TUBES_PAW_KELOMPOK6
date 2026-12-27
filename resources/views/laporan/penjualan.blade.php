@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
@php $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.'); @endphp

<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Laporan Penjualan</h1>
    <div class="flex gap-2">
        <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="rounded border border-stone-300 bg-white px-4 py-2 text-sm hover:bg-stone-100">Export CSV</a>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" target="_blank" class="rounded border border-stone-300 bg-white px-4 py-2 text-sm hover:bg-stone-100">Export PDF</a>
    </div>
</div>

<form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
    <div>
        <label for="dari" class="block text-sm">Dari</label>
        <input id="dari" type="date" name="dari" value="{{ $dari }}" class="rounded border border-stone-300 px-3 py-2">
        @error('dari') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="sampai" class="block text-sm">Sampai</label>
        <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="rounded border border-stone-300 px-3 py-2">
        @error('sampai') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="status" class="block text-sm">Status</label>
        <select id="status" name="status" class="rounded border border-stone-300 px-3 py-2">
            <option value="">Semua</option>
            @foreach (['diproses', 'selesai', 'batal'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <button class="rounded bg-stone-900 px-4 py-2 text-sm text-white">Terapkan</button>
</form>

<section class="mb-2 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan periode">
    <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-sm text-stone-500">Omzet</p><p class="text-xl font-semibold">{{ $rp($ringkasan['omzet']) }}</p></div>
    <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-sm text-stone-500">Modal (HPP)</p><p class="text-xl font-semibold">{{ $rp($ringkasan['modal']) }}</p></div>
    <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-sm text-stone-500">Laba kotor</p><p class="text-xl font-semibold">{{ $rp($ringkasan['laba']) }}</p></div>
    <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-sm text-stone-500">Transaksi selesai</p><p class="text-xl font-semibold">{{ $ringkasan['transaksi'] }} <span class="text-sm font-normal text-stone-500">({{ $ringkasan['item'] }} item)</span></p></div>
</section>
<p class="mb-4 text-xs text-stone-500">Kartu ringkasan hanya menghitung transaksi berstatus selesai. Tabel di bawah mengikuti filter status.</p>

<div class="mb-4 grid gap-4 lg:grid-cols-2">
    @include('laporan.rekap')
</div>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left">
            <tr><th class="px-3 py-2">Kode</th><th class="px-3 py-2">Tanggal</th><th class="px-3 py-2">Kasir</th><th class="px-3 py-2">Status</th><th class="px-3 py-2">Total</th><th class="px-3 py-2"></th></tr>
        </thead>
        <tbody>
        @forelse ($penjualans as $p)
            <tr class="border-t">
                <td class="px-3 py-2 font-medium">{{ $p->kode }}</td>
                <td class="px-3 py-2">{{ $p->tanggal->format('d/m/Y') }}</td>
                <td class="px-3 py-2">{{ $p->kasir->name }}</td>
                <td class="px-3 py-2">@include('partials.status', ['status' => $p->status])</td>
                <td class="px-3 py-2">{{ $rp($p->total) }}</td>
                <td class="px-3 py-2"><a href="{{ route('penjualan.show', $p) }}" class="text-blue-700">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-3 py-6 text-center text-stone-500">Tidak ada transaksi pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $penjualans->links() }}</div>
@endsection