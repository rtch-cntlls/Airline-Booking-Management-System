<?php

namespace App\Console\Commands;

use App\Models\Flight;
use Illuminate\Console\Command;

class SyncFlightStatuses extends Command
{
    protected $signature = 'flights:sync';
    protected $description = 'Synchronize flight statuses based on current time (Departure/Arrival)';

    public function handle()
    {
        $boardingCount = Flight::where('status', 'Scheduled')
            ->where('departure_time', '<=', now())
            ->update(['status' => 'Boarding']);

        $landedCount = Flight::whereIn('status', ['Boarding', 'Departed'])
            ->where('arrival_time', '<=', now())
            ->update(['status' => 'Landed']);

        $this->info("Synchronization complete. Boarding: $boardingCount, Landed: $landedCount.");
    }
}