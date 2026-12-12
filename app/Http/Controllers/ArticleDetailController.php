<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Mews\Purifier\Facades\Purifier;

class ArticleDetailController extends Controller
{
    /**
     * Display the article detail page with safe HTML, bookmark state, and comments.
     */
    public function show(Request $request, string $slug): View
    {
        $article = Article::where('slug', $slug)
            ->with([
                'author:id,name,username,avatar,bio,role',
                'category:id,name,slug',
            ])
            ->firstOrFail();

        $this->authorize('view', $article);

        $sessionKey = "viewed_article_{$article->id}";
        if ($article->status === Article::STATUS_PUBLISHED && ! $request->session()->has($sessionKey)) {
            $article->increment('views_count');
            $request->session()->put($sessionKey, true);
        }

        $user = $request->user();
        $isBookmarked = $user->bookmarks()
            ->where('article_id', $article->id)
            ->exists();

        $comments = $article->comments()
            ->with('user:id,name,username,avatar,role')
            ->latest()
            ->get();

        $relatedArticles = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->with(['author:id,name', 'category:id,name,slug'])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('articles.show', [
            'article' => $article,
            'contentHtml' => Purifier::clean($article->content),
            'isBookmarked' => $isBookmarked,
            'comments' => $comments,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
