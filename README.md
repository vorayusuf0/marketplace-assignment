# Nearby Marketplace

Nearby is a Laravel classifieds application built by **Yusuf Vora**. A seller can publish a product or service, and visitors can find it by city and category as soon as it is published.

**Contact** · [vorayusuf0@gmail.com](mailto:vorayusuf0@gmail.com) · 8866413118

## Run locally

Use PHP 8.3 or later with PDO SQLite and Composer 2. Run these commands from a fresh copy of the project. The marketplace serves its CSS and images directly from the public directory.

```sh
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open the address printed by Artisan, usually [localhost on port 8000](http://127.0.0.1:8000). The example environment selects SQLite. Seeding creates eight sample listings. The storage link makes uploaded photos visible on listing cards and detail pages.

## Try the assignment

1. Select **Post a listing**, then **Create an account**. Register with your own test email and password.
2. Choose **Product** or **Service**. Enter a name and details, pick a category and its subcategory, then enter country, state, city, area and price in rupees. You can attach a JPEG, PNG or WebP photo up to 5 MB.
3. Select **Publish listing**. The public detail page displays the listing, seller and location.
4. Log out and open **Marketplace**. Choose the city and category you posted under, or search by name. Use the Products and Services tabs or sort by price to narrow the results.

## Public pages

| Page | Example path |
| --- | --- |
| All listings | `/listings` |
| Products or services | `/products`, `/services` |
| Category | `/categories/electronics` |
| City | `/cities/bengaluru` |
| City and category | `/cities/bengaluru/categories/electronics` |
| Listing detail | `/listings/{id}/{title-slug}` |

## Implementation and verification

Laravel 13 handles routing, session authentication and validation. Each listing belongs to the signed-in seller. The server validates the category and subcategory together, checks the price and optional image, then saves the record with Eloquent. Blade renders the public feed and detail pages. The detail URL includes the record ID so two sellers can use the same title.

[Routes](routes/web.php) · [Listing controller](app/Http/Controllers/ListingController.php) · [Category definitions](config/market.php) · [Marketplace feature tests](tests/Feature/MarketplaceTest.php)

```sh
php artisan test --compact
```

The automated tests use an in-memory SQLite database. They cover account registration, publication, photo storage, city and category filtering, search and price sorting.
