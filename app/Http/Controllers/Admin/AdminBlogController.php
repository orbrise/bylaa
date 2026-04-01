<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogPostRequest;
use App\Http\Requests\Admin\UpdateBlogPostRequest;
use App\Models\BlogPost;
use App\Services\AdminBlogService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

class AdminBlogController extends Controller
{
    public function __construct(
        protected AdminBlogService $adminBlogService
    ) {}

    public function index(Request $request): Response
    {
        return Inertia::render('admin/Blogs/Index', [
            'posts' => $this->adminBlogService->paginateForAdmin($request),
            'filters' => $request->only(['search', 'status', 'per_page']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/Blogs/Create', [
            'categories' => $this->adminBlogService->activeCategoriesForAdmin(),
            'tagOptions' => $this->adminBlogService->tagOptionsForAdmin(),
        ]);
    }

    public function store(StoreBlogPostRequest $request)
    {
        $attributes = $this->adminBlogService->attributesFromValidated(
            Arr::except($request->validated(), ['featured_image', 'tags'])
        );
        $post = $this->adminBlogService->createBlog(
            $attributes,
            $request->file('featured_image'),
            $request->validated('tags', [])
        );

        return redirect()->route('admin.blogs.show', $post)
            ->with('success', 'Blog post created successfully.');
    }

    public function show(BlogPost $blog_post): Response
    {
        $blog_post->loadMissing('category:id,name', 'tags:id,name');

        return Inertia::render('admin/Blogs/Show', [
            'post' => $blog_post,
        ]);
    }

    public function edit(BlogPost $blog_post): Response
    {
        $blog_post->loadMissing('category:id,name', 'tags:id,name');

        return Inertia::render('admin/Blogs/Edit', [
            'post' => $blog_post,
            'categories' => $this->adminBlogService->activeCategoriesForAdmin(),
            'tagOptions' => $this->adminBlogService->tagOptionsForAdmin(),
            'selectedTags' => $blog_post->tags->pluck('name')->values(),
        ]);
    }

    public function update(UpdateBlogPostRequest $request, BlogPost $blog_post)
    {
        $attributes = $this->adminBlogService->attributesFromValidated(
            Arr::except($request->validated(), ['featured_image', 'tags']),
            $blog_post->id
        );
        $this->adminBlogService->updateBlog(
            $blog_post,
            $attributes,
            $request->file('featured_image'),
            $request->validated('tags', [])
        );

        return redirect()->route('admin.blogs.show', $blog_post)
            ->with('success', 'Blog post updated successfully.');
    }

    /**
     * Toggle or set published (live) state from the blog list without a full edit form.
     */
    public function updatePublishStatus(Request $request, BlogPost $blog_post)
    {
        $validated = $request->validate([
            'is_published' => ['required', 'boolean'],
        ]);

        $blog_post->update($validated);

        return back();
    }

    public function destroy(BlogPost $blog_post)
    {
        $this->adminBlogService->deleteBlog($blog_post);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post deleted successfully.');
    }
}
