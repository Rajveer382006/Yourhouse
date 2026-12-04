@extends('layouts.app')

@section('title', $property->title.' — Your House')

@section('content')
<section class="detail-shell section-shell">
    <a class="back-link" href="{{ route('properties.index') }}"><span aria-hidden="true">←</span> Back to homes</a>
    <div class="detail-heading">
        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span> {{ ucfirst($property->type) }} · {{ $property->listing_type === 'rent' ? 'For rent' : 'For sale' }}</div>
            <h1>{{ $property->title }}</h1>
            <p class="detail-location"><span aria-hidden="true">⌖</span> {{ $property->display_address ? $property->address : $property->location }}</p>
        </div>
        <div class="detail-price">{{ $property->formatted_price }}@if($property->listing_type === 'rent')<small> / month</small>@endif</div>
    </div>
    @php($images = $property->gallery_urls)
    <div class="detail-gallery" data-gallery>
        <div class="gallery-main"><img src="{{ $images[0] }}" alt="{{ $property->title }}" data-gallery-main></div>
        <div class="gallery-side">
            @foreach (array_slice($images, 1, 2) as $image)
                <button class="gallery-thumb" type="button" data-gallery-image="{{ $image }}" aria-label="Show another property photo"><img src="{{ $image }}" alt="More of {{ $property->title }}" loading="lazy"><span aria-hidden="true">↗</span></button>
            @endforeach
        </div>
    </div>
    <div class="detail-columns">
        <div class="detail-copy">
            <div class="spec-strip">
                @if($property->bedrooms)<div><strong>{{ $property->bedrooms }}</strong><span>Bedrooms</span></div>@endif
                @if($property->bathrooms)<div><strong>{{ $property->bathrooms }}</strong><span>Bathrooms</span></div>@endif
                <div><strong>{{ $property->area_label }}</strong><span>Property area</span></div>
                <div><strong>{{ ucfirst($property->type) }}</strong><span>Property type</span></div>
                @if($property->furnishing)<div><strong>{{ ucfirst(str_replace('-', ' ', $property->furnishing)) }}</strong><span>Furnishing</span></div>@endif
            </div>
            <h2>A place with a story to tell.</h2>
            <p>{{ $property->description }}</p>
            <h3>Location</h3>
            <p>{{ $property->location }}@if ($property->district), {{ $property->district }} district@endif@if ($property->village), {{ $property->village }}@endif</p>
            @if ($property->display_address && $property->postal_code)
                <p class="detail-postal">Postal code: {{ $property->postal_code }}</p>
            @endif
            @if ($property->negotiable)
                <p class="detail-postal">Price is negotiable.</p>
            @endif
            @if ($property->listing_type === 'rent' && $property->security_deposit)
                <p class="detail-postal">Security deposit: ₹{{ number_format($property->security_deposit) }}</p>
            @endif
        </div>
        <aside class="seller-card">
            <span class="seller-kicker">A friendly hello</span>
            <h3>{{ $property->seller_name }}</h3>
            <p>{{ $property->contact_allowed ? 'Interested in this place? Send the owner a message or use one of the contact options below.' : 'The owner is not accepting enquiries for this listing.' }}</p>
            @if ($property->contact_allowed)
                <a class="button button-dark seller-contact" href="{{ route('contact.create', ['property' => $property->slug]) }}">Contact owner <span aria-hidden="true">↗</span></a>
                @if ($property->display_phone)
                    <a class="seller-direct-contact" href="tel:{{ preg_replace('/[^0-9+]/', '', $property->seller_phone) }}">Call {{ $property->seller_name }} · {{ $property->seller_phone }}</a>
                @endif
                @if ($property->owner_email)
                    <a class="seller-direct-contact" href="mailto:{{ $property->owner_email }}">Email the owner</a>
                @endif
                @if ($property->whatsapp_number)
                    <a class="seller-direct-contact" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $property->whatsapp_number) }}" target="_blank" rel="noopener noreferrer">Message on WhatsApp ↗</a>
                @endif
            @else
                <span class="seller-unavailable">Contact is currently unavailable.</span>
            @endif
            <div class="seller-note"><span aria-hidden="true">✳</span> Your message is stored securely and sent to the appropriate contact inbox.</div>
        </aside>
    </div>
</section>
@if ($similarProperties->count())
    <section class="featured-section section-shell detail-similar">
        <div class="section-heading"><div><div class="eyebrow"><span class="eyebrow-line"></span> You might like</div><h2>A few more <em>good places.</em></h2></div><a class="text-link" href="{{ route('properties.index') }}">See all homes <span aria-hidden="true">↗</span></a></div>
        <div class="property-grid">@foreach ($similarProperties as $property)@include('properties.partials.card', ['property' => $property])@endforeach</div>
    </section>
@endif
@endsection
