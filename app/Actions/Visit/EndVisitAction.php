<?php

declare(strict_types=1);

namespace App\Actions\Visit;

use App\Models\Visit\Visit;
use App\Enums\VisitStatus;

class EndVisitAction
{
    private Visit $visit;

    public function execute(int $siteId)
    {
        $this->setVisit(siteId: $siteId);
        $this->endVisit();
    }

    private function setVisit(int $siteId)
    {
        $this->visit = Visit::query()
            ->where([
                'site_id' => $siteId,
                'salesrep_id' => auth('api')->user()->salesrep_id
            ])
            ->whereNull('end_date')
            ->firstOrFail();
    }

    private function endVisit()
    {
        $this->visit->lockForUpdate()
            ->update([
                'end_date' => now(),
                'status' => VisitStatus::COMPLETED->value,
                'updated_at' => now(),
                'updated_by' => auth('api')->user()->user_id
            ]);
    }
}
