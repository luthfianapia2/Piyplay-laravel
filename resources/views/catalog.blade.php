@extends('layouts.app')
@section('title', 'Katalog')
@section('content')
<section class="rounded-3xl bg-tua p-8 text-white">
    <h1 class="font-judul text-4xl font-extrabold">Katalog Game</h1>
    <p class="text-garis">Temukan game buatan studio kami</p>
    <form method="GET" class="mt-5 flex flex-wrap gap-3 text-tua">
        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="⌕  Cari judul game..." class="input !mt-0 min-w-0 flex-1 !py-3">
        <select name="urut" onchange="this.form.submit()" class="input !mt-0 !w-auto">
            <option value="">Terbaru</option>
            <option value="az" @selected(request('urut') === 'az')>Judul A-Z</option>
            <option value="populer" @selected(request('urut') === 'populer')>Terpopuler</option>
        </select>
        <button class="btn !px-10">Cari</button>
    </form>
</section>

<div class="mt-6 flex flex-wrap gap-3">
    <a href="{{ route('catalog', request()->only('q', 'urut')) }}" class="btn !rounded-full {{ request('kategori') ? 'btn-putih' : '' }}">Semua</a>
    @foreach ($categories as $category)
        <a href="{{ route('catalog', array_merge(request()->only('q', 'urut'), ['kategori' => $category->slug])) }}" class="btn !rounded-full {{ request('kategori') === $category->slug ? '' : 'btn-putih' }}">{{ $category->name }}</a>
    @endforeach
</div>

<p class="mt-6 text-sm opacity-70">Menampilkan {{ $games->count() }} game</p>
<div class="mt-3 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @forelse ($games as $game)
        @include('partials.card')
    @empty
        <div class="kartu col-span-full py-12 text-center">
            <p class="font-judul text-2xl font-bold">Game tidak ditemukan</p>
            <a href="{{ route('catalog') }}" class="btn mt-4">Tampilkan semua</a>
        </div>
    @endforelse
</div>
@endsection