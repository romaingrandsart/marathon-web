@extends('layout.app')
@push('css')
    @vite(["resources/css/profil/show.css"])
@endpush
@section('contenu')
    <div class="container">
        <h1>Ma page personnelle</h1>

        <hr>

        <h2>Mon profil</h2>

        <div class="profile-section">
            <p><strong>Nom :</strong> {{ $user->name }}</p>

            @if ($user->avatar)
                <div class="profile-avatar">
                    <img src="{{ asset(str_replace('http://localhost', '', $user->avatar)) }}" alt="Avatar de {{ $user->name }}">
                </div>
            @endif

            <a href="{{ route('profil.edit') }}">Modifier mon profil</a>
        </div>

        <hr>

        <h3>Notifications</h3>
        <div class="notifications-list">
            @forelse ($notifications as $notification)
                <ul>
                    <li>
                        <span>
                            Nouvel article: <strong>{{ $notification->data['article_title'] }}</strong>
                            par {{ $notification->data['user_name'] }}
                        </span>
                        <a href="{{ route('articles.show', $notification->data['article_id']) }}">Voir</a>
                    </li>
                </ul>
            @empty
                <p>Aucune notification</p>
            @endforelse
        </div>

        <hr>

        <h2>Mes suivis</h2>

        @if ($user->suivis->isEmpty())
            <p>Vous ne suivez personne.</p>
        @else
            <div class="items-list">
                <ul>
                    @foreach ($user->suivis as $suivi)
                        <li>
                            <div class="user-component">
                                <x-user :user="$suivi" />
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <hr>

        <h2>Mes articles en cours de rédaction</h2>

        @if ($drafts->isEmpty())
            <p>Aucun article en cours.</p>
        @else
            <div class="items-list">
                <ul>
                    @foreach ($drafts as $article)
                        <li>
                            <span>{{ $article->titre }}</span>
                            <a href="{{ route('articles.show', $article->id) }}">Voir</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <hr>

        <h2>Articles que j'ai aimés</h2>

        @if ($likedArticles->isEmpty())
            <p>Aucun article aimé.</p>
        @else
            <div class="items-list">
                <ul>
                    @foreach ($likedArticles as $article)
                        <li>
                            <span>
                                <strong>{{ $article->titre }}</strong>
                                <br>
                                <small>
                                    par {{ \App\Models\User::find($article->user_id)?->name ?? 'Utilisateur inconnu' }}
                                </small>
                            </span>
                            <a href="{{ route('articles.show', $article->id) }}">Voir</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <hr>

        @auth
            @if (Auth::id() === $user->id)
                @if (!$recommendations->isEmpty())
                    <div class="recommendations-section">
                        <h3>Utilisateurs ayant les mêmes goûts que moi :</h3>
                        @foreach($recommendations as $recommended)
                            <div class="recommendation-item">
                                <div class="user-component">
                                    <x-user :user="$recommended" />
                                </div>
                                <p>{{ $recommended->common_count }} article(s) du même style</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>Aucune recommandation pour le moment. Likez des articles pour en découvrir !</p>
                @endif
            @endif
        @endauth
    </div>
@endsection