@extends('layout')
@section('title', ($register ? 'Create account' : 'Sign in') . ' — SiteCraft AI')
@section('content')
<div class="card" style="max-width:460px;margin:32px auto">
  <div class="eyebrow">Workspace access</div>
  <h1>{{ $register ? 'Create an account' : 'Welcome back' }}</h1>
  <p class="muted">{{ $register ? 'Start building evidence-backed business websites.' : 'Sign in to manage your business projects.' }}</p>

  <form method="POST" action="{{ $register ? '/register' : '/login' }}">
    @csrf
    @if($register)
      <label for="name">Full name</label>
      <input id="name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" placeholder="Your name">
    @endif

    <label for="email">Email address</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com">

    <label for="password">Password</label>
    <input id="password" name="password" type="password" required autocomplete="{{ $register ? 'new-password' : 'current-password' }}" placeholder="Minimum 8 characters">

    @if($register)
      <label for="password_confirmation">Confirm password</label>
      <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Re-enter password">
    @endif

    <div style="margin-top:18px">
      <button type="submit" style="width:100%">{{ $register ? 'Create workspace →' : 'Sign in →' }}</button>
    </div>
  </form>

  <p style="margin-top:16px;margin-bottom:0;text-align:center;font-size:14px">
    <a href="{{ $register ? '/login' : '/register' }}">
      {{ $register ? 'Already have an account? Sign in' : 'New to SiteCraft AI? Create an account' }}
    </a>
  </p>
</div>
@endsection
