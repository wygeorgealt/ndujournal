# Quick Start: cPanel Database Setup

## 🎯 Your Mission
Migrate your database from Supabase to cPanel PostgreSQL

## 📦 What You Have
All the tools are ready in the `tests/` folder!

---

## 🚀 Quick 3-Step Process

### Step 1️⃣: Create Database in cPanel (5 minutes)

**Go to cPanel → PostgreSQL Databases**

1. **Create Database:**
   - Enter name: `ndujournal_db`
   - Click "Create Database"
   - Note the full name (e.g., `kritex_ndujournal_db`)

2. **Create User:**
   - Enter username: `ndu_user`
   - Generate strong password
   - Click "Create User"
   - **Save the password!**

3. **Grant Access:**
   - Add user to database
   - Select "ALL PRIVILEGES"
   - Click "Make Changes"

✅ **You now have:** Database name, username, and password

---

### Step 2️⃣: Import Your Data (10 minutes)

**Upload these files to your server:**
- `supabase_migration.sql` (the structure)
- `supabase_data.sql` (the data)

**Then import them:**

**Option A - Using phpPgAdmin:**
```
cPanel → phpPgAdmin → Select database → SQL tab
→ Paste contents of supabase_migration.sql → Execute
→ Paste contents of supabase_data.sql → Execute
```

**Option B - Using SSH:**
```bash
psql -h localhost -U kritex_ndu_user -d kritex_ndujournal_db < supabase_migration.sql
psql -h localhost -U kritex_ndu_user -d kritex_ndujournal_db < supabase_data.sql
```

✅ **You now have:** All tables and data imported

---

### Step 3️⃣: Update .env File (2 minutes)

**Find your `.env` file on the server and change these lines:**

```env
# CHANGE FROM (Supabase):
DB_HOST=aws-0-eu-central-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.xxxxxxxxxxxxx
DB_PASSWORD=old_password
DB_SSLMODE=require

# CHANGE TO (cPanel):
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=kritex_ndujournal_db    ← your full database name
DB_USERNAME=kritex_ndu_user          ← your full username
DB_PASSWORD=your_new_password        ← password from Step 1
DB_SSLMODE=prefer
```

**Clear cache:**
```bash
php artisan config:clear
php artisan cache:clear
```

✅ **Done!** Your app now uses cPanel database

---

## ✅ Test It Works

Visit your website and check:
- [ ] Homepage loads
- [ ] Articles display
- [ ] Admin login works (`/admin`)
- [ ] Can view article details
- [ ] PDF downloads work

---

## 📚 Detailed Guides Available

If you need more help, check these files:

| File | Purpose |
|------|---------|
| `CPANEL_SETUP_GUIDE.md` | Detailed step-by-step with screenshots |
| `MIGRATION_CHECKLIST.md` | Interactive checklist to track progress |
| `env.example.cpanel` | Example .env configuration |
| `MIGRATION_GUIDE.md` | Overall migration strategy |

---

## 🆘 Quick Troubleshooting

**Can't connect to database?**
→ Check database name includes cPanel prefix (e.g., `kritex_ndujournal_db`)

**Access denied?**
→ Verify password in `.env` matches what you set in cPanel

**Tables don't exist?**
→ Import the SQL files (Step 2)

**Changes not working?**
→ Clear Laravel cache: `php artisan config:clear`

---

## 📝 Your Connection Details

Fill this out as you go:

```
┌─────────────────────────────────────┐
│ cPanel Database Details             │
├─────────────────────────────────────┤
│ Database: _________________________ │
│ Username: _________________________ │
│ Password: _________________________ │
│ Host:     localhost                 │
│ Port:     5432                      │
└─────────────────────────────────────┘
```

---

## ⏱️ Time Estimate
- **Total Time:** 15-20 minutes
- **Difficulty:** Easy to Medium
- **Prerequisites:** cPanel access with PostgreSQL enabled

---

## 🎉 That's It!

Three simple steps and you're done:
1. Create database in cPanel
2. Import SQL files
3. Update `.env` file

Your Laravel app will now use the cPanel database instead of Supabase! 🚀
