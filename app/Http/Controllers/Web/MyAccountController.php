<?php

namespace App\Http\Controllers\Web;

use Inertia\Inertia;
use Inertia\Response;
use App\Http\Controllers\Controller;

class MyAccountController extends Controller
{
    /**
     * Display the my account page.
     */
    public function myAccount(): Response
    {
        return Inertia::render('web/MyAccount');
    }

    /**
     * Display the my ads page.
     */
    public function myAds(): Response
    {
        return Inertia::render('web/MyAds');
    }
}

