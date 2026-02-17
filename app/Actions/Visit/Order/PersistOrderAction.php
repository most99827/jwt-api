<?php

declare(strict_types=1);

namespace App\Actions\Visit\Order;

use App\Models\Order\Order;
use App\DTOs\Visit\Order\CreateOrderDTO;
use App\DTOs\Visit\Order\OrderItemDTO;
use App\Enums\OrderCategory;
use App\Enums\OrderStatus;

class PersistOrderAction
{
    public function execute(CreateOrderDTO $dto, ?int $vanWarehouseId): Order
    {
        $order = $this->createOrder($dto);
        $lineData = $this->getLineData(dto: $dto, vanWarehouseId: $vanWarehouseId);
        $lines = $order->orderLines()->createMany($lineData);
        $itemsByProductId = collect($dto->items)->keyBy('productId');

        foreach ($lines as $line) {
            $line->ordered_quantity_by_secondary = $itemsByProductId->get($line->product_id)->orderedQuantityBySecondary;
        }

        $order->setRelation('orderLines', $lines);

        return $order;
    }

    private function createOrder(CreateOrderDTO $dto): Order
    {
        $order = Order::create([
            'site_id'      => $dto->siteId,
            'order_number' => $this->generateOrderNumber(),
            'customer_id'  => $dto->customerId,
            'salesrep_id'  => auth('api')->user()->salesrep_id,
            'order_date'   => now(),
            'category'     => OrderCategory::ORDER->value,
            'total_amount' => $dto->orderValue,
            'price_list_id' => $dto->priceListId,
            'status'       => OrderStatus::SHIPPED->value,
            'created_by'   => auth('api')->id(),
            'updated_by'   => auth('api')->id(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        $order->currency_code = $dto->currencyCode;

        return $order;
    }

    private function getLineData(CreateOrderDTO $dto, ?int $vanWarehouseId): array
    {
        return collect($dto->items)->map(fn(OrderItemDTO $item) => [
            'product_id'        => $item->productId,
            'warehouse_id'      => $vanWarehouseId,
            'ordered_quantity'  => $item->orderedQuantity,
            'shipped_quantity'  => $item->orderedQuantity,
            'uom_id'            => $item->uomId,
            'unit_price'        => $item->unitPrice,
            'sales_price'       => $item->salesPrice,
            'price_list_id'     => $dto->priceListId,
            'line_amount'       => $item->salesPrice * $item->orderedQuantity,
            'status'            => OrderStatus::SHIPPED->value,
            'created_by'        => auth('api')->id(),
            'updated_by'        => auth('api')->id(),
            'created_at'        => now(),
            'updated_at'        => now(),
        ])->toArray();
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('YmdHis') . random_int(100, 999);
    }
}
