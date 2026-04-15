<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'headlineArticles' => Article::query()
                ->with('author:id,name')
                ->latest()
                ->take(4)
                ->get()
                ->map(fn (Article $article) => [
                    'id' => $article->id,
                    'title' => $article->title,
                    'slug' => $article->slug,
                    'category' => $article->category,
                    'status' => $article->status,
                    'is_featured' => $article->is_featured,
                    'published_at' => optional($article->published_at)?->toDateString(),
                    'author' => $article->author?->name,
                ]),
        ]);
    }
}
