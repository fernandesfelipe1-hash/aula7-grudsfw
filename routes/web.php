<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\ImagemController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/documentos', [DocumentoController::class, 'index']);
Route::get('/imagens', [ImagemController::class, 'index']);