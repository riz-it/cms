<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

function cmsUserWithPermissions(array $permissions): User
{
    foreach ($permissions as $permission) {
        Permission::firstOrCreate(['name' => $permission]);
    }

    $user = User::factory()->create();
    $user->givePermissionTo($permissions);

    return $user;
}

it('allows permitted users to create categories', function () {
    $user = cmsUserWithPermissions(['category-list', 'category-create']);

    $this->actingAs($user)
        ->post(route('categories.store'), [
            'name' => 'Company News',
            'description' => 'Latest company updates',
            'is_active' => '1',
        ])
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseHas('categories', [
        'name' => 'Company News',
        'slug' => 'company-news',
        'is_active' => true,
    ]);
});

it('allows permitted users to create draft articles', function () {
    $user = cmsUserWithPermissions(['article-list', 'article-create']);
    $category = Category::factory()->create();

    $this->actingAs($user)
        ->post(route('articles.store'), [
            'title' => 'CMS Launch Notes',
            'category_id' => $category->id,
            'excerpt' => 'Short launch summary',
            'content' => '<p>Full launch content.</p>',
            'status' => 'draft',
        ])
        ->assertRedirect(route('articles.index'));

    $this->assertDatabaseHas('articles', [
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'CMS Launch Notes',
        'slug' => 'cms-launch-notes',
        'status' => 'draft',
    ]);

    expect(Article::where('slug', 'cms-launch-notes')->first()->published_at)->toBeNull();
});

it('sets published date when creating a published article', function () {
    $user = cmsUserWithPermissions(['article-list', 'article-create']);

    $this->actingAs($user)
        ->post(route('articles.store'), [
            'title' => 'Published CMS Notes',
            'excerpt' => 'Published summary',
            'content' => '<p>Published content.</p>',
            'status' => 'published',
        ])
        ->assertRedirect(route('articles.index'));

    expect(Article::where('slug', 'published-cms-notes')->first()->published_at)->not->toBeNull();
});

it('does not leave the rich text textarea as a native required field', function () {
    $user = cmsUserWithPermissions(['article-create']);

    $this->actingAs($user)
        ->get(route('articles.create'))
        ->assertOk()
        ->assertDontSee('name="content" id="content-editor" class="form-control" rows="14" required', false);
});

it('configures tinymce image upload resizing and alignment controls', function () {
    $user = cmsUserWithPermissions(['article-create']);

    $this->actingAs($user)
        ->get(route('articles.create'))
        ->assertOk()
        ->assertSee('assets/libs/tinymce/tinymce.min.js', false)
        ->assertSee('object_resizing', false)
        ->assertSee('images_upload_handler', false)
        ->assertSee('alignleft aligncenter alignright alignjustify', false)
        ->assertSee(route('media.editor-upload'), false);
});

it('spaces article form action buttons', function () {
    $user = cmsUserWithPermissions(['article-create']);

    $this->actingAs($user)
        ->get(route('articles.create'))
        ->assertOk()
        ->assertSee('article-form-actions d-flex flex-wrap gap-2', false);
});

it('stores uploaded article thumbnail separately from content images', function () {
    $user = cmsUserWithPermissions(['article-list', 'article-create']);
    Storage::fake('s3');

    $thumbnail = UploadedFile::fake()->image('thumbnail.jpg', 1200, 675);

    $this->actingAs($user)
        ->post(route('articles.store'), [
            'title' => 'Article With Uploaded Thumbnail',
            'excerpt' => 'Thumbnail summary',
            'content' => '<p>Content with inline images handled by TinyMCE.</p>',
            'status' => 'published',
            'thumbnail' => $thumbnail,
        ])
        ->assertRedirect(route('articles.index'));

    $article = Article::where('slug', 'article-with-uploaded-thumbnail')->first();
    $media = Media::where('original_name', 'thumbnail.jpg')->first();

    expect($article)->not->toBeNull()
        ->and($media)->not->toBeNull()
        ->and($article->featured_media_id)->toBe($media->id);

    Storage::disk('s3')->assertExists($media->path);
});

it('renders article forms as multipart for thumbnail uploads', function () {
    $user = cmsUserWithPermissions(['article-create']);

    $this->actingAs($user)
        ->get(route('articles.create'))
        ->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('name="thumbnail"', false)
        ->assertDontSee('name="featured_media_id"', false);
});

it('keeps the existing article thumbnail when updating without a new thumbnail', function () {
    $user = cmsUserWithPermissions(['article-edit']);
    $media = Media::create([
        'user_id' => $user->id,
        'disk' => 's3',
        'path' => 'media/existing.jpg',
        'url' => 'http://localhost:9000/cms/media/existing.jpg',
        'original_name' => 'existing.jpg',
        'mime_type' => 'image/jpeg',
        'size' => 1024,
    ]);
    $article = Article::factory()->create([
        'user_id' => $user->id,
        'featured_media_id' => $media->id,
        'title' => 'Existing Thumbnail Article',
        'slug' => 'existing-thumbnail-article',
        'status' => 'draft',
    ]);

    $this->actingAs($user)
        ->put(route('articles.update', $article), [
            'title' => 'Updated Existing Thumbnail Article',
            'excerpt' => 'Updated summary',
            'content' => '<p>Updated content.</p>',
            'status' => 'draft',
        ])
        ->assertRedirect(route('articles.index'));

    expect($article->fresh()->featured_media_id)->toBe($media->id);
});
