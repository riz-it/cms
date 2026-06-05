<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;

class PublicContentController extends Controller
{
    public function home()
    {
        $articles = Article::published()
            ->with(['category', 'featuredMedia'])
            ->latest('published_at')
            ->take(6)
            ->get();
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('public.home', compact('articles', 'categories'));
    }

    public function articles()
    {
        $articles = Article::published()
            ->with(['category', 'featuredMedia'])
            ->latest('published_at')
            ->paginate(9);

        return view('public.articles', compact('articles'));
    }

    public function article(string $slug)
    {
        $article = Article::published()
            ->with(['author', 'category', 'featuredMedia'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.article', compact('article'));
    }

    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        $articles = $category->articles()
            ->published()
            ->with(['category', 'featuredMedia'])
            ->latest('published_at')
            ->paginate(9);

        return view('public.category', compact('category', 'articles'));
    }
}
