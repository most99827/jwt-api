<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Repositories\Customers\CustomerRepository;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function getCustomers(Request $request): JsonResponse
    {
        return $this->sendResponse(data: [
            'customers' => CustomerRepository::getCustomers(search: $request->search ?? ''),
        ], message: 'Customers fetched successfully');
    }
}
