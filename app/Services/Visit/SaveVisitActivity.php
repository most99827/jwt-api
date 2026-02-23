<?php

declare(strict_types=1);

namespace App\Services\Visit;

use App\Models\Visit\Visit;
use App\Models\Visit\VisitActivity;
use App\Models\Activity;
use App\DTOs\Visit\VisitActivityData;

class SaveVisitActivity
{
    public function execute(VisitActivityData $data): void
    {
        $visit = $this->getActiveVisit($data->siteId);
        $activity = $this->getActivity($data->activityCode);

        $this->store($visit, $activity, $data);
    }

    private function store(Visit $visit, Activity $activity, VisitActivityData $data): void
    {
        VisitActivity::create([
            'visit_id'     => $visit->visit_id,
            'activity_id'  => $activity->activity_id,
            'module_code'  => $data->activityCode,
            'module_id'    => $data->moduleId,
            'notes'         => $data->note,
            'created_by'   => auth('api')->user()->user_id,
            'updated_by'   => auth('api')->user()->user_id,
        ]);
    }

    private function getActiveVisit(int $siteId): Visit
    {
        return Visit::query()
            ->where('site_id', $siteId)
            ->where('salesrep_id', auth('api')->user()->salesrep_id)
            ->whereNull('end_date')
            ->firstOrFail();
    }

    private function getActivity(string $code): Activity
    {
        return Activity::query()
            ->where('activity_code', $code)
            ->firstOrFail();
    }
}
