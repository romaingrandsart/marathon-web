<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page Introuvable - 404</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/errors/404.css'])
</head>
<body>

<main>
    <h1 class="error-code">404</h1>

    <h2 class="error-title">Oups ! Page introuvable.</h2>

    <p class="error-description">
        Il semblerait que vous soyez perdu dans le néant.<br>
        La page que vous recherchez n'existe pas ou a été déplacée.
    </p>

    <a href="{{ route('accueil') }}" class="home-button">Retour à l'accueil</a>
</main>

</body>
</html>