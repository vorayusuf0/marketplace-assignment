<?php

namespace App;

use App\Models\Listing;
use Illuminate\Support\Str;

class MarketplaceUrl
{
    public static function slug(string $label): string
    {
        return trim(preg_replace('/[^\pL\pM\pN]+/u', '-', Str::lower($label)), '-');
    }

    public static function browse(?string $city = null, ?string $category = null, ?string $feed = null, array $query = []): string
    {
        $parameters = [];
        if ($city !== null) {
            $parameters['city'] = self::slug($city);
        }
        if ($category !== null) {
            $parameters['category'] = self::slug($category);
        }
        if ($feed !== null && $feed !== '') {
            $parameters['feed'] = $feed;
        }

        $route = match (true) {
            isset($parameters['city'], $parameters['category']) => 'city.category',
            isset($parameters['city']) => 'city',
            isset($parameters['category']) => 'category',
            isset($parameters['feed']) => 'feed',
            default => 'listings.index',
        };

        return route($route, $parameters + $query);
    }

    public static function listing(Listing $listing): string
    {
        return route('listings.show', ['listing' => $listing, 'slug' => self::slug($listing->name) ?: 'listing']);
    }
}
