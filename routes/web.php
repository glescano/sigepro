<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
  |--------------------------------------------------------------------------
  | Web Routes
  |--------------------------------------------------------------------------
  |
  | Here is where you can register web routes for your application. These
  | routes are loaded by the RouteServiceProvider and all of them will
  | be assigned to the "web" middleware group. Make something great!
  |
 */

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource("materias-primas", \App\Http\Controllers\MateriaPrimaController::class);
    Route::resource("manos-obra", App\Http\Controllers\ManoObraController::class);
    Route::resource("productos", App\Http\Controllers\ProductoController::class);
    Route::resource("productos-manoobra", App\Http\Controllers\ProductoManoObraController::class);
    
    Route::post('/productos-manoobra/getTotalHoras', [App\Http\Controllers\ProductoManoObraController::class, "getTotalHoras"])
            ->name('productos-manoobra.getTotalHoras');
    
    
    Route::resource("productos-materiaprima", App\Http\Controllers\ProductoMateriaPrimaController::class);

    Route::get('productos-manoobra/create/{productos_manoobra}',
                    [App\Http\Controllers\ProductoManoObraController::class, "createWithProduct"])
            ->name("productos-manoobra.createWithProduct");
    Route::get('productos-materiaprima/create/{productos_materiaprima}',
                    [App\Http\Controllers\ProductoMateriaPrimaController::class, "createWithProduct"])
            ->name("productos-materiaprima.createWithProduct");

    Route::resource("clientes", \App\Http\Controllers\ClienteController::class);
    Route::resource("presupuestos", App\Http\Controllers\PresupuestoController::class);
    Route::resource("costos-indirectos", App\Http\Controllers\CostoIndirectoController::class);
    Route::resource("parametros", App\Http\Controllers\ParametroController::class);
});

require __DIR__ . '/auth.php';
