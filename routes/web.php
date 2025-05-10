<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AdminController;

Route::get('/', [MenuController::class, 'index']);
Route::get('/menu', [MenuController::class, 'index']);
Route::post('/menu/order', [MenuController::class, 'order']);

Route::get('/admin/login', [AdminController::class, 'showLogin']);
Route::post('/admin/login', [AdminController::class, 'login']);
Route::get('/admin/logout', [AdminController::class, 'logout']);
Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin/products', [AdminController::class, 'store']);
Route::put('/admin/products/{id}', [AdminController::class, 'update']);
Route::post('/admin/products/{id}', [AdminController::class, 'update']);
Route::post('/admin/products/{id}/delete', [AdminController::class, 'destroy']);
