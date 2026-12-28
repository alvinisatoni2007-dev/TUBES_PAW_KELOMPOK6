@extends('layouts.app')
@section('title', 'Edit Belanja')

@section('content')
<h1 class="mb-4 text-2xl font-semibold">Edit Belanja: {{ $pembelian->bahanBaku->nama }}</h1>

<form method="POST" action="{{ route('pembelian.update', $pembelian) }}" class="max-w-lg space-y-4 rounded-lg border border-stone-200 bg-white p-5">
    @csrf @method('PUT')
    @include('partials.field', ['name' => 'tanggal', 'label' => 'Tanggal belanja', 'type' => 'date', 'value' => $pembelian->tanggal->toDateString()])
    @include('partials.field', ['name' => 'qty', 'label' => 'Jumlah dibeli ('.$pembelian->bahanBaku->satuan.')', 'type' => 'number', 'value' => (float) $pembelian->qty])
    @include('partials.field', ['name' => 'harga_satuan', 'label' => 'Harga per 1 '.$pembelian->bahanBaku->satuan.' (Rp)', 'type' => 'number', 'value' => (float) $pembelian->harga_satuan])

    <p class="text-sm text-stone-500">Stok disesuaikan otomatis. Salah pilih bahan? Hapus catatan ini lalu catat ulang.</p>

    <div class="flex gap-3">
        <button class="rounded bg-stone-900 px-4 py-2 text-white hover:bg-stone-700">Simpan perubahan</button>
        <a href="{{ route('pembelian.index') }}" class="rounded border border-stone-300 px-4 py-2">Batal</a>
    </div>
</form>
@endsection
