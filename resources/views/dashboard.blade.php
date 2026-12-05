@extends('layout')
@section('title', 'My Websites — SiteCraft AI')
@section('content')
<div class="row between" style="margin-bottom:20px">
  <div>
    <div class="eyebrow">Workspace</div>
    <h1>My websites</h1>
    <p class="muted" style="margin-bottom:0">Create a business project or continue researching, verifying, editing, and publishing.</p>
  </div>
</div>

<div class="stepper" aria-label="Workflow steps">
  <div class="step-item active"><span class="step-num">1</span>Input</div>
  <div class="step-item"><span class="step-num">2</span>Research</div>
  <div class="step-item"><span class="step-num">3</span>Verify</div>
  <div class="step-item"><span class="step-num">4</span>Generate</div>
  <div class="step-item"><span class="step-num">5</span>Edit</div>
  <div class="step-item"><span class="step-num">6</span>Publish</div>
</div>

<div class="layout">
  <section class="card">
    <div class="eyebrow">Step 1 · Input</div>
    <h2>Start a new website</h2>
    <p class="muted">Provide whatever you have now—name, city, public links, or notes. You can upload PDFs, price lists, and photos in the next step.</p>
    <form method="POST" action="/sites" data-busy>
      @csrf
      <label for="name">Business name (if known)</label>
      <input id="name" name="name" value="{{ old('name') }}" maxlength="150" placeholder="e.g. Blue Tokai Coffee Roasters">

      <label for="city">City or neighbourhood</label>
      <input id="city" name="city" value="{{ old('city') }}" maxlength="150" placeholder="e.g. New Delhi">

      <label for="links">Website, social media, or Google Business URLs</label>
      <textarea id="links" name="links" placeholder="One public HTTP(S) URL per line (up to 5)">{{ old('links') }}</textarea>

      <label for="notes">Owner-supplied notes (optional)</label>
      <textarea id="notes" name="notes" placeholder="Confirmed services, products, hours, or contact details…">{{ old('notes') }}</textarea>

      <div style="margin-top:16px">
        <button type="submit">Create project →</button>
      </div>
    </form>
  </section>

  <section>
    <div class="row between" style="margin-bottom:12px">
      <h2 style="margin:0">Your projects ({{ $sites->count() }})</h2>
    </div>
    @forelse($sites as $site)
      <div class="card">
        <div class="row between">
          <h3 style="margin:0">{{ $site->name }}</h3>
          <span class="tag {{ $site->published_at ? 'approved' : 'pending' }}">
            {{ $site->published_at ? 'Published' : ($site->draft ? 'Draft ready' : 'Researching') }}
          </span>
        </div>
        <p class="muted" style="margin:6px 0 14px">{{ $site->city ?? 'City not specified' }}</p>
        <div class="row">
          <a class="btn sm secondary" href="{{ route('studio', $site) }}">Research &amp; Verify</a>
          @if($site->draft)
            <a class="btn sm quiet" href="{{ route('editor', $site) }}">Edit &amp; Preview</a>
          @endif
          @if($site->published_at)
            <a class="btn sm" href="{{ route('public.site', $site->slug) }}" target="_blank" rel="noopener">Live site ↗</a>
          @endif
        </div>
      </div>
    @empty
      <div class="card">
        <h3>No websites yet</h3>
        <p class="muted" style="margin-bottom:0">Start by entering a business name, link, or notes on the left to begin your first evidence-backed website.</p>
      </div>
    @endforelse
  </section>
</div>
@endsection
