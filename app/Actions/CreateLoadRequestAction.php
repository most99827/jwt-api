<?php declare(strict_types=1);

namespace App\Actions;

use Illuminate\Support\Facades\DB;
use Throwable;

final readonly class CreateLoadRequestAction
{
    /**
     * @throws Throwable
     */
    public function handle(array $data): void
    {
        try {
            DB::transaction(callback: function () use ($data) {
                $this->createLoadRequest($data);
                $this->createLoadRequestLines($data);
            },attempts: 3);
        } catch (Throwable $throwable) {
            logger()->error('error while trying to create load request', [
                'user' => auth()->user(),
                'data' => $data,
                'message' => $throwable->getMessage(),
                'exception' => $throwable
            ]);
            throw $throwable;
        }
    }
}
