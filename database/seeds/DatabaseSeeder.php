<?php
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Tag;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $tags = collect(['php', 'laravel', 'api', 'javascript', 'tutorial'])->map(function ($name) {
            return Tag::create(['name' => $name, 'slug' => $name]);
        });

        factory(User::class, 5)->create()->each(function ($user) use ($tags) {
            factory(Post::class, rand(2, 5))->create(['user_id' => $user->id])->each(function ($post) use ($tags) {
                $post->tags()->attach($tags->random(rand(1, 3))->pluck('id'));
            });
        });
    }
}
