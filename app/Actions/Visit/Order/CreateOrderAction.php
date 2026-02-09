<?php

declare(strict_types=1);

namespace App\Actions\Visit\Order;

use App\Models\Order\Order;
use App\Models\Order\OrderLine;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionLine;
use App\Models\Transaction\VanStockTransaction;
use App\Models\VanStock;
use App\Enums\OrderCategory;
use App\Enums\OrderStatus;
use App\Enums\TDXClass;
use App\Enums\VisitActivity as VisitActivityEnum;
use App\Models\VisitActivity;
use App\Models\Visit;
use Illuminate\Support\Facades\DB;

class CreateOrderAction
{
    private array $orderData;
    private Order $order;
    private $orderLines;
    private mixed $van;
    private array $vanStock = [];

    public function __construct()
    {
        $this->van = auth('api')->user()?->van()?->first();
    }

    public function execute(array $data)
    {
        return DB::transaction(function () use ($data) {

            $this->setOrderData($data);
            $this->order = $this->createOrder();
            $this->createOrderLines();
            $this->getVanStock();
            $transaction = $this->storeTransaction();
            $this->storeTransactionLines($transaction->transaction_id);
            $this->logVanStockTransactions();
            $this->updateVanStock();

            return  $transaction->trx_number;
        });
    }

    private function setOrderData(array $data): void
    {
        $this->orderData = $data;
    }

    private function createOrder(): Order
    {
        return Order::create([
            'site_id'      => $this->orderData['site_id'],
            'customer_id'  => $this->orderData['customer_id'],
            'salesrep_id'  => auth('api')->user()->salesrep_id,
            'order_date'   => now(),
            'category'     => OrderCategory::ORDER->value,
            'total_amount' => $this->orderData['order_value'],
            'status'       => OrderStatus::SHIPPED->value,
            'created_by'   => auth('api')->id(),
            'updated_by'   => auth('api')->id(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }

    private function createOrderLines(): void
    {
        $this->orderLines = collect();

        foreach ($this->orderData['order_items'] as $item) {

            $orderLine = OrderLine::create([
                'order_id'          => $this->order->order_id,
                'product_id'        => $item['product_id'],
                'warehouse_id'      => auth('api')->user()->warehouse_id ?? $this->van?->warehouse_id,
                'ordered_quantity'  => $item['ordered_quantity'],
                'shipped_quantity'  => $item['ordered_quantity'],
                'uom_id'            => $item['uom_id'],
                'unit_price'        => $item['unit_price'],
                'sales_price'       => $item['sales_price'],
                'line_amount'       => $item['sales_price'] * $item['ordered_quantity'],
                'status'            => OrderStatus::SHIPPED->value,
                'created_by'        => auth('api')->id(),
                'updated_by'        => auth('api')->id(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            $orderLine->ordered_quantity_by_secondary =
                $item['ordered_quantity_by_secondary'] ?? 0;

            $this->orderLines->push($orderLine);
        }
    }

    private function storeTransaction(): Transaction
    {
        return Transaction::create([
            'trx_number'    => $this->generateTrxNumber(),
            'trx_date'      => $this->order->order_date,
            'trx_class'     => TDXClass::INV->value,
            'customer_id'   => $this->order->customer_id,
            'site_id'       => $this->order->site_id,
            'order_id'      => $this->order->order_id,
            'order_date'    => $this->order->order_date,
            'salesrep_id'   => $this->order->salesrep_id,
            'currency_code' => 'EGP',
            'total_amount'  => $this->order->total_amount,
            'created_by'    => $this->order->created_by,
            'updated_by'    => $this->order->updated_by,
            'created_at'    => $this->order->created_at,
            'updated_at'    => $this->order->updated_at,
        ]);
    }

    private function generateTrxNumber(): string
    {
        return 'INV-' . now()->format('YmdHis') . '-' . random_int(100, 999);
    }

    private function storeTransactionLines(int $transactionId): void
    {
        foreach ($this->orderLines as $item) {
            TransactionLine::create([
                'transaction_id' => $transactionId,
                'product_id'     => $item->product_id,
                'warehouse_id'   => $item->warehouse_id,
                'order_line_id'  => $item->line_id,
                'quantity'       => $item->ordered_quantity,
                'uom_id'         => $item->uom_id,
                'unit_price'     => $item->unit_price,
                'sales_price'    => $item->sales_price,
                'line_amount'    => $item->sales_price * $item->ordered_quantity,
                'discount_amount' => 0,
                'created_by'     => $item->created_by,
                'updated_by'     => $item->updated_by,
                'created_at'     => $item->created_at,
                'updated_at'     => $item->updated_at,
            ]);
        }
    }

    private function getVanStock(): void
    {
        $this->vanStock = VanStock::where([
            'van_id'       => $this->van?->van_id,
            'warehouse_id' => $this->van?->warehouse_id,
        ])
            ->whereIn('product_id', $this->orderLines->pluck('product_id'))
            ->pluck('stock_id', 'product_id')
            ->toArray();
    }

    private function logVanStockTransactions(): void
    {
        foreach ($this->orderLines as $item) {
            VanStockTransaction::create([
                'stock_id'       => $this->vanStock[$item->product_id],
                'module_name'    => VisitActivityEnum::ORDER->value,
                'module_id'      => $this->order->order_id,
                'module_line_id' => $item->line_id,
                'prim_uom_qty'   => $item->ordered_quantity,
                'sec_uom_qty'    => $item->ordered_quantity_by_secondary,
                'created_by'     => auth('api')->id(),
                'created_at'     => now(),
            ]);
        }
    }

    private function updateVanStock(): void
    {
        foreach ($this->orderLines as $item) {

            VanStock::where([
                'product_id'   => $item->product_id,
                'van_id'       => $this->van?->van_id,
                'warehouse_id' => $this->van?->warehouse_id,
            ])
                ->lockForUpdate()
                ->update([
                    'prim_quantity' => DB::raw('prim_quantity - ' . (int)$item->ordered_quantity),
                    'sec_quantity'  => DB::raw('sec_quantity - ' . (int)$item->ordered_quantity_by_secondary),
                    'updated_by'    => auth('api')->id(),
                    'updated_at'    => now(),
                ]);
        }
    }

    // private function getVisitId()
    // {
    //     return Visit::where('site_id', $this->orderData['site_id'])
    //         ->where('salesrep_id', auth('api')->user()->salesrep_id)
    //         ->whereNull('end_date')
    //         ->firstOrFail();
    // }

    // private function storeActivity()
    // {
    //     $visit = $this->getVisitId();

    //     VisitActivity::create([
    //         'visit_id' => $visit->visit_id,
    //         'activity_id' => $this->order->order_id,
    //         'activity_type' => VisitActivityEnum::ORDER->value,
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //         'created_by' => auth('api')->id(),
    //         'updated_by' => auth('api')->id(),
    //     ]);
    // }
}
