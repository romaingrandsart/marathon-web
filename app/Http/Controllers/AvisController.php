<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Avis;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function store(Request $request, Article $article)
    {
        // Validation
        $validated = $request->validate([
            'contenu' => 'required|string|min:3',
        ]);

        // Création du commentaire
        Avis::create([
            'contenu'   => $validated['contenu'],
            'user_id'   => auth()->id(),
            'article_id'=> $article->id,
        ]);

        return back()->with('success', 'Commentaire publié !');
    }
}
