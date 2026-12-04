@extends('layouts.app')
@section('title', 'Log in — Your House')
@section('content')
<section class="auth-page">
    <div class="auth-photo"><img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1400&q=85" alt="Beautiful, welcoming living space"><div class="auth-photo-copy"><span>FIND YOUR PLACE</span><p>Somewhere that<br>just feels like <em>you.</em></p></div></div>
    <div class="auth-panel"><div class="auth-form-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span> Welcome back</div>
        <h1>Good to see<br>you <em>again.</em></h1>
        <p class="auth-lead">Log in to pick up where you left off.</p>
        @if ($errors->any())<div class="form-errors" role="alert">{{ $errors->first() }}</div>@endif
        <form class="auth-form" action="{{ route('login.store') }}" method="POST">
            @csrf
            <label for="login">Email or phone number</label>
            <input id="login" name="login" type="text" value="{{ old('login') }}" autocomplete="username" required autofocus placeholder="you@example.com or +91 98765 43210">
            @error('login')<span class="field-error">{{ $message }}</span>@enderror
            <div class="password-label"><label for="password">Password</label><a href="{{ route('password.request') }}">Forgot password?</a></div>
            <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Your password">
            <label class="check-row"><input type="checkbox" name="remember" value="1"><span>Keep me logged in</span></label>
            <button class="button button-dark auth-submit" type="submit">Log in <span aria-hidden="true">↗</span></button>
        </form>
        <p class="auth-switch">New around here? <a href="{{ route('signup') }}">Create an account <span aria-hidden="true">↗</span></a></p>
        <a class="auth-back" href="{{ route('home') }}">← Back to Your House</a>
    </div></div>
</section>
@endsection
