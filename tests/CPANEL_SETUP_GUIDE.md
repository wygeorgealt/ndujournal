# cPanel PostgreSQL Setup Guide

This guide will walk you through creating a PostgreSQL database in cPanel and updating your Laravel `.env` file.

---

## Part 1: Creating PostgreSQL Database in cPanel

### Step 1: Log into cPanel

1. Go to your hosting provider's cPanel login page
2. Enter your cPanel username and password
3. Click "Log in"

### Step 2: Find PostgreSQL Database Section

1. Once logged in, scroll down to the **"Databases"** section
2. Look for **"PostgreSQL Databases"** (it has a PostgreSQL elephant icon)
3. Click on **"PostgreSQL Databases"**

> **Note:** If you don't see "PostgreSQL Databases", your hosting plan may not support PostgreSQL. Contact your hosting provider to:
> - Upgrade to a plan that supports PostgreSQL, OR
> - Ask them to enable PostgreSQL on your account

### Step 3: Create a New Database

1. In the **"Create a Database"** section at the top:
   - Find the text field labeled **"Database Name"**
   - Enter a name for your database (e.g., `ndujournal_db` or `ndu_law_journal`)
   - **Important:** cPanel will automatically prefix your database name with your username
     - Example: If your cPanel username is `kritex` and you enter `ndujournal_db`
     - The actual database name will be: `kritex_ndujournal_db`
   
2. Click the **"Create Database"** button

3. You should see a success message like:
   ```
   ✓ Database "kritex_ndujournal_db" created successfully
   ```

4. **Write down the full database name** (including the prefix) - you'll need this later!

### Step 4: Create a Database User

1. Scroll down to the **"PostgreSQL Users"** section
2. In the **"Add a New User"** section:
   - **Username:** Enter a username (e.g., `ndu_user`)
     - Again, cPanel will prefix this with your username
     - Example: `kritex_ndu_user`
   
   - **Password:** Click **"Password Generator"** to create a strong password
     - OR enter your own strong password (minimum 8 characters, mix of letters, numbers, symbols)
   
   - **Confirm Password:** Re-enter the same password

3. Click **"Create User"**

4. **IMPORTANT:** Copy and save the following information somewhere safe:
   ```
   Database User: kritex_ndu_user
   Password: [the password you just created]
   ```

### Step 5: Add User to Database

1. Scroll down to **"Add User to Database"** section
2. In the dropdown menus:
   - **User:** Select the user you just created (e.g., `kritex_ndu_user`)
   - **Database:** Select the database you created (e.g., `kritex_ndujournal_db`)

3. Click **"Add"**

4. You'll be taken to a **"Manage User Privileges"** page
5. Check the box for **"ALL PRIVILEGES"** at the top
   - This will automatically check all individual privileges below

6. Click **"Make Changes"** button at the bottom

7. You should see a success message:
   ```
   ✓ User kritex_ndu_user was added to database kritex_ndujournal_db
   ```

### Step 6: Note Your Database Connection Details

You now have everything you need! Write down these details:

```
Database Host: localhost
Database Port: 5432
Database Name: kritex_ndujournal_db (your full database name with prefix)
Database User: kritex_ndu_user (your full username with prefix)
Database Password: [your password]
```

---

## Part 2: Importing Your Database

### Option A: Using phpPgAdmin (If Available)

1. Go back to cPanel home
2. Look for **"phpPgAdmin"** in the Databases section
3. Click on it
4. Log in with your database credentials
5. Select your database from the left sidebar
6. Click the **"SQL"** tab at the top
7. Copy the contents of `supabase_migration.sql` and paste it
8. Click **"Execute"**
9. Repeat for `supabase_data.sql`

### Option B: Using SSH/Terminal (Recommended)

If you have SSH access to your cPanel server:

1. Upload your SQL files to the server using FTP or File Manager:
   - Upload `supabase_migration.sql`
   - Upload `supabase_data.sql`

2. Connect via SSH:
   ```bash
   ssh your_username@your_domain.com
   ```

3. Navigate to where you uploaded the files:
   ```bash
   cd public_html/tests
   # or wherever you uploaded them
   ```

4. Import the schema:
   ```bash
   psql -h localhost -U kritex_ndu_user -d kritex_ndujournal_db < supabase_migration.sql
   ```
   
5. Import the data:
   ```bash
   psql -h localhost -U kritex_ndu_user -d kritex_ndujournal_db < supabase_data.sql
   ```

6. When prompted, enter your database password

### Option C: Using cPanel File Manager + Terminal

1. In cPanel, go to **File Manager**
2. Navigate to your Laravel application root directory
3. Upload `supabase_migration.sql` and `supabase_data.sql` to the `tests/` folder
4. Go back to cPanel home
5. Look for **"Terminal"** (if available)
6. Follow the SSH commands from Option B

---

## Part 3: Updating Your Laravel `.env` File

### Step 1: Locate Your `.env` File

Your `.env` file should be in the root of your Laravel application on the cPanel server.

**Using cPanel File Manager:**
1. Go to **File Manager** in cPanel
2. Navigate to your Laravel application root (usually `public_html` or `public_html/ndujournal`)
3. Look for the `.env` file
4. Right-click and select **"Edit"** or **"Code Edit"**

