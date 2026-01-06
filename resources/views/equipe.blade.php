@php use App\Models\Article;
$membres = [
        [
            'nom' => 'Carlu Valentin',
            'avatar' => 'images/Capitaine.webp',
        ],
        [
            'nom' => 'Deconinck Martin',
            'avatar' => 'images/Rapido.webp',
        ],
        [
            'nom' => 'Grandsart Romain',
            'avatar' => 'images/Capitaine.webp',
        ],
        [
            'nom' => 'Nathan Fraysse',
            'avatar' => 'images/Salut.webp',
        ],
        [
            'nom' => 'Golaz Laure',
            'avatar' => 'images/Russe.webp',
        ],
        [
            'nom' => 'Porcaro Lucas',
            'avatar' => 'images/Rapido.webp',
        ],
        [
            'nom' => 'Roge Allan',
            'avatar' => 'images/Salut.webp',
        ],
    ];
@endphp
@extends("layout.app")

@section('contenu')
    @vite(["resources/css/normalize.css", 'resources/css/equipe.css', 'resources/js/app.js'])
    <h1>Les Ratz</h1>
    <div class="contact-container">
        <div class="grid-equipe">
            @foreach ($membres as $membre)
                <div class="membre">
                    <img src="{{ asset($membre['avatar']) }}" alt="{{ $membre['nom'] }}">
                    <p>{{ $membre['nom'] }}</p>
                </div>
            @endforeach
        </div>
        <h2>Interview d'une fan de reggae</h2>
        <iframe src="https://drive.google.com/file/d/1x_KeU9aaPeq30UpTGBHFa6ygoIRqdOJw/preview" width="1280" height="720"></iframe>
    </div>

@endsection
