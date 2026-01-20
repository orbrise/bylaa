<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Package;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PackageController extends Controller
{
    /**
     * Display packages page with ad information.
     */
    public function index(Request $request): Response
    {
        $adId = $request->query('adId');
        $ad = null;
        if ($adId) {
            $ad = Ad::with(['category', 'images' => function ($query) {
                $query->orderBy('is_primary', 'desc')->orderBy('sort_order');
            }])->find($adId);
        }

        // Get promotion packages (recommended + active) - show on top
        $promotionPackages = Package::promotion()
            ->active()
            ->recommended()
            ->with(['simplePackages:id,slug,title', 'country:id,name'])
            ->orderBy('sort_order', 'desc')
            ->orderBy('title')
            ->get()
            ->map(function ($package) {
                // Calculate total price from included simple packages (cut price)
                $totalPrice = 0;
                $currency = 'PKR';
                foreach ($package->simplePackages as $sp) {
                    if ($sp->pivot->package_option_id) {
                        $selectedOption = \App\Models\PackageOption::find($sp->pivot->package_option_id);
                        if ($selectedOption) {
                            $totalPrice += $selectedOption->price;
                            $currency = $selectedOption->currency;
                        }
                    }
                }
                
                return [
                    'id' => $package->id,
                    'type' => $package->type,
                    'slug' => $package->slug,
                    'title' => $package->title,
                    'short_description' => $package->short_description,
                    'description' => $package->description,
                    'is_ribbon' => $package->is_ribbon,
                    'ribbon_color' => $package->ribbon_color,
                    'status' => $package->status,
                    'sort_order' => $package->sort_order,
                    'recommended' => $package->recommended,
                    'country' => $package->country,
                    'price' => $package->price ?? $totalPrice, // Promotion price (actual/discounted price)
                    'currency' => $package->currency ?? $currency,
                    'original_price' => $totalPrice, // Total of all included simple packages (cut price)
                    'cut_price' => $totalPrice, // Alias for original_price (cut price)
                    'promotion_price' => $package->price ?? $totalPrice, // Actual promotion price
                    'has_discount' => $package->price !== null && $package->price < $totalPrice && $totalPrice > 0,
                    'discount_amount' => $package->price !== null && $package->price < $totalPrice ? ($totalPrice - $package->price) : 0,
                    'simple_packages' => $package->simplePackages->map(function ($sp) {
                        $selectedOption = null;
                        if ($sp->pivot->package_option_id) {
                            $selectedOption = \App\Models\PackageOption::find($sp->pivot->package_option_id);
                        }
                        
                        return [
                            'id' => $sp->id,
                            'slug' => $sp->slug,
                            'title' => $sp->title,
                            'icon' => $sp->icon,
                            'selected_option' => $selectedOption ? [
                                'id' => $selectedOption->id,
                                'duration_value' => $selectedOption->duration_value,
                                'duration_type' => $selectedOption->duration_type,
                                'duration_in_days' => $selectedOption->duration_in_days,
                                'formatted_duration' => $selectedOption->formatted_duration,
                                'price' => $selectedOption->price,
                                'currency' => $selectedOption->currency,
                                'formatted_price' => $selectedOption->formatted_price,
                            ] : null,
                        ];
                    }),
                ];
            });

        // Get 3 simple packages (active + recommended) - show below
        $simplePackages = Package::simple()
            ->active()
            ->recommended()
            ->with(['options', 'country:id,name'])
            ->orderBy('sort_order', 'desc')
            ->orderBy('title')
            ->limit(3)
            ->get()
            ->map(function ($package) {
                return [
                    'id' => $package->id,
                    'type' => $package->type,
                    'slug' => $package->slug,
                    'title' => $package->title,
                    'icon' => $package->icon,
                    'short_description' => $package->short_description,
                    'description' => $package->description,
                    'is_ribbon' => $package->is_ribbon,
                    'ribbon_color' => $package->ribbon_color,
                    'status' => $package->status,
                    'sort_order' => $package->sort_order,
                    'recommended' => $package->recommended,
                    'country' => $package->country,
                    'options' => $package->options->map(function ($option) {
                        return [
                            'id' => $option->id,
                            'duration_value' => $option->duration_value,
                            'duration_type' => $option->duration_type,
                            'duration_in_days' => $option->duration_in_days,
                            'formatted_duration' => $option->formatted_duration,
                            'price' => $option->price,
                            'currency' => $option->currency,
                            'formatted_price' => $option->formatted_price,
                        ];
                    }),
                ];
            });

        // Get boost packages (type = 2) - active (recommended is optional)
        $boostPackages = Package::boost()
            ->active()
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($package) {
                return [
                    'id' => $package->id,
                    'type' => $package->type,
                    'slug' => $package->slug,
                    'title' => $package->title,
                    'icon' => $package->icon,
                    'short_description' => $package->short_description,
                    'description' => $package->description,
                    'is_ribbon' => $package->is_ribbon,
                    'ribbon_color' => $package->ribbon_color,
                    'status' => $package->status,
                    'sort_order' => $package->sort_order,
                    'recommended' => $package->recommended,
                    'price' => $package->price,
                    'currency' => $package->currency ?? 'PKR',
                ];
            });

        // Combine: promotion packages first, then simple packages
        $packages = $promotionPackages->merge($simplePackages);

        return Inertia::render('web/Packages', [
            'ad' => $ad,
            'packages' => $packages,
            'boostPackages' => $boostPackages,
        ]);
    }
}
