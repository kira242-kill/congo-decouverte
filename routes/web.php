<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/','App\Http\Controllers\PostController@home') -> name('home');
Route::get('/profil','App\Http\Controllers\PostController@profil') -> name('profil');
Route::get('/presentation', 'App\Http\Controllers\PostController@presentation') -> name('presentation');
Route::get('/contact', 'App\Http\Controllers\PostController@contact') -> name('contact');
Route::get('/animaux', 'App\Http\Controllers\PostController@animaux') ->name('animaux');
Route::get('/zones', 'App\Http\Controllers\PostController@zones') ->name('zones');
Route::get('/villes', 'App\Http\Controllers\PostController@villes') ->name('villes');
Route::get('/economie', 'App\Http\Controllers\PostController@economie') ->name('economie');
Route::get('/histoire', 'App\Http\Controllers\PostController@histoire') ->name('histoire');
Route::get('/culture', 'App\Http\Controllers\PostController@culture') ->name('culture');

// Traiter l'envoi du formulaire
Route::post('/contact/envoyer', [PostController::class, 'envoyerContact'])->name('contact.envoyer');

// Route dynamique avec un paramètre {nom}
Route::get('/villes/{nom}', [PostController::class, 'showVille'])->name('ville.show');
