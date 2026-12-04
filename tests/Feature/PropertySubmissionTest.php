<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertySubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_submitted_property_is_persisted_searchable_and_keeps_its_photos(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();

        $response = $this->actingAs($owner)->post('/properties', $this->listingPayload([
            'photos' => [$this->photo('front.png'), $this->photo('kitchen.png')],
        ]));

        $property = Property::where('title', 'A bright family home')->firstOrFail();

        $response->assertRedirect(route('properties.show', $property));
        $this->assertSame($owner->id, $property->owner_id);
        $this->assertSame(1800, $property->area_sqft);
        $this->assertCount(2, $property->gallery);
        Storage::disk('public')->assertExists($property->gallery);

        $this->get('/properties?q=Kheda')
            ->assertOk()
            ->assertSee('A bright family home');
        $this->get(route('properties.show', $property))
            ->assertOk()
            ->assertSee('An inviting place for a growing family.')
            ->assertSee('Borsad, Anand')
            ->assertDontSee('Private street address')
            ->assertDontSee('tel:+919900000000', false);
    }

    public function test_submitting_a_listing_without_photos_is_rejected(): void
    {
        $this->from('/properties/create')
            ->post('/properties', $this->listingPayload(['photos' => []]))
            ->assertRedirect('/properties/create')
            ->assertSessionHasErrors('photos');

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_contact_messages_are_validated_persisted_and_sent_to_the_listing_owner(): void
    {
        Mail::fake();
        $property = Property::create($this->propertyAttributes([
            'slug' => 'anand-family-home',
            'owner_email' => 'owner@example.com',
        ]));

        $invalid = $this->contactPayload($property);
        $invalid['email'] = 'not-an-email';
        $this->post('/contact', $invalid)->assertSessionHasErrors('email');
        $this->assertDatabaseCount('contact_messages', 0);

        $this->post('/contact', $this->contactPayload($property))
            ->assertRedirect(route('contact.create', ['property' => $property->slug]))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', [
            'property_id' => $property->id,
            'email' => 'buyer@example.com',
            'subject' => 'Question about this home',
        ]);
        Mail::assertSent(ContactMessageReceived::class, fn (ContactMessageReceived $mail): bool => $mail->hasTo('owner@example.com'));
    }

    private function listingPayload(array $overrides = []): array
    {
        return array_merge([
            'photos' => [$this->photo('front.png')],
            'title' => 'A bright family home',
            'type' => 'house',
            'listing_type' => 'buy',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area_size' => 200,
            'area_unit' => 'sq yd',
            'furnishing' => 'semi-furnished',
            'description' => 'An inviting place for a growing family.',
            'city' => 'Anand',
            'district' => 'Kheda',
            'area' => 'Borsad',
            'village' => '',
            'full_address' => 'Private street address',
            'postal_code' => '',
            'price' => 12500000,
            'negotiable' => '0',
            'security_deposit' => '',
            'owner_full_name' => 'Listing Owner',
            'phone' => '+91 99000 00000',
            'owner_email' => '',
            'whatsapp_number' => '',
            'contact_allowed' => '1',
            'display_phone' => '0',
            'display_address' => '0',
        ], $overrides);
    }

    private function contactPayload(Property $property): array
    {
        return [
            'property_id' => $property->id,
            'name' => 'Potential Buyer',
            'email' => 'buyer@example.com',
            'phone' => '',
            'subject' => 'Question about this home',
            'message' => 'Could I arrange a time to see the property?',
        ];
    }

    private function photo(string $name): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');

        return UploadedFile::fake()->createWithContent($name, $content);
    }

    private function propertyAttributes(array $overrides = []): array
    {
        return array_merge([
            'slug' => 'sample-listing',
            'title' => 'Sample home',
            'description' => 'A thoughtful home ready for a new owner.',
            'type' => 'house',
            'listing_type' => 'buy',
            'price' => 10000000,
            'location' => 'Borsad, Anand',
            'address' => 'Borsad, Anand',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area_sqft' => 1800,
            'image' => 'https://example.com/home.jpg',
            'gallery' => ['https://example.com/home.jpg'],
            'seller_name' => 'Listing Owner',
            'seller_phone' => '+91 99000 00000',
            'featured' => false,
        ], $overrides);
    }
}
