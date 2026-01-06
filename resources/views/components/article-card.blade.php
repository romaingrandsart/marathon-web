@props(['article'])


<article >
    <div class="grille-style">

    @if($article->image)
        <div>
            <a href="{{ route('articles.show', $article) }}"> <img src="{{ asset($article->image) }}" alt="{{ $article->titre }}" > </a>
        </div>
    @endif

    <h2>
            {{ $article->titre }}
    </h2>

    <small>Par <x-user :user="$article->editeur" /></small>

        @if($article->rythme)
            <p class="badge">{{ $article->rythme->texte }}</p>
        @endif


    <x-markdown>
        {!! $article->resume !!}
    </x-markdown>

    
    
    
</div>

</article>
