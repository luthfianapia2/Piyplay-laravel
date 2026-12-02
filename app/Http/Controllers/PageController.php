<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $games = Game::with('category')->orderByRaw("status = 'rilis' desc")->latest()->take(4)->get();
        $featured = $games->first();
        $categories = Category::withCount('games')->orderBy('name')->get();
        $total = Game::count();
        $siap = Game::where('status', 'rilis')->count();

        return view('home', compact('games', 'featured', 'categories', 'total', 'siap'));
    }

    public function catalog(Request $request)
    {
        $query = Game::with('category')
            ->withCount('clicks')
            ->search($request->query('q'))
            ->when($request->query('kategori'), function ($q, $slug) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug));
            });

        match ($request->query('urut')) {
            'az' => $query->orderBy('title'),
            'populer' => $query->orderByDesc('clicks_count'),
            default => $query->latest(),
        };

        $games = $query->get();
        $categories = Category::orderBy('name')->get();

        return view('catalog', compact('games', 'categories'));
    }

    public function show(Game $game)
    {
        $game->loadCount('clicks');
        $lainnya = Game::with('category')->whereKeyNot($game->id)
            ->orderByRaw('category_id = ? desc', [$game->category_id])
            ->take(4)->get();

        return view('show', compact('game', 'lainnya'));
    }

    // Catat klik lalu arahkan ke itch.io atau GitHub
    public function open(Request $request, Game $game, string $platform)
    {
        $url = match ($platform) {
            'itch' => $game->itch_url,
            'github' => $game->github_url,
            default => null,
        };

        abort_if($game->status !== 'rilis' || ! $url, 404);

        $game->clicks()->create(['user_id' => $request->user()?->id, 'platform' => $platform]);

        return redirect()->away($url);
    }
}