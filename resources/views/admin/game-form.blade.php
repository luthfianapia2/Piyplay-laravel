@extends('layouts.app')
@section('title', 'Form Game')
@section('content')
<h1 class="judul mb-5">{{ $game->exists ? 'Ubah' : 'Tambah' }} Data Game</h1>
<div class="grid items-start gap-6 lg:grid-cols-3">
    <form method="POST" enctype="multipart/form-data" class="kartu grid gap-4 !p-6 md:grid-cols-2 lg:col-span-2"
          action="{{ $game->exists ? route('admin.games.update', $game) : route('admin.games.store') }}">
        @csrf
        @if ($game->exists) @method('PUT') @endif
        <label class="text-sm font-bold">Judul game<input name="title" value="{{ old('title', $game->title) }}" class="input" required></label>
        <label class="text-sm font-bold">Kategori
            <select name="category_id" class="input" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $game->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-bold">Link itch.io<input type="url" name="itch_url" value="{{ old('itch_url', $game->itch_url) }}" placeholder="https://namakalian.itch.io/judul" class="input"></label>
        <label class="text-sm font-bold">Link GitHub<input type="url" name="github_url" value="{{ old('github_url', $game->github_url) }}" placeholder="https://github.com/..." class="input"></label>
        <label class="text-sm font-bold">Status
            <select name="status" class="input">
                <option value="rilis" @selected(old('status', $game->status) === 'rilis')>Rilis</option>
                <option value="segera" @selected(old('status', $game->status) === 'segera')>Segera hadir</option>
            </select>
        </label>
        <label class="text-sm font-bold">Tanggal rilis<input type="date" name="release_date" value="{{ old('release_date', $game->release_date?->format('Y-m-d')) }}" class="input"></label>
        <label class="text-sm font-bold md:col-span-2">Deskripsi<textarea name="description" rows="5" placeholder="Tulis cerita dan cara bermain" class="input" required>{{ old('description', $game->description) }}</textarea></label>
        <label class="text-sm font-bold md:col-span-2">Gambar cover (JPG/PNG/WEBP, maks 2 MB)
            <input type="file" name="cover_image" accept="image/*" class="input !border-dashed !border-karamel !bg-latar !py-8 text-center">
        </label>
        <div class="flex justify-end gap-3 md:col-span-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-terang">Batal</a>
            <button class="btn">Simpan</button>
        </div>
    </form>
    <div class="space-y-5">
        <div class="kartu">
            <p class="mb-3 font-judul text-xl font-bold">Cover Saat Ini</p>
            @include('partials.cover')
            <p class="mt-3 font-judul text-lg font-bold">{{ $game->title ?? 'Judul game' }}</p>
        </div>
        <div class="rounded-xl bg-tua p-5 text-sm text-white">
            <p class="mb-2 font-judul text-xl font-bold text-sage">Tips</p>
            <ul class="list-disc space-y-1 pl-4">
                <li>Pakai cover yang jelas dan terang</li>
                <li>Tulis deskripsi singkat dan menarik</li>
                <li>Cek lagi link itch.io sebelum simpan</li>
            </ul>
        </div>
    </div>
</div>
@endsection