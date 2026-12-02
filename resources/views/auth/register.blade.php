@extends('layouts.app')
@section('title', 'Registrasi')
@section('content')
<div class="kartu grid gap-8 md:grid-cols-2">
    @include('partials.auth-panel')
    <form method="POST" action="{{ route('register') }}" class="mx-auto w-full max-w-md self-center space-y-4 py-8">
        @csrf
        <div class="text-center">
            <h1 class="judul">Buat Akun</h1>
            <p class="text-sm opacity-70">Isi data di bawah ini</p>
        </div>
        <label class="block text-sm font-bold">Nama<input name="name" value="{{ old('name') }}" placeholder="Nama lengkap" class="input" required></label>
        <label class="block text-sm font-bold">Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="input" required></label>
        <label class="block text-sm font-bold">Kata sandi<input type="password" name="password" placeholder="Minimal 8 karakter" class="input" required></label>
        <label class="block text-sm font-bold">Konfirmasi kata sandi<input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" class="input" required></label>
        <button class="btn w-full !py-3">Daftar</button>
        <p class="text-center text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-karamel">Login</a></p>
    </form>
</div>
@endsection