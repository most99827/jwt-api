<?php

namespace App\Services\Visit;

use App\Models\Visit\Visit;
use App\Models\Visit\VisitActivity;

class SaveVisitActivity
{
    public static function execute(int $siteId, int $activityId, string $activityType)
    {
        $visit = self::getVisit($siteId);
        self::storeActivity($visit, $activityId, $activityType);
    }

    private static function getVisit(int $siteId): Visit
    {
        return Visit::where('site_id', $siteId)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->whereNull('end_date')
            ->firstOrFail();
    }

    private static function storeActivity(Visit $visit, int $activityId, string $activityType)
    {
        VisitActivity::create([
            'visit_id' => $visit->visit_id,
            'activity_id' => $activityId,
            'activity_type' => $activityType,
            'created_at' => now(),
            'updated_at' => now(),
            'created_by' => auth('api')->id(),
            'updated_by' => auth('api')->id(),
        ]);
    }
}
