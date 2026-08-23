<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $comment = $article->comments()->create([
            'user_id' => auth()->id(),
            'body'    => $request->body,
        ]);

        return response()->json([
            'id'         => $comment->id,
            'name'       => auth()->user()->username,
            'date'       => $comment->created_at->diffForHumans(),
            'text'       => $comment->body,
            'can_delete' => true,
        ]);
    }

    public function destroy(Comment $comment)
    {
        abort_if($comment->user_id !== auth()->id(), 403);

        $comment->delete();

        return response()->json(['success' => true]);
    }
}
