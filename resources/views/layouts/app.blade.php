<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') · WanMoein Space</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Caveat:wght@600&display=swap" rel="stylesheet">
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
        <div class="app-brand">@include('partials.brand')</div>
        <nav class="app-menu" aria-label="Menu utama">
            @foreach ($menu as [$rute, $label, $pola, $tampil])
                @if ($tampil)
                    <a href="{{ route($rute) }}"
                       class="app-link {{ request()->routeIs($pola) ? 'aktif' : '' }}"
                       @if (request()->routeIs($pola)) aria-current="page" @endif>@include('partials.icon', ['name' => ['Dashboard' => 'dashboard', 'Transaksi' => 'receipt', 'Bahan baku' => 'stok', 'Menu & resep' => 'menu', 'Belanja bahan' => 'belanja', 'Biaya tetap' => 'wallet', 'Lap. penjualan' => 'chart', 'Lap. stok' => 'clipboard', 'Lap. HPP & BEP' => 'calculator', 'Pengguna' => 'users'][$label]])<span>{{ $label }}</span></a>
                @endif
            @endforeach
        </nav>
        <div class="app-user">
            <p class="app-user-nama">{{ auth()->user()->name }}</p>
            <p class="app-user-peran">{{ $owner ? 'Pemilik' : 'Staf' }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-keluar">@include('partials.icon', ['name' => 'logout'])<span>Keluar</span></button>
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