<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/* ==============================
|  ROTAS PÚBLICAS
|==============================*/

Route::get('/', function () {
    return view('welcome');
});


/* ==============================
|  ROTAS AUTENTICADAS
|==============================*/

Route::middleware(['auth'])->group(function () {

    /* ---------- DASHBOARD ---------- */
    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');


    /* ---------- PERFIL ---------- */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });


    /* ==============================
    |  TAREFAS (NOTES)
    |==============================*/

    Route::prefix('notes')->name('notes.')->group(function () {

        Route::get('/trash', [NoteController::class, 'trash'])->name('trash');
        Route::post('/{id}/restore', [NoteController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force', [NoteController::class, 'forceDelete'])->name('forceDelete');

    });

    Route::resource('notes', NoteController::class);


    /* ==============================
    |  CATEGORIAS
    |==============================*/

    Route::prefix('categories')->name('categories.')->group(function () {

        Route::get('/trash', [CategoryController::class, 'trash'])->name('trash');
        Route::post('/{id}/restore', [CategoryController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force', [CategoryController::class, 'forceDelete'])->name('forceDelete');

    });

    Route::resource('categories', CategoryController::class);


    /* ==============================
    |  ADMIN (APENAS ADMIN)
    |==============================*/

    Route::middleware(['admin'])->prefix('admin')->group(function () {

        Route::resource('users', UserController::class);

    });

    // Alias sem prefixo para manter /users acessível apenas por admin,
    // sem alterar as rotas já existentes em /admin/users.
    Route::middleware(['admin'])->group(function () {
        Route::resource('users', UserController::class)->names('users_plain');
    });

});


require __DIR__.'/auth.php';
