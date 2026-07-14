<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use DateTimeZone;

class TimezoneService
{
    /**
     * Get a list of timezones.
     * 
     * Prioritizes PHP's native list (0ms) over Database.
     * If DB is absolutely required (e.g. for specific Postgres names), it caches the result.
     *
     * @return array
     */
    public function getTimezones(): array
    {
        // OPTION 1: Fastest - Native PHP (Recommended)
        // This avoids the database entirely.
        return DateTimeZone::listIdentifiers();

        // OPTION 2: If you MUST use Postgres names (e.g. for compatibility with existing data)
        // return Cache::remember('pg_timezone_names', 60 * 60 * 24, function () {
        //     return DB::table('pg_timezone_names')->pluck('name')->toArray();
        // });
    }

    /**
     * Get timezones formatted for a Select component (label => value)
     */
    public function getTimezoneOptions(): array
    {
        $timezones = $this->getTimezones();
        // Create an associative array where key = value
        return array_combine($timezones, $timezones);
    }
}
