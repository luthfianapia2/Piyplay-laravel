<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\LinkClick;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        $games = $user->isAdmin()
            ? Game::with('category')->where('user_id', $user->id)->latest()->get()
            : collect();

        $riwayat = LinkClick::with('game')->where('user_id', $user->id)->latest()->take(8)->get();

        return view('profile', compact('user', 'games', 'riwayat'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => 'required|current_password',
            'password' => 'nullable|string|min:8|confirmed',
        ], ['current_password.current_password' => 'Kata sandi saat ini salah.']);

        $user->name = $data['name'];
        $user->email = $data['email'];

        // Kata sandi hanya diganti kalau kolomnya diisi
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}