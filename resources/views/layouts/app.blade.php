<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WanMoein') · WanMoein</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-900">
@php
    $owner = auth()->check() && auth()->user()->isOwner();
    $menu = [
        ['dashboard', 'Dashboard', 'dashboard', true],
        ['penjualan.index', 'Transaksi', 'penjualan.*', true],
        ['bahan-baku.index', 'Bahan baku', 'bahan-baku.*', true],
        ['menu.index', 'Menu & resep', 'menu.*', $owner],
        ['pembelian.index', 'Belanja bahan', 'pembelian.*', $owner],
        ['biaya-tetap.index', 'Biaya tetap', 'biaya-tetap.*', $owner],
        ['laporan.penjualan', 'Lap. penjualan', 'laporan.penjualan', $owner],
        ['laporan.stok', 'Lap. stok', 'laporan.stok', $owner],
        ['laporan.hpp', 'Lap. HPP & BEP', 'laporan.hpp', $owner],
        ['pengguna.index', 'Pengguna', 'pengguna.*', $owner],
    ];
@endphp

@auth
    {{-- Sidebar (desktop) / dock bawah (di bawah 1024px) --}}
    <aside class="app-nav">
        <div class="app-brand">WanMoein</div>
        <nav class="app-menu" aria-label="Menu utama">
            @foreach ($menu as [$rute, $label, $pola, $tampil])
                @if ($tampil)
                    <a href="{{ route($rute) }}"
                       class="app-link {{ request()->routeIs($pola) ? 'aktif' : '' }}"
                       @if (request()->routeIs($pola)) aria-current="page" @endif>{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <div class="app-user">
            <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
            <p class="mb-2 text-xs text-stone-500">{{ $owner ? 'Pemilik' : 'Staf' }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded border border-stone-300 bg-white px-3 py-1.5 text-sm hover:bg-stone-100">Keluar</button>
            </form>
        </div>
    </aside>
@endauth

<main class="@auth app-main @else mx-auto max-w-md p-6 @endauth">
    @if (session('status'))
        <div role="status" class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div role="alert" class="mb-4 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>