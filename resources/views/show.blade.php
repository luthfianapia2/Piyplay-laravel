@extends('layouts.app')
@section('title', $game->title)
@section('content')
<p class="text-sm opacity-70"><a href="{{ route('catalog') }}">Katalog</a> › {{ $game->title }}</p>
<div class="mt-4 grid items-start gap-6 lg:grid-cols-3">
    <div class="space-y-5 lg:col-span-2">
        <div class="rounded-2xl bg-tua p-3 shadow-xl">@include('partials.cover')</div>
        <div class="kartu !p-6">
            <h2 class="font-judul text-2xl font-bold">Tentang Game</h2>
            <p class="mt-3 whitespace-pre-line leading-relaxed">{{ $game->description }}</p>
        </div>
    </div>
    <div class="kartu !p-6 lg:sticky lg:top-28">
        <span class="label {{ $game->status === 'rilis' ? 'bg-sage text-white' : 'bg-garis' }}">{{ $game->status === 'rilis' ? 'SIAP MAIN' : 'SEGERA' }}</span>
        <h1 class="judul mt-3">{{ $game->title }}</h1>
        <div class="mt-6 grid gap-3">
            @if ($game->status === 'rilis')
                @if ($game->itch_url)
                    <a href="{{ route('game.open', [$game, 'itch']) }}" target="_blank" class="btn !py-3">▶ Mainkan di itch.io</a>
                @else
                    <span class="btn btn-terang !cursor-not-allowed !py-3">▶ Link itch.io segera tersedia</span>
                @endif
                @if ($game->github_url)
                    <a href="{{ route('game.open', [$game, 'github']) }}" target="_blank" class="btn btn-gelap !py-3">Lihat di GitHub</a>
                @endif
            @else
                <span class="btn btn-terang !cursor-default">Segera hadir</span>
            @endif
            <button type="button" data-salin class="btn btn-putih border border-garis">⧉ Bagikan link</button>
        </div>
        <dl class="mt-6 grid grid-cols-2 gap-y-3 border-t border-garis pt-5 text-sm">
            <dt class="opacity-70">Genre</dt><dd class="text-right font-bold">{{ $game->category->name }}</dd>
            <dt class="opacity-70">Platform</dt><dd class="text-right font-bold">PC</dd>
            <dt class="opacity-70">Tanggal rilis</dt><dd class="text-right font-bold">{{ $game->release_date?->format('d-m-Y') ?? '-' }}</dd>
            <dt class="opacity-70">Link dibuka</dt><dd class="text-right font-bold">{{ $game->clicks_count }} kali</dd>
        </dl>
    </div>
</div>

@if ($lainnya->isNotEmpty())
    <h2 class="judul mt-12">Game Lainnya</h2>
    <div class="garis-judul"></div>
    <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($lainnya as $game)
            @include('partials.card')
        @endforeach
    </div>
@endif
@endsection