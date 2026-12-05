@extends('layout')
@section('title', $site->name . ' — Research & Verification — SiteCraft AI')
@section('content')
@php
  $hasApprovedSources = $sources->where('approved', true)->count() > 0;
  $hasFacts = $facts->count() > 0;
  $hasApprovedName = $facts->where('field', 'name')->where('status', 'approved')->count() > 0;
  $pendingCount = $facts->where('status', 'pending')->count();
  $readyToGenerate = $hasApprovedName && count($conflicts) === 0 && $pendingCount === 0;
@endphp

<a class="navlink" href="/dashboard" style="padding-left:0">← My websites</a>

<div class="row between" style="margin-top:12px">
  <div>
    <div class="eyebrow">Business intelligence &amp; verification</div>
    <h1 style="margin-bottom:4px">{{ $site->name }}</h1>
    <p class="muted" style="margin-bottom:0">{{ $site->city ?? 'City not specified' }}</p>
  </div>
  <div class="row">
    @if($site->draft)
      <a class="btn secondary" href="{{ route('editor', $site) }}">Open editor →</a>
    @endif
    @if($site->published_at)
      <a class="btn" href="{{ route('public.site', $site->slug) }}" target="_blank" rel="noopener">Live site ↗</a>
    @endif
  </div>
</div>

<div class="stepper" aria-label="Project workflow progress">
  <div class="step-item done"><span class="step-num">1</span>Input</div>
  <div class="step-item {{ $hasApprovedSources ? 'done' : 'active' }}"><span class="step-num">2</span>Research</div>
  <div class="step-item {{ $readyToGenerate ? 'done' : ($hasFacts ? 'active' : '') }}"><span class="step-num">3</span>Verify</div>
  <div class="step-item {{ $site->draft ? 'done' : ($readyToGenerate ? 'active' : '') }}"><span class="step-num">4</span>Generate</div>
  <div class="step-item {{ $site->draft ? 'active' : '' }}"><span class="step-num">5</span>Edit</div>
  <div class="step-item {{ $site->published_at ? 'done' : '' }}"><span class="step-num">6</span>Publish</div>
</div>

