<?php

declare(strict_types=1);

namespace App\Actions\Visit\Order;

use App\Models\Order\Order;
use App\Models\Order\OrderLine;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionLine;
use App\Enums\TDXClass;
use App\Enums\InvoiceType;
use App\DTOs\Visit\Order\CreateOrderDTO;

class CreateInvoiceAction
{
    public function execute(Order $order, CreateOrderDTO $dto): Transaction
    {
        $transaction = $this->createTransaction(order: $order, dto: $dto);

        foreach ($order->orderLines as $item) {
            $this->createTransactionLine(transaction: $transaction, orderLine: $item);
        }

        return $transaction;
    }

    private function createTransaction(Order $order, CreateOrderDTO $dto): Transaction
    {
        return Transaction::create([
            'trx_number'    => $this->generateTrxNumber(),
            'trx_date'      => $order->order_date,
            'trx_class'     => TDXClass::INV->value,
            'customer_id'   => $order->customer_id,
            'site_id'       => $order->site_id,
            'order_id'      => $order->order_id,
            'order_date'    => $order->order_date,
            'salesrep_id'   => $order->salesrep_id,
            'currency_code' => 'EGP',
            'total_amount'  => $order->total_amount,
            'remain_amount' => $dto->invoiceType == InvoiceType::CASH->value ? 0 : $order->total_amount,
            'created_by'    => $order->created_by,
            'updated_by'    => $order->updated_by,
            'created_at'    => $order->created_at,
            'updated_at'    => $order->updated_at,
            'due_date'      => $dto->invoiceType == InvoiceType::CASH->value ? $order->order_date : null,
        ]);
    }

    private function createTransactionLine(Transaction $transaction, OrderLine $orderLine): void
    {
        TransactionLine::create([
            'transaction_id' => $transaction->transaction_id,
            'product_id'     => $orderLine->product_id,
            'warehouse_id'   => $orderLine->warehouse_id,
            'order_line_id'  => $orderLine->line_id,
            'quantity'       => $orderLine->shipped_quantity,
            'uom_id'         => $orderLine->uom_id,
            'unit_price'     => $orderLine->unit_price,
            'sales_price'    => $orderLine->sales_price,
            'line_amount'    => $orderLine->sales_price * $orderLine->shipped_quantity,
            'discount_amount' => 0,
            'created_by'     => $orderLine->created_by,
            'updated_by'     => $orderLine->updated_by,
            'created_at'     => $orderLine->created_at,
            'updated_at'     => $orderLine->updated_at,
        ]);
    }

    private function generateTrxNumber(): string
    {
        return 'INV-' . now()->format('YmdHis') . random_int(100, 999);
    }
}
