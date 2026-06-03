<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('app');
})->name('dashboard');

Route::get('/login', [AuthController::class, 'index'])->name('login.index');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/register', [AuthController::class, 'registerIndex'])->name('register.index');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::get('/task/create', [TaskController::class, 'create'])->name('tasks.create');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::get('/task/edit/{id}', [TaskController::class, 'edit'])->name('tasks.edit');
Route::put('/task/update/{id}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('/task/delete/{id}', [TaskController::class, 'delete'])->name('tasks.delete');
