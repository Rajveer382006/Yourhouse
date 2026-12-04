@extends('layouts.app')
@section('title', 'Create your account — Your House')
@section('content')
<section class="auth-page">
    <div class="auth-photo"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1400&q=85" alt="A calm, naturally lit home"><div class="auth-photo-copy"><span>MAKE YOURSELF AT HOME</span><p>A new place.<br>A new <em>beginning.</em></p></div></div>
    <div class="auth-panel"><div class="auth-form-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span> Your next chapter</div>
        <h1>Let’s find your<br><em>somewhere.</em></h1>
        <p class="auth-lead">Create an account to get started.</p>
        @if ($errors->any())<div class="form-errors" role="alert">{{ $errors->first() }}</div>@endif
        <form class="auth-form" action="{{ route('signup.store') }}" method="POST">
            @csrf
            <label for="name">Your name</label><input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required placeholder="How should we call you?">
            <label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required placeholder="you@example.com">
            <label for="phone">Phone number <span class="optional">(optional)</span></label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="+91 98765 43210">
            <label for="password">Password</label><input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" placeholder="At least 8 characters">
            <label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required placeholder="Enter your password again">
            <button class="button button-dark auth-submit" type="submit">Create account <span aria-hidden="true">↗</span></button>
        </form>
        <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in <span aria-hidden="true">↗</span></a></p>
        <a class="auth-back" href="{{ route('home') }}">← Back to Your House</a>
    </div></div>
</section>
@endsection
