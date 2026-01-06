<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{isset($title) ? $title : "Jam Yard"}}</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        @font-face {
            font-family: 'Milker';
            font-style: normal;
            src: url('{{ Vite::asset('resources/fonts/milker/milker.regular.otf') }}') format('opentype');
        }
    </style>



@vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])

@stack('css')

</head>
<body>



<nav class="navigation">
    <a href="{{ url('/') }}">
        <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="Logo">
    </a>
    <div id="navG">
        <a href="{{route('accueil')}}">Accueil</a>
        <a href="{{route('articles')}}">Articles</a>
        <a href="{{ route('users.index') }}">Auteurs</a>
        <a href="{{route('equipe')}}">Equipe</a>
    </div>

    <div id="navD">
        @auth
            <a href="{{ route('profil', Auth::user()->id) }}">
                {{ Auth::user()->name }}
            </a>
            <a href="{{route("logout")}}"
            onclick="document.getElementById('logout').submit(); return false;">Se deconnecter</a>
            <form id="logout" action="{{route("logout")}}" method="post">
                @csrf
            </form>
        @else
            <a href="{{route("login")}}">Se connecter</a>
            <a href="{{route("register")}}">S'inscrire</a>
        @endauth
    </div>
</nav>

<main>
    @yield("contenu")
    
</main>

<footer>
    <div class="footer-col footer-logo-col">
        <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="Logo Footer" class="footer-logo">
    </div>

    <div class="footer-col">
        <h2>Contacts</h2>
        <a>Instagram</a>
        <a>Facebook</a>
    </div>

    <div class="footer-col">
        <h2>Adresse</h2>
        <a>29 rue du poisson</a>
    </div>
</footer>
</body>
</html>
