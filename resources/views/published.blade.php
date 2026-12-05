<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>{{ $data['name'] }}</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    body {
      margin: 0;
      color: var(--text);
      font: 16px/1.68 var(--font);
      background: var(--bg);
      -webkit-font-smoothing: antialiased;
    }

    /* Theme 1: Studio (Indigo Editorial SaaS) */
    body.studio {
      --font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --heading-font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --bg: #f8faff;
      --surface: #ffffff;
      --text: #1e293b;
      --muted: #64748b;
      --ink: #1e1b4b;
      --accent: #4f46e5;
      --soft: #eef2ff;
      --border: #e2e8f0;
      --hero-bg: radial-gradient(ellipse at top, #e0e7ff, #f8faff 75%);
      --hero-text: #1e1b4b;
      --hero-sub: #475569;
      --card-radius: 16px;
      --card-border-left: 1px solid var(--border);
    }

    /* Theme 2: Artisan (Warm Craft & Hospitality) */
    body.artisan {
      --font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --heading-font: Georgia, "Times New Roman", Times, serif;
      --bg: #fffaf3;
      --surface: #ffffff;
      --text: #3f2e21;
      --muted: #7c6251;
      --ink: #5c3317;
      --accent: #9b5934;
      --soft: #f5e6d2;
      --border: #ead9c5;
      --hero-bg: linear-gradient(135deg, #f7ead9 0%, #fffaf3 100%);
      --hero-text: #4a2810;
      --hero-sub: #6f4e37;
      --card-radius: 12px;
      --card-border-left: 1px solid var(--border);
    }

    /* Theme 3: Modern (Teal Contrast Contemporary) */
    body.modern {
      --font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --heading-font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      --bg: #f2fbf9;
      --surface: #ffffff;
      --text: #0f172a;
      --muted: #475569;
      --ink: #064e4b;
      --accent: #0d9488;
      --soft: #ccfbf1;
      --border: #cbd5e1;
      --hero-bg: linear-gradient(135deg, #042f2e 0%, #0f766e 100%);
      --hero-text: #ffffff;
      --hero-sub: #ccfbf1;
      --card-radius: 10px;
      --card-border-left: 4px solid var(--accent);
    }

    a { color: var(--accent); overflow-wrap: anywhere; text-decoration: none; }
    a:hover { text-decoration: underline; }

    .banner {
      background: var(--soft);
      color: var(--ink);
      padding: 8px 20px;
      font-size: 12px;
      font-weight: 600;
      text-align: center;
      border-bottom: 1px solid var(--border);
    }

    header {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      z-index: 20;
    }
    nav {
      max-width: 1100px;
      margin: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 24px;
      gap: 14px;
      flex-wrap: wrap;
    }
    nav strong {
      font-family: var(--heading-font);
      font-size: 20px;
      color: var(--ink);
      letter-spacing: -0.4px;
    }
    .nav-links { display: flex; gap: 16px; flex-wrap: wrap; align-items: center; }
    .nav-links a {
      font-size: 14px;
      font-weight: 600;
      color: var(--text);
      padding: 5px 8px;
      border-radius: 6px;
    }
    .nav-links a:hover { background: var(--soft); text-decoration: none; }

    .hero {
      background: var(--hero-bg);
      padding: 76px 24px;
      text-align: center;
      border-bottom: 1px solid var(--border);
    }
    .hero-eyebrow {
      display: inline-block;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 1.8px;
      font-weight: 700;
      color: var(--hero-sub);
      margin-bottom: 10px;
    }
    .hero h1 {
      font-family: var(--heading-font);
      font-size: clamp(34px, 6.5vw, 68px);
      line-height: 1.06;
      letter-spacing: -1.5px;
      color: var(--hero-text);
      margin: 0 auto 14px;
      max-width: 880px;
      overflow-wrap: anywhere;
    }
    .hero p {
      color: var(--hero-sub);
      font-size: 18px;
      margin: 0 auto;
    }
    .cta {
      display: inline-block;
      background: var(--accent);
      color: #ffffff;
      padding: 12px 26px;
      border-radius: 9px;
      font-weight: 650;
      margin-top: 22px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }
    body.modern .cta { background: #ffffff; color: #064e4b; }
    .cta:hover { filter: brightness(0.95); text-decoration: none; }

    .container { max-width: 1060px; margin: auto; padding: 48px 24px; }
    section { margin-bottom: 48px; }
    h2 {
      font-family: var(--heading-font);
      font-size: 28px;
      color: var(--ink);
      letter-spacing: -0.5px;
      line-height: 1.2;
      margin: 0 0 18px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(250px, 100%), 1fr));
      gap: 16px;
    }
    .fact {
      background: var(--surface);
      border: 1px solid var(--border);
      border-left: var(--card-border-left);
      border-radius: var(--card-radius);
      padding: 20px;
      overflow-wrap: anywhere;
      white-space: pre-wrap;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .fact small {
      display: block;
      color: var(--muted);
      text-transform: uppercase;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 1px;
      margin-bottom: 6px;
    }

    .photos {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(240px, 100%), 1fr));
      gap: 16px;
    }
    .photos img {
      width: 100%;
      height: 230px;
      object-fit: cover;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--card-radius);
      display: block;
    }

    footer {
      text-align: center;
      padding: 26px 20px;
      background: var(--soft);
      color: var(--ink);
      font-size: 13px;
      border-top: 1px solid var(--border);
    }

    @media (max-width: 600px) {
      nav { padding: 12px 16px; }
      .hero { padding: 48px 16px; }
      .container { padding: 32px 16px; }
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
    <div class="hero-eyebrow">{{ $data['sections']['hero']['title'] ?? 'Welcome' }}</div>
    <h1>{{ $data['name'] }}</h1>
    @if(!empty($data['city']))
      <p>{{ $data['city'] }}</p>
    @endif
    @if(isset($data['sections']['contact']))
      <a class="cta" href="#contact">Get in touch</a>
    @endif
  </div>

  <main class="container">
    @foreach($data['sections'] as $type => $section)
      @if($type !== 'hero')
        <section id="{{ $type }}">
          <h2>{{ $section['title'] }}</h2>
          <div class="cards">
            @foreach($section['items'] as $item)
              @if(!($type === 'about' && in_array($item['field'], ['name', 'city'], true) && count($section['items']) > 2))
                <div class="fact">
                  <small>{{ $item['field'] }}</small>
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
              @endif
            @endforeach
          </div>
        </section>
      @endif
    @endforeach

    @if(count($data['photos'] ?? []))
      <section id="gallery">
        <h2>Gallery</h2>
        <div class="photos">
          @foreach($data['photos'] as $id)
            <img src="{{ route('photo', [$site, $id]) }}" alt="Business photo supplied by the website creator" loading="lazy">
          @endforeach
        </div>
      </section>
    @endif
  </main>

  <footer>
    {{ $data['name'] }} · Created with SiteCraft AI
  </footer>
</body>
</html>
