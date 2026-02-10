<?php

declare(strict_types=1);

namespace App\Http\Controllers\Visits\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\Views\VantSockView;
use App\Http\Requests\Visit\Order\CreateOrderRequest;
use App\Actions\Visit\Order\CreateOrderAction;
use App\Queryable\CustomerSiteQueryable;

class OrderController extends Controller
{
    public function getCustomerInfo(CustomerSiteQueryable $customerSiteQueryable, int $siteId): JsonResponse
    {
        return $this->sendResponse(data: [
            'site_info' => $customerSiteQueryable->getOrderCustomerInfo(siteId: $siteId),
            'sales_rep_name' => auth('api')->user()->first_name . ' ' . auth('api')->user()->last_name
        ]);
    }

    public function getVanItems(): JsonResponse
    {
        return $this->sendResponse(data: VantSockView::query()
            ->where('prim_quantity', '>', 0)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)->get());
    }

    public function create(CreateOrderAction $createOrderAction, CreateOrderRequest $request): JsonResponse
    {
        try {
            $trxNumber = $createOrderAction->execute(dto: $request->toDTO());

            return $this->sendResponse(
                data: ['trx_number' => $trxNumber],
                message: 'Order created successfully',
                code: 201
            );
        } catch (\Throwable $e) {

            report($e);

            return $this->sendResponse(
                data: [
                    'error' => $e->getMessage()
                ],
                message: 'Failed to create order',
                code: 500
            );
        }
    }
}
