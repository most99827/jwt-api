<?php

declare(strict_types=1);

namespace App\Actions\Visit\Order;

use App\Enums\VisitActivity;
use Illuminate\Support\Facades\DB;
use App\Services\Visit\SaveVisitActivity;
use App\DTOs\Visit\Order\CreateOrderDTO;
use App\Models\Setup\User;

class CreateOrderAction
{
    private readonly User $actor;

    public function __construct(
        private readonly PersistOrderAction $persistOrder,
        private readonly UpdateStockAction $updateStock,
        private readonly CreateInvoiceAction $createInvoice,
        private readonly HandlePaymentAction $handlePayment
    ) {
        $this->actor = auth('api')->user();
    }

    public function execute(CreateOrderDTO $dto): string
    {
        $van = $this->actor->van()->first();

        return DB::transaction(function () use ($dto, $van) {

            $order = $this->persistOrder->execute(dto: $dto, vanWarehouseId: (int) $van?->warehouse_id);

            $this->updateStock->execute(order: $order, van: $van);

            $transaction = $this->createInvoice->execute(order: $order, dto: $dto);

            $this->handlePayment->execute(transaction: $transaction, dto: $dto);

            SaveVisitActivity::execute(
                siteId: $dto->siteId,
                activityCode: VisitActivity::ORDER->value,
                moduleId: $order->order_id,
            );

            return $transaction->trx_number;
        });
    }
}
