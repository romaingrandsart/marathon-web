<?php

namespace App\View\Components;

use App\Models\Article;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Avis extends Component
{
    /**
     * Create a new component instance.
     */
    public Article $article;

    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    public function render()
    {
        return view('components.avis');
    }
}
