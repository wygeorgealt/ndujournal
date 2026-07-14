# Supabase to cPanel PostgreSQL Migration Guide

This guide will help you migrate your database from Supabase to cPanel PostgreSQL.

## 📋 What You Have

I've created several tools to help you migrate:

### 1. Schema Export Script
**File:** `tests/export_supabase_schema.php`

This script connects to your Supabase database and:
- Lists all tables and their row counts
- Shows detailed column information (types, constraints, defaults)
- Displays all constraints (primary keys, foreign keys, unique constraints)
- Generates a complete SQL DDL file for creating tables

**Run it:**
```bash
php tests/export_supabase_schema.php
```

**Output:** `tests/supabase_migration.sql` - Contains CREATE TABLE statements

### 2. Data Export Script
**File:** `tests/export_supabase_data.php`

This script exports all your data as SQL INSERT statements:
- Exports data from all important tables (excludes cache, sessions, etc.)
- Handles proper escaping and data types
- Includes sequence reset commands
- Temporarily disables foreign key checks for import

**Run it:**
```bash
php tests/export_supabase_data.php
```

**Output:** `tests/supabase_data.sql` - Contains INSERT statements for all data

## 📊 Your Database Summary

Based on the export, your database has:
- **15 tables** total
- **582 rows** of data
- Key tables:
  - `articles` (26 rows)
  - `users` (11 rows)
  - `volumes` (11 rows)
  - `issues` (3 rows)
  - `pages` (3 rows)
  - `downloads` (3 rows)
  - `preliminaries` (11 rows)

## 🔄 Migration Methods

You have two options for migrating:

### Option 1: Using the Generated SQL Files (Recommended)

This is the easiest method and uses the files I just created for you.

#### Step 1: Create PostgreSQL Database in cPanel
1. Log into cPanel
2. Go to **PostgreSQL Databases**
3. Create a new database (e.g., `ndujournal_db`)
4. Create a database user with a strong password
5. Add the user to the database with ALL PRIVILEGES

#### Step 2: Upload SQL Files
1. Download these files from your local machine:
   - `tests/supabase_migration.sql` (schema)
   - `tests/supabase_data.sql` (data)
2. Upload them to your cPanel server via:
   - File Manager, or
   - FTP/SFTP

#### Step 3: Import to cPanel Database

**Option A: Using phpPgAdmin (if available)**
1. Open phpPgAdmin in cPanel
2. Select your database
3. Click "SQL" tab
4. Copy and paste the contents of `supabase_migration.sql`
5. Click "Execute"
6. Then copy and paste the contents of `supabase_data.sql`
7. Click "Execute"

**Option B: Using Command Line (SSH access required)**
```bash
# Import schema
psql -h localhost -U your_cpanel_user -d your_cpanel_db < supabase_migration.sql

# Import data
psql -h localhost -U your_cpanel_user -d your_cpanel_db < supabase_data.sql
```

#### Step 4: Update Laravel .env File
Update your `.env` file on the cPanel server:
```env
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=your_cpanel_db
DB_USERNAME=your_cpanel_user
DB_PASSWORD=your_cpanel_password
DB_SSLMODE=prefer
```

### Option 2: Using pg_dump (More Complete)

This method uses PostgreSQL's native backup tool and captures everything.

#### Step 1: Get Your Supabase Connection Details
From your `.env` file, note:
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

#### Step 2: Export from Supabase

**Install pg_dump** (if not already installed):
- Windows: Install PostgreSQL from https://www.postgresql.org/download/windows/
- Mac: `brew install postgresql`
- Linux: `sudo apt-get install postgresql-client`

**Export complete database:**
```bash
pg_dump -h your_supabase_host -p 5432 -U postgres -d postgres -F c -f supabase_complete.dump
```

**Or export as SQL:**
```bash
pg_dump -h your_supabase_host -p 5432 -U postgres -d postgres > supabase_complete.sql
```

When prompted, enter your Supabase database password.

#### Step 3: Import to cPanel
```bash
# If you used -F c (custom format):
pg_restore -h localhost -U your_cpanel_user -d your_cpanel_db supabase_complete.dump

# If you used SQL format:
psql -h localhost -U your_cpanel_user -d your_cpanel_db < supabase_complete.sql
```

## ⚠️ Important Notes

### PostgreSQL vs MySQL
- Your cPanel hosting **must support PostgreSQL** for this to work
- If cPanel only has MySQL/MariaDB, you'll need to:
  1. Convert the schema (PostgreSQL → MySQL)
  2. Change data types (e.g., `BIGINT` → `BIGINT UNSIGNED`, `BOOLEAN` → `TINYINT(1)`)
  3. Update Laravel config to use `mysql` connection

### Data Type Conversions (if using MySQL)
If you need to convert to MySQL, here are the main changes:

| PostgreSQL | MySQL |
|------------|-------|
| `BIGINT` | `BIGINT UNSIGNED` |
| `BOOLEAN` | `TINYINT(1)` |
| `TIMESTAMP` | `TIMESTAMP` or `DATETIME` |
| `TEXT` | `TEXT` or `LONGTEXT` |
| `JSON` | `JSON` |

### Sequences
PostgreSQL uses sequences for auto-increment. The data export script includes commands to reset these. Make sure they run after importing data.

## ✅ Verification Steps

After migration, verify everything works:

### 1. Test Database Connection
```bash
php artisan tinker
>>> DB::connection()->getPdo();
>>> DB::table('articles')->count();
```

### 2. Check Key Tables
```bash
php artisan tinker
>>> App\Models\Article::count();
>>> App\Models\User::count();
>>> App\Models\Volume::count();
```

### 3. Test the Application
1. Visit your site homepage
2. Try to view articles
3. Log into Filament admin panel
4. Create a test article
5. Check downloads functionality

## 🐛 Troubleshooting

### Connection Refused
- Check that PostgreSQL is running on cPanel
- Verify the port (usually 5432)
- Check firewall rules

### Authentication Failed
- Double-check username and password
- Ensure user has privileges on the database
- Try connecting with phpPgAdmin first

### Foreign Key Errors
- Import schema before data
- The data export script disables FK checks temporarily
- If manual import, run: `SET session_replication_role = 'replica';`

### Sequence Issues
- After importing data, reset sequences:
```sql
SELECT setval('articles_id_seq', (SELECT MAX(id) FROM articles));
SELECT setval('users_id_seq', (SELECT MAX(id) FROM users));
-- Repeat for all tables with auto-increment IDs
```

## 📞 Need Help?

If you encounter issues:
1. Check the Laravel logs: `storage/logs/laravel.log`
2. Check PostgreSQL logs on cPanel
3. Test connection with `php artisan tinker`
4. Verify table structure with `\d tablename` in psql

## 🎯 Quick Reference

### Files Created
- `tests/export_supabase_schema.php` - Schema export script
- `tests/export_supabase_data.php` - Data export script
- `tests/supabase_migration.sql` - Generated schema DDL
- `tests/supabase_data.sql` - Generated data INSERTs
- `tests/MIGRATION_GUIDE.md` - This guide

### Commands
```bash
# Export schema and data
php tests/export_supabase_schema.php
php tests/export_supabase_data.php

# Test connection after migration
php artisan tinker

# Clear cache after migration
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

Good luck with your migration! 🚀
