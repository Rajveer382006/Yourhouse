@extends('layouts.app')
@section('title', 'Reset your password — Your House')
@section('content')
<section class="auth-simple">
    <a class="back-link" href="{{ route('login') }}">← Back to log in</a>
    <div class="eyebrow"><span class="eyebrow-line"></span> A little reset</div>
    <h1>Forgot your<br><em>password?</em></h1>
    <p>It happens. Share your email and we’ll send you a link to set a new one.</p>
    @if (session('status'))<div class="form-success" role="status">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="form-errors" role="alert">{{ $errors->first() }}</div>@endif
    <form class="auth-form" action="{{ route('password.email') }}" method="POST">
        @csrf
        <label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus placeholder="you@example.com">
        <button class="button button-dark auth-submit" type="submit">Send reset link <span aria-hidden="true">↗</span></button>
    </form>
</section>
@endsection
