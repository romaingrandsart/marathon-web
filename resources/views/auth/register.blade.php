@extends("layout.app")
@push('css')
 @vite(["resources/css/auth.css"])
@endpush
@section('contenu')
<div class="form container">
    <form action="{{route("register")}}" method="post">
        <h1>Créer un compte</h1>
        @csrf
        <label for=name">Nom </label>
        <input type="text" name="name" required placeholder="Nom" />
        <label for=email">E-mail </label>
        <input type="email" name="email" required placeholder="E-mail" />
        <label for=password">Mot de passe </label>
        <input type="password" name="password" required placeholder="Mot de passe" />
        <label for=email">Confirmation du mot de passe </label>
        <input type="password" name="password_confirmation" required placeholder="Confirmation du mot de passe" />
        <input type="submit" class="submit-button"/>
        <span class="deja"><h4>Déjà un compte ?</h4><a href="{{route("login")}}">Connectez vous</a></span>

    </form>
    <div>
        <img src="{{Vite::asset('resources/images/reggea.jpg')}}">
    </div>
</div>
@endsection
