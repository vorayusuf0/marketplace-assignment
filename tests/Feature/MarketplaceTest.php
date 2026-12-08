<?php

namespace Tests\Feature;

use App\MarketplaceUrl;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_seller_can_register_publish_and_find_a_service(): void
    {
        $this->get(route('listings.create'))->assertRedirect(route('login'));
        $this->post(route('register'), ['name' => 'New seller', 'email' => 'seller@example.com', 'password' => 'something-private', 'password_confirmation' => 'something-private'])->assertRedirect(route('listings.create'));
        $this->get(route('listings.create'))->assertOk();
        $data = ['type' => 'Service', 'name' => 'Guitar lessons', 'detail' => 'Weekly classes', 'category' => 'Services', 'subcategory' => 'Lessons', 'country' => 'India', 'state' => 'Karnataka', 'city' => 'Bengaluru', 'area' => 'Indiranagar', 'price' => '700.50'];
        $this->post(route('listings.store'), $data)->assertSessionHasNoErrors()->assertRedirect(url('/listings/1/guitar-lessons'));
        $listing = Listing::firstOrFail();
        $this->assertSame(auth()->id(), $listing->user_id);
        $this->post(route('logout'))->assertRedirect();
        foreach ([route('home'), route('category', 'services'), route('city', 'bengaluru'), route('city.category', ['bengaluru', 'services']), MarketplaceUrl::listing($listing)] as $url) {
            $this->get($url)->assertOk()->assertSee('Guitar lessons');
        }
        $this->get(route('city.category', ['mumbai', 'services']))->assertDontSee('Guitar lessons');
        $this->get(route('category', 'furniture'))->assertDontSee('Guitar lessons');
        $this->post(route('login'), ['email' => 'seller@example.com', 'password' => 'something-private'])->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_old_links_redirect_to_readable_urls_and_preserve_filters(): void
    {
        $listing = Listing::factory()->create(['city' => 'New Delhi', 'name' => 'Mirrorless Camera']);
        $this->get('/cities/New%20Delhi/categories/Electronics?type=Product&q=camera')
            ->assertMovedPermanently()->assertRedirect('/cities/new-delhi/categories/electronics/products?q=camera');
        $this->get('/listings/'.$listing->id)->assertMovedPermanently()->assertRedirect(MarketplaceUrl::listing($listing));
        $this->get('/cities/new-delhi/categories/electronics/products?q=camera')->assertOk()->assertSee('Mirrorless Camera')->assertDontSee('#listings');
        $this->get('/services')->assertOk()->assertDontSee('Mirrorless Camera');
        $this->get('/listings')->assertOk()->assertSee(MarketplaceUrl::listing($listing));
    }

    public function test_submission_requires_a_valid_category_and_matching_subcategory(): void
    {
        $this->post(route('listings.store'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->post(route('listings.store'), ['category' => 'Furniture', 'subcategory' => 'Cameras'])->assertSessionHasErrors(['subcategory', 'name', 'price']);
        $this->assertDatabaseCount('listings', 0);
    }

    public function test_uploaded_listing_photo_is_available_through_the_public_disk(): void
    {
        Storage::fake('public');
        $seller = User::factory()->create();
        $fields = Listing::factory()->make(['user_id' => $seller->id])->only(['type', 'name', 'detail', 'category', 'subcategory', 'country', 'state', 'city', 'area', 'price']);
        $photo = UploadedFile::fake()->createWithContent('camera.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jM1sAAAAASUVORK5CYII='));
        $this->actingAs($seller)->post(route('listings.store'), $fields + ['photo' => $photo])->assertSessionHasNoErrors();
        $listing = Listing::firstOrFail();
        Storage::disk('public')->assertExists(substr($listing->image, strlen('storage/')));
        $this->get(MarketplaceUrl::listing($listing))->assertSee(asset($listing->image));
    }

    public function test_search_and_price_sort_apply_to_the_filtered_city_feed(): void
    {
        $first = Listing::factory()->create(['name' => 'Camera compact', 'price' => 300]);
        $second = Listing::factory()->create(['name' => 'Camera deluxe', 'price' => 700]);
        Listing::factory()->create(['name' => 'Other camera', 'city' => 'Mumbai']);
        $this->get(route('city.category', ['bengaluru', 'electronics', 'q' => 'camera', 'sort' => 'high']))->assertOk()->assertSeeInOrder([$second->name, $first->name])->assertDontSee('Other camera');
    }
}
