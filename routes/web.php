<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/layouts', [ApplicationsController::class, 'mainIndex'])->name('layouts.app');
Route::get('/dashboard', [ApplicationsController::class, 'showDashboard'])->name('dashboard.dashboard');
Route::get('/applications', [ApplicationsController::class, 'showApplication'])->name('applications.index');
Route::post('/applications', [ApplicationsController::class, 'storeApplication'])->name('applications.store');

