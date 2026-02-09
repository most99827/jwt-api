<?php

declare(strict_types=1);

namespace App\Http\Controllers\TransactionLine;

use App\Queryable\TransactionLineQueryable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class TransactionLineController extends Controller
{
    public function __invoke(int $transactionId, TransactionLineQueryable $transactionLineQueryable): JsonResponse
    {
        return $this->sendResponse(data: [
            'lines' => $transactionLineQueryable->transactionLines(transactionId: $transactionId),
        ]);
    }
}
