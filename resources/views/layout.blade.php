<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'SiteCraft AI — Evidence-first Website Builder')</title>
  <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
  <header class="top">
    <div class="nav">
      <a class="brand" href="/">
        <span class="brand-mark" aria-hidden="true">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
        </span>
        <span>SiteCraft <span class="accent">AI</span></span>
      </a>
      <nav class="navlinks" aria-label="Main navigation">
        @auth
          <a class="navlink" href="/dashboard">My websites</a>
          <form action="/logout" method="POST">
            @csrf
            <button class="secondary sm" type="submit">Sign out</button>
          </form>
        @else
          <a class="navlink" href="/login">Sign in</a>
          <a class="btn sm" href="/register">Get started</a>
        @endauth
      </nav>
    </div>
  </header>

  <main class="wrap">
    @if(session('notice'))
      <div class="notice" role="status">{{ session('notice') }}</div>
    @endif
    @if($errors->any())
      <div class="error" role="alert">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif
    @yield('content')
  </main>

  <footer class="footer">
    SiteCraft AI · Evidence-first AI website builder · Zero invented business facts
  </footer>

  <script>
    document.querySelectorAll('form[data-busy]').forEach(function (form) {
      form.addEventListener('submit', function () {
        if (form.checkValidity()) {
          setTimeout(function () {
            form.classList.add('loading');
            form.querySelectorAll('button').forEach(function (b) {
              b.setAttribute('aria-disabled', 'true');
            });
          }, 0);
        }
      });
    });
  </script>
</body>
</html>
