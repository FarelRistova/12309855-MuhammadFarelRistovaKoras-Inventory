<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    Route::resource('items', ItemController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['items' => 'id']);
    Route::get('/items/export', [ItemController::class, 'export'])->name('items.export');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', CategoryController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['categories' => 'id']);

    Route::get('/users/admin', [UserController::class, 'admin'])->name('users.admin');
    Route::get('/users/operator', [UserController::class, 'operator'])->name('users.operator');
    Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::put('/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
});

Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/lendings/{id}', [LendingController::class, 'detail'])->whereNumber('id')->name('lendings.detail');
    Route::resource('lendings', LendingController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->parameters(['lendings' => 'id']);
    Route::get('/lendings/export', [LendingController::class, 'export'])->name('lendings.export');
    Route::put('/lendings/{id}/returned', [LendingController::class, 'returned'])->name('lendings.returned');

    Route::get('/profile/edit', [UserController::class, 'profileEdit'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'profileUpdate'])->name('profile.update');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
