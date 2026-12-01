<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\PublicFormController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

// Formulaires du site public (contact et lettre d'information)
Route::post('/api/contact', [PublicFormController::class, 'contact']);
Route::post('/api/newsletter', [PublicFormController::class, 'newsletter']);

// Espace d'administration
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('realisations', Admin\RealisationController::class)->except('show');
        Route::resource('articles', Admin\ArticleController::class)->except('show');

        Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
        Route::patch('messages/{message}', [Admin\MessageController::class, 'update'])->name('messages.update');
        Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('abonnes', [Admin\AbonneController::class, 'index'])->name('abonnes.index');
        Route::patch('abonnes/{abonne}', [Admin\AbonneController::class, 'toggle'])->name('abonnes.toggle');
        Route::delete('abonnes/{abonne}', [Admin\AbonneController::class, 'destroy'])->name('abonnes.destroy');
        Route::post('lettres', [Admin\AbonneController::class, 'envoyer'])->name('lettres.store');

        Route::get('prestations', [Admin\ReferentielController::class, 'prestations'])->name('prestations.index');
        Route::get('clients', [Admin\ReferentielController::class, 'clients'])->name('clients.index');
        Route::get('temoignages', [Admin\ReferentielController::class, 'temoignages'])->name('temoignages.index');
        Route::get('utilisateurs', [Admin\ReferentielController::class, 'utilisateurs'])->name('utilisateurs.index')->middleware('can:admin');
    });
});
