<?php

namespace App\Services\UnLoadRequest;

use App\Enums\RequestDirection;
use App\Enums\RequestType;
use App\Enums\SoStatus;
use App\Models\LoadRequests\LoadRequest;
use App\Models\RequestLines;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UnLoadRequestService
{
    public function execute(array $data): LoadRequest
    {
        return DB::transaction(function () use ($data) {
            $user = Auth::user();
            $items = $data['items'];

            $loadRequest = LoadRequest::create([
                'request_num'     => $this->generateRequestNumber(),
                'version_num'     => 1,
                'supervisor_id'   => $user->superVisorId ?? 16,
                'salesrep_id'     => $user->id ?? 1,
                'van_id'          => $items[0]['van_id'],
                'warehouse_id'    => $items[0]['warehouse_id'],
                'request_date'    => now()->toDateString(),
                'request_type'    => RequestType::RETURNS->value,
                'subinventory_id' => 300000002532044,
                'direction'       => RequestDirection::UNLOAD->value,
                'status'          => SoStatus::RETURNED->value,
                'created_by'      => $user->id ?? 1,
                'updated_by'      => $user->id ?? 1,
            ]);

            $lines = collect($items)->map(function ($item, $index) use ($user, $loadRequest) {
                return [
                    'line_id'         => $this->generateLineId(),
                    'line_num'        => $index + 1,
                    'request_id'      => $loadRequest->request_id,
                    'product_id'      => $item['product_id'],
                    'van_id'          => $item['van_id'],
                    'warehouse_id'    => $item['warehouse_id'],
                    'quantity'        => $item['quantity'],
                    'uom_id'          => $item['uom_id'],
                    'subinventory_id' => 300000002532044,
                    'status'          => SoStatus::RETURNED->value,
                    'origin'          => "test",
                    'created_by'      => $user->id ?? 1,
                    'updated_by'      => $user->id ?? 1,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ];
            })->toArray();

            RequestLines::insert($lines);

            return $loadRequest;
        });
    }

    private function generateRequestNumber(): string
    {
        return 'unl-' . now()->format('YmdHis') . rand(100, 999);
    }

    private function generateLineId(): int
    {
        return (int) (now()->format('ymdHis') . rand(1000, 9999));
    }
}
