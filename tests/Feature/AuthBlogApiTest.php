<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthBlogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_login_and_fetch_profile_without_token_leak(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'secret123',
        ])->assertCreated();

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'alice@example.com',
            'password' => 'secret123',
        ])->assertOk()->assertJsonStructure(['token']);

        $token = $loginResponse->json('token');

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonMissingPath('api_token');
    }

    public function test_post_crud_and_ownership_protection(): void
    {
        $owner = User::factory()->create(['api_token' => 'owner-token-123']);
        $other = User::factory()->create(['api_token' => 'other-token-456']);

        $createRes = $this->withToken('owner-token-123')
            ->postJson('/api/posts', [
                'title' => 'First Post',
                'content' => 'Hello world',
            ])
            ->assertCreated();

        $postId = $createRes->json('id');

        $this->withToken('other-token-456')
            ->putJson("/api/posts/{$postId}", ['title' => 'Hijacked'])
            ->assertForbidden();

        $this->withToken('other-token-456')
            ->deleteJson("/api/posts/{$postId}")
            ->assertForbidden();

        $this->withToken('owner-token-123')
            ->putJson("/api/posts/{$postId}", ['title' => 'Updated Post'])
            ->assertOk()
            ->assertJsonFragment(['title' => 'Updated Post']);

        $this->withToken('owner-token-123')
            ->deleteJson("/api/posts/{$postId}")
            ->assertOk();

        $this->assertDatabaseMissing('posts', ['id' => $postId]);
    }
}
