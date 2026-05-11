<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\EntreeController;
use App\Http\Controllers\SortieController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ApiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===================== ROUTES D'AUTHENTIFICATION =====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================== ROUTES PROTÉGÉES =====================
Route::middleware('auth')->group(function () {
    
    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Paramètres
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/update-password', [SettingsController::class, 'updatePassword'])->name('settings.update-password');
    
    // Export PDF
    Route::prefix('export')->group(function () {
        Route::get('/articles', [ExportController::class, 'exportArticlesPDF'])->name('export.articles');
        Route::get('/entrees', [ExportController::class, 'exportEntreesPDF'])->name('export.entrees');
        Route::get('/sorties', [ExportController::class, 'exportSortiesPDF'])->name('export.sorties');
    });
    
    // AJAX Edit Data
    Route::get('/articles/{id}/edit-data', [ArticleController::class, 'editData'])->name('articles.edit-data');
    Route::get('/entrees/{id}/edit-data', [EntreeController::class, 'editData'])->name('entrees.edit-data');
    Route::get('/sorties/{id}/edit-data', [SortieController::class, 'editData'])->name('sorties.edit-data');
    
    // CRUD Resources
    Route::resource('articles', ArticleController::class);
    Route::resource('entrees', EntreeController::class);
    Route::resource('sorties', SortieController::class);
    Route::resource('fournisseurs', FournisseurController::class);
    Route::resource('divisions', DivisionController::class);
    Route::resource('categories', CategorieController::class);
    
    // Admin Routes
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/users/{id}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    });
});

// ===================== API ROUTES (SANS CSRF - pour Webhooks) =====================
Route::post('/api/webhook', [ApiController::class, 'webhook']);
Route::get('/api/slack-alert', [ApiController::class, 'sendAlertToSlack']);

// ===================== FIN DES ROUTES =====================