<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentModerationController extends Controller
{
    public function index(Request $request): View
    {
        $filter = trim((string) $request->query('filter', 'reported'));
        $search = trim((string) $request->query('search', ''));

        $comments = Comment::with(['user:id,name,email,role', 'article:id,title,slug'])
            ->when($filter === 'reported', fn ($q) => $q->where('is_reported', true))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('body', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.comments', [
            'comments' => $comments,
            'reportedCount' => Comment::where('is_reported', true)->count(),
            'filters' => [
                'filter' => $filter,
                'search' => $search,
            ],
        ]);
    }

    public function keep(Request $request, Comment $comment): RedirectResponse
    {
        $comment->update(['is_reported' => false]);

        ActivityLogger::log(
            'comment.kept',
            "Mempertahankan komentar (#{$comment->id}) dan menghapus status laporan.",
            $request->user()
        );

        return back()->with('success', 'Komentar dipertahankan dan laporan dibersihkan.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $commentId = $comment->id;
        $comment->delete();

        ActivityLogger::log(
            'comment.deleted',
            "Moderator menghapus komentar (#{$commentId}).",
            $request->user()
        );

        return back()->with('success', 'Komentar berhasil dihapus oleh moderator.');
    }
}
