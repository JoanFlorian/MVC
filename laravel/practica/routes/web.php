<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/inicio', function () {
    return view('hola');
});

//Ruteador
Route::get('/suma', [sumaController::class,'index']);
Route::post('/suma', [sumaController::class,'suma']);
// Comando para crear un controlador php artisan make:controller (nombre del controlador)Controller   
