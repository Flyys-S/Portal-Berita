<?php

namespace App\Http\Controllers\Writer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Mews\Purifier\Facades\Purifier;

class ArticleController extends Controller
{
    /**
     * Display the writer dashboard with KPIs, status filters, and recent comments.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('search', ''));
        $categoryId = trim((string) $request->query('category_id', ''));

        $baseQuery = Article::where('user_id', $user->id);

        $stats = [
            'total_articles' => (clone $baseQuery)->count(),
            'published_articles' => (clone $baseQuery)->where('status', Article::STATUS_PUBLISHED)->count(),
            'total_views' => (int) (clone $baseQuery)->sum('views_count'),
            'total_comments' => Comment::whereHas('article', fn ($q) => $q->where('user_id', $user->id))->count(),
        ];

        $articles = Article::where('user_id', $user->id)
            ->with('category:id,name,slug')
            ->withCount('comments')
            ->when(in_array($status, ['draft', 'pending', 'rejected', 'published'], true), fn ($q) => $q->where('status', $status))
            ->when($categoryId !== '', fn ($q) => $q->where('category_id', $categoryId))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest('updated_at')
            ->paginate(8)
            ->withQueryString();

        $recentComments = Comment::whereHas('article', fn ($q) => $q->where('user_id', $user->id))
            ->with(['user:id,name', 'article:id,title,slug'])
            ->latest()
            ->limit(5)
            ->get();

        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('writer.dashboard', [
            'stats' => $stats,
            'articles' => $articles,
            'recentComments' => $recentComments,
            'categories' => $categories,
            'filters' => [
                'status' => $status,
                'search' => $search,
                'category_id' => $categoryId,
            ],
        ]);
    }

    /**
     * Show the create article form.
     */
    public function create(): View
    {
        $this->authorize('create', Article::class);

        return view('writer.article-form', [
            'article' => null,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Store a newly created article as draft or pending review.
     */
    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $status = $validated['action'] === 'pending'
            ? Article::STATUS_PENDING
            : Article::STATUS_DRAFT;

        $article = Article::create([
            'user_id' => $user->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'excerpt' => $validated['excerpt'],
            'thumbnail' => $thumbnailPath,
            'thumbnail_caption' => $validated['thumbnail_caption'] ?? null,
            'content' => Purifier::clean($validated['content']),
            'tags' => $validated['tags'] ?? null,
            'status' => $status,
        ]);

        $logAction = $status === Article::STATUS_PENDING ? 'article.submitted' : 'article.created';
        $logDesc = $status === Article::STATUS_PENDING
            ? "Membuat dan mengirim artikel \"{$article->title}\" untuk ditinjau editor."
            : "Menyimpan draft artikel baru \"{$article->title}\".";

        ActivityLogger::log($logAction, $logDesc, $user);

        return redirect()
            ->route('writer.dashboard')
            ->with('success', $status === Article::STATUS_PENDING
                ? 'Artikel berhasil dikirim untuk ditinjau editor.'
                : 'Artikel berhasil disimpan sebagai draft.');
    }

    /**
     * Show the edit form for an existing article owned by the writer (or admin).
     */
    public function edit(Article $article): View
    {
        $this->authorize('update', $article);

        return view('writer.article-form', [
            'article' => $article,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Update an existing article and optionally resubmit for review.
     */
    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $thumbnailPath = $article->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($thumbnailPath && Storage::disk('public')->exists($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $status = $validated['action'] === 'pending'
            ? Article::STATUS_PENDING
            : Article::STATUS_DRAFT;

        $article->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $article->title !== $validated['title']
                ? $this->generateUniqueSlug($validated['title'], $article->id)
                : $article->slug,
            'excerpt' => $validated['excerpt'],
            'thumbnail' => $thumbnailPath,
            'thumbnail_caption' => $validated['thumbnail_caption'] ?? null,
            'content' => Purifier::clean($validated['content']),
            'tags' => $validated['tags'] ?? null,
            'status' => $status,
            'rejection_note' => $status === Article::STATUS_PENDING ? null : $article->rejection_note,
        ]);

        $logAction = $status === Article::STATUS_PENDING ? 'article.submitted' : 'article.updated';
        $logDesc = $status === Article::STATUS_PENDING
            ? "Memperbarui dan mengirim ulang artikel \"{$article->title}\" untuk ditinjau."
            : "Memperbarui artikel \"{$article->title}\" sebagai draft.";

        ActivityLogger::log($logAction, $logDesc, $user);

        return redirect()
            ->route('writer.dashboard')
            ->with('success', $status === Article::STATUS_PENDING
                ? 'Artikel berhasil dikirim untuk ditinjau editor.'
                : 'Perubahan artikel disimpan sebagai draft.');
    }

    /**
     * Delete an article owned by the writer (or admin).
     */
    public function destroy(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('delete', $article);

        $title = $article->title;
        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        ActivityLogger::log('article.deleted', "Menghapus artikel \"{$title}\".", $request->user());

        return redirect()
            ->route('writer.dashboard')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base;
        $counter = 1;

        while (
            Article::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
