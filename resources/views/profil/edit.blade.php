@extends('layout.app')
@push('css')
    @vite(["resources/css/profil/edit.css"])
@endpush
@section('contenu')

    <h1>Modifier mon profil</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Nom</label><br>
            <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
            >
        </div>

        <br>

        <div>
            <label for="avatar">Avatar</label><br>

            @if ($user->avatar)
                <p>Avatar actuel :</p>
                <img src="{{ asset($user->avatar) }}" alt="Avatar de {{ $user->name }}">
            @endif

            <br>

            <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept="image/*"
            >
        </div>

        <br>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('profil') }}">Annuler</a>
    </form>

@endsection
