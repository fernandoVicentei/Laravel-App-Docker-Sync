<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CuotaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresaController;
use App\Models\Empresa;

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

Route::get('/', function(){
        $empresa = Empresa::first();
        $qr = isset($empresa?->qr) ? asset('storage/' . $empresa->qr) : '';
        $telefono = $empresa?->telefono ?? 'No definido';
        return view('extern.index', compact('qr', 'telefono'));
    });

/* Route::get('/', function () {
    return view('welcome');
}); */

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/* Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return view('home'); // Vista que usa el layout con sidebar
    })->name('home');
}); */
Route::middleware('auth')->group(function () {
    Route::resource('clientes', ClienteController::class);

    Route::get('/cuotas', [CuotaController::class, 'index'])->name('cuotas.index');
    Route::post('/cuotas', [CuotaController::class, 'store'])->name('cuotas.store');
    Route::get('/cuotas/{cuota}', [CuotaController::class, 'show'])->name('cuotas.show');
    Route::put('/cuotas/{cuota}', [CuotaController::class, 'update'])->name('cuotas.update');
    Route::delete('/cuotas/{cuota}', [CuotaController::class, 'destroy'])->name('cuotas.destroy');

    // Ruta adicional para procesar pagos
    Route::post('/cuotas/{cuota}/pagar', [CuotaController::class, 'registrarPago'])->name('cuotas.pagar');

    Route::get('/empresa', [EmpresaController::class, 'index'])->name('empresa.index');
    //Route::get('/empresa/edit', [EmpresaController::class, 'edit'])->name('empresa.edit');
    Route::post('/empresa/update', [EmpresaController::class, 'update'])->name('empresa.update');
    Route::delete('/empresa/delete', [EmpresaController::class, 'destroy'])->name('empresa.destroy');
});

