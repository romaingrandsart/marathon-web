<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function like(Article $article)
    {
        $user = Auth::user();

        $existingNature = $user->likes()->where('article_id', $article->id)->value('nature');

        if (is_null($existingNature)) {
            $user->likes()->attach($article->id, ['nature' => true]);
        } elseif ($existingNature == 1) {
            $user->likes()->detach($article->id);
        } else {
            $user->likes()->updateExistingPivot($article->id, ['nature' => true]);
        }

        return back();
    }

    public function dislike(Article $article)
    {
        $user = Auth::user();

        $existingNature = $user->likes()->where('article_id', $article->id)->value('nature');

        if (is_null($existingNature)) {
            $user->likes()->attach($article->id, ['nature' => false]);
        } elseif ($existingNature == 0 && !is_null($existingNature)) {
            $user->likes()->detach($article->id);
        } else {
            $user->likes()->updateExistingPivot($article->id, ['nature' => false]);
        }

        return back();
    }
}