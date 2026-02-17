<?php

declare(strict_types=1);

namespace App\Http\Controllers\TransactionLine;

use App\Queryable\TransactionLineQueryable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\Lookups;

class TransactionLineController extends Controller
{
    public function __invoke(TransactionLineQueryable $transactionLineQueryable,int $siteId,?int $transactionId = null): JsonResponse
    {
        return $this->sendResponse(data: [
            'lines' => $transactionLineQueryable->transactionLines(siteId: $siteId,transactionId: $transactionId),
            'reasons' => Lookups::lookupType(lookupType: 'ORDER_RETURN_REASON')->get(),
        ]);
    }
}
