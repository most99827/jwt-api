<?php

declare(strict_types=1);

namespace App\Http\Controllers\Notification;

use App\Models\Lookups;
use App\Enums\SourceCode;
use Illuminate\Http\JsonResponse;
use App\Models\Views\VantSockView;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->sendResponse(data: [
            'return_reason' => Lookups::lookupType('ORDER_RETURN_REASON')->get(),
            'products' => VantSockView::forSalesRep()->available()->get(),
            'source_code' => SourceCode::cases(),
        ]);
    }
}
