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
use Illuminate\Support\Facades\DB;
use App\Enums\InvoiceType;
use App\Enums\StockSource;
use App\Models\Collection\Collection;
use App\Models\Collection\CollectInvoice;
use App\Services\Visit\SaveVisitActivity;

class CreateOrderAction
{
    private array $orderData;
    private Order $order;
    private Transaction $transaction;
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
            $this->updateVanStock();
            $this->getVanStock();
            $this->logVanStockTransactions();
            $this->transaction = $this->storeTransaction();
            $this->storeTransactionLines();
            $this->storeCollection();
            SaveVisitActivity::execute(
                siteId: (int) $this->orderData['site_id'],
                activityCode: VisitActivityEnum::ORDER->value,
                moduleId: (int) $this->order->order_id
            );

            return  $this->transaction->trx_number;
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
            'order_number' => $this->generateOrderNumber(),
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


    private function updateVanStock(): void
    {
        foreach ($this->orderLines as $item) {

            VanStock::where([
                'product_id'   => $item->product_id,
                'van_id'       => $this->van?->van_id,
                'warehouse_id' => $this->van?->warehouse_id,
                'source_code' => StockSource::WAREHOUSE->value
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

    private function getVanStock(): void
    {
        $this->vanStock = VanStock::where([
            'van_id'       => $this->van?->van_id,
            'warehouse_id' => $this->van?->warehouse_id,
            'source_code' => StockSource::WAREHOUSE->value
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
            'remain_amount' => $this->orderData['invoice_type'] == InvoiceType::CASH->value ? 0 : $this->order->total_amount,
            'created_by'    => $this->order->created_by,
            'updated_by'    => $this->order->updated_by,
            'created_at'    => $this->order->created_at,
            'updated_at'    => $this->order->updated_at,
            'due_date'      => $this->orderData['invoice_type'] == InvoiceType::CASH->value ? $this->order->order_date : null,
        ]);
    }

    private function storeTransactionLines(): void
    {
        foreach ($this->orderLines as $item) {
            TransactionLine::create([
                'transaction_id' => $this->transaction->transaction_id,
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

    private function storeCollection(): void
    {
        if ($this->orderData['invoice_type'] !== InvoiceType::CASH->value) {
            return;
        }

        $collection = $this->createCollection();
        $this->createCollectionInvoice($collection);
    }


    private function createCollection(): Collection
    {
        return  Collection::create([
            'receipt_num'       => $this->generateReceiptNumber(),
            'salesrep_id'       => $this->order->salesrep_id,
            'customer_id'       => $this->order->customer_id,
            'site_id'           => $this->order->site_id,
            'receipt_date'      => $this->order->order_date,
            'currency_code'     => 'EGP',
            'amount'            => $this->order->total_amount,
            'created_by'        => $this->order->created_by,
            'updated_by'        => $this->order->updated_by,
            'created_at'        => $this->order->created_at,
            'updated_at'        => $this->order->updated_at,
        ]);
    }

    private function createCollectionInvoice(Collection $collection): void
    {
        CollectInvoice::create([
            'receipt_id'       => $collection->receipt_id,
            'invoice_id'       => $this->transaction->transaction_id,
            'currency_code'    => 'EGP',
            'amount'           => $collection->amount,
            'created_by'       => $collection->created_by,
            'updated_by'       => $collection->updated_by,
            'created_at'       => $collection->created_at,
            'updated_at'       => $collection->updated_at,
        ]);
    }


    private function generateTrxNumber(): string
    {
        return 'INV-' . now()->format('YmdHis') . random_int(100, 999);
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('YmdHis') . random_int(100, 999);
    }

    private function generateReceiptNumber(): string
    {
        return 'RCPT-' . now()->format('YmdHis') . random_int(100, 999);
    }
}
