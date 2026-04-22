<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Berandacontroller;
use App\Http\Controllers\Dashboardcontroller;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NewsController;
use Illuminate\Auth\Events\Login;
use App\Http\Controllers\LoginController;
use Illuminate\Auth\Events\Logout;
use App\Http\Controllers\RegisterController;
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
//     return view('Beranda.index');
// });

route::get(uri: '/', action:[Berandacontroller::class, 'index'])->name('beranda.index');


Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');
// Route::resource('categories', CategoryController::class);

Route::middleware('auth')->prefix('dashboard')->group(function(){
    Route::controller(NewsController::class)->group(function () {
        Route::get('/news', 'index')->name('news.index');
        Route::get('/news/create', 'create')->name('news.create');
        Route::get('/news/edit/{id}/{slug}', 'edit')->name('news.edit');
        Route::post('/news/store', 'store')->name('news.store');
        Route::put('/news/{id}/{slug}', 'update')->name('news.update');
        Route::post('/news/upload-img', 'uploadImage')->name('news.uploadImage');
        Route::delete('/news/{id}/{slug}', 'destroy')->name('news.destroy');
    });
    Route::controller(CategoryController::class)->group(function(){
        Route::get('/categories', 'index')->name('categories.index');
        Route::get('/categories/create', 'create')->name('categories.create');
        Route::get('/categories/edit/{id}', 'edit')->name('categories.edit');
        Route::post('/categories/store', 'store')->name('categories.store');
        Route::put('/categories/{id}', 'update')->name('categories.update');
        Route::delete('/categories/{id}', 'destroy')->name('categories.destroy');
    });
});

Route::controller(LoginController::class)->prefix('login')->group(function(){
    Route::get('', 'index')->name('login');
    Route::post('', 'auth');
    Route::post('logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->prefix('register')->group(function(){
    Route::get('', 'index')->name('register');
    Route::post('', 'store')->name('register.store');
});