@php use App\Models\Article; @endphp
@extends("layout.app")
@push('css')
    @vite(["resources/css/articles/create.css"])
@endpush
@section('contenu')

    <body>
    <div class="create">
        <h1>Créer un nouvel article</h1>
        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label for="titre">Titre</label>
                <input
                        type="text"
                        id="titre"
                        name="titre"
                        value="{{ old('titre') }}"
                        placeholder="Titre de l'article"
                        required
                >
                @error('titre')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label id ="resume" for="resume">Résumé</label>
                <textarea
                        id="resume"
                        name="resume"
                        rows="3"
                        placeholder="Résumé de l'article"
                        required
                >{{ old('resume') }}</textarea>
                @error('resume')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="texte">Texte</label>
                <textarea
                        id="texte"
                        name="texte"
                        rows="8"
                        placeholder="Texte de l'article"
                        required
                >{{ old('texte') }}</textarea>
                @error('texte')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div style="margin: 20px 0; border: 1px solid #ccc; padding: 10px;">
                <label for="image">Affiche (PNG ou JPG)</label>
                <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/png, image/jpeg"
                        required
                >
                @error('image')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="media">Média (URL)</label>
                <input
                        type="text"
                        id="media"
                        name="media"
                        value="{{ old('media') }}"
                        placeholder="Media de l'article"
                        required
                >
                @error('media')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="rythme_id">Rythme</label>
                <select
                        id="rythme_id"
                        name="rythme_id"
                        required
                >
                    <option value="">Sélectionne un rythme</option>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}" @selected(old('rythme_id') == $rythme->id)>
                            {{ $rythme->texte }}
                        </option>
                    @endforeach
                </select>
                @error('rythme_id')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="accessibilite_id">Accessibilité</label>
                <select
                        id="accessibilite_id"
                        name="accessibilite_id"
                        required
                >
                    <option value="">Sélectionne une accessibilité</option>
                    @foreach($accessibilites as $acc)
                        <option value="{{ $acc->id }}" @selected(old('accessibilite_id') == $acc->id)>
                            {{ $acc->texte }}
                        </option>
                    @endforeach
                </select>
                @error('accessibilite_id')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="conclusion_id">Conclusion</label>
                <select
                        id="conclusion_id"
                        name="conclusion_id"
                        required
                >
                    <option value="">Sélectionne une conclusion</option>
                    @foreach($conclusions as $conclusion)
                        <option value="{{ $conclusion->id }}" @selected(old('conclusion_id') == $conclusion->id)>
                            {{ $conclusion->texte }}
                        </option>
                    @endforeach
                </select>
                @error('conclusion_id')
                <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="en_ligne">
                    <input
                            type="hidden"
                            name="en_ligne"
                            value="0"
                    >
                    <input
                            type="checkbox"
                            id="en_ligne"
                            name="en_ligne"
                            value="1"
                            @checked(old('en_ligne'))
                    >
                    Publier cet article maintenant
                </label>
                <p>Si non coché, l'article restera en brouillon</p>
            </div>

            <div>
                <button type="submit">Créer l'article</button>
                <a href="{{ route('articles') }}">Annuler</a>
            </div>
        </form>
    </div>
    </body>

@endsection