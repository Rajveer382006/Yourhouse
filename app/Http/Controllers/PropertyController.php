<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PropertyController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'featuredProperties' => Property::where('featured', true)->latest()->take(3)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'listing_type' => ['nullable', 'in:buy,rent'],
            'type' => ['nullable', 'in:house,apartment,land,villa,commercial,shop'],
            'bedrooms' => ['nullable', 'integer', 'min:1', 'max:10'],
            'max_price' => ['nullable', 'integer', 'min:1'],
        ]);

        $properties = Property::matching($filters)
            ->orderByDesc('featured')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('properties.index', compact('properties', 'filters'));
    }

    public function create(): View
    {
        return view('properties.create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $residentialTypes = 'house,apartment,villa';
        $validated = $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:8'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'title' => ['required', 'string', 'max:140'],
            'type' => ['required', 'in:house,apartment,villa,land,commercial,shop'],
            'listing_type' => ['required', 'in:buy,rent'],
            'bedrooms' => ["required_if:type,{$residentialTypes}", 'nullable', 'integer', 'min:1', 'max:30'],
            'bathrooms' => ["required_if:type,{$residentialTypes}", 'nullable', 'integer', 'min:1', 'max:30'],
            'area_size' => ['required', 'numeric', 'gt:0', 'max:10000000'],
            'area_unit' => ['required', 'in:sq ft,sq yd,sq m'],
            'furnishing' => ["required_if:type,{$residentialTypes}", 'nullable', 'in:furnished,semi-furnished,unfurnished'],
            'description' => ['required', 'string', 'min:30', 'max:5000'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:120'],
            'village' => ['nullable', 'string', 'max:100'],
            'full_address' => ['required', 'string', 'max:500'],
            'postal_code' => ['nullable', 'string', 'max:12'],
            'price' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'negotiable' => ['required', 'boolean'],
            'security_deposit' => ['nullable', 'integer', 'min:0', 'max:999999999999'],
            'owner_full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'owner_email' => ['nullable', 'email', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'min:7', 'max:25'],
            'contact_allowed' => ['required', 'boolean'],
            'display_phone' => ['required', 'boolean'],
            'display_address' => ['required', 'boolean'],
        ]);

        $storedImages = [];

        try {
            foreach ($validated['photos'] as $photo) {
                $path = $photo->store('properties', 'public');

                if ($path === false) {
                    throw new RuntimeException('A property image could not be saved.');
                }

                $storedImages[] = $path;
            }

            $areaMultipliers = [
                'sq ft' => 1,
                'sq yd' => 9,
                'sq m' => 10.7639,
            ];
            $areaInSquareFeet = (int) round($validated['area_size'] * $areaMultipliers[$validated['area_unit']]);
            $location = implode(', ', array_filter([$validated['area'], $validated['city']]));
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug.'-'.Str::lower(Str::random(6));

            $property = DB::transaction(fn (): Property => Property::create([
                'slug' => $slug,
                'owner_id' => $request->user()?->id,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'type' => $validated['type'],
                'listing_type' => $validated['listing_type'],
                'price' => $validated['price'],
                'location' => $location,
                'address' => $validated['full_address'],
                'bedrooms' => $validated['bedrooms'] ?? null,
                'bathrooms' => $validated['bathrooms'] ?? null,
                'area_sqft' => $areaInSquareFeet,
                'area_size' => $validated['area_size'],
                'area_unit' => $validated['area_unit'],
                'district' => $validated['district'],
                'city' => $validated['city'],
                'area' => $validated['area'],
                'village' => $validated['village'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'furnishing' => $validated['furnishing'] ?? null,
                'negotiable' => (bool) $validated['negotiable'],
                'security_deposit' => $validated['security_deposit'] ?? null,
                'image' => $storedImages[0],
                'gallery' => $storedImages,
                'seller_name' => $validated['owner_full_name'],
                'seller_phone' => $validated['phone'],
                'owner_email' => $validated['owner_email'] ?? null,
                'whatsapp_number' => $validated['whatsapp_number'] ?? null,
                'contact_allowed' => (bool) $validated['contact_allowed'],
                'display_phone' => (bool) $validated['display_phone'],
                'display_address' => (bool) $validated['display_address'],
                'featured' => false,
            ]));
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedImages);
            throw $exception;
        }

        $message = 'Your property has been submitted and is now visible in search.';

        if ($request->expectsJson()) {
            return response()->json([
                'redirect' => route('properties.show', $property),
                'message' => $message,
            ], 201);
        }

        return redirect()->route('properties.show', $property)->with('status', $message);
    }

    public function show(Property $property): View
    {
        $similarProperties = Property::where('id', '!=', $property->id)
            ->where('type', $property->type)
            ->latest()
            ->take(3)
            ->get();

        return view('properties.show', compact('property', 'similarProperties'));
    }
}
