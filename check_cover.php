<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Issue;

echo "Searching for current issue using whereRaw('is_current IS TRUE')...\n";
$currentIssue = Issue::whereRaw('is_current IS TRUE')->with('volume.preliminary')->first();

if (!$currentIssue) {
    echo "No current issue found with whereRaw. Searching for any issue...\n";
    $currentIssue = Issue::with('volume.preliminary')->orderBy('id', 'desc')->first();
}

if (!$currentIssue) {
    echo "Still no issue found.\n";
    exit;
}

echo "Issue ID: " . $currentIssue->id . " (Vol " . $currentIssue->volume->volume_number . " No " . $currentIssue->issue_number . ")\n";
echo "is_current value: " . ($currentIssue->is_current ? 'true' : 'false') . "\n";

if ($currentIssue->volume->preliminary) {
    echo "Preliminary Found.\n";
    print_r($currentIssue->volume->preliminary->cover_page);
} else {
    echo "No Preliminary found for Volume ID " . $currentIssue->volume_id . "\n";
}
