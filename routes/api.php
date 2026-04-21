<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryService;
use App\Http\Controllers\Api\NewsService;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(CategoryService::class)->prefix('/category')->group(function(){
    Route::get('/', 'get');
    Route::get('/{id?}', 'detail');
    Route::post('/', 'store');
    Route::put('/{id?}', 'update');
    Route::delete('/{id?}', 'destroy');
});

Route::controller(NewsService::class)->prefix('/news')->group(function(){
    Route::get('/', 'get');
    Route::get('/{id?}', 'detail');
    Route::post('/', 'store');
    Route::put('/{id?}', 'update');
    Route::delete('/{id?}', 'destroy');
});