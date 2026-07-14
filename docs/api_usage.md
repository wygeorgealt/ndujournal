# API Documentation

Your project is powered by [Supabase](https://supabase.com), which automatically provides a REST API for your database tables.

**Base URL:** (See `.env` `SUPABASE_URL`)
`https://todllajjkrwjpcpeelww.supabase.co/rest/v1`

**Authentication:**
All requests must include the following headers:
*   `apikey`: (Your `SUPABASE_ANON_KEY` from `.env`)
*   `Authorization`: `Bearer <SUPABASE_ANON_KEY>`

## Endpoints
Access any table by its name: `/rest/v1/<table_name>`

### 1. Articles
**Endpoint:** `/articles`

**Examples:**

**cURL (Terminal):**
```bash
curl "https://todllajjkrwjpcpeelww.supabase.co/rest/v1/articles?select=*" \
  -H "apikey: <YOUR_ANON_KEY>" \
  -H "Authorization: Bearer <YOUR_ANON_KEY>"
```

**JavaScript (Fetch):**
```javascript
const supabaseUrl = 'https://todllajjkrwjpcpeelww.supabase.co';
const supabaseKey = 'YOUR_SUPABASE_ANON_KEY';

async function getArticles() {
  const response = await fetch(`${supabaseUrl}/rest/v1/articles?select=*`, {
    headers: {
      apikey: supabaseKey,
      Authorization: `Bearer ${supabaseKey}`
    }
  });
  const data = await response.json();
  console.log(data);
}
```

### 2. Browser Quick Test
To test directly in your browser address bar, you must append `&apikey=` to the URL.

**Example:**
`https://todllajjkrwjpcpeelww.supabase.co/rest/v1/articles?select=title&limit=1&apikey=YOUR_SUPABASE_ANON_KEY`

### 3. Filtering & Sorting
Supabase API supports powerful filtering:

*   **Filter by ID:** `/articles?id=eq.123`
*   **Published Only:** `/articles?is_published=eq.true`
*   **Search Title:** `/articles?title=ilike.%Nigeria%`
*   **Order by Date:** `/articles?order=created_at.desc`
*   **Pagination:** Use `Range` header or `limit/offset` params: `/articles?limit=10&offset=0`

### 3. Relationships (Joins)
Fetch related data using `select`:

*   **Articles with Author (User):**
    `/articles?select=*,users(*)`
*   **Issues with Volumes:**
    `/issues?select=*,volumes(*)`

### 4. Supabase JS Client (Recommended)
Since you installed `@supabase/supabase-js`, this is the easiest way to interact with your API.

**Setup:**
```javascript
import { createClient } from '@supabase/supabase-js'

const supabaseUrl = 'https://todllajjkrwjpcpeelww.supabase.co'
const supabaseKey = 'YOUR_SUPABASE_ANON_KEY' // Found in .env
const supabase = createClient(supabaseUrl, supabaseKey)
```

**Get Articles:**
```javascript
const { data: articles, error } = await supabase
  .from('articles')
  .select('*')
  .limit(10)
```

**Get Issues with Volumes:**
```javascript
const { data: issues, error } = await supabase
  .from('issues')
  .select('*, volumes(*)')
```

## Tools
*   **Verification Script:** Run `php tests/api_check.php` to verify connectivity from the server.
*   **Supabase JS Client:** For complex frontend apps, install the client: `npm install @supabase/supabase-js`.

Current Status: **ACTIVE** and Verified.
