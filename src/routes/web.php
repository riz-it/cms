<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PublicContentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicContentController::class, 'home'])->name('public.home');
Route::get('articles', [PublicContentController::class, 'articles'])->name('public.articles');
Route::get('articles/{slug}', [PublicContentController::class, 'article'])->name('public.articles.show');
Route::get('categories/{slug}', [PublicContentController::class, 'category'])->name('public.categories.show');

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('users/{user}/impersonate', [UserController::class, 'impersonate'])
        ->name('users.impersonate')
        ->middleware('role:Admin');
    Route::get('stop-impersonation', [UserController::class, 'stopImpersonate'])->name('users.stop-impersonate');

    Route::resource('users', UserController::class)->only('index')->middleware('permission:user-list');
    Route::resource('users', UserController::class)->only('store')->middleware('permission:user-create');
    Route::resource('users', UserController::class)->only(['edit', 'update'])->middleware('permission:user-edit');
    Route::resource('users', UserController::class)->only('destroy')->middleware('permission:user-delete');

    Route::resource('roles', RoleController::class)->only('index')->middleware('permission:role-list');
    Route::resource('roles', RoleController::class)->only('store')->middleware('permission:role-create');
    Route::resource('roles', RoleController::class)->only(['edit', 'update'])->middleware('permission:role-edit');
    Route::resource('roles', RoleController::class)->only('destroy')->middleware('permission:role-delete');

    Route::resource('permissions', PermissionController::class)->only('index')->middleware('permission:permission-list');
    Route::resource('permissions', PermissionController::class)->only('store')->middleware('permission:permission-create');
    Route::resource('permissions', PermissionController::class)->only(['edit', 'update'])->middleware('permission:permission-edit');
    Route::resource('permissions', PermissionController::class)->only('destroy')->middleware('permission:permission-delete');
    Route::resource('articles', ArticleController::class)->only('index')->middleware('permission:article-list');
    Route::resource('articles', ArticleController::class)->only(['create', 'store'])->middleware('permission:article-create');
    Route::resource('articles', ArticleController::class)->only(['edit', 'update'])->middleware('permission:article-edit');
    Route::resource('articles', ArticleController::class)->only('destroy')->middleware('permission:article-delete');

    Route::resource('categories', CategoryController::class)->only('index')->middleware('permission:category-list');
    Route::resource('categories', CategoryController::class)->only(['create', 'store'])->middleware('permission:category-create');
    Route::resource('categories', CategoryController::class)->only(['edit', 'update'])->middleware('permission:category-edit');
    Route::resource('categories', CategoryController::class)->only('destroy')->middleware('permission:category-delete');
    Route::resource('media', MediaController::class)->only('index')->middleware('permission:media-list');
    Route::resource('media', MediaController::class)->only('store')->middleware('permission:media-create');
    Route::post('media/editor-upload', [MediaController::class, 'editorUpload'])
        ->name('media.editor-upload')
        ->middleware('permission:media-create');
    Route::post('media/ckeditor-upload', [MediaController::class, 'ckeditorUpload'])
        ->name('media.ckeditor-upload')
        ->middleware('permission:media-create');
    Route::resource('media', MediaController::class)->only('destroy')->middleware('permission:media-delete');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index')->middleware('permission:setting-list');
    Route::post('settings/company', [SettingController::class, 'updateCompany'])->name('settings.updateCompany')->middleware('permission:setting-edit');
});
