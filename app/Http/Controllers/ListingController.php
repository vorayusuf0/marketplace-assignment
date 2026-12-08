<?php

namespace App\Http\Controllers;

use App\MarketplaceUrl;
use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $category = $request->route('category');
        $city = $request->route('city');
        $filters = $request->validate(['q' => 'nullable|string|max:120', 'type' => ['nullable', Rule::in(['Product', 'Service'])], 'sort' => ['nullable', Rule::in(['latest', 'low', 'high'])]]);
        $citiesBySlug = Listing::distinct()->orderBy('city')->pluck('city')->groupBy(fn (string $name) => MarketplaceUrl::slug($name));
        $matchingCities = $city === null ? collect() : $citiesBySlug->get(MarketplaceUrl::slug($city), collect());
        if ($city !== null) {
            abort_if($matchingCities->isEmpty(), 404);
            $city = $matchingCities->first();
        }
        if ($category !== null) {
            $category = collect(array_keys(config('market')))->first(fn (string $label) => MarketplaceUrl::slug($label) === MarketplaceUrl::slug($category));
            abort_if($category === null, 404);
        }

        $feed = $request->route('feed') ?? match ($filters['type'] ?? null) {
            'Product' => 'products',
            'Service' => 'services',
            default => null,
        };
        if (($city !== null && $request->route('city') !== MarketplaceUrl::slug($city))
            || ($category !== null && $request->route('category') !== MarketplaceUrl::slug($category))
            || $request->has('type')) {
            return redirect()->to(MarketplaceUrl::browse($city, $category, $feed, $request->only('q', 'sort', 'page')), 301);
        }

        $query = Listing::query();
        if ($category) {
            $query->where('category', $category);
        }
        if ($city !== null) {
            $query->whereIn('city', $matchingCities);
        }
        if ($q = $filters['q'] ?? null) {
            $query->where(function ($builder) use ($q) {
                $builder->where('name', 'like', "%{$q}%")->orWhere('detail', 'like', "%{$q}%");
            });
        }
        if ($feed !== null) {
            $query->where('type', $feed === 'products' ? 'Product' : 'Service');
        }
        $sort = $filters['sort'] ?? 'latest';
        if ($sort !== 'latest') {
            $query->orderBy('price', $sort === 'low' ? 'asc' : 'desc');
        }
        $listings = $query->latest()->orderByDesc('id')->paginate(12)->withQueryString();
        $cities = $citiesBySlug->map->first();

        return view('market', compact('listings', 'cities', 'category', 'city', 'sort', 'feed'));
    }

    public function store(Request $request): RedirectResponse
    {
        $category = $request->input('category');
        $subcategories = is_string($category) ? config('market')[$category] ?? [] : [];
        $data = $request->validate([
            'type' => ['required', Rule::in(['Product', 'Service'])],
            'name' => 'required|string|max:150', 'detail' => 'required|string|max:10000',
            'category' => ['bail', 'required', 'string', Rule::in(array_keys(config('market')))],
            'subcategory' => ['bail', 'required', 'string', Rule::in($subcategories)],
            'country' => 'required|string|max:100', 'state' => 'required|string|max:100', 'city' => ['required', 'string', 'max:100', 'regex:/^[\pL\pM\pN][\pL\pM\pN .\x27-]*$/u'],
            'area' => 'required|string|max:100', 'price' => 'required|numeric|decimal:0,2|min:0|max:9999999999.99',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        $listing = new Listing(collect($data)->except('photo')->all());
        $listing->user()->associate($request->user());
        if ($photo = $request->file('photo')) {
            $listing->image = 'storage/'.$photo->store('listings', 'public');
        }
        $listing->save();

        return redirect()->to(MarketplaceUrl::listing($listing))->with('status', 'Your listing is live.');
    }

    public function show(Listing $listing, ?string $slug = null): View|RedirectResponse
    {
        if ($slug !== (MarketplaceUrl::slug($listing->name) ?: 'listing')) {
            return redirect()->to(MarketplaceUrl::listing($listing), 301);
        }

        return view('detail', compact('listing'));
    }
}
