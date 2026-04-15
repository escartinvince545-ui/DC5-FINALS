<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;

class KnowledgeBaseApiController extends Controller
{
    public function dashboard(): JsonResponse
    {
        $published = Article::query()->where('status', 'published')->count();
        $drafts = Article::query()->where('status', 'draft')->count();
        $featured = Article::query()->where('is_featured', true)->count();

        return response()->json([
            'metrics' => [
                ['label' => 'Published Articles', 'value' => $published],
                ['label' => 'Draft Queue', 'value' => $drafts],
                ['label' => 'Featured Guides', 'value' => $featured],
            ],
            'recent' => Article::query()
                ->latest()
                ->take(5)
                ->get(['id', 'title', 'category', 'status', 'updated_at'])
                ->map(fn (Article $article) => [
                    'id' => $article->id,
                    'title' => $article->title,
                    'category' => $article->category,
                    'status' => $article->status,
                    'updated_at' => $article->updated_at->diffForHumans(),
                ]),
        ]);
    }

    public function toggleFeature(Article $article): JsonResponse
    {
        $article->update([
            'is_featured' => ! $article->is_featured,
        ]);

        return response()->json([
            'message' => $article->is_featured ? 'Article marked as featured.' : 'Article removed from featured.',
            'article' => [
                'id' => $article->id,
                'is_featured' => $article->is_featured,
            ],
        ]);
    }
}
