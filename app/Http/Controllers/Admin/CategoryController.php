<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('games')->orderBy('name')->get();

        return view('admin.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            ['name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')]],
            ['name.unique' => 'Nama kategori sudah ada.']
        );

        Category::create(['name' => $data['name'], 'slug' => $this->makeSlug($data['name'])]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate(
            ['name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)]],
            ['name.unique' => 'Nama kategori sudah ada.']
        );

        $category->update(['name' => $data['name'], 'slug' => $this->makeSlug($data['name'], $category->id)]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diubah.');
    }

    public function destroy(Category $category)
    {
        if ($category->games()->exists()) {
            return back()->withErrors(['name' => 'Kategori masih dipakai game, jadi belum bisa dihapus.']);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori dihapus.');
    }

    private function makeSlug(string $name, int $ignoreId = 0): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $n = 2;

        while (Category::where('slug', $slug)->where('id', '!=', $ignoreId)->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}