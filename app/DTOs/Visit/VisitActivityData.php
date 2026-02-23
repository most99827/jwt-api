<?php

namespace App\DTOs\Visit;

class VisitActivityData
{
    public function __construct(
        public readonly int $siteId,
        public readonly string $activityCode,
        public readonly ?int $moduleId = null,
        public readonly string $note = '',
    ) {}
}
