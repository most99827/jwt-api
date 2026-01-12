<?php declare(strict_types=1);

namespace App\Actions;

use App\Notifications\RequestCreatedNotification;
use App\Constants\RequestLineVersionNumber;
use App\Constants\RequestVersionNumber;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\RequestLine;
use Illuminate\Support\Arr;
use App\Models\Product;
use App\Models\Lookups;
use App\Models\Request;
use App\Models\User;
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
            'version_num' => RequestVersionNumber::V1,
            'supervisor_id' => Auth::user()?->supervisor_id,
            'salesrep_id' => Auth::id(),
            'van_id' => $this->van?->id,
            'warehouse_id' => $this->van?->warehouse_id,
            'request_date' => now(),
            'request_type' => Lookups::lookupType('REQUEST_TYPE','REGULAR')->value('lookup_code'),
            'direction' => Lookups::lookupType('REQ_DIRECTION', 'LOAD')->value('lookup_code'),
            'subinventory_id' => 2000_000,
            'is_latest' => false,
            'status' => Lookups::lookupType('REQUEST_STATUS', 'INCOMPLETE')->value('lookup_code')
        ]);
    }

    private function createLoadRequestLines(Request $loadRequest, array $data): void
    {
        $relatedProducts = Product::findMany(Arr::pluck($data['products'], 'product_id'));
        $maxSequence = RequestLine::max('line_num');
        $bulkProducts = [];
        foreach ($data['products'] as $product) {
            $relatedProduct = $relatedProducts->where('product_id', $product['product_id'])->first();
            $bulkProducts[] = [
                'request_id' => $loadRequest->request_id,
                'version_num' => RequestLineVersionNumber::V1,
                'line_num' => ++$maxSequence,
                'product_id' => $product['product_id'],
                'van_id' => $this->van?->getKey(),
                'subinventory_id' => 2000_000,
                'warehouse_id' => $relatedProduct->value('warehouse_id'),
                'quantity' => $product['quantity'],
                'uom_id' => $relatedProduct->value('prim_uom_id'),
                'status' => $loadRequest->status,
                'created_at' => now(),
                'updated_at' => now(),
                'created_by' => 2000_000,//Auth::id()
                'updated_by' => 2000_000,//Auth::id()
            ];
        }

        RequestLine::insert($bulkProducts);
    }

    private function sendSupervisorNotification(Request $createdRequest): void
    {
        $supervisor = User::firstWhere('user_id', Auth::user()->supervisor_id);
        $supervisor?->notify(new RequestCreatedNotification($createdRequest));
    }
}
