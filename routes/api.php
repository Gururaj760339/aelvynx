<?php

use App\Http\Controllers\AccountRegistrationController;
use App\Http\Controllers\CareerController;
use Illuminate\Support\Facades\Route;

Route::get('/jobs', [CareerController::class, 'showJobPost']);
Route::post('/apply/jobs', [CareerController::class, 'applyJob']);
Route::post('/assets-management/online-registration', [AccountRegistrationController::class, 'accountRegistrations']);
