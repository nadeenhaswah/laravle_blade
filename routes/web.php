<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [PageController::class, 'dashboard']);

Route::get('/form', [PageController::class, 'form']);

Route::get('/table', [PageController::class, 'table']);
