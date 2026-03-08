<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Queryable\CustomerLocationBySiteQueryable;
use App\Http\Requests\Return\ReturnItemRequest;
use App\Services\Location\LocationValidation;
use App\Actions\Return\ReturnItemAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Throwable;

class SiteController extends Controller
{
    /**
     * @throws Throwable
     */
    public function __invoke(
        int $siteId,
        CustomerLocationBySiteQueryable $customerLocationBySiteQueryable
    ): JsonResponse {

        $customerSite = $customerLocationBySiteQueryable->firstOrFail(siteId: (int) $siteId);
        return $this->sendResponse(data: [
            'site' => $customerSite
        ]);
    }
}
