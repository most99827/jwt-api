<?php

declare(strict_types=1);

namespace App\Services\Visit;

use App\Models\Visit\Visit;
use App\Models\Visit\VisitActivity;
use App\Enums\VisitActivity as VisitActivityEnum;

class SaveVisitActivity
{
    public static function execute(int $siteId, string $activityCode, int $moduleId)
    {
        $visit = self::getVisit($siteId);
        self::storeActivity($visit, $activityCode, $moduleId);
    }

    private static function getVisit(int $siteId): Visit
    {
        return Visit::where('site_id', $siteId)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->whereNull('end_date')
            ->firstOrFail();
    }

    private static function storeActivity(Visit $visit, string $activityCode, int $moduleId)
    {
        VisitActivity::create([
            'visit_id' => $visit->visit_id,
            'activity_id' => self::getActivityId($activityCode),
            'module_code' => $activityCode,
            'module_id' => $moduleId,
            'created_at' => now(),
            'updated_at' => now(),
            'created_by' => auth('api')->id(),
            'updated_by' => auth('api')->id(),
        ]);
    }

    private static function getActivityId(string $activityCode): int
    {
        return match ($activityCode) {
            VisitActivityEnum::ORDER->value => 1,
            VisitActivityEnum::RETURN->value => 2,
            VisitActivityEnum::COLLECTION->value => 3,
            default => null,
        };
    }
}
