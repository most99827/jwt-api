<?php

declare(strict_types=1);

namespace App\Queryable;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use App\Models\LkpCustomerSite;

final readonly class CustomerLocationBySiteQueryable
{
    public function get(int $siteId): Collection
    {
        return LkpCustomerSite::where('site_id', $siteId)->firstOrFail();
    }
}
