I need you to build a Law Faculty Journal Website for Niger Delta University using Laravel, FilamentPHP, and Tailwind CSS.

PROJECT OVERVIEW:
This is an academic journal publication platform similar to https://rsujosme.org/ where I (the admin) will upload law journal articles, and visitors can browse and download them. Registered users get unlimited downloads while guests are limited to 3 downloads per day.

TECH STACK:
- Laravel
- FilamentPHP(Installed) (Admin Panel)
- Livewire
- Tailwind CSS
- MySQL Database
- Spatie Media Library for file handling

DATABASE STRUCTURE:

1. volumes table:
   - id
   - volume_number (integer, e.g., 1, 2, 3)
   - year (integer, e.g., 2024)
   - timestamps

2. issues table:
   - id
   - volume_id (foreign key)
   - issue_number (integer, e.g., 1, 2)
   - publication_date (date)
   - is_current (boolean, default false)
   - timestamps

3. articles table:
   - id
   - issue_id (foreign key)
   - title (string)
   - authors (text, stores multiple authors as JSON or comma-separated)
   - author_email (string)
   - institution (string)
   - abstract (text)
   - keywords (text)
   - page_start (integer)
   - page_end (integer)
   - pdf_path (string)
   - download_count (integer, default 0)
   - published_at (timestamp, nullable)
   - is_published (boolean, default false)
   - timestamps

4. users table (extend default Laravel):
   - Add: institution (string, nullable)
   - Add: is_admin (boolean, default false)

5. downloads table:
   - id
   - article_id (foreign key, nullable)
   - user_id (foreign key, nullable)
   - ip_address (string)
   - downloaded_at (timestamp)
   - timestamps

FILAMENT ADMIN PANEL (Only for me - single admin):

1. Dashboard:
   - Total articles count
   - Total downloads count
   - Current issue info
   - Recent downloads

2. Volume Resource:
   - Create/edit volumes
   - Fields: volume number, year
   - Relationship with issues

3. Issue Resource:
   - Create/edit issues
   - Fields: volume selection, issue number, publication date
   - Toggle "is_current" (only one can be current)
   - Relationship with articles

4. Article Resource (MAIN RESOURCE I'LL USE):
   - Title (text input)
   - Authors (repeater or textarea for multiple authors)
   - Author email (email input)
   - Institution (text input)
   - Abstract (textarea)
   - Keywords (tags input or textarea)
   - Page start & end (number inputs)
   - PDF upload (file upload with validation: max 10MB, only PDF)
   - Issue selection (relationship select)
   - Published toggle (switch)
   - Download count (display only, not editable)
   - Table columns: title, authors, issue, download_count, is_published
   - Filters: by issue, by published status
   - Actions: publish/unpublish bulk action

5. User Management Resource:
   - View registered users
   - See their download history
   - Basic user info

6. Static Pages Resource:
   - Create/edit pages (About Journal, Editorial Board, Submission Guidelines, etc.)
   - Fields: title, slug, content (rich text editor)

FRONTEND PAGES (Public facing):

1. Homepage (Livewire Component):
   - Journal header with logo
   - Navigation: Home, Current Issue, Archives, About, Editorial Board, Submissions, Contact
   - Hero section with journal name: "Niger Delta University Law Journal"
   - Current issue section showing:
     * Volume and issue number
     * Publication date
     * List of articles with: title, authors, abstract (truncated), page numbers, download button
   - Sidebar with:
     * Quick links
     * Journal info
     * Statistics (total articles, current volume)

2. Archives Page (Livewire Component):
   - List all volumes grouped by year
   - Each volume shows all issues
   - Click issue to see articles
   - Filter by year

3. Article Detail Page (Livewire Component):
   - Full article information
   - Authors with affiliations
   - Full abstract
   - Keywords
   - Download PDF button with logic:
     * If user is logged in: Allow download
     * If guest: Check IP-based downloads for today
     * If guest downloads < 3 today: Allow download
     * If guest downloads >= 3: Show message "Daily download limit reached. Please register for unlimited access" with register link
   - Citation information
   - Related articles from same issue

4. Static Pages:
   - About the Journal
   - Editorial Board (table format)
   - Submission Guidelines
   - Author Guidelines
   - Publication Ethics
   - Review Process
   - Contact Us

5. User Authentication:
   - Register page (Name, Email, Password, Institution, optional: Phone)
   - Login page
   - User profile/dashboard showing:
     * Personal info
     * Download history (list of articles downloaded with dates)

DOWNLOAD TRACKING SYSTEM:

Create a middleware or service class that:
1. Checks if user is authenticated
   - If yes: Allow download, log download (user_id, article_id, ip_address)
2. If guest:
   - Check downloads table for same IP today
   - Count downloads where ip_address = current IP AND downloaded_at is today
   - If count < 3: Allow download, log download (no user_id, just ip_address and article_id)
   - If count >= 3: Return error/redirect with message

Increment article download_count on successful download.

ADDITIONAL FEATURES:

1. Search functionality:
   - Search articles by title, authors, keywords, abstract
   - Show results in cards

2. PDF Download:
   - Force download (not open in browser)
   - Track all downloads in downloads table
   - Increment download counter

3. Responsive Design:
   - Mobile-first approach
   - Clean, academic design similar to reference site
   - Use Tailwind CSS
   - Professional color scheme (navy blue, white, grey)

4. Security:
   - Only I have admin access (is_admin = true)
   - Regular users can only register and download
   - Validate PDF uploads
   - Rate limiting on downloads
   - CSRF protection

5. SEO:
   - Clean URLs
   - Meta tags for articles
   - Sitemap generation

IMPORTANT NOTES:
- I'm the ONLY admin, so MAKE the admin panel accordingly
- Focus on easy article upload workflow for me
- The download tracking and limitation is CRITICAL
- Use Spatie Media Library for file handling
- Frontend should look professional and academic
- All articles must have PDF files
- Guest download limit resets daily (based on date, not 24 hours)

DELIVERABLES:
1. Complete Laravel project with all migrations
2. Filament resources configured
3. Frontend Livewire components
4. Download tracking system working
5. User authentication system
6. Seed file with sample admin user (email: admin@ndu.edu.ng, password: password)
7. README with setup instructions

Please create this step by step, starting with:
1. Migrations and models
2. Filament resources
3. Download tracking service
4. Frontend components
5. Authentication views