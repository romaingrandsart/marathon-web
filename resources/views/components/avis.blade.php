<div>
    <h3>Avis & Commentaires</h3>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @auth
        <div>
            <h4>Écrire un commentaire</h4>

            <form action="{{ route('avis.store', $article) }}" method="POST">
                @csrf

                <textarea name="contenu" rows="4" required placeholder="Votre commentaire...">{{ old('contenu') }}</textarea>

                @error('contenu')
                <p style="color:red">{{ $message }}</p>
                @enderror

                <button type="submit">Publier</button>
            </form>
        </div>
    @endauth

    @guest
        <p>
            <a href="{{ route('login') }}">
                Connectez-vous pour écrire un commentaire
            </a>
        </p>
    @endguest

    <h4>Commentaires ({{ $article->avis->count() }})</h4>

    @forelse($article->avis as $avis)
        <div>
            <strong>
                <x-user :user="$avis->user" />
            </strong>
            : {{ $avis->contenu }}
        </div>
    @empty
        <p>Soyez le premier à donner votre avis !</p>
    @endforelse
</div>
