<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectArticleRequest;
use App\Models\Article;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Mews\Purifier\Facades\Purifier;

class ArticleReviewController extends Controller
{
    /**
     * Display the article review page for admin approval or revision request.
     */
    public function show(Article $article): View
    {
        $this->authorize('review', Article::class);

        $article->load(['author:id,name,username,email,role', 'category:id,name,slug']);

        return view('admin.article-review', [
            'article' => $article,
            'contentHtml' => Purifier::clean($article->content),
        ]);
    }

    /**
     * Approve and publish an article.
     */
    public function approve(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('review', Article::class);

        $article->update([
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => $article->published_at ?? now(),
            'rejection_note' => null,
        ]);

        ActivityLogger::log(
            'article.approved',
            "Menyetujui dan menerbitkan artikel \"{$article->title}\".",
            $request->user()
        );

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Artikel \"{$article->title}\" berhasil disetujui dan diterbitkan.");
    }

    /**
     * Return an article to the writer for revision with notes.
     */
    public function reject(RejectArticleRequest $request, Article $article): RedirectResponse
    {
        $this->authorize('review', Article::class);

        $article->update([
            'status' => Article::STATUS_REJECTED,
            'rejection_note' => $request->validated('rejection_note'),
        ]);

        ActivityLogger::log(
            'article.rejected',
            "Mengembalikan artikel \"{$article->title}\" untuk revisi.",
            $request->user()
        );

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Artikel \"{$article->title}\" dikembalikan ke penulis dengan catatan revisi.");
    }
}
