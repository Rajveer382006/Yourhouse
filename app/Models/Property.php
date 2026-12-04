<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Property extends Model
{
    protected $fillable = [
        'slug',
        'owner_id',
        'title',
        'description',
        'type',
        'listing_type',
        'price',
        'location',
        'address',
        'bedrooms',
        'bathrooms',
        'area_sqft',
        'area_size',
        'area_unit',
        'district',
        'city',
        'area',
        'village',
        'postal_code',
        'furnishing',
        'negotiable',
        'security_deposit',
        'image',
        'gallery',
        'seller_name',
        'seller_phone',
        'owner_email',
        'whatsapp_number',
        'contact_allowed',
        'display_phone',
        'display_address',
        'featured',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'featured' => 'boolean',
            'price' => 'integer',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'area_sqft' => 'integer',
            'area_size' => 'decimal:2',
            'negotiable' => 'boolean',
            'contact_allowed' => 'boolean',
            'display_phone' => 'boolean',
            'display_address' => 'boolean',
            'security_deposit' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->image);
    }

    public function getGalleryUrlsAttribute(): array
    {
        $images = $this->gallery ?: [$this->image];

        return array_map(fn (string $image): string => $this->resolveImageUrl($image), $images);
    }

    public function getAreaLabelAttribute(): string
    {
        $size = $this->area_size ?? $this->area_sqft;
        $unit = $this->area_size === null ? 'sq ft' : $this->area_unit;

        return number_format((float) $size, $size == (int) $size ? 0 : 2).' '.$unit;
    }

    public function getFormattedPriceAttribute(): string
    {
        $price = (string) $this->price;

        if (strlen($price) <= 3) {
            return '₹'.$price;
        }

        $lastThreeDigits = substr($price, -3);
        $remainingDigits = substr($price, 0, -3);

        return '₹'.(preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remainingDigits) ?? $remainingDigits).','.$lastThreeDigits;
    }

    public function scopeMatching(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, fn (Builder $builder, string $search) => $builder
                ->where(function (Builder $builder) use ($search) {
                    $builder->where('location', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%")
                        ->orWhere('area', 'like', "%{$search}%")
                        ->orWhere('village', 'like', "%{$search}%");
                }))
            ->when($filters['listing_type'] ?? null, fn (Builder $builder, string $type) => $builder->where('listing_type', $type))
            ->when($filters['type'] ?? null, fn (Builder $builder, string $type) => $builder->where('type', $type))
            ->when($filters['bedrooms'] ?? null, fn (Builder $builder, string $bedrooms) => $builder->where('bedrooms', '>=', $bedrooms))
            ->when($filters['max_price'] ?? null, fn (Builder $builder, string $price) => $builder->where('price', '<=', $price));
    }

    private function resolveImageUrl(string $image): string
    {
        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        return url('storage/'.$image);
    }
}
