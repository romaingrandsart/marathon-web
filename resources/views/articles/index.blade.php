@extends('layout.app')

@push('css')
    @vite(["resources/css/articles/articles.css"])
@endpush

@section('contenu')
    <h1>Les derniers articles</h1>

    <a href="{{ route('articles.create') }}" class="button posabsolute">
        Créer un article
    </a>

   
        <form id="filtre" action="{{ route('articles') }}" method="GET">
            <div>
                <label for="search">Recherche</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}">
            </div>

            <div>
                <label for="rythme_id">Rythme</label>
                <select name="rythme_id" id="rythme_id">
                    <option value="">Tous les rythmes</option>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}" {{ request('rythme_id') == $rythme->id ? 'selected' : '' }}>
                            {{ $rythme->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="accessibilite_id">Accessibilité</label>
                <select name="accessibilite_id" id="accessibilite_id">
                    <option value="">Toutes les accessibilités</option>
                    @foreach($accessibilites as $acc)
                        <option value="{{ $acc->id }}" {{ request('accessibilite_id') == $acc->id ? 'selected' : '' }}>
                            {{ $acc->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit">Filtrer</button>
            <a href="{{ route('articles') }}">Réinitialiser</a>
        </form>
     <div class="container grille">
        @forelse($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p>Aucun article ne correspond à votre recherche.</p>
        @endforelse
         
    </div>
        
@endsection