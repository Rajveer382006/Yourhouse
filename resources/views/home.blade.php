@extends('layouts.app')

@section('title', 'Your House — Find a place to call yours')

@section('content')
<section class="hero">
    <div class="hero-copy">
        <div class="eyebrow"><span class="eyebrow-line"></span> A better way to find home</div>
        <h1>Find the place that <br>feels <span> like yours.</span></h1>
        <p class="hero-intro">Find the place that feels like you. Discover thoughtfully chosen homes, apartments and land across Gujarat.</p>
        <form class="hero-search" action="{{ route('properties.index') }}" method="GET">
            <span class="search-pin" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M19 10.1c0 5-7 11-7 11s-7-6-7-11a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.3" stroke="currentColor" stroke-width="1.7"/></svg>
            </span>
            <label class="sr-only" for="home-location">Search by city, area or locality</label>
            <input id="home-location" name="q" type="search" value="{{ request('q') }}" placeholder="Try “Ahmedabad” or “Vesu, Surat”" maxlength="120">
            <button class="button button-dark" type="submit">Find a home <span aria-hidden="true">↗</span></button>
        </form>
        <div class="hero-note"><span class="tiny-spark" aria-hidden="true">✳</span> Places with a little more feeling, and a lot more you.</div>
        <a class="scroll-cue" href="#featured"><span class="scroll-line"></span> Scroll to discover</a>
    </div>
    <div class="hero-visual">
        <div class="hero-photo">
            <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=90" alt="Warm, sunlit living room in a contemporary home" fetchpriority="high">
            <div class="photo-shade"></div>
            <div class="photo-caption"><span class="caption-label">THE PLACE TO BE</span><span>Made for moments<br>that feel like yours.</span></div>
            <div class="photo-index"><span>01</span><i></i><span>04</span></div>
        </div>
        <div class="hero-sticker" aria-label="Thoughtfully found homes">
            <svg viewBox="0 0 100 100" aria-hidden="true"><defs><path id="circlePath" d="M50,50 m-35,0 a35,35 0 1,1 70,0 a35,35 0 1,1 -70,0"/></defs><text><textPath href="#circlePath">THOUGHTFULLY FOUND · THOUGHTFULLY FOUND · </textPath></text></svg>
            <span class="sticker-star">✳</span>
        </div>
        <div class="hero-location"><span class="location-dot"></span> A lovely home in Ahmedabad, Gujarat</div>
    </div>
</section>

<section class="trust-strip" aria-label="Why Your House">
    <div><span class="trust-icon">✳</span><span>Real places, thoughtfully listed</span></div>
    <div><span class="trust-icon">⌁</span><span>Rooted in your neighbourhood</span></div>
    <div><span class="trust-icon">♡</span><span>Here for your next chapter</span></div>
</section>

<section class="featured-section section-shell" id="featured">
    <div class="section-heading">
        <div><div class="eyebrow"><span class="eyebrow-line"></span> A few good places</div><h2>Some homes just <em>feel right.</em></h2></div>
        <a class="text-link" href="{{ route('properties.index') }}">See all homes <span aria-hidden="true">↗</span></a>
    </div>
    <div class="property-grid">
        @forelse ($featuredProperties as $property)
            @include('properties.partials.card', ['property' => $property])
        @empty
            <div class="empty-state"><p>We’re finding some lovely places for you. Check back soon.</p></div>
        @endforelse
    </div>
</section>

<section class="about-band" id="about">
    <div class="about-mark" aria-hidden="true">✳</div>
    <div class="about-copy">
        <div class="eyebrow"><span class="eyebrow-line"></span> A little about us</div>
        <h2>Home is more than<br>an <em>address.</em></h2>
        <p>It’s where the light falls just right. Where neighbours become friends. We’re here to help you find a place that feels like it was always meant for you.</p>
        <a class="text-link" href="{{ route('properties.index') }}">Find your somewhere <span aria-hidden="true">↗</span></a>
    </div>
    <div class="about-image"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=85" alt="Sunlight and natural textures in a welcoming home" loading="lazy"></div>
</section>

<section class="bottom-cta">
    <p>THE NEXT CHAPTER STARTS SOMEWHERE</p>
    <h2>Maybe it starts <em>here.</em></h2>
    <a class="button button-light" href="{{ route('properties.index') }}">Explore all homes <span aria-hidden="true">↗</span></a>
</section>
@endsection
