<?php

declare(strict_types=1);

namespace App\Services\Visit;

use App\Models\Visit\Visit;
use App\Models\Visit\VisitActivity;
use App\Models\Activity;

class SaveVisitActivity
{
    public static function execute(int $siteId, string $activityCode, int|null $moduleId): void
    {
        $visit = self::getVisit($siteId);
        self::storeActivity($visit, $activityCode, $moduleId);
    }

    private static function storeActivity(Visit $visit, string $activityCode, int|null $moduleId)
    {
        VisitActivity::create([
            'visit_id' => $visit->visit_id,
            'activity_id' => self::getActivity($activityCode)->activity_id,
            'module_code' => $activityCode,
            'module_id' => $moduleId ?? null,
            'created_at' => now(),
            'updated_at' => now(),
            'created_by' => auth('api')->id(),
            'updated_by' => auth('api')->id(),
        ]);
    }

    private static function getVisit(int $siteId): Visit
    {
        return Visit::where('site_id', $siteId)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->whereNull('end_date')
            ->firstOrFail();
    }

    private static function getActivity(string $activityCode)
    {
        return Activity::where('activity_code', $activityCode)->firstOrFail();
    }
}
