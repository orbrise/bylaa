<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\QueryCacheService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function __construct(
        protected QueryCacheService $queryCache,
    ) {}

    /**
     * Display a static page by slug.
     */
    public function show(Request $request): Response
    {
        $slug = (string) $request->route('slug');

        // Special handling for contact-us page (form + content from pages table)
        if ($slug === 'contact-us') {
            $pageData = $this->queryCache->remember(
                'page.show',
                ['slug' => 'contact-us'],
                null,
                function (): ?array {
                    $page = Page::where('slug', 'contact-us')
                        ->where('is_active', true)
                        ->first();

                    return $page
                        ? $page->only(['id', 'title', 'slug', 'content', 'excerpt', 'meta_title', 'meta_description', 'meta_keywords'])
                        : null;
                }
            );

            return Inertia::render('web/ContactUs', [
                'page' => $pageData,
            ]);
        }

        $pageData = $this->queryCache->remember(
            'page.show',
            ['slug' => $slug],
            null,
            function () use ($slug): array {
                $page = Page::where('slug', $slug)
                    ->where('is_active', true)
                    ->where('is_published', true)
                    ->firstOrFail();

                return $page->toArray();
            }
        );

        return Inertia::render('web/Page', [
            'page' => $pageData,
        ]);
    }
}
