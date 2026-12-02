<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'category_id', 'user_id', 'title', 'slug', 'description', 'cover_image',
        'itch_url', 'github_url', 'status', 'release_date',
    ];

    protected function casts(): array
    {
        return ['release_date' => 'date'];
    }

    // URL memakai slug, contoh: /game/escape-school
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function clicks()
    {
        return $this->hasMany(LinkClick::class);
    }

    // Pencarian judul, dipakai di katalog dan dashboard
    public function scopeSearch($query, ?string $keyword)
    {
        return $query->when($keyword, fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
    }
}