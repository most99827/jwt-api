<?php

declare(strict_types=1);

namespace App\Actions\Visit;

use App\Models\Visit\Visit;

class EndVisitAction
{
    private Visit $visit;

    public function execute(array $data)
    {
        $this->setVisit(siteId: (int)$data['site_id'], visitId: (int)$data['visit_id']);
        $this->endVisit($data);
    }

    private function setVisit(int $siteId, int $visitId)
    {
        $this->visit = Visit::query()
            ->where([
                'visit_id' => $visitId,
                'site_id' => $siteId,
                'salesrep_id' => auth('api')->user()->salesrep_id
            ])
            ->whereNull('end_date')
            ->firstOrFail();
    }

    private function endVisit(array $data)
    {
        $this->visit->update([
            'end_date' => now(),
            'notes' => $data['note'],
            'status' => $data['status'],
            'updated_at' => now(),
            'updated_by' => auth('api')->user()->user_id
        ]);
    }
}
