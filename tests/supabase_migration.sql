-- Supabase Database Migration SQL
-- Generated: 2025-12-22 23:53:20

-- Note: This is for PostgreSQL. You may need to adapt for MySQL/MariaDB on cPanel

-- Table: articles
CREATE TABLE IF NOT EXISTS articles (
    id BIGINT NOT NULL ,
    issue_id BIGINT NOT NULL ,
    title VARCHAR(255) NOT NULL ,
    authors TEXT NOT NULL ,
    author_email VARCHAR(255) NULL ,
    institution VARCHAR(255) NOT NULL ,
    abstract TEXT NOT NULL ,
    keywords TEXT NOT NULL ,
    page_start INTEGER NULL ,
    page_end INTEGER NULL ,
    pdf_path VARCHAR(255) NULL ,
    download_count INTEGER NOT NULL ,
    published_at TIMESTAMP NULL ,
    is_published BOOLEAN NOT NULL DEFAULT false,
    created_at TIMESTAMP NULL ,
    updated_at TIMESTAMP NULL 
);

-- Table: cache
CREATE TABLE IF NOT EXISTS cache (
    key VARCHAR(255) NOT NULL ,
    value TEXT NOT NULL ,
    expiration INTEGER NOT NULL 
);

-- Table: cache_locks
CREATE TABLE IF NOT EXISTS cache_locks (
    key VARCHAR(255) NOT NULL ,
    owner VARCHAR(255) NOT NULL ,
    expiration INTEGER NOT NULL 
);

-- Table: downloads
CREATE TABLE IF NOT EXISTS downloads (
    id BIGINT NOT NULL ,
    article_id BIGINT NULL ,
    user_id BIGINT NULL ,
    ip_address VARCHAR(255) NOT NULL ,
    downloaded_at TIMESTAMP NOT NULL ,
    created_at TIMESTAMP NULL ,
    updated_at TIMESTAMP NULL 
);

-- Table: failed_jobs
CREATE TABLE IF NOT EXISTS failed_jobs (
    id BIGINT NOT NULL ,
    uuid VARCHAR(255) NOT NULL ,
    connection TEXT NOT NULL ,
    queue TEXT NOT NULL ,
    payload TEXT NOT NULL ,
    exception TEXT NOT NULL ,
    failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Table: issues
CREATE TABLE IF NOT EXISTS issues (
    id BIGINT NOT NULL ,
    volume_id BIGINT NOT NULL ,
    issue_number INTEGER NOT NULL ,
    publication_date DATE NOT NULL ,
    is_current BOOLEAN NOT NULL DEFAULT false,
    created_at TIMESTAMP NULL ,
    updated_at TIMESTAMP NULL 
);

-- Table: job_batches
CREATE TABLE IF NOT EXISTS job_batches (
    id VARCHAR(255) NOT NULL ,
    name VARCHAR(255) NOT NULL ,
    total_jobs INTEGER NOT NULL ,
    pending_jobs INTEGER NOT NULL ,
    failed_jobs INTEGER NOT NULL ,
    failed_job_ids TEXT NOT NULL ,
    options TEXT NULL ,
    cancelled_at INTEGER NULL ,
    created_at INTEGER NOT NULL ,
    finished_at INTEGER NULL 
);

-- Table: jobs
CREATE TABLE IF NOT EXISTS jobs (
    id BIGINT NOT NULL ,
    queue VARCHAR(255) NOT NULL ,
    payload TEXT NOT NULL ,
    attempts SMALLINT NOT NULL ,
    reserved_at INTEGER NULL ,
    available_at INTEGER NOT NULL ,
    created_at INTEGER NOT NULL 
);

-- Table: migrations
CREATE TABLE IF NOT EXISTS migrations (
    id INTEGER NOT NULL ,
    migration VARCHAR(255) NOT NULL ,
    batch INTEGER NOT NULL 
);

-- Table: pages
CREATE TABLE IF NOT EXISTS pages (
    id BIGINT NOT NULL ,
    title VARCHAR(255) NOT NULL ,
    slug VARCHAR(255) NOT NULL ,
    content TEXT NOT NULL ,
    is_published BOOLEAN NOT NULL DEFAULT true,
    created_at TIMESTAMP NULL ,
    updated_at TIMESTAMP NULL 
);

-- Table: password_reset_tokens
CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email VARCHAR(255) NOT NULL ,
    token VARCHAR(255) NOT NULL ,
    created_at TIMESTAMP NULL 
);

-- Table: preliminaries
CREATE TABLE IF NOT EXISTS preliminaries (
    id BIGINT NOT NULL ,
    volume_id BIGINT NOT NULL ,
    cover_page JSON NULL ,
    issn JSON NULL ,
    editorial_board JSON NULL ,
    editorial JSON NULL ,
    table_of_contents JSON NULL ,
    info_page JSON NULL ,
    created_at TIMESTAMP NULL ,
    updated_at TIMESTAMP NULL 
);

-- Table: sessions
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) NOT NULL ,
    user_id BIGINT NULL ,
    ip_address VARCHAR(45) NULL ,
    user_agent TEXT NULL ,
    payload TEXT NOT NULL ,
    last_activity INTEGER NOT NULL 
);

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id BIGINT NOT NULL ,
    name VARCHAR(255) NOT NULL ,
    email VARCHAR(255) NOT NULL ,
    email_verified_at TIMESTAMP NULL ,
    password VARCHAR(255) NOT NULL ,
    remember_token VARCHAR(100) NULL ,
    created_at TIMESTAMP NULL ,
    updated_at TIMESTAMP NULL ,
    institution VARCHAR(255) NULL ,
    is_admin BOOLEAN NOT NULL DEFAULT false
);

-- Table: volumes
CREATE TABLE IF NOT EXISTS volumes (
    id BIGINT NOT NULL ,
    volume_number INTEGER NOT NULL ,
    year INTEGER NOT NULL ,
    created_at TIMESTAMP NULL ,
    updated_at TIMESTAMP NULL 
);

