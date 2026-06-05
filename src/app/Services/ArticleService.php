<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Str;

class ArticleService
{
    public function create(array $data, int $userId): Article
    {
        $data['user_id'] = $userId;
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['title']);
        $data['category_id'] = $data['category_id'] ?? null;
        $data['featured_media_id'] = $data['featured_media_id'] ?? null;
        $data['published_at'] = $this->publishedAt($data);

        return Article::create($data);
    }

    public function update(Article $article, array $data): Article
    {
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['title'], $article->id);
        $data['category_id'] = $data['category_id'] ?? null;
        $data['published_at'] = $this->publishedAt($data, $article);
        $article->update($data);

        return $article;
    }

    private function publishedAt(array $data, ?Article $article = null): mixed
    {
        if (($data['status'] ?? 'draft') !== 'published') {
            return null;
        }

        return $data['published_at'] ?? $article?->published_at ?? now();
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 2;

        while (Article::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
