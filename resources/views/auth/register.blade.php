@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="mx-auto mt-12 max-w-sm">
    @include('partials.brand', ['kelas' => 'brand-besar'])
    <p class="mt-2 text-center text-sm text-stone-500">Sistem HPP dan BEP untuk WanMoein Coffee</p>

    <div class="mt-6 rounded-lg border border-stone-200 bg-white p-6 shadow-sm">
        <h1 class="mb-4 text-xl font-semibold">Daftar akun staf</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" autofocus
                       class="mt-1 w-full rounded border border-stone-300 px-3 py-2">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="150"
                       class="mt-1 w-full rounded border border-stone-300 px-3 py-2">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium">Password (minimal 8 karakter)</label>
                <input id="password" name="password" type="password" required minlength="8"
                       class="mt-1 w-full rounded border border-stone-300 px-3 py-2">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium">Ulangi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
                       class="mt-1 w-full rounded border border-stone-300 px-3 py-2">
            </div>
            <button class="w-full rounded bg-stone-900 px-4 py-2 text-white hover:bg-stone-700">Daftar</button>
        </form>

        <p class="mt-4 text-center text-sm text-stone-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-700">Masuk</a>
        </p>
    </div>
</div>
@endsection
