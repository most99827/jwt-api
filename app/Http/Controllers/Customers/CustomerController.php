<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Repositories\Customers\CustomerRepository;

class CustomerController extends Controller
{
    public function getCustomers(): JsonResponse
    {
        return $this->sendResponse(data: [
            'customers' => CustomerRepository::getCustomers(),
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
