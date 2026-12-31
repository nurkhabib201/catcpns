<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing($request, null);
    }

    public function category(Request $request, string $slug): View
    {
        $category = ArticleCategory::active()->where('slug', $slug)->firstOrFail();

        return $this->listing($request, $category);
    }

    private function listing(Request $request, ?ArticleCategory $category): View
    {
        $q = trim((string) $request->query('q', ''));

        $articles = Article::published()
            ->with(['category', 'author'])
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(fn ($sub) => $sub
                    ->where('title', 'like', "%{$q}%")
                    ->orWhere('excerpt', 'like', "%{$q}%")
                    ->orWhere('body', 'like', "%{$q}%"));
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $featured = Article::published()->with(['category', 'author'])
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->where('is_featured', true)
            ->latest('published_at')
            ->first()
            ?? Article::published()->with(['category', 'author'])
                ->when($category, fn ($query) => $query->where('category_id', $category->id))
                ->latest('published_at')->first();

        $categories = ArticleCategory::active()->ordered()
            ->withCount(['articles as published_count' => fn ($query) => $query->published()])
            ->get();

        $latest = Article::published()->with('category')->latest('published_at')->take(5)->get();
        $popular = Article::published()->with('category')->orderByDesc('views')->latest('published_at')->take(5)->get();

        return view('articles.index', compact('articles', 'featured', 'categories', 'latest', 'popular', 'category', 'q'));
    }

    public function show(string $slug): View
    {
        $article = Article::published()->with(['category', 'author'])
            ->where('slug', $slug)->firstOrFail();

        $article->increment('views');

        $related = Article::published()->with('category')
            ->where('category_id', $article->category_id)
            ->whereKeyNot($article->id)
            ->latest('published_at')->take(3)->get();

        if ($related->count() < 3) {
            $related = $related->concat(
                Article::published()->with('category')
                    ->whereKeyNot($article->id)
                    ->whereNotIn('id', $related->pluck('id'))
                    ->latest('published_at')->take(3 - $related->count())->get()
            );
        }

        $categories = ArticleCategory::active()->ordered()
            ->withCount(['articles as published_count' => fn ($query) => $query->published()])
            ->get();
        $latest = Article::published()->with('category')->whereKeyNot($article->id)
            ->latest('published_at')->take(5)->get();

        return view('articles.show', compact('article', 'related', 'categories', 'latest'));
    }

    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('landing'), 'lastmod' => now()->toAtomString(), 'priority' => '1.0'],
            ['loc' => route('articles.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
        ];

        if (Schema::hasTable('articles')) {
            foreach (Article::published()->latest('published_at')->get() as $article) {
                $urls[] = [
                    'loc' => route('articles.show', $article->slug),
                    'lastmod' => ($article->updated_at ?? $article->published_at)->toAtomString(),
                    'priority' => '0.8',
                ];
            }
        }
        if (Schema::hasTable('article_categories')) {
            foreach (ArticleCategory::active()->ordered()->get() as $category) {
                $urls[] = [
                    'loc' => route('articles.category', $category->slug),
                    'lastmod' => ($category->updated_at ?? now())->toAtomString(),
                    'priority' => '0.6',
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc><lastmod>'.$url['lastmod']
                .'</lastmod><priority>'.$url['priority'].'</priority></url>'."\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
