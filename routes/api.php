<?php

use App\Http\Controllers\ControladoraSapataria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('salvar', [ControladoraSapataria::class, 'store']);
Route::get('pedidos', [ControladoraSapataria::class, 'showAll']);
Route::get('pedido/{id}', [ControladoraSapataria::class, 'show']);
Route::put('pedido/{id}/status', [ControladoraSapataria::class, 'mudarStatus']);
Route::put('pedido/{id}/alterar', [ControladoraSapataria::class, 'atualizar']);
Route::get('fechamento', [ControladoraSapataria::class, 'fechamento']);