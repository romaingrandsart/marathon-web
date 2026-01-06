@extends('layout.app')

@push('css')
    @vite(["resources/css/articles/show.css"])
@endpush

@section('contenu')

    @auth
        @if(Auth::id() === $article->user_id)
            <div class="top-actions">
                <a href="{{ route('articles.edit', $article) }}" class="btn-modif">
                    Modifier l'article
                </a>
            </div>
        @endif
    @endauth

    <article class="container">
            <h1>{{ $article->titre }}</h1>

            <div id="entete-article">
                <div id="enteteG">
                    <h3>Par <strong><x-user :user="$article->editeur" /></strong></h3>
                    <span>{{ $article->nb_vues }} Vues</span>
                    <span>Publié le {{ $article->created_at->format('d/m/Y') }} - Modifié le {{ $article->updated_at->format('d/m/Y') }}</span>
                </div>

                @if($article->image)
                    <div id="enteteD">
                        <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}">
                    </div>
                @endif
            </div>

        <div>
            <h3>Ecouter le morceau</h3>
            <audio controls>
                <source src="{{ $article->media }}" type="audio/mpeg">
                Votre navigateur ne supporte pas l'élément audio.
            </audio>
        </div>

        <div id="resume">
            <div>
                <p>Résumé : </p>
                <x-markdown>
                    {!! $article->resume !!}
                </x-markdown>
            </div>
            <div>
                <p>Article : </p>
                <x-markdown>
                    {!! $article->texte !!}
                </x-markdown>
            </div>
        </div>


        <div>
            <h3>Caracteristiques</h3>
            <ul>
                <li>
                    <strong>Rythme :</strong>
                    @if($article->rythme)
                        <a href="{{ route('articles.parRythme', $article->rythme) }}">
                            {{ $article->rythme->texte }}
                        </a>
                    @else
                        Non défini
                    @endif
                </li>

                <li>
                    <strong>Accessibilité :</strong>
                    @if($article->accessibilite)
                        <a href="{{ route('articles.parAccessibilite', $article->accessibilite) }}">
                            {{ $article->accessibilite->texte }}
                        </a>
                    @else
                        Non défini
                    @endif
                </li>

                <li>
                    <strong>Conclusion :</strong>
                    @if($article->conclusion)
                        <a href="{{ route('articles.parConclusion', $article->conclusion) }}">
                            {{ $article->conclusion->texte }}
                        </a>
                    @else
                        Non défini
                    @endif
                </li>
            </ul>
        </div>

        <div>
            <h3>Likes</h3>

            <div class="like-container">
                @auth
                    <form action="{{ route('articles.like', $article) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-like">
                            @if(Auth::user()->likes()->where('article_id', $article->id)->wherePivot('nature', true)->exists())
                                Liké (Retirer)
                            @else
                                Like
                            @endif
                        </button>
                    </form>

                    <form action="{{ route('articles.dislike', $article) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-dislike">
                            @if(Auth::user()->likes()->where('article_id', $article->id)->wherePivot('nature', false)->exists())
                                Disliké (Retirer)
                            @else
                                Dislike
                            @endif
                        </button>
                    </form>
                @endauth

                @guest
                    <p><a href="{{ route('login') }}">Connecte-toi pour liker ou disliker cet article</a></p>
                @endguest
            </div>

            <p>
                {{ $article->likes()->wherePivot('nature', true)->count() }} likes
                {{ $article->likes()->wherePivot('nature', false)->count() }} dislikes
            </p>

            <hr>

            <x-avis :article="$article" /> <!-- (Le composant gère tout l'affichage de l'avis au cas où :) -->

        </div>

        <div>
            <a href="{{ route('articles') }}">Retour</a>
        </div>
    </article>

@endsection