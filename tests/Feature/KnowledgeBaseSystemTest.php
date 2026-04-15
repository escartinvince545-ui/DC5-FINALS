<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KnowledgeBaseSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get('/dashboard')
            ->assertRedirect('/login');
    }

    public function test_editor_can_create_update_and_delete_article(): void
    {
        $user = User::factory()->editor()->create();

        $this->actingAs($user)
            ->post('/articles', [
                'title' => 'API Authentication Guide',
                'excerpt' => 'How the team should handle secured API access for internal tooling.',
                'body' => str_repeat('This article body explains the workflow in detail. ', 4),
                'category' => 'Security',
                'tags' => 'api, auth, internal',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->toDateString(),
            ])
            ->assertRedirect('/articles');

        $article = Article::first();

        $this->assertNotNull($article);
        $this->assertSame('api-authentication-guide', $article->slug);

        $this->actingAs($user)
            ->put("/articles/{$article->id}", [
                'title' => 'Updated API Authentication Guide',
                'excerpt' => 'Updated summary for the secure API workflow.',
                'body' => str_repeat('Updated workflow content for the knowledge base. ', 4),
                'category' => 'Security',
                'tags' => 'api, auth, updated',
                'status' => 'review',
                'is_featured' => false,
                'published_at' => null,
            ])
            ->assertRedirect('/articles');

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Updated API Authentication Guide',
            'status' => 'review',
        ]);

        $this->actingAs($user)
            ->delete("/articles/{$article->id}")
            ->assertRedirect('/articles');

        $this->assertDatabaseMissing('articles', [
            'id' => $article->id,
        ]);
    }

    public function test_viewer_cannot_manage_articles(): void
    {
        $viewer = User::factory()->viewer()->create();

        $this->actingAs($viewer)
            ->get('/articles/create')
            ->assertForbidden();
    }

    public function test_duplicate_titles_generate_unique_slugs(): void
    {
        $user = User::factory()->editor()->create();

        Article::factory()->create([
            'author_id' => $user->id,
            'title' => 'Duplicate Title',
            'slug' => 'duplicate-title',
        ]);

        $this->actingAs($user)
            ->post('/articles', [
                'title' => 'Duplicate Title',
                'excerpt' => 'Another summary for the same visible title.',
                'body' => str_repeat('This second article needs its own slug even with the same title. ', 3),
                'category' => 'Testing',
                'tags' => 'duplicate, slug',
                'status' => 'review',
                'is_featured' => false,
                'published_at' => now()->toDateString(),
            ])
            ->assertRedirect('/articles');

        $this->assertDatabaseHas('articles', [
            'title' => 'Duplicate Title',
            'slug' => 'duplicate-title-2',
        ]);
    }

    public function test_authenticated_user_can_access_dashboard_api(): void
    {
        $user = User::factory()->editor()->create();
        Article::factory()->count(3)->create([
            'author_id' => $user->id,
            'status' => 'published',
        ]);

        $this->actingAs($user)
            ->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'metrics',
                'recent',
            ]);
    }
}
