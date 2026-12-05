# Engineering decisions

## Key choices
- Laravel + MySQL: mandatory stack; Blade and plain CSS avoid separate frontend deployment and package overhead.
- Separate Tavily research and Gemini extraction/generation: traceable sources, controllable search and structured output. No direct scraping of inaccessible platforms; no attempts to bypass access restrictions.
- Identity resolution: search results are candidates, never automatically approved. Human checks city, links and source text before accepting the source. This is human-in-the-loop rather than automatic entity clustering.
- Evidence policy: Gemini proposes literal values and quotes, verified against stored source text, with explicit user approval. PDF/image OCR output is model-derived and must be visually checked against the original. Text evidence is not independent verification of truth; source ownership and accuracy are confirmed by the user. Optional missing facts are omitted, pending facts block generation/publication.
- Controlled generation: AI selects theme, headings and fact ordering. Business claims are rendered directly from approved values, not generated prose. Model-supplied unknown IDs and unsupported headings are discarded. This deliberately trades creative flexibility for factual accuracy. Owner-edited headings and manually supplied facts are user assertions.
- Conflict detection: normalize whitespace/case and phone punctuation for single-valued fields; multiple services and prices are permitted. Conflicting prices for the same item are not semantically detected automatically; reviewer must resolve them. Phone country-code variants may be flagged as separate. No automatic geographic identity scoring.
- Publishing: draft and published snapshots separate, version history saved in DB; no rollback UI yet. Three visually distinct self-contained themes (`studio` editorial indigo, `artisan` warm serif craft, `modern` dark-hero teal contrast) render approved facts with `tel:`/`mailto:`/URL links. Demo pages have a disclosure and noindex metadata to avoid impersonation or indexing. Public URL is an app route, not a custom domain.
- Deployment & SSL: `TrustProxies` (`*`) and `URL::forceScheme('https')` in production ensure HTTPS asset/route generation behind Railway's reverse proxy. `Providers` respects `CURL_CA_BUNDLE` when present in the environment without disabling SSL verification.
- Files: MySQL base64 storage for bounded uploads (4 MB) eliminates external storage configuration. Tradeoff: database growth and memory use. Production should use object storage, media scanning and retention policy.
- Security: validated URLs sent only to the external research provider; no direct server-side requests to arbitrary URLs. This is not a comprehensive SSRF or DNS validation system. Blade escaping, CSRF, account access checks and per-route API throttles are included. Production needs deeper review, email verification, abuse protections and content moderation.

## What was cut
Drag-and-drop, custom domains, e-commerce, advanced SEO, payment systems, background workers, full Google Business API OAuth integration, direct authenticated social scraping, automatic business similarity ranking, semantic price conflicts, editable gallery ordering, rollback UI and rich free-form AI copy. No social scraping workaround beyond user-supplied content.

## Next steps
Live API smoke tests, MySQL integration tests, browser accessibility checks, improved identity scoring, item-level price reconciliation, structured review of OCR against original documents, stronger schema validation and retry policies, job queues, object storage, version restoration, publish permission controls and richer templates. Deployment, real business demos and submission video must be completed by the applicant.
