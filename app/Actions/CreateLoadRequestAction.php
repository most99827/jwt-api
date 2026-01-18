<?php

declare(strict_types=1);

namespace App\Actions;

use App\Notifications\RequestCreatedNotification;
use App\Constants\RequestLineVersion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Constants\RequestVersion;
use App\Models\SalesRequest;
use App\Models\RequestLine;
use App\Models\Setup\User;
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
    public function handle(array $data): void
    {
        DB::transaction(callback: function () use ($data) {
            $salesRequest = $this->createLoadRequest();
            $this->createLoadRequestLines($salesRequest, $data);
            $this->sendSupervisorNotification($salesRequest);
        }, attempts: 5);
    }

    private function createLoadRequest(): SalesRequest
    {
        $maxSequence = SalesRequest::max('request_id') + 1;
        return SalesRequest::create([
            'request_num' => 'REQ-' . $maxSequence,
            'version_num' => RequestVersion::V1,
            'supervisor_id' => auth()->user()->supervisor_id,
            'salesrep_id' => auth()->id(),
            'van_id' => $this->van?->van_id,
            'warehouse_id' => $this->van?->warehouse_id,
            'request_date' => now(),
            'request_type' => Lookups::lookupType('REQUEST_TYPE', 'REGULAR')->value('lookup_code'),
            'direction' => Lookups::lookupType('REQ_DIRECTION', 'LOAD')->value('lookup_code'),
            'subinventory_id' => 2000_000,
            'is_latest' => true,
            'status' => Lookups::lookupType('REQUEST_STATUS', 'INCOMPLETE')->value('lookup_code')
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
                'subinventory_id' => 2000_000,
                'warehouse_id' => $warehouseId,
                'primary_uom_id' => $data['primary_uom_id'],
                'primary_qty' => $data['primary_qty'],
                'secondary_uom_id' => $data['secondary_uom_id'],
                'secondary_qty' => $data['secondary_qty'],
                'piece_is_primary' => $data['piece_is_primary'],
                'status' => $loadRequest->status,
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
