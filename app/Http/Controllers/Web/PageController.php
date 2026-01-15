<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    /**
     * Display a static page by slug.
     */
    public function show(string $slug): Response
    {
        // Special handling for contact-us page
        if ($slug === 'contact-us') {
            return Inertia::render('web/ContactUs');
        }

        $page = Page::where('slug', $slug)
            ->where('is_active', true)
            ->where('is_published', true)
            ->firstOrFail();

        return Inertia::render('web/Page', [
            'page' => $page,
        ]);
    }
}
