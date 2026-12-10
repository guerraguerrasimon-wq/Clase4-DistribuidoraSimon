<?php

use App\Http\Controllers\Admin\ChocolateAdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ColombiaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $chocolates = \App\Models\Chocolate::query()->orderByDesc('id')->get();
    return view('welcome', ['chocolates' => $chocolates]);
})->name('catalogo');

Route::get('/colombia/departamentos', [ColombiaController::class, 'departments'])->name('colombia.departments');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/chocolates', [ChocolateAdminController::class, 'index'])->name('chocolates.index');
    Route::get('/chocolates/{chocolate}/edit', [ChocolateAdminController::class, 'edit'])->name('chocolates.edit');
    Route::put('/chocolates/{chocolate}', [ChocolateAdminController::class, 'update'])->name('chocolates.update');
    Route::delete('/chocolates/{chocolate}', [ChocolateAdminController::class, 'destroy'])->name('chocolates.destroy');
});
