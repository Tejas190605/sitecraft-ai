@extends('layout')
@section('title', 'SiteCraft AI — Evidence-first AI Website Builder')
@section('content')
<section class="hero">
  <div class="eyebrow">Evidence-first website builder</div>
  <h1>Your business deserves<br>a website that gets it right.</h1>
  <p>Bring your business name, links, price lists, PDFs, and photos. SiteCraft AI researches the web, verifies every claim against source evidence, and publishes a clean responsive site—without inventing a single fact.</p>
  <div class="row" style="justify-content:center">
    <a class="btn" href="/register">Build my website →</a>
    <a class="btn secondary" href="/login">Sign in</a>
  </div>
</section>

<div class="stepper" aria-label="Workflow overview">
  <div class="step-item active"><span class="step-num">1</span>Input</div>
  <div class="step-item active"><span class="step-num">2</span>Research</div>
  <div class="step-item active"><span class="step-num">3</span>Verify</div>
  <div class="step-item active"><span class="step-num">4</span>Generate</div>
  <div class="step-item active"><span class="step-num">5</span>Edit</div>
  <div class="step-item active"><span class="step-num">6</span>Publish</div>
</div>

<div class="grid">
  <div class="card">
    <div class="eyebrow">01 / Research &amp; Input</div>
    <h2>Start with what you have</h2>
    <p class="muted">Enter a business name, city, website, social or Google Business links, PDFs, price lists, or photos. Search the web and inspect candidate sources before approving.</p>
  </div>
  <div class="card">
    <div class="eyebrow">02 / Verify &amp; Resolve</div>
    <h2>Facts before copy</h2>
    <p class="muted">Every extracted claim links to a literal quote from an approved source. Resolve same-name ambiguity and conflicts; unknown details are omitted.</p>
  </div>
  <div class="card">
    <div class="eyebrow">03 / Generate &amp; Edit</div>
    <h2>Structured AI design</h2>
    <p class="muted">Gemini selects a visual theme, headings, and section order using only your approved facts. Edit headings, toggle sections, or regenerate any section.</p>
  </div>
  <div class="card">
    <div class="eyebrow">04 / Publish</div>
    <h2>Live shareable URL</h2>
    <p class="muted">Preview desktop and mobile layouts, then publish an immutable snapshot to a public URL while continuing to refine your draft.</p>
  </div>
</div>
@endsection
