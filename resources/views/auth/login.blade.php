@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="kartu grid gap-8 md:grid-cols-2">
    @include('partials.auth-panel')
    <form method="POST" action="{{ route('login') }}" class="mx-auto w-full max-w-md self-center space-y-4 py-8">
        @csrf
        <div class="text-center">
            <h1 class="judul">Selamat Datang!</h1>
            <p class="text-sm opacity-70">Isi data di bawah ini</p>
        </div>
        <label class="block text-sm font-bold">Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="input" required></label>
        <label class="block text-sm font-bold">Kata sandi<input type="password" name="password" placeholder="••••••••" class="input" required></label>
        <button class="btn w-full !py-3">Login</button>
        <p class="text-center text-sm">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-karamel">Daftar</a></p>
    </form>
</div>
@endsection