<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Bookmark;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    /**
     * Toggle bookmark status for an article by the authenticated user.
     */
    public function toggle(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('view', $article);

        $existing = Bookmark::where('user_id', $request->user()->id)
            ->where('article_id', $article->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Artikel dihapus dari Bacaan Tersimpan.');
        }

        Bookmark::create([
            'user_id' => $request->user()->id,
            'article_id' => $article->id,
        ]);

        return back()->with('success', 'Artikel berhasil disimpan ke Bacaan Tersimpan.');
    }
}
