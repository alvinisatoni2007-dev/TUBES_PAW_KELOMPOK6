@extends('layouts.app')
@section('title', isset($penjualan) ? 'Edit Transaksi' : 'Transaksi Baru')

@section('content')
@php
    $edit = isset($penjualan);
    $lama = $edit ? $penjualan->items->keyBy('menu_id') : collect();
@endphp
<h1 class="mb-4 text-2xl font-semibold">{{ $edit ? 'Edit '.$penjualan->kode : 'Transaksi Baru' }}</h1>

<form method="POST" action="{{ $edit ? route('penjualan.update', $penjualan) : route('penjualan.store') }}" data-qty-form
      class="mt-2 max-w-2xl space-y-4 rounded-lg border border-stone-200 bg-white p-5">
    @csrf
    @if ($edit) @method('PUT') @endif
    @error('items') <p role="alert" class="text-sm text-red-600">{{ $message }}</p> @enderror
    @error('status') <p role="alert" class="text-sm text-red-600">{{ $message }}</p> @enderror
    @if ($edit)
    <p class="text-sm">Tanggal {{ $penjualan->tanggal->format('d/m/Y') }}</p>
    @else
    <div>
        <label for="tanggal" class="block text-sm">Tanggal</label>
        <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
               class="rounded border border-stone-300 px-3 py-2" required>
        @error('tanggal') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    @endif

    <div>
        <h2 class="mb-2">Pilih menu</h2>
        <div class="space-y-1">
            @forelse ($menus as $m)
                @php $harga = (float) ($lama[$m->id]->harga_satuan ?? $m->harga_jual); @endphp
                <div class="qty-row" data-qty-row data-harga="{{ $harga }}">
                    <label for="qty_{{ $m->id }}" class="flex-1 text-sm">
                        {{ $m->nama }}
                        <span class="block font-normal text-stone-500">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                    </label>
                    <div class="stepper">
                        <button type="button" class="step-btn" data-step="-1" aria-label="Kurangi {{ $m->nama }}">&minus;</button>
                        <input id="qty_{{ $m->id }}" name="qty[{{ $m->id }}]" type="number" min="0" max="999" step="1"
                               inputmode="numeric" value="{{ old('qty.'.$m->id, $lama[$m->id]->qty ?? 0) }}" class="px-2 py-2">
                        <button type="button" class="step-btn" data-step="1" aria-label="Tambah {{ $m->nama }}">+</button>
                    </div>
                    @error('qty.'.$m->id) <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            @empty
                <p class="text-sm text-red-600">Belum ada menu aktif. Minta Pemilik menambahkan menu.</p>
            @endforelse
        </div>
        @error('qty') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="total-bar" aria-live="polite">
        <span><span data-items>0</span> item</span>
        <strong data-total>Rp 0</strong>
    </div>

    <p class="text-sm text-stone-500">Transaksi berstatus <strong>Diproses</strong>. Stok baru berkurang saat Anda menekan Selesaikan.</p>

    <div class="flex gap-3">
        <button class="bg-stone-900 px-4 py-2">{{ $edit ? 'Simpan perubahan' : 'Simpan transaksi' }}</button>
        <a href="{{ $edit ? route('penjualan.show', $penjualan) : route('penjualan.index') }}" class="border border-stone-300 px-4 py-2">Batal</a>
    </div>
</form>
@endsection