### Step 2: Update Database Configuration

Find the database section in your `.env` file. It currently looks like this (Supabase settings):

```env
DB_CONNECTION=pgsql
DB_HOST=aws-0-eu-central-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.xxxxxxxxxxxxx
DB_PASSWORD=your_supabase_password
DB_SSLMODE=require
```

**Replace it with your new cPanel PostgreSQL settings:**

```env
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=kritex_ndujournal_db
DB_USERNAME=kritex_ndu_user
DB_PASSWORD=your_cpanel_database_password
DB_SSLMODE=prefer
```

**Important replacements:**
- `DB_HOST`: Change from Supabase URL to `localhost`
- `DB_PORT`: Change from `6543` to `5432`
- `DB_DATABASE`: Use your full cPanel database name (with prefix)
- `DB_USERNAME`: Use your full cPanel database user (with prefix)
- `DB_PASSWORD`: Use the password you created in Step 4
- `DB_SSLMODE`: Change from `require` to `prefer`

### Step 3: Save the File

1. Click **"Save Changes"** in the File Manager editor
2. Close the editor

### Step 4: Clear Laravel Cache

You need to clear Laravel's configuration cache so it picks up the new database settings.

**Option A: Using Terminal (if available)**
```bash
cd /home/your_username/public_html/ndujournal
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

**Option B: Using a temporary PHP script**

Create a file called `clear-cache.php` in your public directory:

```php
<?php
// Navigate to: http://yourdomain.com/clear-cache.php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

Artisan::call('config:clear');
echo "Config cleared!\n";

Artisan::call('cache:clear');
echo "Cache cleared!\n";

Artisan::call('route:clear');
echo "Routes cleared!\n";

Artisan::call('view:clear');
echo "Views cleared!\n";

echo "\nAll caches cleared successfully!";
```

Then visit: `http://yourdomain.com/clear-cache.php`

**Delete this file after use for security!**

---

## Part 4: Testing Your Connection

### Test 1: Using Laravel Tinker

If you have SSH access:

```bash
php artisan tinker
```

Then run:
```php
DB::connection()->getPdo();
// Should return: PDO object

DB::table('articles')->count();
// Should return: 26
```

Type `exit` to quit tinker.

### Test 2: Create a Test Script

Create `test-db.php` in your public directory:

```php
<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Test connection
    DB::connection()->getPdo();
    echo "✓ Database connection successful!\n\n";
    
    // Test tables
    $articles = DB::table('articles')->count();
    echo "Articles: {$articles}\n";
    
    $users = DB::table('users')->count();
    echo "Users: {$users}\n";
    
    $volumes = DB::table('volumes')->count();
    echo "Volumes: {$volumes}\n";
    
    echo "\n✓ All tests passed!";
    
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
```

Visit: `http://yourdomain.com/test-db.php`

**Delete this file after testing for security!**

### Test 3: Visit Your Application

1. Go to your website: `http://yourdomain.com`
2. Check if articles are displaying
3. Try logging into the admin panel: `http://yourdomain.com/admin`
4. Try viewing an article
5. Try downloading a PDF

---

## Common Issues & Solutions

### Issue 1: "SQLSTATE[08006] could not connect to server"

**Solution:**
- Double-check your database name, username, and password in `.env`
- Make sure you included the cPanel username prefix
- Verify PostgreSQL is running on your server

### Issue 2: "Access denied for user"

**Solution:**
- Verify the password in `.env` matches what you set in cPanel
- Make sure you granted ALL PRIVILEGES to the user
- Check that the username includes the cPanel prefix

### Issue 3: "Database does not exist"

**Solution:**
- Verify the database name in `.env` includes the cPanel prefix
- Check the database was created successfully in cPanel
- Make sure you're using the full database name (e.g., `kritex_ndujournal_db`)

### Issue 4: "Table doesn't exist"

**Solution:**
- You haven't imported the SQL files yet
- Go back to Part 2 and import `supabase_migration.sql` and `supabase_data.sql`

### Issue 5: Changes not reflecting

**Solution:**
- Clear all Laravel caches (see Step 4 in Part 3)
- Restart your web server if you have access
- Check that you saved the `.env` file properly

---

## Quick Reference Card

Save this for easy access:

```
┌─────────────────────────────────────────────────┐
│  cPanel PostgreSQL Connection Details          │
├─────────────────────────────────────────────────┤
│  Host:     localhost                            │
│  Port:     5432                                 │
│  Database: [prefix]_ndujournal_db              │
│  Username: [prefix]_ndu_user                   │
│  Password: [your password]                      │
│  SSL Mode: prefer                               │
└─────────────────────────────────────────────────┘

.env Configuration:
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=[prefix]_ndujournal_db
DB_USERNAME=[prefix]_ndu_user
DB_PASSWORD=[your password]
DB_SSLMODE=prefer
```

---

## Need Help?

If you encounter any issues:

1. Check the Laravel logs: `storage/logs/laravel.log`
2. Check cPanel error logs in the "Errors" section
3. Verify all steps were completed in order
4. Make sure PostgreSQL is enabled on your hosting plan

Good luck! 🚀
