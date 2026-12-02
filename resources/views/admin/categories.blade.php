@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<h1 class="judul">Kelola Kategori</h1>
<p class="text-sm opacity-70">Kelompokkan game supaya mudah dicari</p>
<div class="garis-judul"></div>

<form method="POST" action="{{ route('admin.categories.store') }}" class="kartu mt-6 flex flex-wrap items-end gap-3 !p-5">
    @csrf
    <label class="min-w-0 flex-1 text-sm font-bold">Kategori baru<input name="name" placeholder="Contoh: Horor" maxlength="100" class="input" required></label>
    <button type="submit" class="btn !py-3">+ Tambah Kategori</button>
</form>

<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($categories as $category)
        <div class="kartu angkat overflow-hidden !p-0">
            <div class="flex items-center justify-between p-5 text-white {{ ['bg-karamel', 'bg-sage', 'bg-tua'][$loop->index % 3] }}">
                <p class="font-judul text-2xl font-bold">{{ $category->name }}</p>
                <span class="label bg-white text-tua">{{ $category->games_count }} game</span>
            </div>
            <div class="flex gap-2 p-4">
                <button type="button" class="btn btn-terang flex-1" onclick="document.getElementById('ubah-{{ $category->id }}').showModal()">✎ Ubah</button>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-merah w-full">Hapus</button>
                </form>
            </div>
        </div>

        <dialog id="ubah-{{ $category->id }}" class="m-auto w-[90%] max-w-md rounded-2xl p-6 text-tua backdrop:bg-black/60">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf @method('PUT')
                <p class="font-judul text-2xl font-bold">Ubah Kategori</p>
                <label class="mt-4 block text-sm font-bold">Nama kategori<input name="name" value="{{ $category->name }}" maxlength="100" class="input" required></label>
                <div class="mt-5 flex justify-end gap-3">
                    <button type="button" class="btn btn-terang" onclick="this.closest('dialog').close()">Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </dialog>
    @empty
        <p>Belum ada kategori.</p>
    @endforelse
</div>
@endsection