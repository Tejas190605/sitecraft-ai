<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>{{ $data['name'] }}</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      margin: 0;
      color: var(--text);
      font: 15.5px/1.65 var(--font);
      background: var(--bg);
      -webkit-font-smoothing: antialiased;
    }

    /* Theme 1: Studio (Indigo Editorial SaaS) */
    body.studio {
      --font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --heading-font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --bg: #f8faff;
      --surface: #ffffff;
      --surface-alt: #f1f5ff;
      --text: #1e293b;
      --muted: #64748b;
      --ink: #1e1b4b;
      --accent: #4f46e5;
      --soft: #eef2ff;
      --border: #e2e8f0;
      --hero-bg: radial-gradient(ellipse at top, #e0e7ff 0%, #f8faff 75%);
      --hero-text: #1e1b4b;
      --hero-sub: #475569;
      --hero-align: center;
      --card-radius: 14px;
      --card-accent: 1px solid var(--border);
    }

    /* Theme 2: Artisan (Warm Craft & Hospitality) */
    body.artisan {
      --font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --heading-font: Georgia, "Times New Roman", Times, serif;
      --bg: #fdf9f3;
      --surface: #ffffff;
      --surface-alt: #f9f1e6;
      --text: #3f2e21;
      --muted: #7c6251;
      --ink: #4a2810;
      --accent: #9b5934;
      --soft: #f5e6d2;
      --border: #ead9c5;
      --hero-bg: linear-gradient(135deg, #f6e7d4 0%, #fdf9f3 100%);
      --hero-text: #4a2810;
      --hero-sub: #6f4e37;
      --hero-align: left;
      --card-radius: 10px;
      --card-accent: 1px solid var(--border);
    }

    /* Theme 3: Modern (Teal Contrast Contemporary) */
    body.modern {
      --font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --heading-font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --bg: #f3fbfa;
      --surface: #ffffff;
      --surface-alt: #e6f7f4;
      --text: #0f172a;
      --muted: #475569;
      --ink: #064e4b;
      --accent: #0d9488;
      --soft: #ccfbf1;
      --border: #cbd5e1;
      --hero-bg: linear-gradient(135deg, #042f2e 0%, #0f766e 100%);
      --hero-text: #ffffff;
      --hero-sub: #ccfbf1;
      --hero-align: left;
      --card-radius: 8px;
      --card-accent: 4px solid var(--accent);
    }

    a { color: var(--accent); overflow-wrap: anywhere; text-decoration: none; }
    a:hover { text-decoration: underline; }

    .banner {
      background: var(--soft);
      color: var(--ink);
      padding: 7px 16px;
      font-size: 12px;
      font-weight: 600;
      text-align: center;
      border-bottom: 1px solid var(--border);
    }

    header {
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      z-index: 20;
    }
    nav {
      max-width: 1060px;
      margin: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 13px 24px;
      gap: 12px;
      flex-wrap: wrap;
    }
    nav strong {
      font-family: var(--heading-font);
      font-size: 18px;
      color: var(--ink);
      letter-spacing: -0.3px;
    }
    .nav-links { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
    .nav-links a {
      font-size: 13.5px;
      font-weight: 600;
      color: var(--text);
      padding: 6px 11px;
      border-radius: 7px;
      transition: background-color 0.15s ease;
    }
    .nav-links a:hover { background: var(--soft); text-decoration: none; }

    .hero {
      background: var(--hero-bg);
      border-bottom: 1px solid var(--border);
      padding: 52px 24px;
    }
    .hero-inner {
      max-width: 1060px;
      margin: auto;
      text-align: var(--hero-align);
    }
    body.studio .hero-inner { max-width: 780px; }
    .hero-eyebrow {
      display: inline-block;
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: 1.6px;
      font-weight: 700;
      color: var(--hero-sub);
      margin-bottom: 10px;
    }
    .hero h1 {
      font-family: var(--heading-font);
      font-size: clamp(30px, 5vw, 52px);
      line-height: 1.08;
      letter-spacing: -1.1px;
      color: var(--hero-text);
      margin: 0 0 12px;
      overflow-wrap: anywhere;
    }
    .hero-city {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 15px;
      font-weight: 500;
      color: var(--hero-sub);
      margin: 0;
    }
    .hero-actions {
      margin-top: 22px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      justify-content: flex-start;
    }
    body.studio .hero-actions { justify-content: center; }
    .cta {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: var(--accent);
      color: #ffffff;
      padding: 10px 22px;
      border-radius: 8px;
      font-size: 14.5px;
      font-weight: 650;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }
    body.modern .cta { background: #ffffff; color: #064e4b; }
    .cta:hover { filter: brightness(0.94); text-decoration: none; }

    .container { max-width: 1060px; margin: auto; padding: 36px 24px 52px; }
    section { margin-bottom: 40px; scroll-margin-top: 72px; }
    section:last-child { margin-bottom: 0; }

    .section-head {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      border-bottom: 1px solid var(--border);
      padding-bottom: 10px;
      margin-bottom: 18px;
    }
    h2 {
      font-family: var(--heading-font);
      font-size: 24px;
      color: var(--ink);
      letter-spacing: -0.4px;
      line-height: 1.25;
      margin: 0;
    }

    /* About prose */
    .about-box {
      background: var(--surface);
      border: 1px solid var(--border);
      border-left: var(--card-accent);
      border-radius: var(--card-radius);
      padding: 22px 24px;
      box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
    }
    .about-box p {
      margin: 0 0 12px;
      max-width: 74ch;
      color: var(--text);
    }
    .about-box p:last-child { margin-bottom: 0; }

    /* Services grid */
    .service-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(min(240px, 100%), 1fr));
      gap: 12px;
    }
    .service-item {
      background: var(--surface);
      border: 1px solid var(--border);
      border-left: var(--card-accent);
      border-radius: var(--card-radius);
      padding: 14px 16px;
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-weight: 550;
      color: var(--text);
      overflow-wrap: anywhere;
    }
    .service-icon { color: var(--accent); flex-shrink: 0; margin-top: 3px; }

    /* Pricing list */
    .price-list {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--card-radius);
      overflow: hidden;
    }
    .price-row {
      padding: 13px 18px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      overflow-wrap: anywhere;
    }
    .price-row:last-child { border-bottom: none; }
    .price-row:nth-child(even) { background: var(--surface-alt); }

    /* Compact Contact Layout */
    .contact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr));
      gap: 14px;
    }
    .contact-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-left: var(--card-accent);
      border-radius: var(--card-radius);
      padding: 16px 18px;
      display: flex;
      align-items: flex-start;
      gap: 12px;
      overflow-wrap: anywhere;
    }
    .contact-icon {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      background: var(--soft);
      color: var(--accent);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .contact-label {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.9px;
      font-weight: 700;
      color: var(--muted);
      margin-bottom: 2px;
    }
    .contact-val { font-weight: 550; color: var(--text); line-height: 1.45; }

    /* Gallery */
    .photos {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(min(240px, 100%), 1fr));
      gap: 14px;
    }
    .photos img {
      width: 100%;
      aspect-ratio: 4 / 3;
      object-fit: cover;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--card-radius);
      display: block;
    }

    footer {
      text-align: center;
      padding: 22px 16px;
      background: var(--soft);
      color: var(--ink);
      font-size: 12.5px;
      border-top: 1px solid var(--border);
    }

    @media (max-width: 640px) {
      nav { padding: 11px 16px; }
      .hero { padding: 36px 16px; }
      .container { padding: 26px 16px 40px; }
      section { margin-bottom: 30px; }
      h2 { font-size: 21px; }
    }
  </style>
