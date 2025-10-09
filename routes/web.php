<?php

use App\Http\Controllers\Api\PaymentUploadController;
use App\Http\Controllers\ProfileController;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/upload', function () {
        return view('upload');
    })->name('upload');
    Route::post('/upload', [PaymentUploadController::class, 'store'])->name('upload.store');
    Route::get('/payments', function () {
        $payments = Payment::paginate(10);
        return view('payments', compact('payments'));
    })->name('payments');
    Route::get('/invoices', function () {
        $invoices = Invoice::paginate(10);
        return view('invoices', compact('invoices'));
    })->name('invoices');
});

require __DIR__ . '/auth.php';
