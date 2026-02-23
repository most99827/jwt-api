<?php

declare(strict_types=1);

namespace App\Actions\Visit\Order;

use App\Enums\VisitActivity;
use Illuminate\Support\Facades\DB;
use App\Services\Visit\SaveVisitActivity;
use App\DTOs\Visit\Order\CreateOrderDTO;
use App\DTOs\Visit\VisitActivityData;
use App\Models\Setup\User;

class CreateOrderAction
{
    private readonly User $user;

    public function __construct(
        private readonly PersistOrderAction $persistOrder,
        private readonly UpdateStockAction $updateStock,
        private readonly CreateInvoiceAction $createInvoice,
        private readonly SaveVisitActivity $saveVisitActivity,
    ) {
        $this->user = auth('api')->user();
    }

    public function execute(CreateOrderDTO $dto): string
    {
        $van = $this->user->van()->first();

        return DB::transaction(function () use ($dto, $van) {

            $order = $this->persistOrder->execute(dto: $dto, vanWarehouseId: (int) $van?->warehouse_id);
            $this->updateStock->execute(order: $order, van: $van);
            $transaction = $this->createInvoice->execute(order: $order, dto: $dto);

            $visitActivityData = new VisitActivityData(
                siteId: (int) $dto->siteId,
                activityCode: VisitActivity::ORDER->value,
                moduleId: $order->order_id,
            );

            $this->saveVisitActivity->execute($visitActivityData);

            return $transaction->trx_number;
        });
    }
}
