<?php

declare(strict_types=1);

namespace App\Http\Controllers\Visits\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Visit\Order\CreateOrderRequest;
use App\Actions\Visit\Order\CreateOrderAction;
use App\Queryable\CustomerSiteQueryable;

class OrderController extends Controller
{
    public function loadPageData(CustomerSiteQueryable $customerSiteQueryable, int $siteId): JsonResponse
    {
        $siteInfo = $customerSiteQueryable->getOrderCustomerInfo(siteId: $siteId);

        if (!$siteInfo) {
            return $this->sendResponse(message: ___('Site not found'), code: 404);
        }

        return $this->sendResponse(data: [
            'site_info' => $siteInfo,
            'sales_rep_name' => auth('api')->user()->first_name . ' ' . auth('api')->user()->last_name,
            'van_items' => $customerSiteQueryable->getVanItemsByCustomer(customer: $siteInfo->customer)
        ]);
    }

    public function create(CreateOrderAction $createOrderAction, CreateOrderRequest $request): JsonResponse
    {
        try {
            $trxNumber = $createOrderAction->execute(dto: $request->toDTO());

            return $this->sendResponse(
                data: ['trx_number' => $trxNumber],
                message: ___('Order created successfully'),
                code: 201
            );
        } catch (\Throwable $e) {

            report($e);

            return $this->sendResponse(
                data: [
                    'error' => $e->getMessage()
                ],
                message: ___('Failed to create order'),
                code: 500
            );
        }
    }
}
