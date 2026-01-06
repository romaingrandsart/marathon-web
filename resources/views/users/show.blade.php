@extends('layout.app')

@push('css')
    @vite(["resources/css/articles/articles.css"])
    @vite(["resources/css/user.css"])
@endpush

@section('contenu')
    <div class="container">
        <h1>{{ $user->name }}</h1>

        <div class="profile-header">
            @if ($user->avatar)
                <div class="profile-avatar">
                    <img src="{{ asset($user->avatar) }}" alt="Avatar de {{ $user->name }}">
                </div>
            @endif

            <div class="profile-info">
                <div class="profile-stats">
                    <p><strong>{{ $nbSuiveurs }}</strong> suiveur(s)</p>
                    <p><strong>{{ $nbSuivis }}</strong> suivi(s)</p>
                </div>

                @if(auth()->check() && auth()->id() !== $user->id)
                    <div class="profile-actions">
                        @if($dejaSuivi)
                            <form method="POST" action="{{ route('users.unfollow', $user) }}">
                                @csrf
                                @method('DELETE')
                                <button>Ne plus suivre</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('users.follow', $user) }}">
                                @csrf
                                <button>Suivre</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <hr>

        <h2>Articles publiés</h2>
        <div class="container grille">
        @forelse($articles as $article)
                <x-article-card :article="$article" />
            @empty
                <p>Aucun article publié.</p>
            @endforelse
        </div>
        <hr>

        <h2>Articles aimés</h2>
        @forelse($articlesAimes as $article)
            <div class="liked-articles">
                <article class="liked-article">
                    <h3>{{ $article->titre }}</h3>
                    <p>{{ $article->resume }}</p>
                    <small>Rythme : {{ $article->rythme->texte ?? '—' }}</small>
                </article>
            </div>
        @empty
            <p>Aucun article aimé.</p>
        @endforelse

        <hr>

        <h2>Rythmes préférés</h2>
        @forelse($rythmesPreferes as $rythme => $count)
            <div class="preferred-rhythms">
                <div class="rhythm-item">
                    <p>{{ $rythme }}</p>
                    <p class="rhythm-count">{{ $count }}</p>
                </div>
            </div>
        @empty
            <p>Aucune préférence détectée.</p>
        @endforelse
    </div>
@endsection