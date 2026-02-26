<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\SourceCode;
use App\Notifications\RequestCreatedNotification;
use App\Constants\RequestLineVersion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Constants\RequestVersion;
use App\Enums\RequestDirection;
use App\Enums\RequestStatus;
use App\Models\SalesRequest;
use App\Models\RequestLine;
use App\Models\Setup\User;
use App\Enums\RequestType;
use Throwable;

final class CreateLoadRequestAction
{
    private mixed $van;

    public function __construct()
    {
        $this->van = Auth::user()?->van()?->first();
    }

    /**
     * @throws Throwable
     */
    public function handle(array $data, bool $isUnLoadRequest = false): int
    {
        return DB::transaction(callback: function () use ($data, $isUnLoadRequest) {
            $sourceCode = $data['products'][0]['source_code'] ?? null;
            $salesRequest = $this->createLoadRequest($isUnLoadRequest, $sourceCode);
            $this->createLoadRequestLines($salesRequest, $data);
            $this->sendSupervisorNotification($salesRequest);
            return $salesRequest->getKey();
        }, attempts: 5);
    }

    private function createLoadRequest(bool $isUnLoadRequest, $sourceCode): SalesRequest
    {
        $maxSequence = SalesRequest::max('request_id') + 1;
        $suffix = $isUnLoadRequest ? 'ULR-' : 'LR-';
        return SalesRequest::create([
            'request_num' => $suffix . $maxSequence,
            'version_num' => RequestVersion::V1,
            'supervisor_id' => auth()->user()->supervisor_id,
            'salesrep_id' => auth()->user()->salesrep_id,
            'van_id' => $this->van?->van_id,
            'warehouse_id' => $this->van?->warehouse_id,
            'request_date' => now(),
            'request_type' => $this->getRequestType($isUnLoadRequest, $sourceCode),
            'direction' => $isUnLoadRequest ? RequestDirection::UNLOAD->value : RequestDirection::LOAD->value,
            'subinventory_id' => $this->van?->mainInventory?->subinventory_id ?? 300000004734186,
            'is_latest' => 1,
            'status' => RequestStatus::PENDING_APPROVAL->value,
        ]);
    }

    private function createLoadRequestLines(SalesRequest $loadRequest, array $data): void
    {
        $maxSequence = 1;
        $bulkProducts = [];
        $warehouseId = $this->van?->warehouse_id;
        $this->source_code = $data['products'][0]['source_code'] ?? null;
        foreach ($data['products'] as $dataProduct) {
            $bulkProducts[] = [
                'request_id' => $loadRequest->request_id,
                'version_num' => RequestLineVersion::V1,
                'line_num' => $maxSequence++,
                'product_id' => $dataProduct['product_id'],
                'van_id' => $this->van?->van_id,
                'subinventory_id' => $loadRequest->subinventory_id,
                'warehouse_id' => $warehouseId,
                'primary_uom_id' => $dataProduct['primary_uom_id'],
                'primary_qty' => $dataProduct['primary_qty'],
                'secondary_uom_id' => $dataProduct['secondary_uom_id'],
                'secondary_qty' => $dataProduct['secondary_qty'],
                'piece_is_primary' => $dataProduct['piece_is_primary'] ?? null,
                'status' => $loadRequest->status,
                'reason' => $dataProduct['reason'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => auth()->id(),
                'updated_by' => auth()->id()
            ];
        }
        RequestLine::insert($bulkProducts);
    }

    private function sendSupervisorNotification(SalesRequest $salesRequest): void
    {
        $supervisor = User::firstWhere('user_id', auth()->user()->supervisor_id);
        $supervisor?->notify(new RequestCreatedNotification($salesRequest));
    }

    private function getRequestType(bool $isUnLoadRequest, ?string $sourceCode): string
    {
        if (!$isUnLoadRequest) {
            return RequestType::REGULAR->value;
        }

        return match ($sourceCode) {
            SourceCode::WAREHOUSE->value => RequestType::REGULAR->value,
            SourceCode::CUSTOMER->value  => RequestType::RETURNS->value,
        };
    }
}
