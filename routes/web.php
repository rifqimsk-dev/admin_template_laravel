<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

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

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/data', [UserController::class, 'data'])->name('user.data');

Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');


// Documentation
Route::get('/docs/table', function() {
    $title = 'Data Table';
    return view('docs.datatable', compact('title'));
});

Route::get('/docs/form', function() {
    $title = 'Form';
    return view('docs.form', compact('title'));
});

Route::get('/docs/login', function() {
    $title = 'Login';
    return view('docs.login', compact('title'));
});