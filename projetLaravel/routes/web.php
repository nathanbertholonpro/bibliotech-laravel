<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EditeurController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\Gestion;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes web de BiblioTech
|--------------------------------------------------------------------------
| Chaque ligne associe une URL (et un verbe HTTP) à une action.
| ->name('…') donne un nom à la route : dans les vues on écrit
| route('livres.index') plutôt que '/livres' — si l'URL change, rien ne casse.
*/

// Accueil
Route::get('/', [AccueilController::class, 'index'])->name('home');

// Pages statiques : pas besoin de contrôleur
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Fiche 1 — Nouveautés, présentation de la médiathèque et tableau de bord public
Route::get('/nouveautes', [LivreController::class, 'nouveautes'])->name('livres.nouveautes');
Route::view('/mediatheque', 'mediatheque')->name('mediatheque');
Route::get('/tableau-de-bord', [CategorieController::class, 'tableauDeBord'])->name('categories.tableau-de-bord');

// Catalogue public
Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategorieController::class, 'show'])->name('categories.show');
Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
Route::get('/livre/{id}', [LivreController::class, 'show'])->whereNumber('id')->name('livres.show');
Route::get('/recherche', [LivreController::class, 'search'])->name('livres.search');
Route::get('/auteurs/{auteur}', [AuteurController::class, 'show'])->name('auteurs.show');
Route::get('/editeurs/tableau-de-bord', [EditeurController::class, 'tableauDeBord'])->name('editeurs.tableau-de-bord');
Route::get('/editeurs/{editeur}', [EditeurController::class, 'show'])->name('editeurs.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:bibliothecaire,admin'])->prefix('gestion')->name('gestion.')->group(function () {
    Route::resource('livres', Gestion\LivreController::class);
    Route::resource('editeurs', Gestion\EditeurController::class)->except(['show']);
    Route::resource('categories', Gestion\CategorieController::class)
        ->parameters(['categories' => 'categorie'])
        ->except(['show']);
    Route::get('/emprunts/retards', [EmpruntController::class, 'retards'])->name('emprunts.retards');
    Route::post('/emprunts/{emprunt}/retour', [EmpruntController::class, 'retour'])->name('emprunts.retour');
});

Route::middleware(['auth', 'role:admin'])->prefix('gestion')->name('gestion.')->group(function () {
    Route::get('/auteurs/tableau-de-bord', [Gestion\AuteurController::class, 'tableauDeBord'])->name('auteurs.tableau-de-bord');
    Route::resource('auteurs', Gestion\AuteurController::class)->only(['index', 'create', 'store', 'show']);
});

Route::middleware('auth')->group(function () {
    Route::post('/livres/{livre}/emprunter', [EmpruntController::class, 'emprunter'])->name('livres.emprunter');
    Route::get('/mes-emprunts', [EmpruntController::class, 'mes'])->name('emprunts.mes');
});

// Démonstration : paramètre optionnel dans l'URL (séance 1)
Route::get('/demo/hello/{nom?}', function (string $nom = 'Étudiant') {
    return view('demo.hello', ['nom' => $nom]);
})->name('demo.hello');
