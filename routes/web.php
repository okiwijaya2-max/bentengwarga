<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    
    // Admin Resources
    Route::resource('admin/articles', \App\Http\Controllers\Admin\ArticleController::class)->names('admin.articles');
    Route::resource('admin/scenarios', \App\Http\Controllers\Admin\ScenarioController::class)->names('admin.scenarios');
    Route::resource('admin/pinjol', \App\Http\Controllers\Admin\PinjolController::class)->names('admin.pinjol');
    Route::resource('admin/legal', \App\Http\Controllers\Admin\LegalDocumentController::class)->names('admin.legal');
});

// Education Portal
Route::get('/edukasi', [\App\Http\Controllers\EducationController::class, 'index'])->name('edukasi');
Route::get('/edukasi/{slug}', [\App\Http\Controllers\EducationController::class, 'show'])->name('edukasi.show');

// Obfuscate login
$adminPath = env('ADMIN_LOGIN_PATH', 'hany4dmin');

Route::get('/' . $adminPath, [\Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::class, 'create'])
    ->middleware(['guest:'.config('fortify.guard')])
    ->name('login');

$limiter = config('fortify.limiters.login');
Route::post('/' . $adminPath, [\Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::class, 'store'])
    ->middleware(array_filter([
        'guest:'.config('fortify.guard'),
        $limiter ? 'throttle:'.$limiter : null,
    ]));

Route::any('/login', function () {
    abort(404);
});
