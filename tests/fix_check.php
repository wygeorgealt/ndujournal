<?php

use App\Models\Article;
use App\Models\Issue;
use App\Models\Volume;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Article Creation...\n";

try {
    DB::beginTransaction();

    // Ensure we have a dependency
    $issue = Issue::first();
    if (!$issue) {
        $volume = Volume::create([
            'volume_number' => 999,
            'year' => 2025
        ]);
        $issue = Issue::create([
            'volume_id' => $volume->id,
            'issue_number' => 999,
            'publication_date' => now(),
            'is_published' => true
        ]);
        echo "Created temp Issue ID: {$issue->id}\n";
    }

    $article = new Article();
    $article->title = "Test Article " . uniqid();
    $article->issue_id = $issue->id;
    // Essential fields
    $article->authors = "Test Author";
    $article->institution = "Test Inst";
    $article->abstract = "Test Abstract";
    $article->keywords = "test";
    $article->page_start = 1;
    $article->page_end = 5;
    $article->author_email = "test@example.com"; // Nullable but let's set it
    
    // THE TEST: Set as Integer 1, see if it saves correctly
    $article->is_published = 1; 

    $article->save();

    echo "SUCCESS: Article created with ID: {$article->id}\n";
    echo "is_published stored as: " . ($article->is_published === true ? 'true' : 'false') . "\n";
    
    DB::rollBack();
    echo "Rolled back transaction.\n";

} catch (\Exception $e) {
    echo "FAILURE: " . $e->getMessage() . "\n";
    DB::rollBack();
    exit(1);
}
