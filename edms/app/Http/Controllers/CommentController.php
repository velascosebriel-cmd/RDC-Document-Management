<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Attachment;

class CommentController extends Controller
{
    /**
     * Get all comments for an attachment
     */
    public function index(Attachment $attachment)
    {
        $comments = $attachment->comments()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'comments' => $comments,
        ]);
    }

    /**
     * Get comments count for an attachment
     */
    public function count(Attachment $attachment)
    {
        $count = $attachment->comments()->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    /**
     * Store a new comment
     */
    public function store(Request $request, Attachment $attachment)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        // Get user info from auth or request
        $userId = auth()->id() ?? null;
        $userName = auth()->user()->name ?? $request->input('user_name', 'Anonymous');

        $comment = Comment::create([
            'attachment_id' => $attachment->id,
            'user_id' => $userId,
            'user_name' => $userName,
            'comment' => $validated['comment'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment posted successfully',
            'comment' => $comment,
        ]);
    }

    /**
     * Delete a comment
     */
    public function destroy(Comment $comment)
    {
        // Optional: Add authorization check
        // if (auth()->id() !== $comment->user_id) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Unauthorized'
        //     ], 403);
        // }

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted successfully',
        ]);
    }
}