<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $articles = Article::where('en_ligne', 1)
            ->withCount(['likes' => function ($query) {
                $query->where('nature', 1);
            }])
            ->orderByDesc('likes_count')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('home', compact('articles'));
    }
}
