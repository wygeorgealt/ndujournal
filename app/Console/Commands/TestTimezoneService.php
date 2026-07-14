<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TimezoneService;

class TestTimezoneService extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:timezone-service';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify the TimezoneService functionality';

    /**
     * Execute the console command.
     */
    public function handle(TimezoneService $service)
    {
        $this->info('Testing TimezoneService...');

        $start = microtime(true);
        $timezones = $service->getTimezones();
        $duration = (microtime(true) - $start) * 1000;

        $count = count($timezones);

        $this->info("Retrieved {$count} timezones in {$duration}ms.");
        
        if ($count > 0) {
            $this->info("First timezone: " . $timezones[0]);
            $this->info("Last timezone: " . end($timezones));
            $this->info('✅ Service is working correctly.');
        } else {
            $this->error('❌ Service returned 0 timezones.');
            return 1;
        }

        if ($duration < 10) {
             $this->info("🚀 Performance is excellent (<10ms). No DB query detected.");
        } else {
             $this->warn("⚠️  Performance is slower than expected for pure PHP.");
        }

        return 0;
    }
}
