<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Knowledge Base Admin',
            'email' => 'admin@knowledgebase.test',
        ]);

        User::factory()->editor()->create([
            'name' => 'Content Editor',
            'email' => 'editor@knowledgebase.test',
        ]);

        User::factory()->viewer()->create([
            'name' => 'Read Only User',
            'email' => 'viewer@knowledgebase.test',
        ]);

        Article::factory(18)->create([
            'author_id' => $admin->id,
        ]);
    }
}
