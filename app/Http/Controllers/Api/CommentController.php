<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use App\Http\Resources\CommentResource;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Post $post)
    {
        return CommentResource::collection($post->comments()->with('user')->latest()->paginate(20));
    }

    public function store(Request $request, Post $post)
    {
        $data = $request->validate(['body' => 'required|string']);
        $comment = $post->comments()->create(['body' => $data['body'], 'user_id' => $request->user()->id]);
        return new CommentResource($comment->load('user'));
    }

    public function destroy(Post $post, Comment $comment)
    {
        $this->authorize('delete', $comment);
        $comment->delete();
        return response()->json(null, 204);
    }
}
