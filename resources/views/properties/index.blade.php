@extends('layouts.app')

@section('title', 'Find your home — Your House')

@section('content')
<section class="listing-intro section-shell">
    <div class="eyebrow"><span class="eyebrow-line"></span> Your next chapter</div>
    <h1>Find a place to <em>feel at home.</em></h1>
    <p>Good things start with a good place. Let's find yours.</p>
    <form class="listing-search" action="{{ route('properties.index') }}" method="GET">
        <label class="sr-only" for="listing-search">Search by city, area or locality</label>
        <span aria-hidden="true">⌖</span>
        <input id="listing-search" name="q" value="{{ $filters['q'] ?? '' }}" type="search" maxlength="120" placeholder="City, village, area or locality">
        <button class="button button-dark" type="submit">Search <span aria-hidden="true">↗</span></button>
    </form>
    @if ($errors->any())
        <p class="form-errors search-error" role="alert">{{ $errors->first() }}</p>
    @endif
</section>

<section class="results-section section-shell">
    <form class="filter-bar" action="{{ route('properties.index') }}" method="GET">
        @if (!empty($filters['q']))<input type="hidden" name="q" value="{{ $filters['q'] }}">@endif
        <div class="filter-group">
            <label for="listing_type">Looking to</label>
            <select id="listing_type" name="listing_type">
                <option value="">Buy or rent</option>
                <option value="buy" @selected(($filters['listing_type'] ?? '') === 'buy')>Buy</option>
                <option value="rent" @selected(($filters['listing_type'] ?? '') === 'rent')>Rent</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="type">Property type</label>
            <select id="type" name="type">
                <option value="">Any type</option>
                @foreach (['house' => 'House', 'apartment' => 'Apartment / Flat', 'villa' => 'Villa', 'land' => 'Plot / Land', 'commercial' => 'Commercial property', 'shop' => 'Shop'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label for="max_price">Max budget</label>
            <select id="max_price" name="max_price">
                <option value="">Any budget</option>
                @foreach ([5000000 => '₹50 lakh', 10000000 => '₹1 crore', 20000000 => '₹2 crore', 50000000 => '₹5 crore'] as $value => $label)
                    <option value="{{ $value }}" @selected((string) ($filters['max_price'] ?? '') === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label for="bedrooms">Bedrooms</label>
            <select id="bedrooms" name="bedrooms">
                <option value="">Any</option>
                @foreach ([1, 2, 3, 4] as $beds)
                    <option value="{{ $beds }}" @selected((string) ($filters['bedrooms'] ?? '') === (string) $beds)>{{ $beds }}+ beds</option>
                @endforeach
            </select>
        </div>
        <button class="filter-submit" type="submit">Apply filters <span aria-hidden="true">↗</span></button>
    </form>

    <div class="results-heading">
        <div><h2>{{ $properties->total() }} {{ Str::plural('place', $properties->total()) }} to explore</h2><p>Thoughtful spaces, ready for your next chapter.</p></div>
        @if (request()->query())
            <a class="clear-filters" href="{{ route('properties.index') }}">Clear filters <span aria-hidden="true">×</span></a>
        @endif
    </div>
    @if ($properties->count())
        <div class="property-grid">
            @foreach ($properties as $property)
                @include('properties.partials.card', ['property' => $property])
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $properties->links() }}</div>
    @else
        <div class="empty-results">
            <div class="empty-icon" aria-hidden="true">⌂</div>
            <h2>No places found just yet.</h2>
            <p>Try a nearby city, or clear a filter to see more of the places we’ve found.</p>
            <a class="button button-dark" href="{{ route('properties.index') }}">See all homes <span aria-hidden="true">↗</span></a>
        </div>
    @endif
</section>
@endsection
