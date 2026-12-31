<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use DatabaseTransactions;

    private function makeCategory(array $overrides = []): ArticleCategory
    {
        return ArticleCategory::create(array_merge([
            'name' => 'Tips SKD',
            'slug' => 'tips-skd-'.uniqid(),
            'color' => '#7c3aed',
            'icon' => 'ti-bulb',
            'sort_order' => 1,
            'is_active' => true,
        ], $overrides));
    }

    private function makeArticle(ArticleCategory $category, array $overrides = []): Article
    {
        return Article::create(array_merge([
            'category_id' => $category->id,
            'title' => 'Artikel Uji '.uniqid(),
            'slug' => 'artikel-uji-'.uniqid(),
            'excerpt' => 'Ringkasan artikel uji.',
            'body' => "Paragraf pembuka.\n\n## Subjudul\n\n- Butir satu\n- Butir **dua**",
            'status' => 'published',
            'published_at' => now()->subHour(),
        ], $overrides));
    }

    public function test_public_only_sees_published_articles(): void
    {
        $category = $this->makeCategory();
        $published = $this->makeArticle($category, ['title' => 'Artikel Terbit Unik']);
        $this->makeArticle($category, ['title' => 'Artikel Draft Unik', 'status' => 'draft', 'published_at' => null]);
        $this->makeArticle($category, ['title' => 'Artikel Terjadwal Unik', 'published_at' => now()->addDay()]);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Artikel Terbit Unik')
            ->assertDontSee('Artikel Draft Unik')
            ->assertDontSee('Artikel Terjadwal Unik');

        $this->get('/artikel/kategori/'.$category->slug)
            ->assertOk()
            ->assertSee('Artikel Terbit Unik');

        $this->get('/artikel?q=Terbit+Unik')->assertOk()->assertSee('Artikel Terbit Unik');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('/artikel/'.$published->slug, false);
    }

    public function test_article_detail_increments_views_and_draft_is_404(): void
    {
        $category = $this->makeCategory();
        $published = $this->makeArticle($category, ['views' => 5]);
        $draft = $this->makeArticle($category, ['status' => 'draft', 'published_at' => null]);

        $this->get('/artikel/'.$published->slug)
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee('Subjudul');
        $this->assertSame(6, $published->fresh()->views);

        $this->get('/artikel/'.$draft->slug)->assertNotFound();
    }

    public function test_admin_can_crud_article_and_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/artikel/kategori', [
                'name' => 'Kategori Uji',
                'slug' => 'kategori-uji-'.uniqid(),
                'color' => '#16a34a',
                'icon' => 'ti-bulb',
                'sort_order' => 3,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.articles.categories.index'));

        $category = ArticleCategory::where('name', 'Kategori Uji')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/artikel', [
                'title' => 'Judul Dari Panel Admin',
                'category_id' => $category->id,
                'excerpt' => 'Ringkasan dari panel.',
                'body' => 'Isi artikel dari panel admin.',
                'status' => 'published',
                'is_featured' => 1,
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Judul Dari Panel Admin')->firstOrFail();
        $this->assertSame('judul-dari-panel-admin', $article->slug);
        $this->assertNotNull($article->published_at);
        $this->assertSame($admin->id, $article->author_id);

        $this->actingAs($admin)
            ->put('/admin/artikel/'.$article->slug, [
                'title' => 'Judul Diperbarui',
                'slug' => $article->slug,
                'category_id' => $category->id,
                'excerpt' => 'Ringkasan baru.',
                'body' => 'Isi baru.',
                'status' => 'draft',
            ])
            ->assertRedirect(route('admin.articles.index'));
        $this->assertSame('draft', $article->fresh()->status);

        // Kategori yang masih punya artikel tidak bisa dihapus.
        $this->actingAs($admin)
            ->delete('/admin/artikel/kategori/'.$category->id)
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('article_categories', ['id' => $category->id]);

        $this->actingAs($admin)
            ->post('/admin/artikel/'.$article->slug.'/toggle-publish')
            ->assertRedirect();
        $this->assertSame('published', $article->fresh()->status);

        $this->actingAs($admin)
            ->delete('/admin/artikel/'.$article->slug)
            ->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);

        $this->actingAs($admin)
            ->delete('/admin/artikel/kategori/'.$category->id)
            ->assertRedirect(route('admin.articles.categories.index'));
        $this->assertDatabaseMissing('article_categories', ['id' => $category->id]);
    }

    public function test_guest_and_participant_cannot_access_admin_article_panel(): void
    {
        $peserta = User::factory()->create(['role' => 'client']);

        $this->get('/admin/artikel')->assertRedirect(route('login'));
        $this->actingAs($peserta)->get('/admin/artikel')->assertForbidden();
        $this->actingAs($peserta)->get('/admin/artikel/kategori')->assertForbidden();
        $this->actingAs($peserta)->post('/admin/artikel', [])->assertForbidden();
    }

    public function test_article_slug_is_unique(): void
    {
        $category = $this->makeCategory();
        $this->makeArticle($category, ['slug' => 'slug-sama']);

        $this->assertSame('slug-sama-2', Article::uniqueSlug('slug-sama'));
        $this->assertSame('judul-baru', Article::uniqueSlug('Judul Baru!'));
    }
}
