<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// User CRUD Routes
Route::resource('users', UserController::class);
Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
