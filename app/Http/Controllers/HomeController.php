<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the authenticated news portal home page.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categorySlug = trim((string) $request->query('category', ''));

        $categories = Category::orderBy('name')->get(['id', 'name', 'slug']);

        // Hero article: latest or most-read published article when no filter is active
        $heroArticle = null;
        if ($search === '' && $categorySlug === '') {
            $heroArticle = Article::published()
                ->with(['author:id,name,username,avatar', 'category:id,name,slug'])
                ->orderByDesc('published_at')
                ->orderByDesc('views_count')
                ->first();
        }

        $articlesQuery = Article::published()
            ->with(['author:id,name,username,avatar', 'category:id,name,slug'])
            ->when($heroArticle, fn ($q) => $q->where('id', '!=', $heroArticle->id))
            ->when($categorySlug !== '', function ($q) use ($categorySlug) {
                $q->whereHas('category', fn ($cat) => $cat->where('slug', $categorySlug));
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('tags', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $articles = $articlesQuery->paginate(6)->withQueryString();

        return view('home', [
            'heroArticle' => $heroArticle,
            'articles' => $articles,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category' => $categorySlug,
            ],
        ]);
    }
}
