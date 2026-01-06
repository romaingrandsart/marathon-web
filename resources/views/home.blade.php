@php use App\Models\Article; @endphp
@extends("layout.app")
@push('css')
 @vite(["resources/css/index.css"])
@endpush
@section('contenu')
<div id="imgpres" class="container" style="background-image: url('{{ Vite::asset('resources/images/reggea.jpg') }}');"> <!-- la background image du débit -->
     
</div>

<section id="presentation">
        <h1>Notre histoire</h1>
        <p>Nous sommes des passionnés de Reggae qui avons décidé de se rassembler autour d'un projet commun : créer un blog dédié au Reggae. </p>
</section>


    <div class="container grille">
        

            @forelse ($articles as $article)
                <div class="grille-style">
                    <h3>
                        <a href="{{ route('articles.show', $article->id) }}">
                            {{ $article->titre }}
                        </a>
                    </h3>
                    <p>
                        Publié par :
                        <x-user :user="$article->editeur" />
                    </p>
                    <a href="{{ route('articles.show', $article->id) }}">
                        <span>Lire la suite...</span>
                    </a>
                    <p>{{ $article->likes_count }} likes</p>
                </div>
            
            @empty
                <p>Aucun article trouvé pour le moment.</p>
            @endforelse

        

    </div>

@endsection
