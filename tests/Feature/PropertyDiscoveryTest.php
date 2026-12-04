<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PropertyDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_featured_homes_and_a_gujarati_headline(): void
    {
        Property::create($this->propertyAttributes([
            'slug' => 'prahlad-villa',
            'title' => 'A sunlit family villa',
            'location' => 'Prahlad Nagar, Ahmedabad',
            'featured' => true,
        ]));

        $this->get('/')
            ->assertOk()
            ->assertSee('તમારા મનનું')
            ->assertSee('A sunlit family villa');
    }

    public function test_about_page_explains_the_platform_and_is_reachable_from_navigation(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('Finding home should feel')
            ->assertSee('Search properties')
            ->assertSee('Contact us');
    }

    public function test_location_search_and_filters_return_matching_properties(): void
    {
        Property::create($this->propertyAttributes([
            'slug' => 'prahlad-villa',
            'title' => 'A sunlit family villa',
            'location' => 'Prahlad Nagar, Ahmedabad',
            'type' => 'villa',
            'listing_type' => 'buy',
            'price' => 18000000,
        ]));
        Property::create($this->propertyAttributes([
            'slug' => 'vesu-flat',
            'title' => 'A bright apartment',
            'location' => 'Vesu, Surat',
            'type' => 'apartment',
            'listing_type' => 'rent',
            'price' => 30000,
        ]));

        $this->get('/properties?q=Prahlad+Nagar&type=villa&listing_type=buy')
            ->assertOk()
            ->assertSee('A sunlit family villa')
            ->assertDontSee('A bright apartment');
    }

    public function test_search_shows_an_empty_state_when_nothing_matches(): void
    {
        $this->get('/properties?q=Nowhere')
            ->assertOk()
            ->assertSee('No places found just yet.')
            ->assertSee('See all homes');
    }

    public function test_property_detail_shows_description_and_a_working_contact_link(): void
    {
        Property::create($this->propertyAttributes([
            'slug' => 'prahlad-villa',
            'title' => 'A sunlit family villa',
            'description' => 'A welcoming home with room to grow.',
            'seller_phone' => '+91 98765 43210',
        ]));

        $this->get('/properties/prahlad-villa')
            ->assertOk()
            ->assertSee('A welcoming home with room to grow.')
            ->assertSee('₹1,00,00,000')
            ->assertSee('tel:+919876543210', false);
    }

    public function test_a_user_can_request_and_use_a_password_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'riya@example.com']);

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        });

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'another-strong-password',
            'password_confirmation' => 'another-strong-password',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('another-strong-password', $user->fresh()->password));
    }

    public function test_a_user_can_log_in_with_a_phone_number(): void
    {
        User::factory()->create([
            'phone' => '+919876543210',
            'password' => Hash::make('correct-horse'),
        ]);

        $this->post('/login', [
            'login' => '+919876543210',
            'password' => 'correct-horse',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
    }

    public function test_signup_creates_an_account_and_logs_the_user_in(): void
    {
        $this->post('/signup', [
            'name' => 'Riya Shah',
            'email' => 'riya@example.com',
            'phone' => '+919876543210',
            'password' => 'a-strong-password',
            'password_confirmation' => 'a-strong-password',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'riya@example.com', 'phone' => '+919876543210']);
    }

    private function propertyAttributes(array $overrides = []): array
    {
        return array_merge([
            'slug' => 'sample-place',
            'title' => 'A welcoming home',
            'description' => 'A thoughtfully designed place to call home.',
            'type' => 'house',
            'listing_type' => 'buy',
            'price' => 10000000,
            'location' => 'Ahmedabad, Gujarat',
            'address' => 'Ahmedabad, Gujarat 380001',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area_sqft' => 1800,
            'image' => 'https://example.com/home.jpg',
            'gallery' => ['https://example.com/home.jpg'],
            'seller_name' => 'Aarav Shah',
            'seller_phone' => '+91 98765 43210',
            'featured' => false,
        ], $overrides);
    }
}
