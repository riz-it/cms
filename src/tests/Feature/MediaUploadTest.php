<?php

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

it('stores uploaded media metadata on the s3 disk', function () {
    Permission::firstOrCreate(['name' => 'media-list']);
    Permission::firstOrCreate(['name' => 'media-create']);

    $user = User::factory()->create();
    $user->givePermissionTo(['media-list', 'media-create']);
    Storage::fake('s3');

    $file = UploadedFile::fake()->image('hero.jpg', 1200, 800);

    $this->actingAs($user)
        ->post(route('media.store'), ['file' => $file])
        ->assertRedirect(route('media.index'));

    $media = Media::first();

    expect($media)->not->toBeNull()
        ->and($media->user_id)->toBe($user->id)
        ->and($media->disk)->toBe('s3')
        ->and($media->original_name)->toBe('hero.jpg')
        ->and($media->mime_type)->toBe('image/jpeg');

    Storage::disk('s3')->assertExists($media->path);
});

it('returns an editor compatible image upload response', function () {
    Permission::firstOrCreate(['name' => 'media-create']);

    $user = User::factory()->create();
    $user->givePermissionTo('media-create');
    Storage::fake('s3');

    $file = UploadedFile::fake()->image('content-image.png', 900, 600);

    $this->actingAs($user)
        ->postJson(route('media.editor-upload'), ['upload' => $file])
        ->assertOk()
        ->assertJsonStructure(['url', 'location', 'media_id']);

    $media = Media::where('original_name', 'content-image.png')->first();

    expect($media)->not->toBeNull();
    Storage::disk('s3')->assertExists($media->path);
});

it('reuses identical uploads for the same user', function () {
    Permission::firstOrCreate(['name' => 'media-create']);

    $user = User::factory()->create();
    $user->givePermissionTo('media-create');
    Storage::fake('s3');

    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAoMBgN3XcZQAAAAASUVORK5CYII=');
    $firstFile = UploadedFile::fake()->createWithContent('duplicate.png', $png);
    $secondFile = UploadedFile::fake()->createWithContent('duplicate.png', $png);

    $firstResponse = $this->actingAs($user)
        ->postJson(route('media.editor-upload'), ['upload' => $firstFile])
        ->assertOk()
        ->json();

    $secondResponse = $this->actingAs($user)
        ->postJson(route('media.editor-upload'), ['upload' => $secondFile])
        ->assertOk()
        ->json();

    expect($secondResponse['media_id'])->toBe($firstResponse['media_id'])
        ->and(Media::count())->toBe(1);
});
