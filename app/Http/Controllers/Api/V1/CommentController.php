<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Punch;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Punch $punch): JsonResponse
    {
        $comments = $punch->comments()
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $comments,
        ]);
    }

    public function store(Request $request, Punch $punch): JsonResponse
    {
        $request->validate(['content' => 'required|string']);

        $comment = $punch->comments()->create([
            'content' => $request->content,
            'user_id' => auth()->id(),
            'depth' => 0,
        ]);

        return response()->json([
            'success' => true,
            'data' => $comment->load('user'),
            'message' => 'Comment added.',
        ], 201);
    }

    public function update(Request $request, Comment $comment): JsonResponse
    {
        $request->validate(['content' => 'required|string']);

        $comment->update(['content' => $request->content]);

        return response()->json([
            'success' => true,
            'data' => $comment->load('user'),
            'message' => 'Comment updated.',
        ]);
    }

    public function reply(Request $request, Comment $comment): JsonResponse
    {
        $request->validate(['content' => 'required|string']);

        $reply = $comment->commentable->comments()->create([
            'content' => $request->content,
            'user_id' => auth()->id(),
            'depth' => $comment->depth + 1,
            'parent_id' => $comment->id,
        ]);

        return response()->json([
            'success' => true,
            'data' => $reply->load('user'),
            'message' => 'Reply added.',
        ], 201);
    }

    public function destroy(Comment $comment): JsonResponse
    {
        if ($comment->replies()->exists()) {
            $comment->update(['is_deleted' => true, 'content' => 'This comment has been deleted.']);
        } else {
            $comment->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted.',
        ]);
    }
}
