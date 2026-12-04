@extends('layouts.app')

@section('title', 'About Us — Your House')

@section('content')
<section class="about-page-hero">
    <div class="about-page-hero-copy">
        <div class="eyebrow"><span class="eyebrow-line"></span> A little about us</div>
        <h1>Finding home should feel <em>like coming home.</em></h1>
        <p>Your House is a property discovery platform for finding and sharing places across Gujarat. We make it easier to explore homes by the neighbourhoods and details that matter to you.</p>
        <a class="button button-dark" href="{{ route('properties.index') }}">Find your place <span aria-hidden="true">↗</span></a>
    </div>
    <div class="about-page-hero-image">
        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1500&q=85" alt="A warm, sunlit living room in a welcoming home" fetchpriority="high">
        <span>Room to begin again.</span>
    </div>
</section>

<section class="about-band about-page-story">
    <div class="about-mark" aria-hidden="true">✳</div>
    <div class="about-copy">
        <div class="eyebrow"><span class="eyebrow-line"></span> What matters to us</div>
        <h2>Every good move<br>starts with a <em>feeling.</em></h2>
        <p>Moving is a big decision. Finding the right place takes more than a pin on a map: it takes a sense of the space, the area, and how life might fit there. Your House brings those details together so you can look around with confidence.</p>
        <a class="text-link" href="{{ route('properties.create') }}">Share a property <span aria-hidden="true">↗</span></a>
    </div>
    <div class="about-image"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=85" alt="A calm, naturally lit home" loading="lazy"></div>
</section>

<section class="about-values section-shell">
    <div class="eyebrow"><span class="eyebrow-line"></span> The Your House way</div>
    <div class="about-values-heading">
        <h2>A more thoughtful way<br>to look for <em>home.</em></h2>
        <p>Whether you’re searching for a place or listing one, we keep the experience clear, welcoming and grounded in the details.</p>
    </div>
    <div class="about-values-grid">
        <article class="about-value-card">
            <span aria-hidden="true">01</span>
            <h3>Search that feels local.</h3>
            <p>Find properties by city, district, village, area or locality, then narrow things down with practical filters.</p>
        </article>
        <article class="about-value-card">
            <span aria-hidden="true">02</span>
            <h3>Spaces, clearly described.</h3>
            <p>Photos, useful specifications and thoughtful property details help you get a better sense of each place.</p>
        </article>
        <article class="about-value-card">
            <span aria-hidden="true">03</span>
            <h3>Your listing, your choices.</h3>
            <p>Owners can share a property and choose which contact and address details appear to visitors.</p>
        </article>
    </div>
</section>

<section class="bottom-cta">
    <p>YOUR NEXT CHAPTER STARTS SOMEWHERE</p>
    <h2>Let’s find your <em>somewhere.</em></h2>
    <a class="button button-light" href="{{ route('properties.index') }}">Explore properties <span aria-hidden="true">↗</span></a>
</section>
@endsection
