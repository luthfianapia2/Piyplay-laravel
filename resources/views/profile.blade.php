@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<section class="flex flex-wrap items-center gap-6 rounded-3xl bg-tua p-8 text-white shadow-xl">
    <span class="flex h-24 w-24 items-center justify-center rounded-full border-4 border-white bg-sage font-judul text-5xl font-bold">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
    <div class="min-w-0">
        <h1 class="font-judul text-4xl font-extrabold">{{ $user->name }}</h1>
        <p class="break-all text-garis">{{ $user->email }}</p>
        <span class="label mt-2 bg-karamel">{{ $user->isAdmin() ? 'Admin Studio' : 'Pengunjung' }}</span>
        <span class="label mt-2 bg-white/10">Bergabung {{ $user->created_at->format('d-m-Y') }}</span>
    </div>
</section>

<div class="mt-6 grid items-start gap-6 lg:grid-cols-2">
    <form method="POST" action="{{ route('profile.update') }}" class="kartu space-y-4 !p-6">
        @csrf @method('PUT')
        <h2 class="font-judul text-2xl font-bold">Ubah Profil</h2>
        <label class="block text-sm font-bold">Nama<input name="name" value="{{ old('name', $user->name) }}" class="input" required></label>
        <label class="block text-sm font-bold">Email<input type="email" name="email" value="{{ old('email', $user->email) }}" class="input" required></label>
        <label class="block text-sm font-bold">Kata sandi saat ini (wajib)<input type="password" name="current_password" class="input" required></label>
        <label class="block text-sm font-bold">Kata sandi baru (boleh kosong)<input type="password" name="password" class="input"></label>
        <label class="block text-sm font-bold">Konfirmasi kata sandi baru<input type="password" name="password_confirmation" class="input"></label>
        <button class="btn w-full !py-3">Simpan Perubahan</button>
    </form>

    <div class="space-y-6">
        @if ($user->isAdmin())
            <div class="kartu !p-6">
                <h2 class="font-judul text-2xl font-bold">Game yang Kamu Kelola ({{ $games->count() }})</h2>
                @forelse ($games as $game)
                    <a href="{{ route('admin.games.edit', $game) }}" class="mt-3 flex justify-between gap-3 rounded-lg bg-latar p-3 hover:bg-garis">
                        <b>{{ $game->title }}</b><span class="text-sm">{{ $game->category->name }}</span>
                    </a>
                @empty
                    <p class="mt-3 text-sm opacity-70">Belum ada game.</p>
                @endforelse
            </div>
        @else
            <div class="kartu !p-6">
                <h2 class="font-judul text-2xl font-bold">Riwayat Game Dibuka</h2>
                @forelse ($riwayat as $klik)
                    <a href="{{ route('game.show', $klik->game) }}" class="mt-3 flex justify-between gap-3 rounded-lg bg-latar p-3 hover:bg-garis">
                        <b>{{ $klik->game->title }}</b>
                        <span class="text-sm">{{ $klik->platform === 'itch' ? 'itch.io' : 'GitHub' }} • {{ $klik->created_at->diffForHumans() }}</span>
                    </a>
                @empty
                    <p class="mt-3 text-sm opacity-70">Belum ada. Yuk, jelajahi katalog.</p>
                    <a href="{{ route('catalog') }}" class="btn mt-3">Buka Katalog</a>
                @endforelse
            </div>
        @endif
    </div>
</div>
@endsection