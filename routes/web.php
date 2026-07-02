<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\MusicaController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redireciona a página raiz para a listagem de álbuns
Route::get('/', function () {
    return redirect()->route('albuns.index');
});

// Rotas do tipo Resource para Álbuns e Músicas
Route::resource('albuns', AlbumController::class);
Route::resource('musicas', MusicaController::class);

Route::resource('posts', PostController::class);

Route::middleware('auth')->group(function () {

    // Rotas de comentários
    Route::post('/comentarios', [ComentarioController::class, 'store'])
        ->name('comentarios.store');

    Route::delete('/comentarios/{comentario}', [ComentarioController::class, 'destroy'])
        ->name('comentarios.destroy');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';