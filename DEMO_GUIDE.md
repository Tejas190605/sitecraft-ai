# Five-Minute Demo Recording Guide

Choose two different real businesses using publicly available information or owner-permitted assets. Label generated sites as independent demonstrations, not official business sites. Never invent details or display API keys, `.env`, or passwords.

## Suggested Two Real Businesses
- **Business A:** *Blue Tokai Coffee Roasters* (New Delhi) — official website + web search + menu/price list text or PDF.
- **Business B:** *Mavalli Tiffin Rooms (MTR)* (Bengaluru) — official/directory link + authorized photo + blocked social link fallback demonstration.

## 5-Minute Script
- **00:00–00:25 | Intro & Architecture:** Open SiteCraft AI landing page. Explain the evidence-first Golden Rule and the 6-step workflow (`Input → Research → Verify → Generate → Edit → Publish`).
- **00:25–01:25 | Business A (Input → Research → Verify):** Create *Blue Tokai Coffee Roasters* (New Delhi). Run live Tavily web search, inspect candidate sources, confirm the matching business source, read it, and extract facts with Gemini. Show literal supporting quotes, approve valid facts, and resolve a conflict or add a missing detail.
- **01:25–02:20 | Business A (Generate → Edit → Publish):** Generate the website, switch theme in the editor, rename a section heading, regenerate one section, toggle Desktop/Mobile preview, and click **Publish website**.
- **02:20–04:05 | Business B (Different Sources & Blocked Fallback):** Create *Mavalli Tiffin Rooms (MTR)* (Bengaluru). Add a public link and an authorized photo. Demonstrate a blocked/inaccessible link failing gracefully and recovering via pasted text or manual clarification. Approve the photo for public gallery, generate with a distinct theme, and publish.
- **04:05–04:35 | Live Public URLs & Draft Isolation:** Open both `/s/{slug}` URLs in an incognito window (unauthenticated). Make a draft edit in the editor and show the live published snapshot remains unchanged until republished.
- **04:35–05:00 | Repo, Decisions & Tests:** Briefly show `README.md`, `DECISIONS.md`, and `php artisan test` (10/10 passing) + `php tests/evidence_check.php` (15/15 passing).

Upload the recording as an unlisted video or shareable link, verify in an incognito browser, and add the links to `README.md` before submitting to `hr@websites.co.in` (due 6 December 2026).
