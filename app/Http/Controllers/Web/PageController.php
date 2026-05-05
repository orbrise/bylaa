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
    public function show(Request $request): Response
    {
        $slug = (string) $request->route('slug');

        // Special handling for contact-us page (form + content from pages table)
        if ($slug === 'contact-us') {
            $page = Page::where('slug', 'contact-us')
                ->where('is_active', true)
                ->first();

            return Inertia::render('web/ContactUs', [
                'page' => $page ? $page->only(['id', 'title', 'slug', 'content', 'excerpt', 'meta_title', 'meta_description', 'meta_keywords']) : null,
            ]);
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
