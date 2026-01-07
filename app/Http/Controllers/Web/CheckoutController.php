<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    /**
     * Display the shopping cart page.
     */
    public function cart(): Response
    {
        // Sample cart data - replace with actual cart logic
        $cartItems = [
            [
                'id' => 1,
                'title' => 'Bylaa Account',
                'description' => 'Premium Account for 6 months (United Arab Emirates)',
                'price' => 47.70,
                'currency' => 'AED',
                'icon' => 'premium',
            ],
        ];

        $total = collect($cartItems)->sum('price');

        return Inertia::render('web/Cart', [
            'cartItems' => $cartItems,
            'total' => $total,
            'currency' => 'AED',
        ]);
    }

    /**
     * Display the checkout page.
     */
    public function checkout(): Response
    {
        // Get cart items (sample data for now)
        $cartItems = [
            [
                'id' => 1,
                'title' => 'Bylaa Account',
                'description' => 'Premium Account for 6 months (United Arab Emirates)',
                'price' => 47.70,
            ],
        ];

        $total = collect($cartItems)->sum('price');

        // Get Emirates (States for UAE)
        $emirates = \App\Models\State::whereHas('country', function ($query) {
            $query->where('iso_code', 'AE');
        })->orderBy('sort_order')->get()->map(function ($state) {
            return [
                'id' => $state->id,
                'name' => $state->name,
                'iso_code' => $state->iso_code,
            ];
        });

        // Get Countries
        $countries = \App\Models\Country::orderBy('sort_order')->get()->map(function ($country) {
            return [
                'id' => $country->id,
                'name' => $country->name,
                'iso_code' => $country->iso_code,
            ];
        });

        // Get existing addresses for authenticated user (sample for now)
        $existingAddresses = [];
        if (Auth::check()) {
            // TODO: Implement actual address fetching from database
            $existingAddresses = [
                [
                    'id' => 1,
                    'company' => 'Ryzen',
                    'firstName' => 'Omer',
                    'lastName' => 'Khalid',
                    'street' => '65 h street',
                    'postcode' => '67754',
                    'city' => 'dubai',
                    'emirate' => 'Dubai',
                    'country' => 'United Arab Emirates',
                ],
            ];
        }

        return Inertia::render('web/Checkout', [
            'cartItems' => $cartItems,
            'total' => $total,
            'currency' => 'AED',
            'emirates' => $emirates,
            'countries' => $countries,
            'existingAddresses' => $existingAddresses,
        ]);
    }
}

