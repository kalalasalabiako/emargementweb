<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SeancesController;
use App\Http\Controllers\Api\ClassesController;

/*
|--------------------------------------------------------------------------
| PAGE MOBILE
|--------------------------------------------------------------------------
*/
Route::get('/mobile', function () {
    return view('mobile');
})->name('mobile');

/*
|--------------------------------------------------------------------------
| PAGE D'ACCUEIL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('accueil');
    }

    return redirect()->route('connexion');
});

/*
|--------------------------------------------------------------------------
| PAGE DE CONNEXION
|--------------------------------------------------------------------------
*/
Route::get('/connexion', function () {
    if (Auth::check()) {
        return redirect()->route('accueil');
    }

    return view('connexion');
})->name('connexion');

/*
|--------------------------------------------------------------------------
| ALIAS LOGIN POUR LARAVEL AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return redirect()->route('connexion');
})->name('login');

/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION
|--------------------------------------------------------------------------
*/
Route::post('/connexion', [AuthController::class, 'connexion'])
    ->name('connexion.post');

Route::get('/deconnexion', [AuthController::class, 'deconnexion'])
    ->name('deconnexion');

Route::get('/me', [AuthController::class, 'me'])
    ->name('me');

/*
|--------------------------------------------------------------------------
| DOUBLE AUTHENTIFICATION
|--------------------------------------------------------------------------
*/
Route::get('/2fa', function () {
    return view('auth.twofactor');
})->name('2fa.form');

Route::post('/2fa', [AuthController::class, 'verify2FA'])
    ->name('2fa.verify');

/*
|--------------------------------------------------------------------------
| ROUTES UTILISATEURS CONNECTÉS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/accueil', [AccueilController::class, 'getSeances'])
        ->name('accueil');
});

/*
|--------------------------------------------------------------------------
| ROUTES ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdmin'])->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/accueil/create', [AccueilController::class, 'create'])
        ->name('accueil.create');

    Route::post('/accueil/seances', [AccueilController::class, 'store'])
        ->name('accueil.store');

    Route::get('/accueil/seances/{id}/edit', [AccueilController::class, 'edit'])
        ->name('accueil.edit');

    Route::put('/accueil/seances/{id}', [AccueilController::class, 'update'])
        ->name('accueil.update');

    Route::delete('/accueil/seances/{id}', [AccueilController::class, 'destroy'])
        ->name('accueil.destroy');

    Route::get('/users', [UserController::class, 'index'])
        ->name('users');

    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::get('/users/{id}', [UserController::class, 'show'])
        ->name('users.show');

    Route::put('/users/{id}', [UserController::class, 'update'])
        ->name('users.update');

    Route::delete('/users/{id}', [UserController::class, 'destroy'])
        ->name('users.destroy');

    Route::get('/seances', [SeancesController::class, 'index'])
        ->name('seances');

    Route::get('/seances/create', [SeancesController::class, 'create'])
        ->name('seances.create');

    Route::post('/seances', [SeancesController::class, 'store'])
        ->name('seances.store');

    Route::get('/seances/{id}', [SeancesController::class, 'show'])
        ->name('seances.show');

    Route::get('/seances/{id}/edit-admin', [SeancesController::class, 'edit'])
        ->name('seances.edit');

    Route::put('/seances/{id}', [SeancesController::class, 'update'])
        ->name('seances.update');

    Route::delete('/seances/{id}', [SeancesController::class, 'destroy'])
        ->name('seances.destroy');

    Route::get('/classes', [ClassesController::class, 'index'])
        ->name('classes');

    Route::get('/classes/create', [ClassesController::class, 'create'])
        ->name('classes.create');

    Route::post('/classes', [ClassesController::class, 'store'])
        ->name('classes.store');

    Route::get('/classes/{id}', [ClassesController::class, 'show'])
        ->name('classes.show');

    Route::put('/classes/{id}', [ClassesController::class, 'update'])
        ->name('classes.update');

    Route::delete('/classes/{id}', [ClassesController::class, 'destroy'])
        ->name('classes.destroy');
});