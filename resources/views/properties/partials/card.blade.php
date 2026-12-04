<article class="property-card">
    <a class="card-image-link" href="{{ route('properties.show', $property) }}" aria-label="View {{ $property->title }}">
        <img class="card-image" src="{{ $property->image_url }}" alt="{{ $property->title }}" loading="lazy">
        <span class="card-badge">{{ $property->listing_type === 'rent' ? 'FOR RENT' : 'FOR SALE' }}</span>
        <span class="card-image-arrow" aria-hidden="true">↗</span>
    </a>
    <div class="card-content">
        @php($typeLabels = ['apartment' => 'Apartment / Flat', 'land' => 'Plot / Land', 'commercial' => 'Commercial', 'shop' => 'Shop'])
        <div class="card-topline"><span>{{ $typeLabels[$property->type] ?? ucfirst($property->type) }}</span><span>{{ $property->area_label }}</span></div>
        <h3><a href="{{ route('properties.show', $property) }}">{{ $property->title }}</a></h3>
        <p class="card-location"><span aria-hidden="true">⌖</span> {{ $property->location }}</p>
        <div class="card-bottom">
            <div class="card-price">{{ $property->formatted_price }}<small>{{ $property->listing_type === 'rent' ? ' / month' : '' }}</small></div>
            @if ($property->bedrooms)
                <div class="card-specs">{{ $property->bedrooms }} bed <span>·</span> {{ $property->bathrooms }} bath</div>
            @else
                <div class="card-specs">Open plot</div>
            @endif
        </div>
    </div>
</article>
