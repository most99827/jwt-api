<?php

namespace App\Actions\Visit\Order;

use App\Models\Order\Order;
use App\Models\Order\OrderLine;
use App\Enums\OrderCategory;
use App\Enums\OrderStatus;

class CreateOrderAction
{
    private $order;
    private mixed $van;

    public function __construct()
    {
        $this->van = auth('api')->user()?->van()?->first();
    }

    public function execute($data)
    {
        $this->setOrder($data);
        $orderId = $this->createOrder();
        $this->createOrderLine(orderId: (int)$orderId);
    }

    private function setOrder($data)
    {
        $this->order = $data;
    }

    private function createOrder()
    {
        Order::create([
            'site_id' => $this->order['site_id'],
            'customer_id' => $this->order['customer_id'],
            'salesrep_id' => auth('api')->user()->salesrep_id,
            'order_date' => now(),
            'category' => OrderCategory::ORDER,
            'total_amount' => $this->order['order_value'],
            'status' => OrderStatus::SHIPPED,
            'created_by' => auth('api')->user()->id,
            'updated_by' => auth('api')->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    
    private function createOrderLine(int $orderId)
    {
        OrderLine::create([
            'order_id' => $orderId,
            'product_id' => $this->order['product_id'],
            'warehouse_id' => auth('api')->user()->warehouse_id ?? $this->van?->warehouse_id,
            'ordered_quantity' => $this->order['ordered_quantity'],
            'shipped_quantity' => $this->order['ordered_quantity'],
            'uom_id' => $this->order['uom_id'],
            'unit_price' => $this->order['unit_price'],
            'sales_price' => $this->order['unit_price'] * $this->order['ordered_quantity'],
            'status' => OrderStatus::SHIPPED,
            'created_by' => auth('api')->user()->id,
            'updated_by' => auth('api')->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
