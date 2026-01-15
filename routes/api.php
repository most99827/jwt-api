<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DataTable\DataTableController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\LoadRequestController;
use App\Http\Controllers\ManageLoadRequestController;
use App\Http\Controllers\ProductUnloadRequest\ProductUnloadRequestController;
use App\Http\Controllers\Search\ProductLoadRequestSearchController;
use App\Http\Controllers\Search\UnloadProductRequestSearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('jwt.refresh');

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/check-otp', [AuthController::class, 'checkOtp']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

Route::prefix('auth')->middleware('jwt.refresh')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::prefix('users')->middleware('jwt.refresh')->group(function () {
    Route::get('', [UserController::class, 'index']);
    Route::get('/{id}', [UserController::class, 'show']);
});

Route::group(['prefix' => 'search','middleware' => ['auth:api','jwt.refresh']], function () {
    Route::get('/products', ProductLoadRequestSearchController::class);
});

Route::apiResource('load-requests', LoadRequestController::class)->middleware(['auth:api','jwt.refresh'])->only('store');

Route::prefix('get-dataTable')->middleware('jwt.refresh')->name('get-dataTable.')->group(function () {
    Route::get('{prefix}', [DataTableController::class, 'getData'])->name('getData');
});

//['prefix' => 'search', 'middleware' => ['auth:api', 'jwt.refresh']]
//Route::prefix('unload-requests')->middleware('jwt.refresh')->group(function () {
//    Route::get('', [ProductUnloadRequestController::class,'getReturnReasons']);
//    Route::get('/{product_id}/get-available-uom', [ProductUnloadRequestController::class,'getProductUoms']);
//    Route::get('/get-van-products', UnloadProductRequestSearchController::class)->name('getVanProducts');
//    Route::post('/submit-unload-request', [ProductUnloadRequestController::class,'submitUnloadRequest']);
//});

Route::group(['prefix' => 'unload-requests', 'middleware' => ['auth:api', 'jwt.refresh']], function () {
    Route::get('', [ProductUnloadRequestController::class,'getReturnReasons']);
    Route::get('/{product_id}/get-available-uom', [ProductUnloadRequestController::class,'getProductUoms']);
    Route::get('/get-van-products', UnloadProductRequestSearchController::class)->name('getVanProducts');
    Route::post('/submit-unload-request', [ProductUnloadRequestController::class,'submitUnloadRequest']);
});

Route::group(['prefix' => 'manage-load-requests', 'middleware' => ['auth:api', 'jwt.refresh']], function () {
    Route::get('/get-load-request-products', [ManageLoadRequestController::class,'getLoadRequestProducts']);
//    Route::post('/confirm-load-request', [ManageLoadRequestController::class,'submitUnloadRequest']);
});
