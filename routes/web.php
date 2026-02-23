<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\ResponsesController;
use App\Http\Controllers\UserController;


Route::get('auth/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('auth/postLogin', [AuthController::class, 'login'])->name('postLogin');


Route::middleware('auth')->group(function () {

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('aspirasi', AspirasiController::class);

    Route::post('/aspirasi/{aspirasi}/responses', 
        [ResponsesController::class, 'store']
    )->name('responses.store');

    Route::put('/aspirasi/{aspirasi}/update-status',
        [AspirasiController::class, 'updateStatus']
    )->middleware('CekRole:admin')->name('aspirasi.updateStatus');


    Route::middleware('CekRole:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
    });

});
