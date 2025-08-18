<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SummaryController;

Route::get('/', [SummaryController::class, 'create'])->name('summaries.create');
Route::post('/summaries', [SummaryController::class, 'store'])->name('summaries.store');
