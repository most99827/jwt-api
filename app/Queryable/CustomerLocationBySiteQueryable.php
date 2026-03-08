<?php

declare(strict_types=1);

namespace App\Queryable;

use App\Models\LkpCustomerSite;

final readonly class CustomerLocationBySiteQueryable
{
    public function firstOrFail(int $siteId): LkpCustomerSite
    {
        return LkpCustomerSite::where('site_id', $siteId)
            ->whereNotNull(['latitude', 'longitude'])
            ->firstOrFail();
    }
}
