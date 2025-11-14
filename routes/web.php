<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FakeLoginController;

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
    return view('index');
});

Route::get('/', [FakeLoginController::class, 'index'])->name('login');
Route::post('/login', [FakeLoginController::class, 'store'])->name('login.store');
Route::get('/hacked', [FakeLoginController::class, 'hacked'])->name('hacked');