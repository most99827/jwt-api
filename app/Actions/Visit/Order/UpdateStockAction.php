<?php

declare(strict_types=1);

namespace App\Actions\Visit\Order;

use App\Models\Order\Order;
use App\Models\Order\OrderLine;
use App\Models\VanStock;
use App\Models\Transaction\VanStockTransaction;
use App\Enums\StockSource;
use App\Enums\VisitActivity as VisitActivityEnum;
use Illuminate\Support\Facades\DB;

class UpdateStockAction
{
    public function execute(Order $order, $van): void
    {
        $vanStock = $this->getVanStock(order: $order, van: $van);

        foreach ($order->orderLines as $item) {
            $this->updateVanStock(orderLine: $item, vanStock: $vanStock);
            $this->logVanStockTransaction(orderLine: $item, vanStock: $vanStock);
        }
    }

    private function getVanStock(Order $order, $van): array
    {
        return VanStock::where([
            'van_id'       => $van?->van_id,
            'warehouse_id' => $van?->warehouse_id,
            'source_code'  => StockSource::WAREHOUSE->value
        ])
            ->whereIn('product_id', $order->orderLines->pluck('product_id'))
            ->pluck('stock_id', 'product_id')
            ->toArray();
    }

    private function updateVanStock(OrderLine $orderLine, $vanStock): void
    {
        if (!isset($vanStock[$orderLine->product_id])) {
            return;
        }

        VanStock::where('stock_id', $vanStock[$orderLine->product_id])
            ->lockForUpdate()
            ->update([
                'prim_quantity' => DB::raw('prim_quantity - ' . (int)$orderLine->shipped_quantity),
                'sec_quantity'  => DB::raw('sec_quantity - ' . (int)$orderLine->ordered_quantity_by_secondary),
                'updated_by'    => auth('api')->id(),
                'updated_at'    => now(),
            ]);
    }

    private function logVanStockTransaction(OrderLine $orderLine, $vanStock): void
    {
        if (!isset($vanStock[$orderLine->product_id])) {
            return;
        }

        VanStockTransaction::create([
            'stock_id'       => $vanStock[$orderLine->product_id],
            'module_name'    => VisitActivityEnum::ORDER->value,
            'module_id'      => $orderLine->order_id,
            'module_line_id' => $orderLine->line_id,
            'prim_uom_qty'   => $orderLine->shipped_quantity,
            'sec_uom_qty'    => $orderLine->ordered_quantity_by_secondary,
            'created_by'     => auth('api')->id(),
            'created_at'     => now(),
        ]);
    }
}
