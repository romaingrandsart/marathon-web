@extends('layout.app')

@push('css')
    @vite(["resources/css/articles/edit.css"])
@endpush

@section('contenu')

    <h1 class="titre-page">Modifier l'article</h1>

    @if ($errors->any())
        <div class="erreurs">
            <ul class="erreurs-liste">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form-article" action="{{ route('articles.update', $article) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="titre" class="form-label">Titre :</label>
            <input type="text" name="titre" id="titre" class="form-input" value="{{ old('titre', $article->titre) }}" required>
        </div>

        <div class="form-group">
            <label for="resume" class="form-label">Resume :</label>
            <textarea name="resume" id="resume" class="form-textarea" required>{{ old('resume', $article->resume) }}</textarea>
        </div>

        <div class="form-group">
            <label for="texte" class="form-label">Contenu :</label>
            <textarea name="texte" id="texte" class="form-textarea" required>{{ old('texte', $article->texte) }}</textarea>
        </div>

        <div class="form-group">
            <label for="image" class="form-label">Affiche (PNG ou JPG) :</label>

            @if($article->image)
                <div class="form-image-preview">
                    <p>Image actuelle :</p>
                    <img src="{{ asset($article->image) }}" alt="Affiche actuelle" class="image-actuelle">
                </div>
            @endif

            <input type="file" name="image" id="image" class="form-file" accept="image/png, image/jpeg">
        </div>

        <div class="form-group">
            <label for="media" class="form-label">Lien Audio (MP3) :</label>
            <input type="text" name="media" id="media" class="form-input" value="{{ old('media', $article->media) }}" required>
        </div>

        <div class="form-group">
            <label for="rythme_id" class="form-label">Rythme :</label>
            <select name="rythme_id" id="rythme_id" class="form-select">
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" {{ $article->rythme_id == $rythme->id ? 'selected' : '' }}>
                        {{ $rythme->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="accessibilite_id" class="form-label">Accessibilite :</label>
            <select name="accessibilite_id" id="accessibilite_id" class="form-select">
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}" {{ $article->accessibilite_id == $accessibilite->id ? 'selected' : '' }}>
                        {{ $accessibilite->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="conclusion_id" class="form-label">Conclusion :</label>
            <select name="conclusion_id" id="conclusion_id" class="form-select">
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}" {{ $article->conclusion_id == $conclusion->id ? 'selected' : '' }}>
                        {{ $conclusion->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group checkbox-group">
            <label class="form-label">
                <input type="checkbox" name="en_ligne" value="1" class="form-checkbox" {{ $article->en_ligne ? 'checked' : '' }}>
                Mettre en ligne ?
            </label>
        </div>

        <button type="submit" class="btn-submit">Mettre à jour</button>
    </form>

    <a href="{{ route('articles.show', $article) }}" class="btn-annuler">Annuler</a>

@endsection
