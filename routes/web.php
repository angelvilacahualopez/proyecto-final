<?php

use Illuminate\Support\Facades\Route;
use App\Models\Document;
use App\Http\Controllers\ProfileController;
Route::get('/', function () {
    $docs = Document::query()
        ->where('activo', true)
        ->orderBy('categoria')
        ->orderBy('nombre')
        ->limit(12)
        ->get();

    return view('landing', compact('docs'));
})->name('landing');

/*Rutas Usuario */
Route::middleware(['auth', 'verified', 'active'])->group(function () {

    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    Route::get('/catalogo', function () {
        return view('user.catalogo');
    })->name('catalogo');

    Route::get('/comprar/{document}', function (Document $document) {
        return view('user.comprar', compact('document'));
    })->name('comprar');

    Route::get('/mis-documentos', function () {
        return view('user.mis-documentos');
    })->name('mis-documentos');

    Route::get('/historial-pagos', function () {
        return view('user.historial-pagos');
    })->name('historial-pagos');

    Route::get('/documento/{document}', function (Document $document) {
        return view('user.ver-documento', compact('document'));
    })->name('documento.ver');
});
Route::middleware(['auth','active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*admin*/
Route::middleware(['auth', 'verified', 'active', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/documentos', function () {
            return view('admin.documentos');
        })->name('documentos');

        Route::get('/pagos', function () {
            return view('admin.pagos');
        })->name('pagos');
    });

require __DIR__.'/auth.php';
