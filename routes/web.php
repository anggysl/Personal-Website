<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EducationHistoryController;
use App\Models\Profile;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'profile']);
Route::get('/profile', [HomeController::class, 'profile']);

/*
|--------------------------------------------------------------------------
| EDUCATION CRUD
|--------------------------------------------------------------------------
*/

Route::get('/education', [EducationHistoryController::class, 'index'])
    ->name('education.index');



Route::post('/education', [EducationHistoryController::class, 'store'])
    ->name('education.store');



Route::put('/education/{id}', [EducationHistoryController::class, 'update'])
    ->name('education.update');

Route::delete('/education/{id}', [EducationHistoryController::class, 'destroy'])
    ->name('education.destroy');

    Route::get('/contact', function () {

    $profile = Profile::first();

    return view('contact', compact('profile'));
});