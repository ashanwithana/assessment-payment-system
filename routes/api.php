<?php

use App\Http\Controllers\Api\PaymentUploadController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/upload', [PaymentUploadController::class, 'store']);
