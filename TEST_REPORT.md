# Verification & Test Report

## Automated Tests (Executed)
- **Standalone Evidence & Security Checks (`php tests/evidence_check.php`):** 15/15 passed
  - Literal evidence matching, fabricated/invented/empty evidence rejection
  - SSRF URL validation (public domain accepted; loopback, private IP, `.internal`, non-HTTP protocols, credentials rejected)
  - Phone normalization, conflict detection, rejected conflict exclusion, multi-value fields, hero field allowlist
- **PHPUnit Feature Suite (`php artisan test`):** 10/10 passed (59 assertions, 3.21s)
  - `identity conflict blocks generation`
  - `search is candidate not approved`
  - `generation publish and snapshot`
  - `cross account access is denied`
  - `unsafe link rejected`
  - `auth registration login and logout`
  - `empty name defaults to untitled without name fact`
  - `section regeneration only updates target section`
  - `photo upload and public access control`
  - `provider errors and ungrounded facts handled gracefully`
- **MySQL Migrations (`php artisan migrate:status`):**
  - `2026_12_04_000000_create_sitecraft_tables` — `[1] Ran`
  - `2026_12_05_000000_create_sessions_table` — `[2] Ran` (non-destructive)
- **Dependency Security (`composer audit`):** `No security vulnerability advisories found.`
- **Production Endpoint Checks (HTTP 200):**
  - `https://sitecraft-ai-production.up.railway.app/` — `200`
  - `https://sitecraft-ai-production.up.railway.app/up` — `200`
  - `https://sitecraft-ai-production.up.railway.app/s/blue-tokai-coffee-roasters-aerocity-zn6rjpv` — `200`

## Live API Verification (Executed)
- **Tavily Search & Extract:** Verified live HTTP 200 responses (`search` returned 6 candidate sources for *Blue Tokai Coffee Roasters New Delhi*; `extract` retrieved 3,495 bytes of source content).
- **Gemini (`gemini-2.5-flash`):** Verified live HTTP 200 responses for literal fact extraction, full website generation (`modern` theme + 5 sections), and single-section regeneration. Also observed and handled a transient HTTP 503 with clean user-facing error reporting.

## Manual / Pending Verification
- **Interactive Browser QA:** Chrome DevTools MCP could not attach (`DevToolsActivePort` not active in local Chrome). Run an interactive walkthrough in your browser on `http://127.0.0.1:8000` (and on the deployed Railway URL) before recording the 5-minute demo.
- **Deployment & Public URL:** Railway deployment and GitHub push require your account credentials.
