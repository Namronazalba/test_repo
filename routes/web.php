<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProblemController;


Route::get('/', [HomeController::class, 'index'])->name('indexPage');

Route::get('/problems', [ProblemController::class, 'index'])->name('problems');
Route::get('/zoo', [ProblemController::class, 'zooDemo'])->name('zoo.demo');
Route::post('/problems/guess', [ProblemController::class, 'guessNumber'])->name('problems.guess');
Route::get('/grade', [ProblemController::class, 'showGradeForm'])->name('grade.form');
Route::post('/grade', [ProblemController::class, 'calculateGrade'])->name('grade.calculate');
Route::get('/problems', [ProblemController::class, 'index'])->name('problems');
Route::post('/problems/array-score', [ProblemController::class, 'arrayScore'])->name('problems.arrayScore');