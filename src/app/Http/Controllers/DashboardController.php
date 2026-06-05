<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Media;

class DashboardController extends Controller
{
    public function index()
    {
        $totalArticles = Article::count();
        $publishedArticles = Article::where('status', 'published')->count();
        $draftArticles = Article::where('status', 'draft')->count();
        $activeCategories = Category::where('is_active', true)->count();

        $recentArticles = Article::with(['category', 'author'])
            ->latest()
            ->take(5)
            ->get();

        $recentMedia = Media::latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalArticles',
            'publishedArticles',
            'draftArticles',
            'activeCategories',
            'recentArticles',
            'recentMedia',
        ));
    }
}
