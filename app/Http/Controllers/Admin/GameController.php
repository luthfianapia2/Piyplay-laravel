<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\LinkClick;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GameController extends Controller
{
    // Dashboard: ringkasan + daftar game + pencarian
    public function index(Request $request)
    {
        $games = Game::with('category')->search($request->query('q'))->latest()->get();

        return view('admin.dashboard', ['games' => $games, 'stats' => $this->stats()]);
    }

    public function create()
    {
        return view('admin.game-form', ['game' => new Game, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $data['slug'] = $this->makeSlug($data['title']);

        Game::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Game berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        return view('admin.game-form', ['game' => $game, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Game $game)
    {
        $data = $this->validated($request);

        if ($data['title'] !== $game->title) {
            $data['slug'] = $this->makeSlug($data['title'], $game->id);
        }

        // Hapus cover lama kalau diganti
        if (isset($data['cover_image']) && $game->cover_image) {
            Storage::disk('public')->delete($game->cover_image);
        }

        $game->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Game berhasil diubah.');
    }

    public function destroy(Game $game)
    {
        if ($game->cover_image) {
            Storage::disk('public')->delete($game->cover_image);
        }

        $game->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Game berhasil dihapus.');
    }

    public function report()
    {
        $games = Game::with('category')->withCount([
            'clicks as itch_count' => fn ($q) => $q->where('platform', 'itch'),
            'clicks as github_count' => fn ($q) => $q->where('platform', 'github'),
        ])->orderBy('title')->get();

        return view('admin.report', ['games' => $games, 'stats' => $this->stats()]);
    }

    private function stats(): array
    {
        return [
            'Total Game' => Game::count(),
            'Kategori' => Category::count(),
            'Pengguna' => User::count(),
            'Klik Link' => LinkClick::count(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|max:5000',
            'itch_url' => 'nullable|url:http,https|max:255',
            'github_url' => 'nullable|url:http,https|max:255',
            'status' => 'required|in:rilis,segera',
            'release_date' => 'nullable|date',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        } else {
            unset($data['cover_image']);
        }

        return $data;
    }

    private function makeSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'game';
        $slug = $base;
        $n = 2;

        while (Game::where('slug', $slug)->where('id', '!=', $ignoreId ?? 0)->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}