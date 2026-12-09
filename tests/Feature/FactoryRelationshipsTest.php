<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Follow;
use App\Models\Like;
use App\Models\Post;
use App\Models\PostView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoryRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_factories_reuse_existing_users_and_posts(): void
    {
        $users = User::factory()->count(2)->create();

        $post = Post::factory()->create();
        $comment = Comment::factory()->create();
        $like = Like::factory()->create();
        $view = PostView::factory()->create();
        $follow = Follow::factory()->create();

        $this->assertContains($post->user_id, $users->modelKeys());

        foreach ([$comment, $like, $view] as $interaction) {
            $this->assertContains($interaction->user_id, $users->modelKeys());
            $this->assertSame($post->getKey(), $interaction->post_id);
        }

        $this->assertContains($follow->follower_id, $users->modelKeys());
        $this->assertContains($follow->followed_id, $users->modelKeys());
        $this->assertNotSame($follow->follower_id, $follow->followed_id);
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('posts', 1);
    }
}
