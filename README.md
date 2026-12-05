# SiteCraft AI — AI Builds My Website

An evidence-first small-business website builder for the Websites.co.in internship assignment. It collects public links, owner-provided facts, PDFs, price lists and images; researches the business; lets the owner resolve identity and fact uncertainty; generates a responsive website using Gemini; and publishes a versioned snapshot. This is an MVP, not a commercial service.

## Stack
Laravel 12, PHP 8.2+, MySQL 8, Blade, vanilla CSS/JS, Gemini REST API, Tavily Search/Extract API. No frontend build step and no Docker required locally.

## Windows setup (PowerShell)

Install PHP 8.2+ with Composer 2, MySQL 8, and enable PHP extensions (including mbstring, openssl, PDO, pdo_mysql, fileinfo, DOM/XML, ctype, curl, tokenizer). Enable pdo_sqlite and sqlite3 for the test suite. The official Laravel installation guide is https://laravel.com/docs/12.x/installation .

Create a MySQL database in MySQL Workbench or the mysql client:

```sql
CREATE DATABASE sitecraft_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

From the extracted project folder:

```powershell
php -v
composer --version
Copy-Item .env.example .env
composer install
php artisan key:generate
notepad .env
```

Set DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD to your actual MySQL configuration. Create your own API keys at https://aistudio.google.com/apikey and https://app.tavily.com/ and set GEMINI_API_KEY and TAVILY_API_KEY locally. Never share them in screenshots or commit them. `GEMINI_MODEL` is configurable; the default is `gemini-2.5-flash`, which must be checked against your account's currently available models and quota. No secrets are bundled.

```powershell
php artisan config:clear
php artisan migrate
php artisan serve
```

Open http://127.0.0.1:8000 and register an account. Increase PHP `upload_max_filesize` and `post_max_size` if a 4 MB upload is rejected. `composer install` will generate composer.lock on first install; review and commit the lockfile before submission.

## End-to-end workflow (`Input → Research → Verify → Generate → Edit → Publish`)

1. **Input:** Create a project with a name/city or start with files and links. For a file-only project, extract and approve the business name before web search.
2. **Research:** Add public URLs (social, Google Business, official website), PDFs, TXT/CSV or photos. Search the web using the business name and city.
3. **Verify:** Review each candidate source. Confirm that it belongs to the correct business, then read it and extract facts. Inaccessible links remain failed; paste text or upload a screenshot instead. Uploaded image approval also grants permission to display that photo publicly. Review extracted values and supporting quotes, approve valid claims, reject irrelevant ones, and resolve any conflicts.
4. **Generate:** Generate the draft. Gemini selects the theme (`studio`, `artisan`, or `modern`), headings and arrangement of approved facts. It does not generate arbitrary factual prose or executable HTML.
5. **Edit:** Open the editor. Edit headings, select approved content, hide non-hero sections, switch theme, regenerate one section or preview at desktop/mobile sizes. To edit business details, return to fact review and enter a corrected value.
6. **Publish:** The `/s/{slug}` page is available without authentication. Subsequent draft edits do not affect the live snapshot until republished. Unpublish when no longer needed. Demo websites carry an independent demonstration label and `noindex` metadata.

## Architecture

```
Owner input / Tavily / Gemini transcription
                  ↓
        MySQL source records
                  ↓
 Gemini literal extraction + evidence checks
                  ↓
    Owner identity / fact confirmation
                  ↓
 Gemini structured layout + ID allowlist
                  ↓
       Blade editor and preview
                  ↓
     Immutable published snapshot
                  ↓
              Public URL
```

Tables: users, websites, sources, facts, website_versions. Source payloads are stored as bounded base64 text in MySQL so uploaded images persist across redeployments. Public media endpoints only expose approved image IDs in the published snapshot; private documents are not served publicly. CSRF, authentication and per-project authorization protect edits.

## Testing

```powershell
php tests/evidence_check.php
php artisan test
```

If `php artisan test` is not available with the minimal dependencies, use `vendor\bin\phpunit` instead. Feature tests use SQLite in memory and simulated API responses only in tests. Real provider integrations use live HTTP endpoints and have no mock fallback. Verify MySQL, live provider keys, browser interactions and public deployment manually before submitting. See `TEST_REPORT.md` for checks actually executed during source creation.

## Deployment (Railway or equivalent)

1. Create a GitHub repository and push this project, including composer.lock after installation, excluding `.env`.
2. Create a Railway project from the repository and add a MySQL service. Configure the application's environment with `APP_ENV=production`, `APP_DEBUG=false`, a freshly generated `APP_KEY`, `APP_URL=https://<your-domain>`, MySQL connection values from the service, `GEMINI_API_KEY`, `GEMINI_MODEL`, `TAVILY_API_KEY`, `SESSION_DRIVER=database`, `SESSION_SECURE_COOKIE=true`, `CACHE_STORE=file` and `QUEUE_CONNECTION=sync`.
3. Set PHP web root to `public/` using the host's Laravel/PHP configuration. Follow https://railway.com/guides/laravel . Run `php artisan migrate --force` in the deployment environment. If auto-detection fails, follow the host's PHP deployment instructions rather than exposing the entire repository.
4. Generate a public domain; set APP_URL to that domain. Open `/up`, register, build a website and verify the live URL in a private browser. Use a persistent session store or database sessions for multi-instance deployments; file sessions are sufficient for a single-instance demo.
5. Keep the deployment active for the review period. Verify the provider account limits and hosting costs.

## Submission links

- GitHub repository: https://github.com/Tejas190605/sitecraft-ai
- Deployed application: https://sitecraft-ai-production.up.railway.app/
- Sample generated website: https://sitecraft-ai-production.up.railway.app/s/blue-tokai-coffee-roasters-aerocity-zn6rjpv
- Five-minute demo: **Add unlisted video URL after recording**

See `DECISIONS.md` and `DEMO_GUIDE.md`. Do not submit placeholders as if they were completed deliverables.

## References
- Laravel: https://laravel.com/docs/12.x
- Gemini API: https://ai.google.dev/gemini-api/docs
- Tavily API: https://docs.tavily.com/
- Railway Laravel: https://railway.com/guides/laravel
