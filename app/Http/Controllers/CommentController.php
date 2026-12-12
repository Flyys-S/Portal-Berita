<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Article;
use App\Models\Comment;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a new comment on a published article.
     */
    public function store(StoreCommentRequest $request, Article $article): RedirectResponse
    {
        if ($article->status !== Article::STATUS_PUBLISHED) {
            abort(403, 'Komentar hanya dapat ditambahkan pada artikel yang sudah terbit.');
        }

        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => $request->user()->id,
            'body' => strip_tags($request->validated('body')),
            'is_reported' => false,
        ]);

        ActivityLogger::log(
            'comment.created',
            "Menambahkan komentar (#{$comment->id}) pada artikel \"{$article->title}\".",
            $request->user()
        );

        return back()->with('success', 'Komentar berhasil dikirim.');
    }

    /**
     * Report another user's comment for admin moderation.
     */
    public function report(Request $request, Comment $comment): RedirectResponse
    {
        if ($comment->user_id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat melaporkan komentar Anda sendiri.');
        }

        $comment->update(['is_reported' => true]);

        ActivityLogger::log(
            'comment.reported',
            "Melaporkan komentar (#{$comment->id}) untuk ditinjau moderator.",
            $request->user()
        );

        return back()->with('success', 'Komentar telah dilaporkan dan akan ditinjau oleh admin.');
    }

    /**
     * Delete a comment (owner or admin via CommentPolicy).
     */
    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $commentId = $comment->id;
        $comment->delete();

        ActivityLogger::log(
            'comment.deleted',
            "Menghapus komentar (#{$commentId}).",
            $request->user()
        );

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
