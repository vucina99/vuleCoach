<?php

use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::post('/contact', [IndexController::class, 'contactVule']);
Route::get('/get-your-plan', [IndexController::class, 'getYourPlan']);
Route::post('/assessment', [IndexController::class, 'assessment']);

Auth::routes(['register' => false ,  'reset'    => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::delete('/delete/assessments/{id}', [IndexController::class, 'destroy'])
    ->name('assessments.destroy')->middleware("auth");
