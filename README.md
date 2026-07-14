# Niger Delta University Law Journal

A comprehensive academic journal management system built with Laravel, FilamentPHP, and Tailwind CSS.

## Features

- **Admin Panel** (FilamentPHP) - Manage volumes, issues, articles, users, and pages
- **Public Frontend** - Browse and download journal articles
- **Download Tracking** - Track downloads with guest limits (3/day) and unlimited for registered users
- **User Authentication** - Register and login for unlimited downloads
- **Search Functionality** - Search articles by title, authors, keywords, and abstract
- **Responsive Design** - Mobile-first approach with professional academic layout
- **Download Statistics** - Track article downloads and user history

## Tech Stack

- **Framework**: Laravel 12.0
- **Admin Panel**: FilamentPHP 4.0
- **UI Framework**: Tailwind CSS
- **Database**: PostgreSQL (via Supabase) or SQLite (development)
- **Authentication**: Laravel Fortify

## Setup Instructions

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm
- PostgreSQL (for Supabase) or SQLite (for development)

### Installation

1. **Clone the repository**
```bash
git clone <repository-url>
cd ndujournal
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure Database**

For **PostgreSQL (Supabase)**:
```env
DB_CONNECTION=pgsql
DB_HOST=your-supabase-host.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your-password
DB_SSLMODE=require
```

Make sure your IP is allowed in Supabase Network settings.

For **SQLite (Development)**:
```env
DB_CONNECTION=sqlite
```

5. **Run migrations and seed data**
```bash
php artisan migrate:fresh --seed
```

This will:
- Create all database tables
- Create an admin user: `admin@ndu.edu.ng` / `password`
- Seed sample data (volumes, issues, articles, pages, and regular users)

6. **Build assets**
```bash
npm run build
```

For development with hot reload:
```bash
npm run dev
```

7. **Start the server**
```bash
php artisan serve
```

Visit:
- Frontend: http://localhost:8000
- Admin Panel: http://localhost:8000/admin

## Default Login Credentials

**Admin Account:**
- Email: `admin@ndu.edu.ng`
- Password: `password`

## Project Structure

```
├── app/
│   ├── Filament/              # Admin panel resources
│   │   ├── Resources/         # Filament CRUD resources
│   │   ├── Widgets/           # Dashboard widgets
│   │   └── AdminPanelProvider.php
│   ├── Http/
│   │   ├── Controllers/       # Frontend controllers
│   │   └── Middleware/
│   ├── Models/                # Eloquent models
│   ├── Services/
│   │   └── DownloadService.php # Download logic
├── config/
│   └── database.php          # Database configuration
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   ├── views/
│   │   ├── layouts/          # Layout templates
│   │   ├── articles/         # Article views
│   │   ├── pages/            # Static pages
│   │   └── home.blade.php
│   └── css/
│       └── app.css           # Tailwind CSS
├── routes/
│   ├── web.php               # Web routes
│   └── console.php           # Console commands
└── public/
    └── storage/              # PDF files storage
```

## Usage

### For Admins

1. **Login to Admin Panel**: http://localhost:8000/admin
2. **Create Volumes**: Manage/create->Volumes
3. **Create Issues**: Articles->Issues (link to volumes)
4. **Upload Articles**: Articles->Articles (upload PDF, set authors, abstract, keywords)
5. **Publish Articles**: Toggle "Published" switch to make articles visible
6. **Create Pages**: Pages (for About, Contact, etc.)
7. **View Statistics**: Dashboard shows stats and recent downloads

### For Users (Guests & Registered)

1. **Browse Homepage**: View current issue and recent articles
2. **Search Articles**: Use search to find articles by title, authors, or keywords
3. **Browse Archives**: View all volumes and issues organized by year
4. **View Article Details**: Click article to see full information
5. **Download PDF**: 
   - Guests: Limited to 3 downloads per day per IP
   - Registered Users: Unlimited downloads
6. **Register Account**: Create account for unlimited access
7. **View Download History**: Profile page shows all your downloads

## Download Tracking System

The system tracks article downloads with the following logic:

**Guest Users (Authenticated = false):**
- Limited to 3 downloads per day per IP address
- Daily limit resets at midnight (00:00:00)
- After reaching limit, shown message to register

**Registered Users:**
- Unlimited downloads
- All downloads logged with user ID

**Download Recording:**
- Each download increments article's `download_count`
- Each download creates entry in `downloads` table
- Includes timestamp and IP address

## Database Schema

### Tables

- **users**: Extended with `institution` and `is_admin` fields
- **volumes**: Journal volumes (volume_number, year)
- **issues**: Journal issues (volume_id, issue_number, publication_date, is_current)
- **articles**: Article metadata (title, authors, abstract, keywords, pdf_path, download_count, is_published)
- **downloads**: Download records (article_id, user_id, ip_address, downloaded_at)
- **pages**: Static pages (title, slug, content, is_published)

## Key Features Explained

### Download Service

Located in `app/Services/DownloadService.php`, handles:
- Permission checking (guest/user)
- IP tracking for guests
- Daily limit enforcement
- Download recording
- Statistics calculation

### Filament Resources

Admin panel includes:

1. **Dashboard**: Shows stats and recent downloads
2. **Article Resource**: Main resource with:
   - Authors as tags input
   - PDF upload with validation (max 10MB)
   - Abstract with rich editor
   - Keywords as tags
   - Publish/unpublish actions
   - Bulk publish actions

3. **Volume & Issue Resources**: Manage journal structure
4. **User Resource**: View registered users and downloads
5. **Page Resource**: Create static content pages

### Frontend Components

- **Home Page**: Current issue showcase + recent articles
- **Article Detail**: Full article info + download button + related articles
- **Archives**: Browse all volumes/issues by year
- **Search**: Full-text search across articles
- **Profile**: User download history and statistics
- **Static Pages**: Dynamically created pages

## Artisan Commands

Clear cache:
```bash
php artisan cache:clear
php artisan config:clear
```

Generate sitemap (optional):
```bash
php artisan sitemap:generate
```

Run tests:
```bash
php artisan test
./vendor/bin/pest
```

## Environment Variables

Key environment variables in `.env`:

```env
APP_NAME=NDU_Law_Journal
APP_ENV=local
APP_DEBUG=true
APP_URL=http://ndujournal.test

DB_CONNECTION=sqlite
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
```

## Troubleshooting

**Migrations fail with PostgreSQL timeout:**
- Check Supabase project is active
- Verify IP is whitelisted in Network settings
- Enable SSL with `DB_SSLMODE=require`

**Admin panel not loading:**
- Run: `php artisan config:clear`
- Check provider registration in `bootstrap/providers.php`

**CSS not loading:**
- Run: `npm run build`
- Check public/build directory exists

**PDF uploads failing:**
- Check storage permissions: `chmod -R 775 storage/app/articles`
- Verify upload limit in php.ini

## Performance Optimization

For production:

```bash
# Cache routes, config, and views
php artisan route:cache
php artisan config:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Build assets for production
npm run build
```

## Support & Documentation

- **Laravel**: https://laravel.com/docs
- **Filament**: https://filamentphp.com/docs
- **Tailwind CSS**: https://tailwindcss.com/docs
- **PostgreSQL**: https://www.postgresql.org/docs/

## License

This project is licensed under the MIT License.

## Author

Built for Niger Delta University Law Faculty

---

**Last Updated**: December 2025
**Version**: 1.0.0
