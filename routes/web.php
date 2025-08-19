<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkTreeController;

Route::get('/', [LinkTreeController::class, 'index'])->name('home');
