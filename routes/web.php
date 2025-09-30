<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourrierController;
use App\Http\Controllers\TypeCourrierController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SuiviCourrierController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ici, nous définissons toutes les routes web de l'application.
| Elles sont automatiquement protégées par le middleware "auth".
|
*/

// Rediriger la racine vers login si non connecté
Route::get('/', function () {
    return redirect()->route('login');
});

// Tableau de bord (protégé)
Route::get('/home', [HomeController::class, 'index'])
    ->name('home')
    ->middleware('auth');

// Routes protégées (nécessitent connexion)
Route::middleware(['auth'])->group(function () {

    /**
     * 🔹 Profil utilisateur
     */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
    });

    /**
     * 🔹 Courriers
     */
    Route::get('courriers/data', [CourrierController::class, 'getData'])->name('courriers.data'); // ⚠️ DataTables AJAX
    Route::resource('courriers', CourrierController::class);

    /**
     * 🔹 Types de courriers
     */
    Route::resource('typeCourriers', TypeCourrierController::class);

    /**
     * 🔹 Suivi des courriers
     */
    Route::resource('suiviCourriers', SuiviCourrierController::class);

    /**
     * 🔹 Notifications
     */
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/mark-as-read/{id}', [NotificationController::class, 'markAsRead'])->name('markAsRead');
        Route::post('/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('markAllAsRead');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
    });

});

// Auth routes (login, register, reset password)
Auth::routes();
