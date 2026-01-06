@extends('layout.app')

@push('css')
    @vite(["resources/css/auteurs.css"])
@endpush

@section('contenu')
    <div class="container">
        <h1>Nos Auteurs</h1>

        <form action="{{ route('users.index') }}" method="GET">
            <div>
                <label for="search">Rechercher</label>
                <input
                        id="search"
                        type="text"
                        name="search"
                        placeholder="Chercher un utilisateur..."
                        value="{{ request('search') }}"
                >
            </div>

            <div>
                <label for="rythme">Rythme</label>
                <select id="rythme" name="rythme_id">
                    <option value="">Tous les rythmes</option>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}" @selected(request('rythme_id') == $rythme->id)>
                            {{ $rythme->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="accessibilite">Accessibilité</label>
                <select id="accessibilite" name="accessibilite_id">
                    <option value="">Toutes les accessibilités</option>
                    @foreach($accessibilites as $acc)
                        <option value="{{ $acc->id }}" @selected(request('accessibilite_id') == $acc->id)>
                            {{ $acc->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="conclusion">Conclusion</label>
                <select id="conclusion" name="conclusion_id">
                    <option value="">Toutes les conclusions</option>
                    @foreach($conclusions as $conclusion)
                        <option value="{{ $conclusion->id }}" @selected(request('conclusion_id') == $conclusion->id)>
                            {{ $conclusion->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit">Filtrer</button>
        </form>

        @if ($users->isEmpty())
            <p>Aucun utilisateur trouvé.</p>
        @else
            <div class="users-list">
                @foreach($users as $user)
                    <div class="user-card">
                        <h2>
                            <a href="{{ route('users.show', $user) }}">
                                {{ $user->name }}
                            </a>
                        </h2>
                        <p>{{ $user->mes_articles_count }} article(s) @if($hasFilters) correspondant(s) @else actif(s) @endif</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection