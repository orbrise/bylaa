<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BlogService;
use App\Services\QueryCacheService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function __construct(
        protected BlogService $blogService,
        protected QueryCacheService $queryCache,
    ) {}

    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->input('page', 1));
        $category = (string) $request->string('category');
        $search = trim((string) $request->string('search'));

        $payload = $this->queryCache->remember(
            'blog.list',
            [
                'page' => $page,
                'category' => $category,
                'search' => $search,
            ],
            null,
            function () use ($request): array {
                $posts = $this->blogService->listForWeb($request);

                return [
                    'featuredPosts' => $this->blogService->featuredPosts()->toArray(),
                    'posts' => [
                        'data' => $posts->items(),
                        'links' => $posts->linkCollection()->toArray(),
                        'meta' => [
                            'current_page' => $posts->currentPage(),
                            'from' => $posts->firstItem(),
                            'last_page' => $posts->lastPage(),
                            'per_page' => $posts->perPage(),
                            'to' => $posts->lastItem(),
                            'total' => $posts->total(),
                            'path' => $posts->path(),
                        ],
                    ],
                    'categories' => $this->blogService->activeCategories()->toArray(),
                ];
            }
        );

        return Inertia::render('web/blog/BlogList', [
            'featuredPosts' => $payload['featuredPosts'],
            'posts' => $payload['posts'],
            'categories' => $payload['categories'],
            'filters' => $request->only(['category', 'search']),
        ]);
    }

    public function show(Request $request): Response
    {
        $slug = (string) $request->route('slug');

        $payload = $this->queryCache->remember(
            'blog.show',
            ['slug' => $slug],
            null,
            function () use ($slug): array {
                $post = $this->blogService->findPublishedBySlug($slug);

                return [
                    'post' => $post->toArray(),
                    'relatedPosts' => $this->blogService->relatedPosts($post)->toArray(),
                ];
            }
        );

        return Inertia::render('web/blog/BlogDetails', [
            'post' => $payload['post'],
            'relatedPosts' => $payload['relatedPosts'],
        ]);
    }
}
