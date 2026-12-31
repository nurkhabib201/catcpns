<?php

namespace App\Http\Controllers;

use App\Models\ArticleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminArticleCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ArticleCategory::ordered()->withCount('articles')->get();

        return view('admin.articles.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.articles.categories.form', [
            'category' => new ArticleCategory(['is_active' => true, 'color' => '#7c3aed', 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = ArticleCategory::uniqueSlug($data['slug'] ?: $data['name']);
        ArticleCategory::create($data);

        return redirect()->route('admin.articles.categories.index')
            ->with('success', 'Kategori artikel berhasil dibuat.');
    }

    public function edit(ArticleCategory $category): View
    {
        return view('admin.articles.categories.form', compact('category'));
    }

    public function update(Request $request, ArticleCategory $category): RedirectResponse
    {
        $data = $this->validated($request, $category);
        $data['slug'] = ArticleCategory::uniqueSlug($data['slug'] ?: $data['name'], $category->id);
        $category->update($data);

        return redirect()->route('admin.articles.categories.index')
            ->with('success', 'Kategori artikel berhasil diperbarui.');
    }

    public function destroy(ArticleCategory $category): RedirectResponse
    {
        if ($category->articles()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki artikel. Pindahkan atau hapus artikelnya terlebih dahulu.');
        }
        $category->delete();

        return redirect()->route('admin.articles.categories.index')
            ->with('success', 'Kategori artikel berhasil dihapus.');
    }

    private function validated(Request $request, ?ArticleCategory $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('article_categories', 'slug')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:20', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'nama kategori', 'slug' => 'slug', 'description' => 'deskripsi',
            'color' => 'warna', 'icon' => 'ikon', 'sort_order' => 'urutan',
        ]);

        $data['slug'] = isset($data['slug']) && $data['slug'] !== '' ? Str::slug($data['slug']) : null;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
