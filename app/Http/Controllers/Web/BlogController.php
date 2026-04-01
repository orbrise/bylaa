<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BlogService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function __construct(
        protected BlogService $blogService
    ) {}

    public function index(Request $request): Response
    {
        return Inertia::render('web/BlogList', [
            'featuredPosts' => $this->blogService->featuredPosts(),
            'posts' => $this->blogService->listForWeb($request),
            'categories' => $this->blogService->activeCategories(),
            'filters' => $request->only(['category', 'search']),
        ]);
    }

    public function show(string $slug): Response
    {
        $post = $this->blogService->findPublishedBySlug($slug);

        return Inertia::render('web/BlogDetails', [
            'post' => $post,
            'relatedPosts' => $this->blogService->relatedPosts($post),
        ]);
    }
}
