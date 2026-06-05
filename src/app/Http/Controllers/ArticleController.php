<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Services\ArticleService;
use App\Services\MediaService;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService,
        private readonly MediaService $mediaService,
    )
    {
    }

    public function index(Request $request)
    {
        $articles = Article::with(['category', 'author'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->category_id))
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(20);
        $categories = Category::orderBy('name')->get();

        return view('articles.index', compact('articles', 'categories'));
    }

    public function create()
    {
        return view('articles.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            $data['featured_media_id'] = $this->mediaService
                ->store($request->file('thumbnail'), $request->user()->id)
                ->id;
        }

        $this->articleService->create($data, $request->user()->id);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dibuat');
    }

    public function edit(Article $article)
    {
        return view('articles.edit', $this->formData(['article' => $article]));
    }

    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            $data['featured_media_id'] = $this->mediaService
                ->store($request->file('thumbnail'), $request->user()->id)
                ->id;
        }

        $this->articleService->update($article, $data);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diperbarui');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dihapus');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'thumbnail' => ['nullable', 'image', 'max:10240', 'mimes:jpg,jpeg,png,webp,gif'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
        ]);
    }

    private function formData(array $extra = []): array
    {
        return $extra + [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
        ];
    }
}
