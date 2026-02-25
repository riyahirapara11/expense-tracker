<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CategoryController;

Route::get('/', fn () => redirect()->route('expenses.index'));

Route::resource('expenses',   ExpenseController::class)->except(['show']);
Route::resource('categories', CategoryController::class)->except(['show']);
