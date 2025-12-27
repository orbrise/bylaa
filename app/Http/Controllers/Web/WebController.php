<?php

namespace App\Http\Controllers\Web;

use Inertia\Inertia;
use Inertia\Response;
use App\Http\Controllers\Controller;

class WebController extends Controller
{
    /**
     * Display the home page.
     */
    public function home(): Response
    {
        return Inertia::render('web/Home');
    }

    /**
     * Display the category page.
     */
    public function category(?string $slug = null): Response
    {
        return Inertia::render('web/Category', [
            'slug' => $slug,
        ]);
    }

    /**
     * Display the ad details page.
     */
    public function adDetails(int $id): Response
    {
        return Inertia::render('web/AdDetails', [
            'ad' => [
                'id' => $id,
                'title' => 'Iphone Airpod pro',
                'price' => '₹300',
                'location' => 'Boma 56989, India',
                'description' =>
                    'Powered by the Apple-designed H2 chip, AirPods Pro 3 feature a completely redesigned acoustic architecture that brings breathtaking, all-around-you audio to everything you listen to — from your pump-up playlist to your weekly FaceTime call with family.',
                'images' => ['/images/airpods.jpg', '/images/airpods-2.jpg'],
                'category' => 'Audio & Headphones',
                'condition' => 'Used',
                'adId' => '8117206522',
                'shipping' => '₹100',
                'postedAt' => 'just now',
                'seller' => [
                    'id' => '15559619',
                    'registeredDate' => '19/12/25',
                    'rating' => 0.0,
                    'followers' => 0,
                    'isOnline' => true,
                    'phone' => '+923***',
                ],
            ],
        ]);
    }

    /**
     * Display the my profile page.
     */
    public function myProfile(): Response
    {
        return Inertia::render('web/MyProfile');
    }

    /**
     * Display the post ad page.
     */
    public function postAd(): Response
    {
        return Inertia::render('web/PostAd');
    }
}

