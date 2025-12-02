<?php


use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;



/* rutas para editar el perfil del usuario */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/* Recupera las rutas anteriores */
//protege la aplicacion y va a pedir que el usuario se tenga que logear.
Route::prefix('dashboard')->middleware('auth', 'verified')->group(function () {

    /* Ruta para logear usuario al dashboard */
     Route::get('/', function () {
    return view('dashboard');
})->name("dashboard");

    Route::resources([

      'post' => App\Http\Controllers\Dashboard\PostController::class,
      'category' => App\Http\Controllers\Dashboard\CategoryController::class,


    ]);
});


require __DIR__.'/auth.php';




