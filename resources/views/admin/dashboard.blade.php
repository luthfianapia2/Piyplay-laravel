@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="judul">Halo, Admin!</h1>
        <p class="text-sm opacity-70">Ringkasan isi PiyPlay</p>
        <div class="garis-judul"></div>
    </div>
    <div class="flex flex-wrap gap-3">
        <form method="GET" class="flex gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="⌕  Cari judul game..." class="input !mt-0 !w-64">
            <button class="btn btn-gelap">Cari</button>
        </form>
        <a href="{{ route('admin.games.create') }}" class="btn">+ Tambah Game</a>
    </div>
</div>
@include('partials.stats')
<div class="kartu overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr class="bg-tua text-white"><th class="rounded-l-lg p-3">Game</th><th class="p-3">Kategori</th><th class="p-3">Status</th><th class="rounded-r-lg p-3">Aksi</th></tr></thead>
        <tbody>
        @forelse ($games as $game)
            <tr class="even:bg-latar">
                <td class="p-3 font-bold"><div class="flex items-center gap-3"><div class="w-16 shrink-0">@include('partials.cover', ['ratio' => 'h-10 !text-[0px]'])</div>{{ $game->title }}</div></td>
                <td class="p-3">{{ $game->category->name }}</td>
                <td class="p-3">{{ $game->status === 'rilis' ? 'Rilis' : 'Segera hadir' }}</td>
                <td class="p-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sage">Ubah</a>
                        <form method="POST" action="{{ route('admin.games.destroy', $game) }}" onsubmit="return confirm('Hapus game ini?')">
                            @csrf @method('DELETE')<button class="btn btn-merah">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-3">Game tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection