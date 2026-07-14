<?php

/**
 * Supabase Data Export Script
 * 
 * This script exports all data from your Supabase database as SQL INSERT statements
 * that can be imported into your cPanel PostgreSQL database
 */

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\DB;

// Bootstrap Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=============================================================\n";
echo "SUPABASE DATA EXPORT\n";
echo "=============================================================\n\n";

try {
    // Test connection
    DB::connection()->getPdo();
    echo "✓ Connected to database successfully\n\n";
    
    // Get all tables
    $tables = DB::select("
        SELECT table_name 
        FROM information_schema.tables 
        WHERE table_schema = 'public' 
        AND table_type = 'BASE TABLE'
        AND table_name NOT IN ('migrations', 'cache', 'cache_locks', 'sessions', 'job_batches', 'jobs', 'failed_jobs')
        ORDER BY table_name
    ");
    
    $tableNames = array_map(function($t) { return $t->table_name; }, $tables);
    
    echo "Exporting data from " . count($tableNames) . " tables...\n\n";
    
    $sqlFile = __DIR__ . '/supabase_data.sql';
    $sql = "-- Supabase Data Export (cPanel Compatible)\n";
    $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
    $sql .= "-- Start transaction\n";
    $sql .= "BEGIN;\n\n";
    
    foreach ($tableNames as $tableName) {
        echo "Exporting {$tableName}...\n";
        
        // Get all rows
        $rows = DB::table($tableName)->get();
        
        if ($rows->isEmpty()) {
            echo "  (no data)\n";
            continue;
        }
        
        echo "  ({$rows->count()} rows)\n";
        
        $sql .= "-- Table: {$tableName}\n";
        $sql .= "TRUNCATE TABLE {$tableName} CASCADE;\n";
        
        foreach ($rows as $row) {
            $columns = [];
            $values = [];
            
            foreach ($row as $column => $value) {
                $columns[] = $column;
                
                if ($value === null) {
                    $values[] = 'NULL';
                } elseif (is_bool($value)) {
                    $values[] = $value ? 'true' : 'false';
                } elseif (is_numeric($value)) {
                    $values[] = $value;
                } elseif (is_array($value) || is_object($value)) {
                    $values[] = "'" . str_replace("'", "''", json_encode($value)) . "'";
                } else {
                    $values[] = "'" . str_replace("'", "''", $value) . "'";
                }
            }
            
            $sql .= "INSERT INTO {$tableName} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
        }
        
        $sql .= "\n";
    }
    
    $sql .= "-- Commit transaction\n";
    $sql .= "COMMIT;\n\n";
    
    // Reset sequences
    $sql .= "-- Reset sequences to current max values\n";
    foreach ($tableNames as $tableName) {
        // Check if table has an id column
        $hasId = DB::select("
            SELECT column_name 
            FROM information_schema.columns 
            WHERE table_name = ? AND column_name = 'id'
        ", [$tableName]);
        
        if (!empty($hasId)) {
            $sql .= "SELECT setval('{$tableName}_id_seq', (SELECT COALESCE(MAX(id), 1) FROM {$tableName}), true);\n";
        }
    }
    $sql .= "\n";
    file_put_contents($sqlFile, $sql);
    
    echo "\n✓ Data export completed successfully!\n";
    echo "File saved to: {$sqlFile}\n\n";
    
    $fileSize = filesize($sqlFile);
    echo "File size: " . number_format($fileSize / 1024, 2) . " KB\n\n";
    
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nFile: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    exit(1);
}
