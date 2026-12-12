<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin Dashboard summary with KPIs, pending review queue, recent users, and reported comments.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = trim((string) $request->query('category_id', ''));
        $statusFilter = trim((string) $request->query('status', 'pending'));

        $stats = [
            'total_articles' => Article::count(),
            'published_articles' => Article::where('status', Article::STATUS_PUBLISHED)->count(),
            'pending_articles' => Article::where('status', Article::STATUS_PENDING)->count(),
            'total_users' => User::count(),
            'writers_count' => User::where('role', 'writer')->count(),
            'readers_count' => User::where('role', 'reader')->count(),
            'total_comments' => Comment::count(),
            'reported_comments' => Comment::where('is_reported', true)->count(),
        ];

        $reviewArticles = Article::with(['author:id,name,username', 'category:id,name'])
            ->when(
                in_array($statusFilter, ['pending', 'published', 'rejected', 'draft'], true),
                fn ($q) => $q->where('status', $statusFilter)
            )
            ->when($categoryId !== '', fn ($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhereHas('author', fn ($a) => $a->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('updated_at')
            ->paginate(6)
            ->withQueryString();

        $recentUsers = User::latest()
            ->limit(5)
            ->get(['id', 'name', 'email', 'role', 'created_at']);

        $reportedComments = Comment::where('is_reported', true)
            ->with(['user:id,name', 'article:id,title,slug'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'reviewArticles' => $reviewArticles,
            'recentUsers' => $recentUsers,
            'reportedComments' => $reportedComments,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
                'status' => $statusFilter,
            ],
        ]);
    }
}
