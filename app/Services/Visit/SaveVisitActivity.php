<?php

declare(strict_types=1);

namespace App\Services\Visit;

use App\Models\Visit\Visit;
use App\Models\Visit\VisitActivity;
use App\Enums\VisitActivity as VisitActivityEnum;

class SaveVisitActivity
{
    public static function execute(Visit|int $visitOrSiteId, VisitActivityEnum $activityCode, int $moduleId): void
    {
        $visit = $visitOrSiteId instanceof Visit ? $visitOrSiteId : self::getVisit($visitOrSiteId);
        self::storeActivity($visit, $activityCode, $moduleId);
    }

    private static function storeActivity(Visit $visit, VisitActivityEnum $activityCode, int $moduleId)
    {
        VisitActivity::create([
            'visit_id' => $visit->visit_id,
            'activity_id' => $activityCode->id(),
            'module_code' => $activityCode->value,
            'module_id' => $moduleId,
            'created_at' => now(),
            'updated_at' => now(),
            'created_by' => auth('api')->id(),
            'updated_by' => auth('api')->id(),
        ]);
    }

    public static function getVisit(int $siteId): Visit
    {
        return Visit::where('site_id', $siteId)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->whereNull('end_date')
            ->firstOrFail();
    }
}
