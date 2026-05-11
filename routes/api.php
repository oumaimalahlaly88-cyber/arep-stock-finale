<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\EntreeController;
use App\Http\Controllers\SortieController;
use App\Http\Controllers\PowerBIController;
use App\Http\Controllers\PowerBIExportController;
use App\Http\Controllers\WebhookController;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\Entree;
use App\Models\Sortie;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ===================== WEBHOOKS (Public) =====================
Route::post('/webhook/entree', [WebhookController::class, 'entreeWebhook']);
Route::post('/webhook/sortie', [WebhookController::class, 'sortieWebhook']);
Route::get('/webhook/alertes', [WebhookController::class, 'alerteStockWebhook']);

// ===================== POWER BI EXPORT (Public) =====================
Route::get('/powerbi/export-all', [PowerBIExportController::class, 'exportAllData']);
Route::get('/powerbi/yearly', [PowerBIController::class, 'getYearlyStats']);
Route::get('/powerbi/categories', [PowerBIController::class, 'getCategoryStats']);
Route::get('/articles-list', [PowerBIController::class, 'getArticles']);

// ===================== STATISTIQUES PUBLIQUES =====================
Route::get('/stats/mouvements', function () {
    $labels = [];
    $entrees = [];
    $sorties = [];
    
    for ($i = 6; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i);
        $labels[] = $date->format('d/m');
        $entrees[] = Entree::whereDate('date_reception', $date->toDateString())->sum('quantite');
        $sorties[] = Sortie::whereDate('date_sortie', $date->toDateString())->sum('quantite');
    }
    
    return response()->json([
        'success' => true,
        'labels' => $labels,
        'entrees' => $entrees,
        'sorties' => $sorties
    ]);
});

Route::get('/stats/categories', function () {
    $categories = Categorie::with('articles')->get();
    
    return response()->json([
        'success' => true,
        'labels' => $categories->pluck('nom'),
        'values' => $categories->map(fn($c) => $c->articles->sum('quantite'))
    ]);
});

// ===================== ROUTES PUBLIQUES (Authentification) =====================
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// ===================== ROUTES PROTÉGÉES (avec token) =====================
Route::middleware('auth:sanctum')->group(function () {
    
    // Authentification
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/change-password', [AuthController::class, 'changePassword']);
    
    // ===================== ARTICLES =====================
    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/{id}', [ArticleController::class, 'show']);
    Route::post('/articles', [ArticleController::class, 'store']);
    Route::put('/articles/{id}', [ArticleController::class, 'update']);
    Route::delete('/articles/{id}', [ArticleController::class, 'destroy']);
    
    // ===================== ENTRÉES =====================
    Route::get('/entrees', [EntreeController::class, 'index']);
    Route::get('/entrees/{id}', [EntreeController::class, 'show']);
    Route::post('/entrees', [EntreeController::class, 'store']);
    Route::put('/entrees/{id}', [EntreeController::class, 'update']);
    Route::delete('/entrees/{id}', [EntreeController::class, 'destroy']);
    
    // ===================== SORTIES =====================
    Route::get('/sorties', [SortieController::class, 'index']);
    Route::get('/sorties/{id}', [SortieController::class, 'show']);
    Route::post('/sorties', [SortieController::class, 'store']);
    Route::put('/sorties/{id}', [SortieController::class, 'update']);
    Route::delete('/sorties/{id}', [SortieController::class, 'destroy']);
});

// ===================== FIN DES ROUTES =====================