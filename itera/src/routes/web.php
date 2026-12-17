<?php
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PictureSearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PictureUrlController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

//Raiz (sin autentificación)
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
})->name('welcome');


// Rutas protegidas
Route::middleware('auth')->group(function () {
    // 2. El Home con las imágenes se queda aquí, tras loguearse
    Route::get('home', [PictureUrlController::class, 'publicIndex'])->name('home');
    Route::get('create', [PictureUrlController::class, 'create'])->name('create');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('pictures', PictureUrlController::class);
});

Route::post('/pictures/{pictureUrl}/like', [LikeController::class, 'toggle'])->name('pictures.like');


//Ruta del buscador de imágenes
Route::get('/pictures/search', PictureSearchController::class)->name('pictures.search');

require __DIR__ . '/auth.php';