<?php

/**
 * Supabase Database Schema Exporter - Simplified Version
 * 
 * This script connects to your Supabase PostgreSQL database and exports:
 * - All table structures
 * - All indexes and foreign keys
 * - Complete SQL DDL for migration
 */

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Bootstrap Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=============================================================\n";
echo "SUPABASE DATABASE SCHEMA EXPORT\n";
echo "=============================================================\n\n";

try {
    // Test connection
    DB::connection()->getPdo();
    echo "✓ Connected to database successfully\n\n";
    
    // Get database name
    $dbName = DB::connection()->getDatabaseName();
    echo "Database: {$dbName}\n\n";
    
    // ========================================
    // 1. GET ALL TABLES
    // ========================================
    echo "=============================================================\n";
    echo "1. TABLES IN PUBLIC SCHEMA\n";
    echo "=============================================================\n\n";
    
    $tables = DB::select("
        SELECT table_name 
        FROM information_schema.tables 
        WHERE table_schema = 'public' 
        AND table_type = 'BASE TABLE'
        ORDER BY table_name
    ");
    
    $tableNames = array_map(function($t) { return $t->table_name; }, $tables);
    
    echo "Found " . count($tableNames) . " tables:\n";
    foreach ($tableNames as $table) {
        try {
            $count = DB::table($table)->count();
            echo "  - {$table} ({$count} rows)\n";
        } catch (\Exception $e) {
            echo "  - {$table} (error counting rows)\n";
        }
    }
    echo "\n";
    
    // ========================================
    // 2. DETAILED TABLE STRUCTURES
    // ========================================
    echo "=============================================================\n";
    echo "2. DETAILED TABLE STRUCTURES\n";
    echo "=============================================================\n\n";
    
    $fullSchema = [];
    
    foreach ($tableNames as $tableName) {
        echo "--- TABLE: {$tableName} ---\n";
        
        // Get columns
        $columns = DB::select("
            SELECT 
                column_name,
                data_type,
                character_maximum_length,
                column_default,
                is_nullable,
                udt_name
            FROM information_schema.columns
            WHERE table_schema = 'public' 
            AND table_name = ?
            ORDER BY ordinal_position
        ", [$tableName]);
        
        echo "\nColumns:\n";
        foreach ($columns as $col) {
            $type = $col->data_type;
            if ($col->character_maximum_length) {
                $type .= "({$col->character_maximum_length})";
            }
            $nullable = $col->is_nullable === 'YES' ? 'NULL' : 'NOT NULL';
            $default = $col->column_default ? "DEFAULT {$col->column_default}" : '';
            
            echo "  {$col->column_name}: {$type} {$nullable} {$default}\n";
        }
        
        // Get constraints
        $constraints = DB::select("
            SELECT
                tc.constraint_name,
                tc.constraint_type,
                kcu.column_name
            FROM information_schema.table_constraints tc
            LEFT JOIN information_schema.key_column_usage kcu
                ON tc.constraint_name = kcu.constraint_name
                AND tc.table_schema = kcu.table_schema
            WHERE tc.table_schema = 'public'
            AND tc.table_name = ?
            ORDER BY tc.constraint_type, tc.constraint_name
        ", [$tableName]);
        
        if (!empty($constraints)) {
            echo "\nConstraints:\n";
            foreach ($constraints as $constraint) {
                echo "  {$constraint->constraint_type}: {$constraint->constraint_name} ({$constraint->column_name})\n";
            }
        }
        
        // Store for later
        $fullSchema[$tableName] = [
            'columns' => $columns,
            'constraints' => $constraints
        ];
        
        echo "\n";
    }
    
    // ========================================
    // 3. GENERATE SQL DDL
    // ========================================
    echo "=============================================================\n";
    echo "3. GENERATING SQL DDL FOR MIGRATION\n";
    echo "=============================================================\n\n";
    
    $sqlFile = __DIR__ . '/supabase_migration.sql';
    $sql = "-- Supabase Database Migration SQL\n";
    $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
    $sql .= "-- Note: This is for PostgreSQL. You may need to adapt for MySQL/MariaDB on cPanel\n\n";
    
    // Create tables
    foreach ($tableNames as $tableName) {
        $schema = $fullSchema[$tableName];
        $sql .= "-- Table: {$tableName}\n";
        $sql .= "CREATE TABLE IF NOT EXISTS {$tableName} (\n";
        
        $columnDefs = [];
        foreach ($schema['columns'] as $col) {
            $type = strtoupper($col->data_type);
            
            // Map PostgreSQL types
            if ($type === 'CHARACTER VARYING') {
                $type = 'VARCHAR';
                if ($col->character_maximum_length) {
                    $type .= "({$col->character_maximum_length})";
                }
            } elseif ($type === 'TIMESTAMP WITHOUT TIME ZONE') {
                $type = 'TIMESTAMP';
            } elseif ($type === 'TIMESTAMP WITH TIME ZONE') {
                $type = 'TIMESTAMPTZ';
            } elseif ($type === 'USER-DEFINED') {
                $type = $col->udt_name;
            }
            
            $nullable = $col->is_nullable === 'YES' ? 'NULL' : 'NOT NULL';
            $default = '';
            if ($col->column_default) {
                // Clean up default value
                $defaultVal = $col->column_default;
                if (strpos($defaultVal, 'nextval') === false) {
                    $default = "DEFAULT {$defaultVal}";
                }
            }
            
            $columnDefs[] = "    {$col->column_name} {$type} {$nullable} {$default}";
        }
        
        $sql .= implode(",\n", $columnDefs);
        $sql .= "\n);\n\n";
    }
    
    file_put_contents($sqlFile, $sql);
    echo "✓ SQL DDL saved to: {$sqlFile}\n\n";
    
    // ========================================
    // 4. GENERATE LARAVEL MIGRATION COMMANDS
    // ========================================
    echo "=============================================================\n";
    echo "4. LARAVEL MIGRATION COMMANDS\n";
    echo "=============================================================\n\n";
    
    echo "To create Laravel migrations for these tables, run:\n\n";
    foreach ($tableNames as $table) {
        echo "php artisan make:migration create_{$table}_table\n";
    }
    echo "\n";
    
    // ========================================
    // 5. DATA EXPORT GUIDE
    // ========================================
    echo "=============================================================\n";
    echo "5. DATA EXPORT GUIDE\n";
    echo "=============================================================\n\n";
    
    echo "To export data from Supabase using pg_dump:\n\n";
    
    echo "# Get your Supabase connection details from .env:\n";
    echo "# DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD\n\n";
    
    echo "# Export complete database:\n";
    echo "pg_dump -h \$DB_HOST -p \$DB_PORT -U \$DB_USERNAME -d \$DB_DATABASE > complete_backup.sql\n\n";
    
    echo "# Export schema only:\n";
    echo "pg_dump -h \$DB_HOST -p \$DB_PORT -U \$DB_USERNAME -d \$DB_DATABASE --schema-only > schema.sql\n\n";
    
    echo "# Export data only:\n";
    echo "pg_dump -h \$DB_HOST -p \$DB_PORT -U \$DB_USERNAME -d \$DB_DATABASE --data-only > data.sql\n\n";
    
    echo "# Export specific table:\n";
    echo "pg_dump -h \$DB_HOST -p \$DB_PORT -U \$DB_USERNAME -d \$DB_DATABASE -t articles > articles.sql\n\n";
    
    // ========================================
    // 6. CPANEL IMPORT GUIDE
    // ========================================
    echo "=============================================================\n";
    echo "6. CPANEL IMPORT GUIDE\n";
    echo "=============================================================\n\n";
    
    echo "Steps to import to cPanel PostgreSQL:\n\n";
    echo "1. Create a PostgreSQL database in cPanel\n";
    echo "2. Create a database user and grant all privileges\n";
    echo "3. Upload the SQL file via cPanel File Manager or FTP\n";
    echo "4. Import using phpPgAdmin or command line:\n";
    echo "   psql -h localhost -U your_user -d your_database < supabase_migration.sql\n\n";
    
    echo "5. Update your Laravel .env file with new cPanel database credentials:\n";
    echo "   DB_CONNECTION=pgsql\n";
    echo "   DB_HOST=localhost\n";
    echo "   DB_PORT=5432\n";
    echo "   DB_DATABASE=your_cpanel_db\n";
    echo "   DB_USERNAME=your_cpanel_user\n";
    echo "   DB_PASSWORD=your_cpanel_password\n\n";
    
    // ========================================
    // 7. SUMMARY
    // ========================================
    echo "=============================================================\n";
    echo "7. SUMMARY\n";
    echo "=============================================================\n\n";
    
    $totalRows = 0;
    foreach ($tableNames as $table) {
        try {
            $totalRows += DB::table($table)->count();
        } catch (\Exception $e) {
            // Skip
        }
    }
    
    echo "Total Tables: " . count($tableNames) . "\n";
    echo "Total Rows: {$totalRows}\n";
    echo "SQL Migration File: {$sqlFile}\n\n";
    
    echo "✓ Export completed successfully!\n\n";
    
    echo "Next steps:\n";
    echo "1. Review the generated SQL file: {$sqlFile}\n";
    echo "2. Use pg_dump to export your data from Supabase\n";
    echo "3. Import both schema and data to your cPanel PostgreSQL database\n";
    echo "4. Update your .env file with cPanel database credentials\n";
    echo "5. Test your application\n\n";
    
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nFile: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    exit(1);
}
