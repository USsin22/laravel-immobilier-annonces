<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EcoleController;


Route::get('/', [EcoleController::class, 'accueil'])->name('accueil');

Route::get('/presentation', [EcoleController::class, 'presentation'])->name('presentation');

Route::get('/resultats', [EcoleController::class, 'resultats'])->name('resultats');

Route::get('/contact', [EcoleController::class, 'contact'])->name('contact');

Route::post('/contact', [EcoleController::class, 'envoyerContact'])->name('contact.envoyer');
