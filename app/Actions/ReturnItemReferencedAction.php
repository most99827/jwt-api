<?php

declare(strict_types=1);

namespace App\Actions;

use Illuminate\Support\Facades\DB;
use Throwable;

final class ReturnItemReferencedAction
{
    /**
     * @throws Throwable
     */
    public function handle(array $data): void
    {
        DB::transaction(callback: function () use ($data) {

        }, attempts: 5);
    }
}
