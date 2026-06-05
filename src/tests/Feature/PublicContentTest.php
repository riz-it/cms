<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows published articles and hides draft articles on the public landing page', function () {
    $author = User::factory()->create();

    Article::factory()->create([
        'user_id' => $author->id,
        'title' => 'Published CMS Article',
        'slug' => 'published-cms-article',
        'status' => 'published',
        'published_at' => now(),
    ]);

    Article::factory()->create([
        'user_id' => $author->id,
        'title' => 'Draft CMS Article',
        'slug' => 'draft-cms-article',
        'status' => 'draft',
        'published_at' => null,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Published CMS Article')
        ->assertDontSee('Draft CMS Article');
});

it('shows published articles for active categories only', function () {
    $author = User::factory()->create();
    $activeCategory = Category::factory()->create([
        'name' => 'News',
        'slug' => 'news',
        'is_active' => true,
    ]);
    $inactiveCategory = Category::factory()->create([
        'name' => 'Hidden',
        'slug' => 'hidden',
        'is_active' => false,
    ]);

    Article::factory()->create([
        'user_id' => $author->id,
        'category_id' => $activeCategory->id,
        'title' => 'Visible Category Article',
        'slug' => 'visible-category-article',
        'status' => 'published',
        'published_at' => now(),
    ]);

    Article::factory()->create([
        'user_id' => $author->id,
        'category_id' => $inactiveCategory->id,
        'title' => 'Hidden Category Article',
        'slug' => 'hidden-category-article',
        'status' => 'published',
        'published_at' => now(),
    ]);

    $this->get('/categories/news')
        ->assertOk()
        ->assertSee('Visible Category Article')
        ->assertDontSee('Hidden Category Article');

    $this->get('/categories/hidden')->assertNotFound();
});

it('renders article thumbnails on public lists', function () {
    $author = User::factory()->create();
    $media = Media::create([
        'user_id' => $author->id,
        'disk' => 's3',
        'path' => 'media/thumb.jpg',
        'url' => 'http://localhost:9000/cms/media/thumb.jpg',
        'original_name' => 'thumb.jpg',
        'mime_type' => 'image/jpeg',
        'size' => 1024,
    ]);

    Article::factory()->create([
        'user_id' => $author->id,
        'featured_media_id' => $media->id,
        'title' => 'Article With Thumbnail',
        'slug' => 'article-with-thumbnail',
        'status' => 'published',
        'published_at' => now(),
    ]);

    $this->get('/articles')
        ->assertOk()
        ->assertSee('article-thumbnail', false)
        ->assertSee('http://localhost:9000/cms/media/thumb.jpg', false);
});

it('centers the article detail thumbnail', function () {
    $author = User::factory()->create();
    $media = Media::create([
        'user_id' => $author->id,
        'disk' => 's3',
        'path' => 'media/detail-thumb.jpg',
        'url' => 'http://localhost:9000/cms/media/detail-thumb.jpg',
        'original_name' => 'detail-thumb.jpg',
        'mime_type' => 'image/jpeg',
        'size' => 1024,
    ]);

    Article::factory()->create([
        'user_id' => $author->id,
        'featured_media_id' => $media->id,
        'title' => 'Detail Thumbnail Article',
        'slug' => 'detail-thumbnail-article',
        'status' => 'published',
        'published_at' => now(),
    ]);

    $this->get('/articles/detail-thumbnail-article')
        ->assertOk()
        ->assertSee('article-detail-thumbnail', false)
        ->assertSee('mx-auto', false);
});
