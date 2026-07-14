# cPanel PostgreSQL Migration Checklist

Use this checklist to track your progress through the migration process.

## Pre-Migration
- [ ] Read `CPANEL_SETUP_GUIDE.md`
- [ ] Verify your cPanel has PostgreSQL support
- [ ] Have your cPanel login credentials ready
- [ ] Backup your current `.env` file (just in case)

## Step 1: Create Database in cPanel
- [ ] Log into cPanel
- [ ] Navigate to "PostgreSQL Databases"
- [ ] Create new database (e.g., `ndujournal_db`)
- [ ] Write down full database name with prefix: `___________________`

## Step 2: Create Database User
- [ ] Create new PostgreSQL user (e.g., `ndu_user`)
- [ ] Generate strong password
- [ ] Write down full username with prefix: `___________________`
- [ ] Save password securely: `___________________`

## Step 3: Grant Privileges
- [ ] Add user to database
- [ ] Grant ALL PRIVILEGES
- [ ] Confirm success message appears

## Step 4: Upload SQL Files
- [ ] Upload `supabase_migration.sql` to server
- [ ] Upload `supabase_data.sql` to server
- [ ] Note upload location: `___________________`

## Step 5: Import Database
Choose one method:

### Method A: phpPgAdmin
- [ ] Open phpPgAdmin in cPanel
- [ ] Select your database
- [ ] Import `supabase_migration.sql` via SQL tab
- [ ] Import `supabase_data.sql` via SQL tab
- [ ] Verify no errors

### Method B: SSH/Terminal
- [ ] Connect via SSH
- [ ] Navigate to SQL files location
- [ ] Run: `psql -h localhost -U [user] -d [database] < supabase_migration.sql`
- [ ] Run: `psql -h localhost -U [user] -d [database] < supabase_data.sql`
- [ ] Verify successful import

## Step 6: Update .env File
- [ ] Locate `.env` file on server
- [ ] Open for editing
- [ ] Update `DB_HOST` to `localhost`
- [ ] Update `DB_PORT` to `5432`
- [ ] Update `DB_DATABASE` to your full database name (with prefix)
- [ ] Update `DB_USERNAME` to your full username (with prefix)
- [ ] Update `DB_PASSWORD` to your database password
- [ ] Update `DB_SSLMODE` to `prefer`
- [ ] Save changes

## Step 7: Clear Laravel Cache
Choose one method:

### Method A: Terminal/SSH
- [ ] Run: `php artisan config:clear`
- [ ] Run: `php artisan cache:clear`
- [ ] Run: `php artisan route:clear`
- [ ] Run: `php artisan view:clear`

### Method B: PHP Script
- [ ] Create `clear-cache.php` script
- [ ] Visit script in browser
- [ ] Verify success message
- [ ] Delete script for security

## Step 8: Test Connection
- [ ] Visit your website homepage
- [ ] Check if articles are displaying
- [ ] Try logging into admin panel (`/admin`)
- [ ] View an article detail page
- [ ] Test PDF download
- [ ] Check article count matches (should be 26)

## Step 9: Verify Data
- [ ] Articles table: 26 rows ✓
- [ ] Users table: 11 rows ✓
- [ ] Volumes table: 11 rows ✓
- [ ] Issues table: 3 rows ✓
- [ ] Pages table: 3 rows ✓
- [ ] All features working correctly ✓

## Step 10: Clean Up
- [ ] Delete test scripts (`test-db.php`, `clear-cache.php`)
- [ ] Remove SQL files from public directories (keep backups!)
- [ ] Update documentation with new database details
- [ ] Celebrate! 🎉

## Troubleshooting
If something goes wrong:
- [ ] Check Laravel logs: `storage/logs/laravel.log`
- [ ] Verify database credentials in `.env`
- [ ] Confirm database name includes cPanel prefix
- [ ] Ensure ALL PRIVILEGES were granted
- [ ] Try clearing cache again
- [ ] Refer to "Common Issues" in `CPANEL_SETUP_GUIDE.md`

## Connection Details Reference
Write your details here for quick reference:

```
Database Host:     localhost
Database Port:     5432
Database Name:     _________________________
Database User:     _________________________
Database Password: _________________________
SSL Mode:          prefer
```

## Important Files
- `CPANEL_SETUP_GUIDE.md` - Detailed step-by-step guide
- `MIGRATION_GUIDE.md` - Overall migration strategy
- `env.example.cpanel` - Example .env configuration
- `supabase_migration.sql` - Database schema
- `supabase_data.sql` - Database data
- `export_supabase_schema.php` - Re-export schema if needed
- `export_supabase_data.php` - Re-export data if needed

---

**Estimated Time:** 30-60 minutes (depending on your familiarity with cPanel)

**Difficulty:** Medium

**Prerequisites:**
- cPanel access
- PostgreSQL enabled on hosting plan
- Basic understanding of database concepts

Good luck! 🚀
