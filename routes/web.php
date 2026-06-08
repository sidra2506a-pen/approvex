<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EngineerController;
use App\Http\Controllers\ManagerController;

// Auth
Route::get('/',       [AuthController::class, 'showLogin'])->name('home');
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboard',             [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users',                 [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create',          [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users',                [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/users/{user}/edit',     [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{user}',          [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{user}',       [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/products',              [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products',             [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::put('/products/{product}',    [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
    Route::get('/testing-types',                      [AdminController::class, 'testingTypes'])->name('admin.testing-types');
    Route::post('/testing-types',                     [AdminController::class, 'storeTestingType'])->name('admin.testing-types.store');
    Route::delete('/testing-types/{testingType}',     [AdminController::class, 'destroyTestingType'])->name('admin.testing-types.destroy');
    Route::get('/reports',               [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/audit',                 [AdminController::class, 'audit'])->name('admin.audit');
});

// Engineer routes
Route::prefix('engineer')->middleware(['auth','role:engineer'])->group(function () {
    Route::get('/dashboard',              [EngineerController::class, 'dashboard'])->name('engineer.dashboard');
    Route::get('/records',                [EngineerController::class, 'records'])->name('engineer.records');
    Route::get('/records/create',         [EngineerController::class, 'createRecord'])->name('engineer.records.create');
    Route::post('/records',               [EngineerController::class, 'storeRecord'])->name('engineer.records.store');
    Route::get('/records/{record}/edit',  [EngineerController::class, 'editRecord'])->name('engineer.records.edit');
    Route::put('/records/{record}',       [EngineerController::class, 'updateRecord'])->name('engineer.records.update');
    Route::get('/pipeline',               [EngineerController::class, 'pipeline'])->name('engineer.pipeline');
});

// Manager routes
Route::prefix('manager')->middleware(['auth','role:manager'])->group(function () {
    Route::get('/dashboard',                     [ManagerController::class, 'dashboard'])->name('manager.dashboard');
    Route::get('/decisions',                     [ManagerController::class, 'decisions'])->name('manager.decisions');
    Route::get('/decisions/{record}',            [ManagerController::class, 'showDecision'])->name('manager.decisions.show');
    Route::post('/decisions/{record}/send-cpri', [ManagerController::class, 'sendToCpri'])->name('manager.decisions.send-cpri');
    Route::post('/decisions/{record}/reject',    [ManagerController::class, 'reject'])->name('manager.decisions.reject');
    Route::get('/reports',                       [ManagerController::class, 'reports'])->name('manager.reports');
});
