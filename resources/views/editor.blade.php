@extends('layout')
@section('title', 'Edit ' . $site->name . ' — SiteCraft AI')
@section('content')
<a class="navlink" href="{{ route('studio', $site) }}" style="padding-left:0">← Research and facts</a>

<div class="row between" style="margin-top:12px">
  <div>
    <div class="eyebrow">Website studio</div>
    <h1 style="margin-bottom:4px">Edit your website</h1>
    <p class="muted" style="margin-bottom:0">{{ $site->name }} · {{ $site->published_at ? 'Published live' : 'Unpublished draft' }}</p>
  </div>
  <div class="row">
    <form method="POST" action="/sites/{{ $site->id }}/publish" data-busy>
      @csrf
      <button type="submit">Publish website ↗</button>
    </form>
    @if($site->published_at)
      <a class="btn secondary" target="_blank" rel="noopener" href="{{ route('public.site', $site->slug) }}">Open live site</a>
      <button type="button" class="secondary" onclick="navigator.clipboard.writeText('{{ route('public.site', $site->slug) }}').then(()=>{this.textContent='Copied!';setTimeout(()=>this.textContent='Copy URL',1800)})">Copy URL</button>
      <form method="POST" action="/sites/{{ $site->id }}/unpublish">
        @csrf
        <button class="danger" type="submit">Unpublish</button>
      </form>
    @endif
  </div>
</div>

<div class="stepper" aria-label="Project workflow progress">
  <div class="step-item done"><span class="step-num">1</span>Input</div>
  <div class="step-item done"><span class="step-num">2</span>Research</div>
  <div class="step-item done"><span class="step-num">3</span>Verify</div>
  <div class="step-item done"><span class="step-num">4</span>Generate</div>
  <div class="step-item active"><span class="step-num">5</span>Edit</div>
  <div class="step-item {{ $site->published_at ? 'done' : 'active' }}"><span class="step-num">6</span>Publish</div>
</div>

<div class="layout">
  <div>
    @foreach($site->draft as $type => $section)
      <section class="card">
        <div class="row between" style="margin-bottom:8px">
          <div>
            <div class="eyebrow">Section</div>
            <h2 style="margin-bottom:0">{{ ucfirst($type) }}</h2>
          </div>
          <form data-busy method="POST" action="/sites/{{ $site->id }}/regenerate/{{ $type }}">
            @csrf
            <button class="quiet sm" type="submit">Regenerate section</button>
          </form>
        </div>

        <form method="POST" action="/sites/{{ $site->id }}/editor/{{ $type }}">
          @csrf
          <label for="title-{{ $type }}">Section heading</label>
          <input id="title-{{ $type }}" name="title" required maxlength="100" value="{{ $section['title'] }}">

          <label class="checkbox" style="margin-top:12px">
            <input type="checkbox" name="visible" value="1" @checked($section['visible'])>
            <span>Show this section on the website</span>
          </label>

          @php $sectionFacts = $facts->whereIn('field', \App\Services\Evidence::sectionFields($type)); @endphp
          @if($sectionFacts->count())
            <label>Approved facts to display</label>
            @foreach($sectionFacts as $f)
              <label class="checkbox">
                <input type="checkbox" name="fact_ids[]" value="{{ $f->id }}" @checked(in_array($f->id, $section['fact_ids']))>
                <span><small style="font-weight:700;text-transform:uppercase">{{ $f->field }}</small> · {{ $f->value }}</span>
              </label>
            @endforeach
          @else
            <p class="muted" style="margin-top:10px"><small>No approved facts for this section yet. Add them in Fact review if needed.</small></p>
          @endif

          <label for="theme-{{ $type }}">Website theme</label>
          <select id="theme-{{ $type }}" name="theme">
            @foreach(['studio' => 'Studio · Indigo Editorial', 'artisan' => 'Artisan · Warm Craft', 'modern' => 'Modern · Teal Contrast'] as $key => $label)
              <option value="{{ $key }}" @selected($site->theme === $key)>{{ $label }}</option>
            @endforeach
          </select>

          <div style="margin-top:14px">
            <button class="secondary sm" type="submit">Save changes</button>
          </div>
        </form>
      </section>
    @endforeach
  </div>

  <section class="card sticky">
    <div class="row between" style="margin-bottom:12px">
      <h2 style="margin:0">Live draft preview</h2>
      <div class="row">
        <button type="button" id="btn-desktop" class="quiet sm" onclick="const f=document.getElementById('preview');f.style.width='100%';this.className='quiet sm';document.getElementById('btn-mobile').className='secondary sm'">Desktop</button>
        <button type="button" id="btn-mobile" class="secondary sm" onclick="const f=document.getElementById('preview');f.style.width='min(100%, 390px)';this.className='quiet sm';document.getElementById('btn-desktop').className='secondary sm'">Mobile</button>
        <button type="button" class="secondary sm" onclick="document.getElementById('preview').contentWindow.location.reload()">Refresh</button>
      </div>
    </div>
    <div class="preview-frame-wrap">
      <iframe id="preview" class="preview" title="Website preview" src="{{ route('preview', $site) }}" sandbox="allow-same-origin"></iframe>
    </div>
    <div class="row between" style="margin-top:12px">
      <a href="{{ route('preview', $site) }}" target="_blank" rel="noopener">Open full preview ↗</a>
      <small>Draft edits never alter the live site until republished.</small>
    </div>
  </section>
</div>
@endsection
