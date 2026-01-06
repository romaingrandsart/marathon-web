@extends("layout.app")

@push('css')
 @vite(["resources/css/auth.css"])
@endpush


@section('contenu')
    <div class="form container">
        <form  action="{{route("login")}}" method="post">
            <h1>Connexion</h1>
            @csrf
            <label for=email">E-mail </label>
            <input type="email" name="email" required placeholder="E-mail" />
            <label for="password">Mot de passe </label>
            <input type="password" name="password" required placeholder="Mot de passe" />
            <span class="remember"><label for="remember">Se souvenir de moi</label><input type="checkbox" name="remember"/></span>
            <input type="submit" />
        </form>
        <div>
            <img src="{{Vite::asset('resources/images/reggea.jpg')}}">
        </div>
    </div>
@endsection