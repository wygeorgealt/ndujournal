<?php

/**
 * Verification Script for Identity Column Fix
 * 
 * This script attempts to insert a dummy record into the users table 
 * to verify that the ID is automatically generated.
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;

echo "=============================================================\n";
echo "IDENTITY COLUMN FIX VERIFICATION\n";
echo "=============================================================\n\n";

try {
    DB::beginTransaction();

    echo "Attempting to create a test user...\n";
    
    $timestamp = time();
    $userData = [
        'name' => "Test User {$timestamp}",
        'email' => "test_{$timestamp}@example.com",
        'password' => bcrypt('password'),
        'institution' => 'Verification Test',
        'created_at' => now(),
        'updated_at' => now(),
    ];

    // Attempting insert WITHOUT 'id'
    $user = User::create($userData);

    if ($user->id) {
        echo "✓ SUCCESS: User created with ID: {$user->id}\n";
        echo "✓ Identity column is working correctly!\n";
    } else {
        echo "✗ FAILURE: User created but ID is missing or null.\n";
    }

    // Rollback so we don't leaves dummy data
    DB::rollBack();
    echo "\nVerification transaction rolled back successfully.\n";

} catch (\Exception $e) {
    DB::rollBack();
    echo "✗ ERROR: Verification failed.\n";
    echo "Message: " . $e->getMessage() . "\n";
    
    if (strpos($e->getMessage(), 'null value in column "id"') !== false) {
        echo "\n[!] The 'id' column is still missing its identity property.\n";
    }
}

echo "\n=============================================================\n";
