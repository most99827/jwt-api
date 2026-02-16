<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customers;

use App\Http\Controllers\Controller;
use App\Queryable\CustomerSiteQueryable;
use Illuminate\Http\JsonResponse;
use App\Repositories\Customers\CustomerRepository;

class CustomerController extends Controller
{
    public function getCustomers(CustomerSiteQueryable $customerSiteQueryable): JsonResponse
    {
        return $this->sendResponse(data: [
            'customers' => CustomerRepository::getCustomers(),
            'active_visit' => $customerSiteQueryable->getActiveVisit(),
        ]);
    }

    public function orderPageData($customerId): JsonResponse
    {
        return $this->sendResponse(data: [
            'customer' => CustomerRepository::getCustomerInfo($customerId),
            'van_stock' => CustomerRepository::getSalesRepVanStock(),
        ]);
    }
}
