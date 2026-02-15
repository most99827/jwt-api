<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Visits\VisitController;

Route::get('/', function () {
    return view('welcome');
});

// Route::prefix('visits')->group(function () {
//     Route::get('sales-routes', [VisitController::class, 'getSalesRoutes'])->name('visits.sales-routes');
//     Route::get('customer-info/{site_id}', [VisitController::class, 'getCustomerInfo'])->name('visits.customer-info');
//     Route::get('van-items', [VisitController::class, 'getVanItems'])->name('visits.van-items');
// });