<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/users', [UserController::class, 'usersList']);
Route::get('/users/datatable', [UserController::class, 'usersDatatable']);
Route::get('/users/create', [UserController::class, 'createUser'])->name('users.create');
Route::post('/users/', [UserController::class, 'storeUser'])->name('users.store');
