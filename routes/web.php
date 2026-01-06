<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserController;
use App\Models\Article;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('accueil');

Route::get('/equipe', function () {
    return view('equipe');
})->name("equipe");

Route::get('/home', function () {
    $articles = Article::latest()->take(3)->get();

    return view('home', compact('articles'));

})->middleware(['auth'])->name('home');

Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');

Route::post('/articles/{article}/avis', [AvisController::class, 'store'])
    ->middleware('auth')
    ->name('avis.store');

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show');

Route::middleware('auth')->group(function () {

    Route::get('/profil', [ProfilController::class, 'show'])
        ->name('profil');

    Route::get('/profil/edit', [ProfilController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::post('/users/{user}/follow', [UserController::class, 'follow'])
        ->name('users.follow');

    Route::delete('/users/{user}/unfollow', [UserController::class, 'unfollow'])
        ->name('users.unfollow');

    Route::get('/articles/create', [ArticleController::class, 'create'])
        ->name('articles.create');

    Route::post('/articles', [ArticleController::class, 'store'])
        ->name('articles.store');

    Route::post('/articles/{article}/like', [LikeController::class, 'like'])
        ->name('articles.like');

    Route::post('/articles/{article}/dislike', [LikeController::class, 'dislike'])
        ->name('articles.dislike');

});

Route::get('/articles', [ArticleController::class, 'index'])->name('articles');

Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::get('/articles/rythme/{rythme}', [ArticleController::class, 'parRythme'])
    ->name('articles.parRythme');

Route::get('/articles/accessibilite/{accessibilite}', [ArticleController::class, 'parAccessibilite'])
    ->name('articles.parAccessibilite');

Route::get('/articles/conclusion/{conclusion}', [ArticleController::class, 'parConclusion'])
    ->name('articles.parConclusion');

Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');

Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');

Route::get('/utilisateurs', [UserController::class, 'index'])
    ->name('users.index');

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Lien symbolique créé.';
});

use App\Http\Controllers\NotificationController;

Route::get('/notifications', [NotificationController::class, 'index']);
