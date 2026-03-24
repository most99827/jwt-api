<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Queryable\CustomerSiteQueryable;
use App\Repositories\Home\HomeRepository;

class HomeController extends Controller
{
    public function index(CustomerSiteQueryable $customerSiteQueryable, HomeRepository $homeRepository)
    {
        return $this->sendResponse(data: [
            'user' => $homeRepository->getUserInfo(),
            'countNotifications' => auth('api')->user()->unreadNotifications()->count(),
            'visit_counter' => $customerSiteQueryable->counter(),
            'total_customers' => $homeRepository->getSalesTotalCustomers(),
            'pending_invoices' => $homeRepository->getSalesPendingInvoices(),
            'cash_collected' => $homeRepository->getSalesCashCollected(),
            'today_collection' => $homeRepository->getSalesTodayCollection()
        ]);
    }
}
