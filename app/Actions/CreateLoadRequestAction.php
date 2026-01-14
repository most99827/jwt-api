<?php declare(strict_types=1);

namespace App\Actions;

use App\Notifications\RequestCreatedNotification;
use App\Constants\RequestLineVersion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Constants\RequestVersion;
use App\Models\RequestLine;
use App\Models\Setup\User;
use App\Models\Lookups;
use App\Models\Request;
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
        try {
            DB::transaction(callback: function () use ($data) {
                $createdRequest = $this->createLoadRequest();
                $this->createLoadRequestLines($createdRequest, $data);
                $this->sendSupervisorNotification($createdRequest);
            }, attempts: 3);
        } catch (Throwable $throwable) {
            logger()->error('error while trying to create load request', [
                'user' => auth()->user(),
                'data' => $data,
                'message' => $throwable->getMessage(),
                'exception' => $throwable
            ]);
            throw $throwable;
        }
    }

    private function createLoadRequest(): Request
    {
        $maxSequence = Request::max('request_id') + 1;
        return Request::create([
            'request_num' => 'REQ-'.$maxSequence,
            'version_num' => RequestVersion::V1,
            'supervisor_id' => auth()->user()->supervisor_id,
            'salesrep_id' => auth()->id(),
            'van_id' => $this->van?->id,
            'warehouse_id' => $this->van?->warehouse_id,
            'request_date' => now(),
            'request_type' => Lookups::lookupType('REQUEST_TYPE', 'REGULAR')->value('lookup_code'),
            'direction' => Lookups::lookupType('REQ_DIRECTION', 'LOAD')->value('lookup_code'),
            'subinventory_id' => 2000_000,
            'is_latest' => true,
            'status' => Lookups::lookupType('REQUEST_STATUS', 'INCOMPLETE')->value('lookup_code')
        ]);
    }

    private function createLoadRequestLines(Request $loadRequest, array $data): void
    {
        $maxSequence = RequestLine::max('line_num');
        $bulkProducts = [];
        $warehouseId = $this->van?->warehouse_id;
        foreach ($data['products'] as $dataProduct) {
            $bulkProducts[] = [
                'request_id' => $loadRequest->request_id,
                'version_num' => RequestLineVersion::V1,
                'line_num' => ++$maxSequence,
                'product_id' => $dataProduct['product_id'],
                'van_id' => $this->van?->getKey(),
                'subinventory_id' => 2000_000,
                'warehouse_id' => $warehouseId,
                'primary_uom_id' => $data['primary_uom_id'],
                'primary_qty' => $data['primary_qty'],
                'secondary_uom_id' => $data['secondary_uom_id'],
                'secondary_qty' => $data['secondary_qty'],
                'piece_is_primary' => $data['piece_is_primary'],
                'uom_id' => $dataProduct['uom_id'],
                'status' => $loadRequest->status,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => auth()->id(),
                'updated_by' => auth()->id()
            ];
        }
        RequestLine::insert($bulkProducts);
    }

    private function sendSupervisorNotification(Request $createdRequest): void
    {
        $supervisor = User::firstWhere('user_id', auth()->user()->supervisor_id);
        $supervisor?->notify(new RequestCreatedNotification($createdRequest));
    }
}
