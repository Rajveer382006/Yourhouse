<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $listings = [
            [
                'slug' => 'sunlit-villa-prahlad-nagar',
                'title' => 'Sunlit villa with a garden courtyard',
                'description' => 'A thoughtfully designed family home with generous natural light, a quiet garden courtyard and warm contemporary finishes. Set in one of Ahmedabad’s most loved residential neighbourhoods, close to everyday essentials and green spaces.',
                'type' => 'villa',
                'listing_type' => 'buy',
                'price' => 18500000,
                'location' => 'Prahlad Nagar, Ahmedabad',
                'address' => 'Shyamal Cross Road, Prahlad Nagar, Ahmedabad, Gujarat 380015',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area_sqft' => 2450,
                'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [
                    'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1600&q=85',
                ],
                'seller_name' => 'Aarav Shah',
                'seller_phone' => '+91 98765 43210',
                'featured' => true,
            ],
            [
                'slug' => 'quiet-corner-apartment-surat',
                'title' => 'A quiet corner apartment, made for slow mornings',
                'description' => 'An airy, move-in-ready apartment with a welcoming open-plan living area and leafy balcony views. Thoughtful storage and an easy connection to Surat’s cafés, schools and city centre make this a lovely place to settle in.',
                'type' => 'apartment',
                'listing_type' => 'buy',
                'price' => 7850000,
                'location' => 'Vesu, Surat',
                'address' => 'VIP Road, Vesu, Surat, Gujarat 395007',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area_sqft' => 1680,
                'image' => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [
                    'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=85',
                ],
                'seller_name' => 'Mira Desai',
                'seller_phone' => '+91 98250 12345',
                'featured' => true,
            ],
            [
                'slug' => 'courtyard-home-gandhinagar',
                'title' => 'The courtyard home on a tree-lined street',
                'description' => 'A welcoming independent home with a private courtyard, generous entertaining spaces and room for the whole family. A rare opportunity to enjoy a little more breathing room in a peaceful part of the capital.',
                'type' => 'house',
                'listing_type' => 'buy',
                'price' => 14200000,
                'location' => 'Sector 7, Gandhinagar',
                'address' => 'Sector 7, Gandhinagar, Gujarat 382007',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area_sqft' => 2200,
                'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [
                    'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1600&q=85',
                ],
                'seller_name' => 'Nisha Patel',
                'seller_phone' => '+91 98980 24680',
                'featured' => true,
            ],
            [
                'slug' => 'green-acre-thol-ahmedabad',
                'title' => 'A green acre with room to dream',
                'description' => 'A peaceful plot of land on the edge of Ahmedabad, offering a blank canvas for a future home, weekend retreat or garden. The plot is level and has easy road access.',
                'type' => 'land',
                'listing_type' => 'buy',
                'price' => 5200000,
                'location' => 'Thol, Ahmedabad',
                'address' => 'Thol Road, Thol, Ahmedabad, Gujarat 382115',
                'bedrooms' => null,
                'bathrooms' => null,
                'area_sqft' => 5400,
                'image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [
                    'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1600&q=85',
                ],
                'seller_name' => 'Devang Mehta',
                'seller_phone' => '+91 98240 99887',
                'featured' => false,
            ],
            [
                'slug' => 'riverside-apartment-vadodara',
                'title' => 'A little more room, a little more calm',
                'description' => 'A light-filled apartment with a generous living room, a practical floor plan and a balcony overlooking a quiet neighbourhood. An inviting rental home with convenient city connections.',
                'type' => 'apartment',
                'listing_type' => 'rent',
                'price' => 32000,
                'location' => 'Akota, Vadodara',
                'address' => 'Akota Garden Road, Akota, Vadodara, Gujarat 390020',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area_sqft' => 1450,
                'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [
                    'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=85',
                ],
                'seller_name' => 'Rohan Trivedi',
                'seller_phone' => '+91 99090 11223',
                'featured' => false,
            ],
            [
                'slug' => 'garden-villa-thaltej',
                'title' => 'A garden villa for the way you live',
                'description' => 'A relaxed, spacious villa with leafy outdoor space and lovely light throughout the day. Enjoy quiet evenings at home while staying within easy reach of everything Ahmedabad has to offer.',
                'type' => 'villa',
                'listing_type' => 'rent',
                'price' => 85000,
                'location' => 'Thaltej, Ahmedabad',
                'address' => 'Thaltej Shilaj Road, Thaltej, Ahmedabad, Gujarat 380059',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area_sqft' => 2800,
                'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85',
                'gallery' => [
                    'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1600&q=85',
                    'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1600&q=85',
                ],
                'seller_name' => 'Kavya Joshi',
                'seller_phone' => '+91 98190 22334',
                'featured' => false,
            ],
        ];

        foreach ($listings as $listing) {
            Property::updateOrCreate(['slug' => $listing['slug']], $listing);
        }
    }
}
