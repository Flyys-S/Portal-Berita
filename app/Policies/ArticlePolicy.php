<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    /**
     * Determine whether the user can view the article.
     */
    public function view(User $user, Article $article): bool
    {
        if ($article->status === Article::STATUS_PUBLISHED) {
            return true;
        }

        return $user->isAdmin() || $article->user_id === $user->id;
    }

    /**
     * Determine whether the user can create articles.
     */
    public function create(User $user): bool
    {
        return $user->isWriter();
    }

    /**
     * Determine whether the user can update the article.
     */
    public function update(User $user, Article $article): bool
    {
        return $user->isAdmin() || ($user->isWriter() && $article->user_id === $user->id);
    }

    /**
     * Determine whether the user can delete the article.
     */
    public function delete(User $user, Article $article): bool
    {
        return $user->isAdmin() || ($user->isWriter() && $article->user_id === $user->id);
    }

    /**
     * Determine whether the user can review (approve/reject) articles.
     */
    public function review(User $user): bool
    {
        return $user->isAdmin();
    }
}
