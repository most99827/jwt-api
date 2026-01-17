<?php

namespace App\Services\UnLoadRequest;

use App\Constants\RequestVersion;
use App\Enums\RequestDirection;
use App\Enums\RequestType;
use App\Enums\SoStatus;
use App\Models\LoadRequests\LoadRequest;
use App\Models\RequestLine;
use App\Models\SalesRequest;
use App\Models\Setup\User;
use App\Notifications\RequestUnloadNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UnLoadRequestService
{
    protected $van;
    protected $user;
    protected $supervisor_id;
    public function __construct()
    {
        $this->van = Auth::user()?->van()?->first();
        $this->user = auth('api')->user()?->user_id;
        $this->supervisor_id = auth('api')->user()?->supervisor_id;
    }

    /**
     * @throws \Throwable
     */
    public function execute(array $data)
    {

        DB::transaction(function () use ($data) {
            $items = $data['products'];
            $unloadRequest = $this->createLoadRequest($items);
            $this->createRequestLines($unloadRequest, $items);
//            $this->sendSupervisorNotification($unloadRequest);
        });
    }

    private function createLoadRequest($items): LoadRequest
    {
        return LoadRequest::create([
            'request_num'     => $this->generateRequestNumber(),
            'version_num'     => RequestVersion::V1,
            'supervisor_id'   => $this->supervisor_id,
            'salesrep_id'     => $this->user,
            'van_id'          => $items[0]['van_id'],
            'warehouse_id'    => $this->van?->warehouse_id,
            'request_date'    => now()->toDateString(),
            'request_type'    => RequestType::RETURNS->value,
            'subinventory_id' => 300000002532044,
            'direction'       => RequestDirection::UNLOAD->value,
            'status'          => SoStatus::RETURNED->value,
            'created_by'      => $this->user,
            'updated_by'      => $this->user,
        ]);
    }

    private function createRequestLines(LoadRequest $loadRequest, array $items): void
    {
        $lines = collect($items)->map(function ($item, $index) use ($loadRequest) {
            return [
                'line_num'          => $index + 1,
                'request_id'        => $loadRequest->request_id,
                'version_num'       => RequestVersion::V1,
                'product_id'        => $item['product_id'],
                'van_id'            => $item['van_id'],
                'warehouse_id'      => $this->van?->warehouse_id,
                'quantity'          => 0,
                'primary_uom_id'    => $item['primary_uom_id'],
                'subinventory_id'   => 300000002532044,
                'status'            => SoStatus::RETURNED->value,
                'primary_qty'       => $item['primary_qty'],
                'secondary_uom_id'  => $item['secondary_uom_id'],
                'secondary_qty'     => $item['secondary_qty'],
                'reason'            => $item['reason'],
                'created_by'        => $this->user,
                'updated_by'        => $this->user,
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
        })->toArray();

        RequestLine::insert($lines);
    }

    private function generateRequestNumber(): string
    {
        return 'UNL-' . now()->format('YmdHis') . rand(100, 999);
    }

    private function sendSupervisorNotification(LoadRequest $unloadRequest): void
    {
        $supervisor = User::firstWhere('user_id', auth()->user()->supervisor_id);
        $supervisor?->notify(new RequestUnloadNotification($unloadRequest));
    }

}
