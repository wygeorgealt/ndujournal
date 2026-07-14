# Database Migration Toolkit

Complete toolkit for migrating your NDU Journal database from Supabase to cPanel PostgreSQL.

---

## 📁 Files in This Directory

### 🔧 Migration Tools (Run These)
| File | Purpose | When to Use |
|------|---------|-------------|
| `export_supabase_schema.php` | Exports database structure | Run anytime to get latest schema |
| `export_supabase_data.php` | Exports all data as SQL | Run anytime to get latest data |

### 📄 Generated SQL Files (Import These)
| File | Size | Purpose |
|------|------|---------|
| `supabase_migration.sql` | 4.4 KB | Database structure (CREATE TABLE statements) |
| `supabase_data.sql` | 71 KB | All your data (INSERT statements) |

### 📖 Documentation (Read These)
| File | Best For | Read Time |
|------|----------|-----------|
| `QUICK_START.md` | ⭐ **Start here!** Quick 3-step guide | 5 min |
| `CPANEL_SETUP_GUIDE.md` | Detailed step-by-step instructions | 15 min |
| `MIGRATION_CHECKLIST.md` | Track your progress | Use while migrating |
| `MIGRATION_GUIDE.md` | Overall strategy & troubleshooting | Reference |
| `env.example.cpanel` | Example .env configuration | Reference |
| `README.md` | This file - overview of everything | 3 min |

---

## 🚀 Getting Started

### New to This? Start Here:
1. Read `QUICK_START.md` (5 minutes)
2. Follow the 3 steps
3. Done!

### Want More Details?
1. Read `CPANEL_SETUP_GUIDE.md`
2. Use `MIGRATION_CHECKLIST.md` to track progress
3. Refer to `MIGRATION_GUIDE.md` for troubleshooting

---

## 📊 Your Database Summary

Your Supabase database contains:

```
Total Tables: 15
Total Rows:   582

Key Tables:
├── articles (26 rows)
├── users (11 rows)
├── volumes (11 rows)
├── preliminaries (11 rows)
├── issues (3 rows)
├── pages (3 rows)
└── downloads (3 rows)
```

---

## 🎯 The 3-Step Process

### 1️⃣ Create Database in cPanel
- Go to cPanel → PostgreSQL Databases
- Create database (e.g., `ndujournal_db`)
- Create user with strong password
- Grant ALL PRIVILEGES

### 2️⃣ Import SQL Files
- Upload `supabase_migration.sql` and `supabase_data.sql`
- Import via phpPgAdmin or SSH
- Verify successful import

### 3️⃣ Update .env File
- Change `DB_HOST` to `localhost`
- Change `DB_PORT` to `5432`
- Update database name, username, password
- Clear Laravel cache

**That's it!** ✅

---

## 🔄 Re-Exporting Data

If you make changes to your Supabase database and need fresh exports:

```bash
# Export latest schema
php tests/export_supabase_schema.php

# Export latest data
php tests/export_supabase_data.php
```

This will regenerate:
- `supabase_migration.sql` (updated structure)
- `supabase_data.sql` (updated data)

---

## 📝 .env Configuration

**Before (Supabase):**
```env
DB_CONNECTION=pgsql
DB_HOST=aws-0-eu-central-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.xxxxxxxxxxxxx
DB_PASSWORD=supabase_password
DB_SSLMODE=require
```

**After (cPanel):**
```env
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=your_prefix_ndujournal_db
DB_USERNAME=your_prefix_ndu_user
DB_PASSWORD=your_cpanel_password
DB_SSLMODE=prefer
```

> **Note:** Replace `your_prefix` with your actual cPanel username prefix

---

## ✅ Testing Checklist

After migration, verify:
- [ ] Website homepage loads
- [ ] Articles display correctly
- [ ] Admin panel accessible (`/admin`)
- [ ] Can view article details
- [ ] PDF downloads work
- [ ] User login works
- [ ] All 26 articles present

---

## 🆘 Common Issues

### "Could not connect to server"
→ Check database name includes cPanel prefix

### "Access denied"
→ Verify password in `.env` matches cPanel

### "Table doesn't exist"
→ Import the SQL files first

### "Changes not reflecting"
→ Clear Laravel cache: `php artisan config:clear`

**For more help:** See `CPANEL_SETUP_GUIDE.md` → "Common Issues & Solutions"

---

## 📞 Support Files

All documentation includes:
- ✅ Step-by-step instructions
- ✅ Screenshots descriptions
- ✅ Troubleshooting tips
- ✅ Example configurations
- ✅ Testing procedures

---

## ⏱️ Time Estimates

| Task | Time |
|------|------|
| Reading documentation | 10-15 min |
| Creating database in cPanel | 5 min |
| Importing SQL files | 5-10 min |
| Updating .env | 2 min |
| Testing | 5 min |
| **Total** | **30-40 min** |

---

## 🎓 What You'll Learn

By completing this migration, you'll understand:
- How to create PostgreSQL databases in cPanel
- How to manage database users and privileges
- How to import SQL files
- How to configure Laravel database connections
- How to troubleshoot database issues

---

## 🔒 Security Notes

1. **Never commit `.env` to version control**
2. **Use strong passwords** for database users
3. **Delete test scripts** after use (`test-db.php`, `clear-cache.php`)
4. **Keep SQL backups** in a secure location
5. **Limit database user privileges** to only what's needed

---

## 📦 What's Included

```
tests/
├── 🔧 Tools
│   ├── export_supabase_schema.php
│   └── export_supabase_data.php
│
├── 📄 SQL Files
│   ├── supabase_migration.sql
│   └── supabase_data.sql
│
└── 📖 Documentation
    ├── README.md (this file)
    ├── QUICK_START.md ⭐
    ├── CPANEL_SETUP_GUIDE.md
    ├── MIGRATION_CHECKLIST.md
    ├── MIGRATION_GUIDE.md
    └── env.example.cpanel
```

---

## 🎉 Ready to Start?

1. Open `QUICK_START.md`
2. Follow the 3 steps
3. Enjoy your cPanel database!

Good luck! 🚀

---

**Questions?** Check the detailed guides or the troubleshooting sections.

**Need to re-export?** Just run the PHP scripts again.

**Migration complete?** Don't forget to test everything!