<div class="layout">
  <div>
    <section class="card">
      <div class="row between" style="margin-bottom:8px">
        <div>
          <div class="eyebrow">Step 2 · Research</div>
          <h2 style="margin-bottom:0">Research &amp; sources</h2>
        </div>
        <form data-busy method="POST" action="/sites/{{ $site->id }}/research">
          @csrf
          <button type="submit">Search the web</button>
        </form>
      </div>
      <p class="muted">Search results may include similarly named businesses. Verify city, address, and official links against <strong>{{ $site->name }}</strong> ({{ $site->city ?? 'city not specified' }}) before confirming a source. Blocked links can be replaced with pasted text or a screenshot.</p>

      @forelse($sources as $s)
        <article class="item">
          <div class="row between">
            <strong>{{ $s->label }}</strong>
            <span class="tag {{ $s->status }}">{{ $s->status }}</span>
          </div>
          <small>{{ ucfirst($s->kind) }} · {{ $s->approved ? 'Identity confirmed' : 'Identity not confirmed' }}</small>

          @if($s->url)
            <p style="margin:6px 0"><a href="{{ $s->url }}" target="_blank" rel="noopener noreferrer">{{ $s->url }}</a></p>
          @endif

          @if($s->content)
            <details style="margin-top:8px">
              <summary style="cursor:pointer;font-size:13px;font-weight:600;color:var(--ink-soft)">View source text / search evidence</summary>
              <div class="quote">{{ $s->content }}</div>
            </details>
          @endif

          @if($s->error)
            <div class="error" style="margin-top:10px;margin-bottom:0">{{ $s->error }}</div>
          @endif

          @if(in_array($s->mime, ['image/jpeg', 'image/png', 'image/webp']))
            <img src="{{ route('photo', [$site, $s->id]) }}" alt="Uploaded business image" style="max-width:100%;max-height:150px;display:block;margin:10px 0;border-radius:8px;border:1px solid var(--line)">
          @endif

          <form data-busy method="POST" action="/sites/{{ $site->id }}/sources/{{ $s->id }}" class="row" style="margin-top:12px">
            @csrf
            @if($s->url || $s->mime)
              <button name="action" value="read" class="secondary sm">Read source</button>
            @endif
            @if(!$s->approved)
              <button name="action" value="approve" class="quiet sm">Confirm same business{{ str_starts_with($s->mime ?? '', 'image/') ? ' & allow public photo' : '' }}</button>
            @else
              <button name="action" value="reject" class="danger sm">Exclude source</button>
            @endif
            @if($s->approved && $s->status === 'read' && $s->content)
              <button name="action" value="extract" class="sm">Extract facts with AI</button>
            @endif
          </form>
        </article>
      @empty
        <p class="muted" style="margin-top:12px;margin-bottom:0">No sources yet. Run a web search or add a link, text, PDF, or photo below.</p>
      @endforelse
    </section>

    <section class="card">
      <div class="eyebrow">Add evidence</div>
      <h2>Add link, text, PDF, price list, or photo</h2>
      <form method="POST" enctype="multipart/form-data" action="/sites/{{ $site->id }}/sources" data-busy>
        @csrf
        <label for="url">Public link (website, Google Business, social)</label>
        <input id="url" name="url" placeholder="https://…">

        <label for="text">Paste text or details from a blocked page</label>
        <textarea id="text" name="text" placeholder="Paste menu, price list, hours, or about text…"></textarea>

        <label for="file">Upload PDF, price list (CSV/TXT), or photo (max 4 MB)</label>
        <input id="file" name="file" type="file" accept=".pdf,.txt,.csv,.jpg,.jpeg,.png,.webp">
        <p class="muted" style="margin-top:6px"><small>Only upload files you are permitted to process and publish. PDF/photo transcription is sent to Gemini.</small></p>

        <button type="submit" class="secondary">Add source</button>
      </form>
    </section>
  </div>

  <div>
    <section class="card">
      <div class="row between" style="margin-bottom:8px">
        <div>
          <div class="eyebrow">Step 3 · Verify</div>
          <h2 style="margin-bottom:0">Fact review</h2>
        </div>
        <div class="row">
          <span class="tag approved">{{ $facts->where('status', 'approved')->count() }} approved</span>
          @if($pendingCount > 0)
            <span class="tag pending">{{ $pendingCount }} pending</span>
          @endif
        </div>
      </div>
      <p class="muted">AI extracts literal quotes from approved sources. Approve accurate claims or reject irrelevant ones. All pending claims and conflicts must be resolved before generating.</p>

      @if(count($conflicts))
        <div class="error" role="alert">
          <strong>Conflicting fields detected:</strong> {{ implode(', ', $conflicts) }}. Confirm the correct value below; competing values will be rejected automatically.
        </div>
      @endif

      @forelse($facts as $f)
        <div class="item">
          <div class="row between">
            <small style="font-weight:700;color:var(--ink-soft)">{{ strtoupper($f->field) }}</small>
            <span class="tag {{ $f->status }}">{{ $f->status }}</span>
          </div>
          <div style="font-weight:650;margin-top:4px">{{ $f->value }}</div>
          <p class="muted" style="margin:4px 0 0"><small>Source: {{ $f->source?->label ?? 'Source unavailable' }}</small></p>
          @if($f->evidence)
            <div class="quote">{{ $f->evidence }}</div>
          @endif
          <form method="POST" class="row" style="margin-top:10px" action="/sites/{{ $site->id }}/facts/{{ $f->id }}">
            @csrf
            @if($f->status !== 'approved')
              <button class="quiet sm" name="status" value="approved">Confirm</button>
            @endif
            @if($f->status !== 'rejected')
              <button class="secondary sm" name="status" value="rejected">Reject</button>
            @endif
          </form>
        </div>
      @empty
        <p class="muted" style="margin-bottom:0">No facts extracted yet. Confirm a source on the left, read it, and click "Extract facts with AI" or add facts manually below.</p>
      @endforelse
    </section>

    <section class="card">
      <div class="eyebrow">Owner clarification</div>
      <h2>Clarify missing information</h2>
      <p class="muted">Enter confirmed details below, or leave unknown optional information out of your website.</p>
      <div class="row" style="margin-bottom:10px">
        @foreach(['city', 'address', 'phone', 'hours', 'service', 'price'] as $field)
          @unless($facts->where('status', 'approved')->where('field', $field)->count())
            <span class="tag pending">Missing {{ $field }}</span>
          @endunless
        @endforeach
      </div>
      <form method="POST" action="/sites/{{ $site->id }}/facts">
        @csrf
        <label for="field">Information type</label>
        <select id="field" name="field">
          @foreach(\App\Services\Evidence::FIELDS as $field)
            <option value="{{ $field }}">{{ ucfirst($field) }}</option>
          @endforeach
        </select>

        <label for="value">Confirmed value</label>
        <textarea id="value" name="value" required maxlength="1000" placeholder="Enter exact confirmed detail…"></textarea>

        <div style="margin-top:14px">
          <button type="submit" class="secondary">Save clarification</button>
        </div>
      </form>
    </section>

    <section class="card">
      <div class="eyebrow">Step 4 · Generate</div>
      <h2>Generate website draft</h2>
      <p class="muted">Builds a structured draft from approved facts only. Unknown details are omitted. Regenerating replaces your draft without altering a published site.</p>
      <form data-busy method="POST" action="/sites/{{ $site->id }}/generate">
        @csrf
        <button type="submit">Generate with AI →</button>
      </form>
    </section>
  </div>
</div>
@endsection
