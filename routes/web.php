<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartamentosController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\EppController;
use App\Http\Controllers\ValeEquipoController;
use App\Http\Controllers\PanelAdminController;
use App\Http\Controllers\Estadistica;
use App\Http\Controllers\estadisticaValeController;
use App\Http\Controllers\ConsumoController;
use App\Http\Controllers\rolController;
use App\Http\Controllers\Auth\LoginController;

use Illuminate\Support\Facades\Crypt;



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
    // Verificamos si hay usuario autenticado
    if (Auth::check()) {
        $registrerRol = Auth::user()->role;

        if ($registrerRol === 'superAdmin' || $registrerRol === 'admin') {
            return redirect()->route('panel.index'); // Ruta hacia el panel de admins
        } elseif ($registrerRol === 'empleado') {
            return redirect()->route('valeEquipo.index'); // Ruta de empleados
        }
    }

    // Si no está logueado, lo mandamos al login
    return redirect()->route('login');
});


Auth::routes();

Route::resource('departamento', DepartamentosController::class);
Route::resource('area', AreaController::class);
Route::resource('panel', PanelAdminController::class);
Route::resource('empleado', EmpleadoController::class);
Route::resource('vale_equipo', ValeEquipoController::class);


Route::resource('valeEquipo', ValeEquipoController::class);
Route::resource('estadistica', Estadistica::class);
Route::resource('estadisticaVale', estadisticaValeController::class);
Route::resource('rol', rolController::class);
Route::resource('epps', EppController::class);

Route::get('/panel', 'PanelController@index')->name('panel.index');

Route::post('/valeEquipo/{id}','ValeEquipoController@update')->name('valeEquipo.update');
Route::get('/valeEquipo/create', [ValeEquipoController::class, 'create'])->name('valeEquipo.create');


Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::resource('panel', PanelAdminController::class);

Route::get('callEp',[EppController::class,'fetchCar']); 

Route::get('callEmp',[EmpleadoController::class,'fetchEmp']);
Route::get('/fetchEmp', [EmpleadoController::class, 'fetchEmp'])->name('empleado.fetchEmp');

Route::get('/fetchEpp', [EppController::class, 'fetchEpp'])->name('epps.fetchEpp');
Route::get('callDep',[DepartamentosController::class,'fetchDep']);

Route::resource('consumo', ConsumoController::class);

Route::get('/file-import',[ConsumoController::class, 'importView'])->name('import');

Route::post('/import',[ConsumoController::class, 'import'])->name('import');
Route::get('/export-consumo',[ConsumoController::class,'exportConsumo'])->name('export');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


