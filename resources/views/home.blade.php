@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
@if ($featured)
    <section class="relative overflow-hidden rounded-3xl bg-tua text-white shadow-xl">
        @if ($featured->cover_image)
            <img src="{{ asset('storage/'.$featured->cover_image) }}" alt="" class="absolute inset-0 h-full w-full scale-110 object-cover opacity-25 blur-md">
        @endif
        <div class="relative grid items-center gap-8 p-6 md:grid-cols-2 md:p-12">
            <div>
                <span class="label bg-sage">★ GAME UNGGULAN</span>
                <h1 class="mt-4 font-judul text-5xl font-extrabold md:text-6xl">{{ $featured->title }}</h1>
                <p class="mt-4 text-lg text-garis">{{ Str::limit($featured->description, 150) }}</p>
                <div class="mt-4 flex gap-2"><span class="label bg-karamel">PC</span><span class="label bg-karamel">{{ $featured->category->name }}</span></div>
                <div class="mt-7 flex flex-wrap gap-3">
                    @if ($featured->status === 'rilis' && $featured->itch_url)
                        <a href="{{ route('game.open', [$featured, 'itch']) }}" target="_blank" class="btn !px-7 !py-3">▶ Mainkan Sekarang</a>
                    @endif
                    <a href="{{ route('game.show', $featured) }}" class="btn btn-putih !px-7 !py-3">Lihat Detail</a>
                </div>
            </div>
            <div class="rotate-2 rounded-2xl bg-white p-2 shadow-2xl transition duration-500 hover:rotate-0">@include('partials.cover', ['game' => $featured])</div>
        </div>
    </section>
@endif

<div class="mt-6 grid grid-cols-3 gap-4 text-center">
    @foreach (['Game' => $total, 'Siap dimainkan' => $siap, 'Kategori' => $categories->count()] as $nama => $angka)
        <div class="kartu"><p class="font-judul text-4xl font-bold text-karamel">{{ $angka }}</p><p class="text-sm">{{ $nama }}</p></div>
    @endforeach
</div>

<div class="mb-4 mt-12 flex items-end justify-between">
    <div><h2 class="judul">Game dari Studio Kami</h2><div class="garis-judul"></div></div>
    <a href="{{ route('catalog') }}" class="text-sm font-bold text-karamel">Lihat semua →</a>
</div>
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @forelse ($games as $game)
        @include('partials.card')
    @empty
        <p>Belum ada game.</p>
    @endforelse
</div>

<section class="mt-12">
    <h2 class="judul">Pilih Kategori</h2>
    <div class="garis-judul"></div>
    <div class="mt-5 flex flex-wrap gap-3">
        @foreach ($categories as $category)
            <a href="{{ route('catalog', ['kategori' => $category->slug]) }}" class="kartu angkat !px-6 font-bold">{{ $category->name }} <span class="label ml-2 bg-garis">{{ $category->games_count }}</span></a>
        @endforeach
    </div>
</section>

<section class="mt-12 rounded-3xl bg-sage p-8 text-white md:p-10">
    <h2 class="judul text-center">Cara Memainkan</h2>
    <div class="mt-6 grid gap-4 md:grid-cols-3">
        @foreach ([['Pilih game', 'Cari game yang kamu suka di katalog.'], ['Buka itch.io', 'Klik tombol Mainkan di halaman detail.'], ['Unduh dan main', 'Unduh dari itch.io, lalu mainkan di PC.']] as [$judul, $isi])
            <div class="rounded-2xl bg-white p-6 text-tua">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-karamel font-bold text-white">{{ $loop->iteration }}</span>
                <p class="mt-3 font-judul text-xl font-bold">{{ $judul }}</p>
                <p class="text-sm opacity-70">{{ $isi }}</p>
            </div>
        @endforeach
    </div>
</section>
@endsection