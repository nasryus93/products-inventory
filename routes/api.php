<?php

use Illuminate\Support\Facades\Route;

Route::get('products', [ProductsController::class, 'index']);
Route::post('products', [ProductsController::class, 'store']);
