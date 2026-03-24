<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DataTable\DataTableController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\LoadRequest\LoadRequestController;
use App\Http\Controllers\More\MoreUserController;
use App\Http\Controllers\Notification\NotificationController;
use App\Http\Controllers\ProductUnloadRequest\ProductUnloadRequestController;
use App\Http\Controllers\Reports\ReportDataTableController;
use App\Http\Controllers\Return\ReturnItemController;
use App\Http\Controllers\Search\ProductLoadRequestSearchController;
use App\Http\Controllers\SelectDataController;
use App\Http\Controllers\Customers\CustomerController;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\TransactionLine\TransactionLineController;
use App\Http\Controllers\Collection\CollectionController;
use App\Http\Controllers\Visits\VisitController;
use App\Http\Controllers\Visits\Order\OrderController;
use App\Http\Controllers\Request\RequestController;
use App\Http\Controllers\Home\HomeController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/check-otp', [AuthController::class, 'checkOtp']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

Route::prefix('auth')->middleware('jwt')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
});

Route::get('/home', [HomeController::class, 'index'])->middleware('jwt');

Route::prefix('more')->middleware('jwt')->group(function () {
    Route::get('user', MoreUserController::class);
});

Route::prefix('users')->middleware(['jwt'])->group(function () {
    Route::get('', [UserController::class, 'index']);
    Route::get('/me', [UserController::class, 'me']);
    Route::get('/{id}', [UserController::class, 'show']);
    Route::post('/update', [UserController::class, 'update']);
});


Route::group(['prefix' => 'search', 'middleware' => 'jwt'], function () {
    Route::get('/products', ProductLoadRequestSearchController::class);
});

Route::apiResource('load-requests', LoadRequestController::class)->middleware('jwt')->only('store');

Route::prefix('get-dataTable')->middleware(['jwt'])->name('get-dataTable.')->group(function () {
    Route::get('{prefix}', [DataTableController::class, 'getData'])->name('getData');
});

Route::get('/categories', CategoryController::class)->middleware('jwt');

Route::get('site/{siteId}', SiteController::class)->middleware('jwt');

Route::get('transactions/lines/{siteId}/{transactionId?}', TransactionLineController::class)->middleware('jwt');
Route::post('return/lines', ReturnItemController::class)->middleware('jwt');

Route::group(['prefix' => 'unload-requests', 'middleware' => 'jwt'], function () {
    Route::get('/', [ProductUnloadRequestController::class, 'getUnloadRequestsData']);
    Route::post('/submit-unload-request', [ProductUnloadRequestController::class, 'submitUnloadRequest']);
});

Route::group(['prefix' => 'notifications','as' => 'notifications.', 'middleware' => 'jwt'], function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/count', [NotificationController::class, 'count'])->name('count');
    Route::post('/read', [NotificationController::class, 'read'])->name('read');
    Route::post('/{notification}', [NotificationController::class, 'show'])->name('show');
});

Route::prefix('request')->middleware('jwt')->group(function () {
    Route::get('/view-lines/{request_id}', [RequestController::class, 'viewLines']);
});

Route::group(['prefix' => 'get-select-data', 'as' => 'get-select-data.', 'middleware' => ['jwt']], function () {
    Route::prefix('{prefix}')->group(function () {
        Route::get('/', [SelectDataController::class, 'getData'])->name('getData');
    });
});

Route::group(['prefix' => 'customers', 'middleware' => 'jwt'], function () {
    Route::get('', [CustomerController::class, 'getCustomers']);
    Route::get('/{customer_id}/order-page-data', [CustomerController::class, 'orderPageData']);
});

Route::prefix('visits')->middleware('jwt')->group(function () {
    Route::get('load-page-data', [VisitController::class, 'loadPageData'])->name('visits.load-page-data');
    Route::get('load-start-page/{site_id}', [VisitController::class, 'loadStartPage'])->name('visits.load-start-page');
    Route::get('details/{site_id}', [VisitController::class, 'getDetails'])->name('visits.details');
    Route::post('start', [VisitController::class, 'start'])->name('visits.start');
    Route::post('end', [VisitController::class, 'end'])->name('visits.end');
    Route::post('save-activity', [VisitController::class, 'saveActivity'])->name('visits.save-activity');
    Route::post('check-active', [VisitController::class, 'checkActive'])->name('visits.check-active');
});

Route::prefix('order')->middleware('jwt')->group(function () {
    Route::get('load-page/{site_id}', [OrderController::class, 'loadPageData'])->name('order.load-page-data');
    Route::post('create', [OrderController::class, 'create'])->name('order.create');
});

Route::prefix('collections')->middleware('jwt')->group(function () {
    Route::controller(CollectionController::class)->group(function () {
        Route::get('load-collection-data/{site_id}', 'getCollectionData')->whereNumber('site_id')->name('collections.site');
        Route::post('pay', 'pay')->name('collection.pay');
    });
});

Route::prefix('reports-data-table')->middleware(['jwt'])->name('data-table.')->group(function () {
    Route::prefix('{prefix}')->group(function () {
        Route::get('/report_count', [ReportDataTableController::class, 'getReportCount'])->name('getReportCount');
        Route::get('/report_data/{limit?}/{offset?}', [ReportDataTableController::class, 'getReportData'])->name('getReportData');
    });
});
