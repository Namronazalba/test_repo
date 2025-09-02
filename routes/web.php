<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProblemController;


Route::get('/', [HomeController::class, 'index'])->name('indexPage');

Route::get('/problems', [ProblemController::class, 'index'])->name('problems');
Route::get('/zoo', [ProblemController::class, 'zooDemo'])->name('zoo.demo');