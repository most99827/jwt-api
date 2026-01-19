<?php

declare(strict_types=1);

namespace App\Actions;

use App\Notifications\RequestCreatedNotification;
use App\Constants\RequestLineVersion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Constants\RequestVersion;
use App\Enums\RequestDirection;
use App\Models\SalesRequest;
use App\Models\RequestLine;
use App\Models\Setup\User;
use App\Enums\RequestType;
use App\Enums\SoStatus;
use App\Models\Lookups;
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
    public function handle(array $data,bool $isUnLoadRequest = false): void
    {
        DB::transaction(callback: function () use ($data,$isUnLoadRequest) {
            $salesRequest = $this->createLoadRequest($isUnLoadRequest);
            $this->createLoadRequestLines($salesRequest, $data);
            $this->sendSupervisorNotification($salesRequest);
        }, attempts: 5);
    }

    private function createLoadRequest(bool $isUnLoadRequest): SalesRequest
    {
        $maxSequence = SalesRequest::max('request_id') + 1;
        $suffix = $isUnLoadRequest ? 'UNL-' : 'REQ-';
        return SalesRequest::create([
            'request_num' => $suffix . $maxSequence,
            'version_num' => RequestVersion::V1,
            'supervisor_id' => auth()->user()->supervisor_id,
            'salesrep_id' => auth()->id(),
            'van_id' => $this->van?->van_id,
            'warehouse_id' => $this->van?->warehouse_id,
            'request_date' => now(),
            'request_type' => $isUnLoadRequest ? RequestType::RETURNS->value : Lookups::lookupType('REQUEST_TYPE', 'REGULAR')->value('lookup_code'),
            'direction' => $isUnLoadRequest ? RequestDirection::UNLOAD->value : Lookups::lookupType('REQ_DIRECTION', 'LOAD')->value('lookup_code'),
            'subinventory_id' => 300000002532044,
            'is_latest' => !$isUnLoadRequest,
            'status' => $isUnLoadRequest ? SoStatus::RETURNED->value : Lookups::lookupType('REQUEST_STATUS', 'INCOMPLETE')->value('lookup_code')
        ]);
    }

    private function createLoadRequestLines(SalesRequest $loadRequest, array $data): void
    {
        $maxSequence = 1;
        $bulkProducts = [];
        $warehouseId = $this->van?->warehouse_id;
        foreach ($data['products'] as $dataProduct) {
            $bulkProducts[] = [
                'request_id' => $loadRequest->request_id,
                'version_num' => RequestLineVersion::V1,
                'line_num' => ++$maxSequence,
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
}
