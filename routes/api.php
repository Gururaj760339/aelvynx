<?php

use App\Http\Controllers\CareerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/jobs', [CareerController::class, 'showJobPost']);
Route::post('/apply/jobs', [CareerController::class, 'applyJob']);
