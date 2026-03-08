<?php

namespace App\Console\Commands;

use App\Services\Location\LocationValidation;
use Illuminate\Console\Command;

class LocationValidationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:location-validation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $locationValidation = app(LocationValidation::class);
        dd($locationValidation->isWithinGeofence(
            salespersonLat: 29.968259144954054,
            salespersonLon: 30.907067270095094,
            customerLat: 29.968259144954054,
            customerLon: 30.907067270095094
        ));
    }
}
