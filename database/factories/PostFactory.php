<?php
use Faker\Generator as Faker;
use App\Models\Post;
use App\Models\User;

$factory->define(Post::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'body' => $faker->paragraphs(3, true),
        'published' => $faker->boolean(80),
        'user_id' => function () { return factory(User::class)->create()->id; },
    ];
});
