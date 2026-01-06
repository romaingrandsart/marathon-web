<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Conclusion;
use App\Models\Rythme;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(User $user)
    {
        $articles = $user->mesArticles()->where('en_ligne', true)->with('rythme')->get();

        $articlesAimes = $user->likes()->wherePivot('nature', true)->with('rythme')->get();

        $rythmesPreferes = $articlesAimes ->pluck('rythme')->filter()->groupBy('texte')->map(function ($group) {
            return $group->count();
        })->sortByDesc(fn ($count) => $count);

        $nbSuiveurs = $user->suiveurs()->count();
        $nbSuivis = $user->suivis()->count();

        $dejaSuivi = auth()->check() ? auth()->user()->suivis()->where('suivi_id', $user->id)->exists() : false;

        return view('users.show', compact('user','articlesAimes', 'rythmesPreferes', 'nbSuiveurs', 'nbSuivis', 'dejaSuivi', 'articles'));
    }

    public function follow(User $user)
    {
        if (auth()->id() === $user->id) {
            abort(403);
        }

        auth()->user()->suivis()->syncWithoutDetaching($user->id);

        return back();
    }

    public function unfollow(User $user)
    {
        auth()->user()->suivis()->detach($user->id);

        return back();
    }

    public function index(Request $request)
    {
        $query = User::has('mesArticles', '>=', 1)
            ->whereHas('mesArticles', function ($q) {
                $q->where('en_ligne', true);
            });

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('conclusion_id')) {
            $query->whereHas('mesArticles', function ($q) use ($request) {
                $q->where('conclusion_id', $request->conclusion_id)
                    ->where('en_ligne', true);
            });
        }

        if ($request->filled('accessibilite_id')) {
            $query->whereHas('mesArticles', function ($q) use ($request) {
                $q->where('accessibilite_id', $request->accessibilite_id)
                    ->where('en_ligne', true);
            });
        }

        if ($request->filled('rythme_id')) {
            $query->whereHas('mesArticles', function ($q) use ($request) {
                $q->where('rythme_id', $request->rythme_id)
                    ->where('en_ligne', true);
            });
        }

        $users = $query->latest()->get();

        $users->each(function ($user) use ($request) {
            $articlesQuery = $user->mesArticles()->where('en_ligne', true);

            if ($request->filled('conclusion_id')) {
                $articlesQuery->where('conclusion_id', $request->conclusion_id);
            }

            if ($request->filled('accessibilite_id')) {
                $articlesQuery->where('accessibilite_id', $request->accessibilite_id);
            }

            if ($request->filled('rythme_id')) {
                $articlesQuery->where('rythme_id', $request->rythme_id);
            }

            $user->mes_articles_count = $articlesQuery->count();
        });

        $conclusions = Conclusion::all();
        $accessibilites = Accessibilite::all();
        $rythmes = Rythme::all();

        $hasFilters = $request->filled('search') || $request->filled('conclusion_id') || $request->filled('accessibilite_id') || $request->filled('rythme_id');

        return view('users.index', compact('users', 'conclusions', 'accessibilites', 'rythmes', 'hasFilters'));
    }
}
