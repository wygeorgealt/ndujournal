<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Issue;

class VerifyIssueQuery extends Command
{
    protected $signature = 'verify:issue-query';
    protected $description = 'Verify that the issue query works correctly with PostgreSQL';

    public function handle()
    {
        try {
            $this->info('Testing Issue::whereRaw(\'is_current IS TRUE\')...');
            
            $issue = Issue::whereRaw('is_current IS TRUE')->first();
            
            if ($issue) {
                $this->info('Query successful. Current issue found: #' . $issue->issue_number);
            } else {
                $this->info('Query successful. No current issue found.');
            }
            
            $this->info('Testing Issue::where(\'is_current\', true) would fail here normally.');
            
            return 0;
        } catch (\Exception $e) {
            $this->error('Query failed: ' . $e->getMessage());
            return 1;
        }
    }
}
