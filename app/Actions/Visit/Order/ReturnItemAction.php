<?php

declare(strict_types=1);

namespace App\Actions\Visit\Order;

use App\Models\Transaction\VanstockTransaction;
use App\Models\Transaction\TransactionLine;
use App\Services\Visit\SaveVisitActivity;
use App\Models\Transaction\Transaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\Order\OrderLine;
use App\Enums\OrderCategory;
use App\Enums\VisitActivity;
use App\Models\Order\Order;
use App\Enums\OrderStatus;
use App\Enums\StockSource;
use App\Models\VanStock;
use App\Enums\TDXClass;
use App\DTOs\Visit\VisitActivityData;
use Throwable;

final class ReturnItemAction
{
    public function __construct(
        private readonly SaveVisitActivity $saveVisitActivity,
        private ?Collection $orderLines = null,
        private mixed $van = null,
        private array $vanStock = []
    ) {
        $this->van = auth()->user()?->van()?->first();
    }

    /**
     * @throws Throwable
     */
    public function handle(array $data): void
    {
        DB::transaction(callback: function () use ($data) {
            $orderCreated = $this->createOrder($data);
            $this->createOrderLines($data, $orderCreated);
            $this->getVanStock();
            $this->logVanStockTransactions($orderCreated);
            $this->createVanStockTransactions();
            $transaction = $this->storeTransaction($orderCreated);
            $this->storeTransactionLines($transaction);

            $visitActivityData = new VisitActivityData(
                siteId: (int) $data['site_id'],
                activityCode: VisitActivity::RETURN->value,
                moduleId: $orderCreated->order_id,
            );

            $this->saveVisitActivity->execute($visitActivityData);

        }, attempts: 5);
    }

    private function createOrder(array $data): Order
    {
        return Order::create([
            'site_id' => $data['site_id'],
            'order_number' => 'RTN-'.time(),
            'price_list_id' => $data['items'][0]['price_list_id'],
            'customer_id' => DB::table('fs_i_lkp_customer_sites')->where('site_id',
                $data['site_id'])->first()->customer_id,
            'salesrep_id' => auth()->user()->salesrep_id,
            'order_date' => now(),
            'total_amount' => $data['order_value'],
            'category' => OrderCategory::RETURN->value,
            'status' => OrderStatus::RETURNED->value,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    private function createOrderLines(array $lines, Order $order): void
    {
        $this->orderLines = collect();
        foreach ($lines['items'] as $item) {
            $orderLine = OrderLine::create([
                'order_id' => $order->getKey(),
                'product_id' => $item['product_id'],
                'warehouse_id' => auth()->user()->warehouse_id ?? $this->van?->warehouse_id,
                'ordered_quantity' => $item['ordered_quantity'],
                'shipped_quantity' => $item['ordered_quantity'],
                'ref_invoice_id' => $item['transaction_id'],
                'price_list_id' => $item['price_list_id'],
                'ref_invoice_line_id' => $item['transaction_line_id'],
                'return_reason' => $item['reason'],
                'uom_id' => $item['uom_id'],
                'unit_price' => $item['unit_price'],
                'sales_price' => $item['sales_price'],
                'line_amount' => $item['sales_price'] * $item['ordered_quantity'],
                'status' => OrderStatus::RETURNED->value,
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $orderLine->ordered_quantity_by_secondary = $item['ordered_quantity_by_secondary'] ?? 0;
            $orderLine->secondary_uom_id = $item['secondary_uom_id'];
            $this->orderLines->push($orderLine);
        }
    }

    private function storeTransaction(Order $order): Transaction
    {
        return Transaction::create([
            'trx_number' => 'CM-'.time(),
            'trx_date' => $order->order_date,
            'trx_class' => TDXClass::CM->value,
            'customer_id' => $order->customer_id,
            'site_id' => $order->site_id,
            'order_id' => $order->order_id,
            'remain_amount' => 0,
            'order_date' => $order->order_date,
            'salesrep_id' => $order->salesrep_id,
            'currency_code' => 'EGP',
            'total_amount' => $order->total_amount,
            'created_by' => $order->created_by,
            'updated_by' => $order->updated_by,
            'created_at' => $order->created_at,
            'updated_at' => $order->updated_at,
            'due_date' => $order->order_date
        ]);
    }

    private function storeTransactionLines(Transaction $transaction): void
    {
        foreach ($this->orderLines as $item) {
            TransactionLine::create([
                'transaction_id' => $transaction->transaction_id,
                'product_id' => $item->product_id,
                'warehouse_id' => $item->warehouse_id,
                'order_line_id' => $item->line_id,
                'quantity' => $item->ordered_quantity,
                'uom_id' => $item->uom_id,
                'unit_price' => $item->unit_price,
                'sales_price' => $item->sales_price,
                'line_amount' => $item->sales_price * $item->ordered_quantity,
                'discount_amount' => 0,
                'created_by' => $item->created_by,
                'updated_by' => $item->updated_by,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ]);
        }
    }

    private function getVanStock(): void
    {
        $this->vanStock = VanStock::where([
            'van_id' => $this->van?->van_id,
            'warehouse_id' => $this->van?->warehouse_id,
            'source_code' => StockSource::WAREHOUSE->value
        ])
            ->whereIn('product_id', $this->orderLines->pluck('product_id'))
            ->pluck('stock_id', 'product_id')
            ->toArray();
    }

    private function logVanStockTransactions(Order $order): void
    {
        foreach ($this->orderLines as $item) {
            VanStockTransaction::create([
                'source_code' => StockSource::CUSTOMER->value,
                'source_id' => $order->site_id,
                'stock_id' => $this->vanStock[$item->product_id],
                'module_name' => VisitActivity::RETURN->value,
                'module_id' => $order->order_id,
                'module_line_id' => $item->line_id,
                'prim_uom_qty' => $item->ordered_quantity,
                'sec_uom_qty' => $item->ordered_quantity_by_secondary,
                'created_by' => auth()->id(),
                'created_at' => now(),
            ]);
        }
    }

    private function createVanStockTransactions(): void
    {
        $vanStockLines = [];
        foreach ($this->orderLines as $item) {

            $existLine = VanStock::firstWhere(['product_id' => $item->product_id, 'source_code' => StockSource::CUSTOMER->value]);

            if ($existLine) {
                $existLine->update([
                    'prim_quantity' => $existLine->prim_quantity + $item->ordered_quantity,
                    'sec_quantity' => $existLine->sec_quantity + $item->ordered_quantity_by_secondary,
                    'updated_by' => $item->updated_by,
                    'updated_at' => now()
                ]);
            } else {
                $vanStockLines[] = [
                    'van_id' => $this->van?->van_id,
                    'product_id' => $item->product_id,
                    'warehouse_id' => $item->warehouse_id,
                    'prim_quantity' => $item->ordered_quantity,
                    'prim_uom_id' => $item->uom_id,
                    'sec_quantity' => $item->ordered_quantity_by_secondary,
                    'sec_uom_id' => $item->secondary_uom_id,
                    'receive_date' => now(),
                    'source_code' => StockSource::CUSTOMER->value,
                    'created_by' => $item->created_by,
                    'updated_by' => $item->updated_by,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                ];
            }
        }

        if ($vanStockLines) {
            VanStock::insert($vanStockLines);
        }
    }
}
