<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleStoreRequest;
use App\Http\Requests\ArticleUpdateRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'status', 'category']);

        $articles = Article::query()
            ->with('author:id,name')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->latest()
            ->paginate(8)
            ->withQueryString()
            ->through(fn (Article $article) => [
                'id' => $article->id,
                'title' => $article->title,
                'slug' => $article->slug,
                'excerpt' => $article->excerpt,
                'category' => $article->category,
                'status' => $article->status,
                'is_featured' => $article->is_featured,
                'published_at' => optional($article->published_at)?->format('M d, Y'),
                'updated_at' => $article->updated_at->diffForHumans(),
                'author' => $article->author?->name,
                'tags' => $article->tags ?? [],
            ]);

        return Inertia::render('Articles/Index', [
            'articles' => $articles,
            'filters' => $filters,
            'categories' => Article::query()->distinct()->orderBy('category')->pluck('category')->filter()->values(),
            'statuses' => ['draft', 'review', 'published'],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Articles/Create', [
            'article' => [
                'title' => '',
                'excerpt' => '',
                'body' => '',
                'category' => '',
                'tags' => [],
                'status' => 'draft',
                'is_featured' => false,
                'published_at' => '',
            ],
            'statuses' => ['draft', 'review', 'published'],
        ]);
    }

    public function store(ArticleStoreRequest $request): RedirectResponse
    {
        $article = new Article($this->payload($request->validated()));
        $article->author()->associate($request->user());
        $article->save();

        return redirect()->route('articles.index')
            ->with('success', 'Article created successfully.');
    }

    public function show(Article $article): Response
    {
        $article->load('author:id,name,email');

        return Inertia::render('Articles/Show', [
            'article' => [
                'id' => $article->id,
                'title' => $article->title,
                'slug' => $article->slug,
                'excerpt' => $article->excerpt,
                'body' => $article->body,
                'category' => $article->category,
                'status' => $article->status,
                'tags' => $article->tags ?? [],
                'is_featured' => $article->is_featured,
                'published_at' => optional($article->published_at)?->format('F d, Y'),
                'updated_at' => $article->updated_at->diffForHumans(),
                'author' => $article->author?->only(['name', 'email']),
            ],
        ]);
    }

    public function edit(Article $article): Response
    {
        return Inertia::render('Articles/Edit', [
            'article' => [
                'id' => $article->id,
                'title' => $article->title,
                'excerpt' => $article->excerpt,
                'body' => $article->body,
                'category' => $article->category,
                'tags' => $article->tags ?? [],
                'status' => $article->status,
                'is_featured' => $article->is_featured,
                'published_at' => optional($article->published_at)?->format('Y-m-d'),
            ],
            'statuses' => ['draft', 'review', 'published'],
        ]);
    }

    public function update(ArticleUpdateRequest $request, Article $article): RedirectResponse
    {
        $article->update($this->payload($request->validated(), $article));

        return redirect()->route('articles.index')
            ->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', 'Article deleted successfully.');
    }

    protected function payload(array $validated, ?Article $article = null): array
    {
        $publishedAt = $validated['status'] === 'published'
            ? ($validated['published_at'] ?? now()->toDateString())
            : null;

        return [
            ...$validated,
            'slug' => $this->generateUniqueSlug($validated['title'], $article),
            'tags' => collect(explode(',', $validated['tags'] ?? ''))
                ->map(fn (string $tag) => trim($tag))
                ->filter()
                ->values()
                ->all(),
            'published_at' => $publishedAt,
        ];
    }

    protected function generateUniqueSlug(string $title, ?Article $article = null): string
    {
        $baseSlug = Str::slug($title);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'article';

        $slug = $baseSlug;
        $suffix = 2;

        while (
            Article::query()
                ->when($article, fn ($query) => $query->whereKeyNot($article->getKey()))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
