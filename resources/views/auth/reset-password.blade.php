@extends('layouts.app')
@section('title', 'Choose a new password — Your House')
@section('content')
<section class="auth-simple">
    <a class="back-link" href="{{ route('login') }}">← Back to log in</a>
    <div class="eyebrow"><span class="eyebrow-line"></span> Almost there</div>
    <h1>Choose a new<br><em>password.</em></h1>
    <p>Make it something only you know.</p>
    @if ($errors->any())<div class="form-errors" role="alert">{{ $errors->first() }}</div>@endif
    <form class="auth-form" action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required autofocus>
        <label for="password">New password</label><input id="password" name="password" type="password" autocomplete="new-password" required minlength="8">
        <label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8">
        <button class="button button-dark auth-submit" type="submit">Update password <span aria-hidden="true">↗</span></button>
    </form>
</section>
@endsection
