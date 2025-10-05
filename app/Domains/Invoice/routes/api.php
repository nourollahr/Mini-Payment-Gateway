<?php

use App\Domains\Invoice\Actions\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::post('/invoices/', [InvoiceController::class, 'create'])->name('invoices.create');
Route::get('/payments', [ListPaymentsController::class, 'list'])->name('payments.list');
Route::get('/payments/{paymentId}', [ReadPaymentController::class, 'read'])->name('payments.read');
Route::post('/invoices/{invoiceId}/pay', [PayInvoiceController::class, 'pay'])->name('invoices.pay');
Route::post('/invoices/{invoiceId}/verify', [VerifyInvoiceController::class, 'verify'])->name('invoices.verify');
