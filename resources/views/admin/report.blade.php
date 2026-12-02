@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="flex items-center justify-between">
    <div>
        <h1 class="judul">Laporan</h1>
        <p class="text-sm opacity-70">Pantau performa game</p>
        <div class="garis-judul"></div>
    </div>
    <button onclick="window.print()" class="btn print:hidden">Cetak / PDF</button>
</div>
@include('partials.stats')
<div class="kartu overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr class="bg-tua text-white"><th class="rounded-l-lg p-3">Game</th><th class="p-3">Kategori</th><th class="p-3">Status</th><th class="p-3">Klik itch.io</th><th class="rounded-r-lg p-3">Klik GitHub</th></tr></thead>
        <tbody>
        @foreach ($games as $game)
            <tr class="even:bg-latar">
                <td class="p-3 font-bold">{{ $game->title }}</td>
                <td class="p-3">{{ $game->category->name }}</td>
                <td class="p-3">{{ $game->status === 'rilis' ? 'Rilis' : 'Segera hadir' }}</td>
                <td class="p-3">{{ $game->itch_count }}</td>
                <td class="p-3">{{ $game->github_count }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@php
    $klik = ['itch.io' => $games->sum('itch_count'), 'GitHub' => $games->sum('github_count')];
    $terbesar = max(1, ...array_values($klik));
@endphp
<div class="kartu mt-5 space-y-3">
    <p class="font-judul text-xl font-bold">Perbandingan klik</p>
    @foreach ($klik as $nama => $jumlah)
        <div class="flex items-center gap-3 text-sm">
            <span class="w-16">{{ $nama }}</span>
            <div class="h-3 flex-1 rounded-full bg-latar">
                <div class="h-3 rounded-full {{ $loop->first ? 'bg-karamel' : 'bg-sage' }}" style="width: {{ $jumlah / $terbesar * 100 }}%"></div>
            </div>
            <b class="w-10 text-right">{{ $jumlah }}</b>
        </div>
    @endforeach
</div>
@endsection