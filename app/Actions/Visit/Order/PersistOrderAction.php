<?php

declare(strict_types=1);

namespace App\Actions\Visit\Order;

use App\Models\Order\Order;
use App\Models\Order\OrderLine;
use App\DTOs\Visit\Order\CreateOrderDTO;
use App\DTOs\Visit\Order\OrderItemDTO;
use App\Enums\OrderCategory;
use App\Enums\OrderStatus;

class PersistOrderAction
{
    public function execute(CreateOrderDTO $dto, ?int $vanWarehouseId): Order
    {
        $order = $this->createOrder($dto);

        $lines = collect();

        foreach ($dto->items as $item) {
            $line = $this->createOrderLine($order, $item, $vanWarehouseId);
            $line->ordered_quantity_by_secondary = $item->orderedQuantityBySecondary;
            $lines->push($line);
        }

        $order->setRelation('orderLines', $lines);

        return $order;
    }

    private function createOrder(CreateOrderDTO $dto): Order
    {
        return Order::create([
            'site_id'      => $dto->siteId,
            'order_number' => $this->generateOrderNumber(),
            'customer_id'  => $dto->customerId,
            'salesrep_id'  => auth('api')->user()->salesrep_id,
            'order_date'   => now(),
            'category'     => OrderCategory::ORDER->value,
            'total_amount' => $dto->orderValue,
            'status'       => OrderStatus::SHIPPED->value,
            'created_by'   => auth('api')->id(),
            'updated_by'   => auth('api')->id(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }

    private function createOrderLine(Order $order, OrderItemDTO $item, ?int $warehouseId): OrderLine
    {
        return OrderLine::create([
            'order_id'          => $order->order_id,
            'product_id'        => $item->productId,
            'warehouse_id'      => $warehouseId,
            'ordered_quantity'  => $item->orderedQuantity,
            'shipped_quantity'  => $item->orderedQuantity,
            'uom_id'            => $item->uomId,
            'unit_price'        => $item->unitPrice,
            'sales_price'       => $item->salesPrice,
            'line_amount'       => $item->salesPrice * $item->orderedQuantity,
            'status'            => OrderStatus::SHIPPED->value,
            'created_by'        => auth('api')->id(),
            'updated_by'        => auth('api')->id(),
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('YmdHis') . random_int(100, 999);
    }
}
