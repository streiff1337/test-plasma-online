<?php

use App\Http\Controllers\DemoController;
use App\Http\Controllers\DownloadInvoiceController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->middleware('cache.headers:private;no_store')->group(function () {
    Route::prefix('orders/{order:number}')
        ->where(['order' => preg_quote(config('demo.order_number'))])
        ->name('orders.')
        ->group(function () {
            Route::get('/', [OrderController::class, 'show'])->name('show');
            Route::get('invoice', DownloadInvoiceController::class)->name('invoice');
        });

    Route::patch('demo/scenario', [DemoController::class, 'update'])->name('demo.update');
    Route::post('demo/reset', [DemoController::class, 'reset'])->name('demo.reset');
});
