<?php
namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_posts()
    {
        factory(Post::class, 5)->create(['published' => true]);
        $response = $this->getJson('/api/v1/posts');
        $response->assertStatus(200)->assertJsonCount(5, 'data');
    }

    public function test_can_show_post()
    {
        $post = factory(Post::class)->create(['published' => true]);
        $response = $this->getJson("/api/v1/posts/{$post->id}");
        $response->assertStatus(200)->assertJson(['data' => ['id' => $post->id]]);
    }

    public function test_authenticated_user_can_create_post()
    {
        $user = factory(User::class)->create();
        $response = $this->actingAs($user, 'api')->postJson('/api/v1/posts', [
            'title' => 'Test Post',
            'body' => 'Test body content',
            'published' => true,
        ]);
        $response->assertStatus(201);
        $this->assertDatabaseHas('posts', ['title' => 'Test Post']);
    }

    public function test_unauthenticated_cannot_create_post()
    {
        $response = $this->postJson('/api/v1/posts', ['title' => 'Test', 'body' => 'Body']);
        $response->assertStatus(401);
    }
}
