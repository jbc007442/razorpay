<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RazorpayController;

Route::get('/payment', [RazorpayController::class, 'showPaymentForm']);
Route::post('/create-order', [RazorpayController::class, 'createOrder']);
Route::post('/verify-payment', [RazorpayController::class, 'verifyPayment']);


