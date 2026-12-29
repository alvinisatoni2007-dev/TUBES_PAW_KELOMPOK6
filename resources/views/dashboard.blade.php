@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $owner = auth()->user()->isOwner();
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
@endphp

<header class="hero">
    <h1>Halo, <em>{{ auth()->user()->name }}</em></h1>
    <span class="stiker" aria-hidden="true">ngopi<br>dulu!</span>
    <span class="biji" aria-hidden="true"></span>
    <p>{{ now()->translatedFormat('l, d F Y') }}</p>
</header>

{{-- ===== Hari ini (semua peran). Angka keuangan hanya tampil untuk Pemilik ===== --}}
<section class="mb-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan hari ini">
    @if ($owner)
        <div class="rounded-lg border border-stone-200 bg-white p-4">
            <p class="text-sm text-stone-500">Omzet hari ini</p>
            <p class="text-xl font-semibold">{{ $rp($hariIni['omzet']) }}</p>
        </div>
        <div class="rounded-lg border border-stone-200 bg-white p-4">
            <p class="text-sm text-stone-500">Laba kotor hari ini</p>
            <p class="text-xl font-semibold">{{ $rp($hariIni['laba']) }}</p>
        </div>
    @endif
    <div class="rounded-lg border border-stone-200 bg-white p-4">
        <p class="text-sm text-stone-500">Transaksi selesai hari ini</p>
        <p class="text-xl font-semibold">{{ $hariIni['transaksi'] }}</p>
    </div>
    <a href="{{ route('penjualan.index', ['status' => 'diproses']) }}" class="rounded-lg border border-stone-200 bg-white p-4 hover:bg-stone-50">
        <p class="text-sm text-stone-500">Menunggu diselesaikan</p>
        <p class="text-xl font-semibold">{{ $diproses }}</p>
    </a>
</section>

{{-- ===== Stok menipis (semua peran) ===== --}}
<section class="mb-6 rounded-lg border border-stone-200 bg-white p-5">
    <div class="mb-3 flex items-center justify-between">
        <h2 class="text-lg font-semibold">Stok menipis</h2>
        <a href="{{ route('bahan-baku.index') }}" class="text-sm text-blue-700">Lihat bahan baku</a>
    </div>
    @forelse ($stokMenipis as $b)
        <div class="flex items-center justify-between border-t py-2 text-sm first:border-t-0">
            <span class="font-medium">{{ $b->nama }}</span>
            <span class="text-red-700">sisa {{ rtrim(rtrim(number_format($b->stok, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}
                (minimum {{ rtrim(rtrim(number_format($b->stok_minimum, 2, ',', '.'), '0'), ',') }})</span>
        </div>
    @empty
        <p class="text-sm text-stone-500">Semua stok masih di atas batas minimum.</p>
    @endforelse
</section>

{{-- ===== Khusus Pemilik: keuangan bulan ini, BEP, HPP, riwayat harga ===== --}}
@if ($owner)
    @php
        $persen = $biayaTetap > 0 ? max(0, min(100, (int) round($bulan['laba'] / $biayaTetap * 100))) : 0;
    @endphp

    <section class="mb-6 rounded-lg border border-stone-200 bg-white p-5">
        <h2 class="mb-3 text-lg font-semibold">Bulan ini ({{ now()->translatedFormat('F Y') }})</h2>
        <div class="mb-4 grid gap-3 sm:grid-cols-3">
            <div><p class="text-sm text-stone-500">Omzet</p><p class="text-lg font-semibold">{{ $rp($bulan['omzet']) }}</p></div>
            <div><p class="text-sm text-stone-500">Laba kotor</p><p class="text-lg font-semibold">{{ $rp($bulan['laba']) }}</p></div>
            <div><p class="text-sm text-stone-500">Transaksi selesai</p><p class="text-lg font-semibold">{{ $bulan['transaksi'] }}</p></div>
        </div>

        <p class="mb-1 text-sm">
            Biaya tetap per bulan: <strong>{{ $rp($biayaTetap) }}</strong>
        </p>
        <div class="mb-2 h-3 overflow-hidden rounded bg-stone-200" role="progressbar"
             aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres menuju BEP">
            <div class="h-3 rounded {{ $bepTercapai ? 'bg-green-600' : 'bg-amber-500' }}" style="width: {{ $persen }}%"></div>
        </div>
        @if ($biayaTetap <= 0)
            <p class="text-sm text-stone-600">Belum ada biaya tetap tercatat, BEP belum bisa dihitung.</p>
        @elseif ($bepTercapai)
            <p class="text-sm font-medium text-green-700">BEP bulan ini sudah tercapai ({{ $persen }}%).</p>
        @else
            <p class="text-sm text-amber-800">Belum BEP ({{ $persen }}%). Masih kurang laba kotor {{ $rp($sisaKeBep) }}.</p>
        @endif
    </section>

    <section class="mb-6 rounded-lg border border-stone-200 bg-white p-5">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-lg font-semibold">HPP dan BEP per menu</h2>
            <a href="{{ route('laporan.hpp') }}" class="text-sm text-blue-700">Laporan lengkap</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-100 text-left">
                    <tr><th class="px-3 py-2">Menu</th><th class="px-3 py-2">HPP</th><th class="px-3 py-2">Margin</th><th class="px-3 py-2">BEP (unit/bulan)</th></tr>
                </thead>
                <tbody>
                @forelse ($hppMenu as $r)
                    <tr class="border-t">
                        <td class="px-3 py-2 font-medium">{{ $r['menu'] }}</td>
                        <td class="px-3 py-2">{{ $rp($r['hpp']) }}</td>
                        <td class="px-3 py-2 {{ $r['margin'] <= 0 ? 'text-red-700' : '' }}">{{ $rp($r['margin']) }}</td>
                        <td class="px-3 py-2">{{ $r['bep_unit'] !== null ? number_format($r['bep_unit'], 0, ',', '.') : 'Tidak tercapai' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-6 text-center text-stone-500">Belum ada menu aktif.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mb-6 rounded-lg border border-stone-200 bg-white p-5">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-lg font-semibold">Perubahan harga bahan terakhir</h2>
            <a href="{{ route('pembelian.index') }}" class="text-sm text-blue-700">Belanja bahan</a>
        </div>
        @forelse ($logHarga as $l)
            <div class="flex flex-wrap items-center justify-between gap-2 border-t py-2 text-sm first:border-t-0">
                <span class="font-medium">{{ $l->bahanBaku->nama }}</span>
                <span class="{{ $l->harga_baru > $l->harga_lama ? 'text-red-700' : 'text-green-700' }}">
                    {{ $rp($l->harga_lama) }} &rarr; {{ $rp($l->harga_baru) }}
                </span>
                <span class="text-stone-500">{{ $l->created_at->format('d/m/Y H:i') }}</span>
            </div>
        @empty
            <p class="text-sm text-stone-500">Belum ada perubahan harga bahan.</p>
        @endforelse
    </section>
@endif
@endsection