</head>
<body class="{{ $data['theme'] ?? 'studio' }}">
  <div class="banner">
    {{ $preview ? 'Draft preview · Not yet published' : 'Independent demonstration website · Verified from owner-approved sources' }}
  </div>

  <header>
    <nav aria-label="Site navigation">
      <strong>{{ $data['name'] }}</strong>
      <div class="nav-links">
        @foreach($data['sections'] as $type => $section)
          @if($type !== 'hero')
            <a href="#{{ $type }}">{{ ucfirst($type) }}</a>
          @endif
        @endforeach
        @if(count($data['photos'] ?? []))
          <a href="#gallery">Gallery</a>
        @endif
      </div>
    </nav>
  </header>

  <div class="hero">
    <div class="hero-inner">
      <div class="hero-eyebrow">{{ $data['sections']['hero']['title'] ?? 'Welcome' }}</div>
      <h1>{{ $data['name'] }}</h1>
      @if(!empty($data['city']))
        <p class="hero-city">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <span>{{ $data['city'] }}</span>
        </p>
      @endif
      @if(isset($data['sections']['contact']) || isset($data['sections']['services']))
        <div class="hero-actions">
          @if(isset($data['sections']['contact']))
            <a class="cta" href="#contact">Get in touch</a>
          @elseif(isset($data['sections']['services']))
            <a class="cta" href="#services">Explore services</a>
          @endif
        </div>
      @endif
    </div>
  </div>

  <main class="container">
    @foreach($data['sections'] as $type => $section)
      @if($type !== 'hero')
        @php
          $items = collect($section['items'] ?? []);
          if ($type === 'about') {
            $nonIdentity = $items->filter(fn($i) => !in_array($i['field'], ['name', 'city'], true));
            if ($nonIdentity->isNotEmpty()) {
              $items = $nonIdentity;
            }
          }
        @endphp
        @if($items->isNotEmpty())
          <section id="{{ $type }}">
            <div class="section-head">
              <h2>{{ $section['title'] }}</h2>
            </div>

            @if($type === 'about')
              <div class="about-box">
                @foreach($items as $item)
                  <p>{{ $item['value'] }}</p>
                @endforeach
              </div>

            @elseif($type === 'services')
              <div class="service-grid">
                @foreach($items as $item)
                  <div class="service-item">
                    <svg class="service-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>{{ $item['value'] }}</span>
                  </div>
                @endforeach
              </div>

            @elseif($type === 'pricing')
              <div class="price-list">
                @foreach($items as $item)
                  <div class="price-row">
                    <span>{{ $item['value'] }}</span>
                  </div>
                @endforeach
              </div>

            @else
              <div class="contact-grid">
                @foreach($items as $item)
                  <div class="contact-card">
                    <span class="contact-icon" aria-hidden="true">
                      @if($item['field'] === 'phone')
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                      @elseif($item['field'] === 'email')
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                      @elseif($item['field'] === 'hours')
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      @elseif(in_array($item['field'], ['website', 'social'], true))
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                      @else
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                      @endif
                    </span>
                    <div>
                      <div class="contact-label">{{ ucfirst($item['field']) }}</div>
                      <div class="contact-val">
                        @if(in_array($item['field'], ['website', 'social'], true) && \App\Services\Evidence::publicUrl($item['value']))
                          <a href="{{ $item['value'] }}" rel="noopener noreferrer" target="_blank">{{ $item['value'] }}</a>
                        @elseif($item['field'] === 'email' && filter_var($item['value'], FILTER_VALIDATE_EMAIL))
                          <a href="mailto:{{ $item['value'] }}">{{ $item['value'] }}</a>
                        @elseif($item['field'] === 'phone')
                          <a href="tel:{{ preg_replace('/[^+\d]/', '', $item['value']) }}">{{ $item['value'] }}</a>
                        @else
                          {{ $item['value'] }}
                        @endif
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          </section>
        @endif
      @endif
    @endforeach

    @if(count($data['photos'] ?? []))
      <section id="gallery">
        <div class="section-head">
          <h2>Gallery</h2>
        </div>
        <div class="photos">
          @foreach($data['photos'] as $id)
            <img src="{{ route('photo', [$site, $id]) }}" alt="Business photo supplied by the website creator" loading="lazy">
          @endforeach
        </div>
      </section>
    @endif
  </main>

  <footer>
    {{ $data['name'] }} · Independent demonstration created with SiteCraft AI
  </footer>
</body>
</html>
