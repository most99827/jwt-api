<?php

declare(strict_types=1);

namespace App\Actions\Visit;

use App\Models\Visit\Visit;
use App\Enums\VisitStatus;
use App\Models\LkpCustomerSite;

class StartVisitAction
{
    private array $data;

    public function execute(array $data)
    {
        $this->setData($data);

        if (!$existingVisit = $this->checkExistingVisit()) {
            $this->createVisit();
            return now();
        }

        return $existingVisit->begin_date;
    }

    private function setData(array $data)
    {
        $this->data = $data;
    }

    private function checkExistingVisit(): ?Visit
    {
        return Visit::where([
            'site_id' => $this->data['site_id'],
            'salesrep_id' => auth('api')->user()->salesrep_id
        ])
            ->whereNull('end_date')
            ->first();
    }

    private function createVisit()
    {
        Visit::create([
            'site_id' => $this->data['site_id'],
            'customer_id' => LkpCustomerSite::where('site_id', $this->data['site_id'])->first()->customer_id,
            'route_id' => $this->data['route_id'],
            'salesrep_id' => auth('api')->user()->salesrep_id,
            'begin_date' => now(),
            'status' => VisitStatus::IN_PROGRESS->value,
            'created_by' => auth('api')->user()->user_id,
            'updated_by' => auth('api')->user()->user_id,
            'created_at' => now(),
            'updated_at' => now(),
            'is_planned' => $this->data['is_planned'],
        ]);
    }
}
