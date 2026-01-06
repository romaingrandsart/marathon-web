<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Conclusion;
use App\Models\Rythme;
use App\Notifications\NouvelArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::visiblePour(Auth::user())
            ->with(['editeur', 'rythme']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                    ->orWhere('resume', 'like', "%{$search}%");
            });
        }

        if ($request->filled('rythme_id')) {
            $query->where('rythme_id', $request->rythme_id);
        }

        if ($request->filled('accessibilite_id')) {
            $query->where('accessibilite_id', $request->accessibilite_id);
        }

        $articles = $query->latest()->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();

        return view('articles.index', compact('articles', 'rythmes', 'accessibilites'));
    }

    public function show(Article $article)
    {
        $user = Auth::user();

        if (!$article->en_ligne && (!$user || $user->id !== $article->user_id)) {
            abort(403);
        }

        $article->increment('nb_vues');
        $article->load(['editeur', 'rythme', 'accessibilite', 'conclusion']);

        return view('articles.show', compact('article'));
    }

    public function parRythme(Rythme $rythme)
    {
        $articles = Article::visiblePour(Auth::user())
            ->where('rythme_id', $rythme->id)
            ->with(['editeur', 'rythme'])
            ->latest()
            ->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();

        return view('articles.index', compact('articles', 'rythmes', 'accessibilites'));
    }

    public function parAccessibilite(Accessibilite $accessibilite)
    {
        $articles = Article::visiblePour(Auth::user())
            ->where('accessibilite_id', $accessibilite->id)
            ->with(['editeur', 'rythme'])
            ->latest()
            ->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();

        return view('articles.index', compact('articles', 'rythmes', 'accessibilites'));
    }

    public function parConclusion(Conclusion $conclusion)
    {
        $articles = Article::visiblePour(Auth::user())
            ->where('conclusion_id', $conclusion->id)
            ->with(['editeur', 'rythme'])
            ->latest()
            ->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();

        return view('articles.index', compact('articles', 'rythmes', 'accessibilites'));
    }

    public function create()
    {
        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.create', compact('rythmes', 'accessibilites', 'conclusions'));
    }

    public function edit(Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            abort(403);
        }

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.edit', compact('article', 'rythmes', 'accessibilites', 'conclusions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png|max:2048',
            'media' => 'required|string',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');

            $imagePath = '/storage/' . $path;
        }

        $article = Article::create([
            'titre' => $validated['titre'],
            'resume' => $validated['resume'],
            'texte' => $validated['texte'],
            'image' => $imagePath,
            'media' => $validated['media'],
            'rythme_id' => $validated['rythme_id'],
            'accessibilite_id' => $validated['accessibilite_id'],
            'conclusion_id' => $validated['conclusion_id'],
            'user_id' => Auth::id(),
            'en_ligne' => $request->boolean('en_ligne'),
            'nb_vues' => 0,
        ]);

        if ($article->en_ligne && $article->editeur) {
            $suiveurs = $article->editeur->suiveurs;
            foreach ($suiveurs as $suiveur) {
                $suiveur->notify(new NouvelArticleNotification($article));
            }
        }

        return redirect()->route('articles.show', $article)->with('success', 'Article créé avec succès !');
    }

    public function update(Request $request, Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'required|string',
            'texte' => 'required|string',
            'media' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png|max:2048',
            'rythme_id' => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id' => 'required|exists:conclusions,id',
        ]);

        $wasEnLigne = $article->en_ligne;

        $article->fill($validated);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $article->image = '/storage/' . $path;
        }

        $article->en_ligne = $request->boolean('en_ligne');

        $article->save();

        if (!$wasEnLigne && $article->en_ligne && $article->editeur) {
            foreach ($article->editeur->suiveurs as $suiveur) {
                $suiveur->notify(new NouvelArticleNotification($article));
            }
        }

        return redirect()->route('articles.show', $article);
    }

}