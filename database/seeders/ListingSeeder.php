<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::firstOrCreate(['email' => 'sample-seller@example.invalid'], ['name' => 'Nearby demo seller', 'password' => Str::random(64)]);
        $items = [
            ['Digital camera with lens', 'Electronics', 'Cameras', 'Bengaluru', 'Indiranagar', 'Karnataka', 28500, 'camera', 'Compact camera with a camera strap and lens. Available for local inspection.'],
            ['Upholstered accent chair', 'Furniture', 'Chairs', 'Mumbai', 'Bandra West', 'Maharashtra', 6500, 'chair', 'A comfortable accent chair for a living room or reading corner.'],
            ['City bicycle', 'Vehicles', 'Bicycles', 'Pune', 'Kothrud', 'Maharashtra', 8200, 'bicycle', 'An easy-riding bicycle for everyday trips around town.'],
            ['Over-ear headphones', 'Electronics', 'Audio', 'Delhi', 'Saket', 'Delhi', 3900, 'headphones', 'Comfortable over-ear headphones with a padded headband.'],
            ['Beginner guitar lessons', 'Services', 'Lessons', 'Bengaluru', 'Koramangala', 'Karnataka', 650, 'guitar', 'One-hour guitar lessons covering chords, rhythm and your first songs. Price per session.'],
            ['Pre-owned car', 'Vehicles', 'Cars', 'Mumbai', 'Andheri', 'Maharashtra', 485000, 'car', 'Privately owned vehicle available to view locally.'],
            ['Everyday laptop', 'Electronics', 'Computers', 'Chennai', 'Adyar', 'Tamil Nadu', 32000, 'laptop', 'A laptop for everyday work and study. Includes charger.'],
            ['Living room sofa', 'Furniture', 'Sofas', 'Hyderabad', 'Jubilee Hills', 'Telangana', 14500, 'sofa', 'A roomy sofa for the living room. Local pickup available.'],
        ];
        foreach ($items as $index => [$name,$category,$subcategory,$city,$area,$state,$price,$photo,$detail]) {
            $listing = Listing::firstOrNew(['user_id' => $seller->id, 'name' => $name]);
            $listing->user()->associate($seller);
            $listing->fill(compact('category', 'subcategory', 'city', 'area', 'state', 'price', 'detail') + ['type' => $category === 'Services' ? 'Service' : 'Product', 'country' => 'India', 'image' => 'images/'.$photo.'.jpg']);
            if (! $listing->exists) {
                $listing->created_at = now()->subHours($index + 1);
            }
            $listing->save();
        }
    }
}
