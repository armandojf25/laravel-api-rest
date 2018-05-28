<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::with(['user', 'tags', 'comments'])
            ->when($request->tag, function ($q) use ($request) {
                $q->whereHas('tags', fn($t) => $t->where('name', $request->tag));
            })
            ->published()
            ->latest()
            ->paginate(15);

        return PostResource::collection($posts);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'published' => 'boolean',
            'tags' => 'array',
        ]);

        $post = $request->user()->posts()->create($data);

        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }

        return new PostResource($post->load(['user', 'tags', 'comments']));
    }

    public function show(Post $post)
    {
        return new PostResource($post->load(['user', 'tags', 'comments']));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $data = $request->validate([
            'title' => 'string|max:255',
            'body' => 'string',
            'published' => 'boolean',
        ]);

        $post->update($data);
        return new PostResource($post->load(['user', 'tags', 'comments']));
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return response()->json(null, 204);
    }
}
