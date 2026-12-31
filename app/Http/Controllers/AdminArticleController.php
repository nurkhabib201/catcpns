<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::with(['category', 'author'])
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->query('category'), fn ($q, $v) => $q->where('category_id', $v))
            ->when(trim((string) $request->query('q', '')) !== '', function ($q) use ($request) {
                $term = trim((string) $request->query('q'));
                $q->where(fn ($sub) => $sub->where('title', 'like', "%{$term}%")
                    ->orWhere('excerpt', 'like', "%{$term}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = ArticleCategory::ordered()->get();

        return view('admin.articles.index', compact('articles', 'categories'));
    }

    public function create(): View
    {
        return view('admin.articles.form', [
            'article' => new Article(['status' => 'draft']),
            'categories' => ArticleCategory::ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['author_id'] = $request->user()->id;
        $data['slug'] = Article::uniqueSlug($data['slug'] ?: $data['title']);
        $data = $this->handleCover($request, $data, null);
        $data = $this->normalizePublishing($data);

        Article::create($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'categories' => ArticleCategory::ordered()->get(),
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validated($request, $article);
        $data['slug'] = Article::uniqueSlug($data['slug'] ?: $data['title'], $article->id);
        $data = $this->handleCover($request, $data, $article);
        $data = $this->normalizePublishing($data, $article);

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->cover_image) {
            Storage::disk('public')->delete($article->cover_image);
        }
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    public function togglePublish(Article $article): RedirectResponse
    {
        if ($article->status === 'published') {
            $article->update(['status' => 'draft']);
            $message = 'Artikel dikembalikan menjadi draft.';
        } else {
            $article->update([
                'status' => 'published',
                'published_at' => $article->published_at && $article->published_at->isPast()
                    ? $article->published_at : now(),
            ]);
            $message = 'Artikel berhasil diterbitkan.';
        }

        return back()->with('success', $message);
    }

    private function validated(Request $request, ?Article $article = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('articles', 'slug')->ignore($article?->id)],
            'category_id' => ['required', 'exists:article_categories,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_cover' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'is_featured' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ], [], [
            'title' => 'judul', 'slug' => 'slug', 'category_id' => 'kategori',
            'excerpt' => 'ringkasan', 'body' => 'isi artikel', 'cover_image' => 'gambar sampul',
            'status' => 'status', 'published_at' => 'tanggal terbit',
        ]);

        $data['slug'] = isset($data['slug']) && $data['slug'] !== '' ? Str::slug($data['slug']) : null;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['excerpt'] = $data['excerpt'] ?: Str::limit(strip_tags($data['body']), 180);

        return $data;
    }

    private function handleCover(Request $request, array $data, ?Article $article): array
    {
        unset($data['remove_cover']);
        if ($request->hasFile('cover_image')) {
            if ($article?->cover_image) {
                Storage::disk('public')->delete($article->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('articles', 'public');
        } elseif ($request->boolean('remove_cover')) {
            if ($article?->cover_image) {
                Storage::disk('public')->delete($article->cover_image);
            }
            $data['cover_image'] = null;
        } else {
            unset($data['cover_image']);
        }

        return $data;
    }

    private function normalizePublishing(array $data, ?Article $article = null): array
    {
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = $article?->published_at ?? now();
        }

        return $data;
    }
}
