<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f7f3">
    <meta name="description" content="Find a home that feels like yours. Thoughtfully chosen homes, apartments and land across Gujarat.">
    <title>@yield('title', 'Your House — Find a place to call yours')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="nav-shell">
            <a class="brand" href="{{ route('home') }}" aria-label="Your House home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none"><path d="M4.5 15.1 16 5l11.5 10.1v12.4h-9v-8h-5v8h-9V15.1Z" stroke="currentColor" stroke-width="2.1" stroke-linejoin="round"/><path d="m2.8 15.1 13.2-11 13.2 11" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span>Your House<span class="brand-period">.</span></span>
            </a>
            <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false" data-menu-toggle>
                <span></span><span></span>
            </button>
            <nav class="main-nav" aria-label="Main navigation" data-menu>
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="{{ request()->routeIs('properties.index', 'properties.show') ? 'active' : '' }}" href="{{ route('properties.index') }}">Search properties</a>
                <a class="nav-list-mobile {{ request()->routeIs('properties.create', 'properties.store') ? 'active' : '' }}" href="{{ route('properties.create') }}">List property</a>
                <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About us</a>
                <a class="{{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.create') }}">Contact us</a>
            </nav>
            <div class="nav-actions">
                @auth
                    <span class="welcome-user">Hi, {{ Str::of(auth()->user()->name)->before(' ') }}</span>
                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="nav-login" type="submit">Sign out</button></form>
                @else
                    <a class="nav-login" href="{{ route('login') }}">Log in <span aria-hidden="true">↗</span></a>
                @endauth
                <a class="button button-dark nav-cta" href="{{ route('properties.create') }}">List property <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="flash-message" role="status">{{ session('status') }}<button type="button" aria-label="Dismiss message" data-dismiss>×</button></div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-main">
            <a class="brand footer-brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M4.5 15.1 16 5l11.5 10.1v12.4h-9v-8h-5v8h-9V15.1Z" stroke="currentColor" stroke-width="2.1" stroke-linejoin="round"/><path d="m2.8 15.1 13.2-11 13.2 11" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span>Your House<span class="brand-period">.</span></span>
            </a>
            <p>A more thoughtful way to find your place in the world.</p>
            <a href="{{ route('about') }}">About us <span aria-hidden="true">↗</span></a>
            <a href="{{ route('contact.create') }}">Contact us <span aria-hidden="true">↗</span></a>
            <a href="mailto:{{ config('contact.email') }}">{{ config('contact.email') }} <span aria-hidden="true">↗</span></a>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} Your House. Made for finding home.</span>
            <span>Rooted in Gujarat <span aria-hidden="true">✳</span></span>
        </div>
    </footer>
</body>
</html>
