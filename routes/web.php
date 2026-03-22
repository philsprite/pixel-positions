<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\CareerController;

Route::get('/', [JobController::class, 'index']);

Route::get('/jobs/create', [JobController::class, 'create'])->middleware('auth');
Route::post('/jobs', [JobController::class, 'store'])->middleware('auth');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->middleware('auth')->name('jobs.edit');
Route::patch('/jobs/{job}', [JobController::class, 'update'])->middleware('auth')->name('jobs.update');
Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->middleware('auth')->name('jobs.destroy');

Route::get('/salaries', [SalaryController::class, 'index'])->name('salaries.index');

Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::get('/companies/{employer}', [CompanyController::class, 'show'])->name('companies.show');

Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');

Route::get('/search', SearchController::class);
Route::get('/tags/{tag:name}', TagController::class)->name('tags.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionController::class, 'create']);
    Route::post('/login', [SessionController::class, 'store']);

});

Route::delete('/logout', [SessionController::class, 'destroy'])->middleware('auth');