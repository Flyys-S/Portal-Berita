<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAccountProfileRequest;
use App\Models\Article;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile page with tabs (info, bookmarks, my articles, comments, settings).
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $activeTab = $request->query('tab', 'info');

        $bookmarks = $user->bookmarks()
            ->with([
                'article' => fn ($q) => $q->with(['author:id,name', 'category:id,name,slug']),
            ])
            ->latest()
            ->get()
            ->pluck('article')
            ->filter(fn ($article) => $article && $article->status === Article::STATUS_PUBLISHED)
            ->values();

        $myArticles = [];
        if ($user->isWriter()) {
            $myArticles = $user->articles()
                ->with('category:id,name,slug')
                ->latest()
                ->get([
                    'id',
                    'category_id',
                    'title',
                    'slug',
                    'status',
                    'views_count',
                    'published_at',
                    'created_at',
                ]);
        }

        $myComments = $user->comments()
            ->with('article:id,title,slug')
            ->latest()
            ->get();

        return view('profile.show', [
            'initialTab' => $activeTab,
            'stats' => [
                'bookmarks_count' => $bookmarks->count(),
                'published_articles_count' => $user->isWriter()
                    ? $user->articles()->published()->count()
                    : 0,
                'comments_count' => $myComments->count(),
            ],
            'bookmarks' => $bookmarks,
            'myArticles' => collect($myArticles),
            'myComments' => $myComments,
            'joinedAt' => $user->created_at,
        ]);
    }

    /**
     * Update the user's profile information and optional avatar.
     */
    public function update(UpdateAccountProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($validated['avatar']);
        }

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->fill($validated);
        $user->save();

        ActivityLogger::log('profile.updated', "{$user->name} memperbarui informasi profil.", $user);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
