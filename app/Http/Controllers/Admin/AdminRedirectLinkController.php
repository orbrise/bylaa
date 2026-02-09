<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RedirectLink;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminRedirectLinkController extends Controller
{
    /**
     * Display redirect links with pagination.
     */
    public function index(Request $request): Response
    {
        $perPage = (int) $request->get('per_page', 15);
        $perPage = in_array($perPage, [10, 15, 20, 50, 100], true) ? $perPage : 15;

        $links = RedirectLink::query()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return Inertia::render('admin/Settings/RedirectLinks', [
            'redirectLinks' => $links,
            'filters' => $request->only(['per_page']),
        ]);
    }

    /**
     * Store a new redirect link.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'link_from' => ['required', 'string', 'max:2048'],
            'link_to' => ['required', 'string', 'max:2048'],
            'is_direct' => ['nullable', 'boolean'],
        ]);

        RedirectLink::create([
            'link_from' => $validated['link_from'],
            'link_to' => $validated['link_to'],
            'is_direct' => $validated['is_direct'] ?? true,
        ]);

        return redirect()->route('admin.settings.redirect-links.index')
            ->with('success', 'Redirect link added successfully.');
    }

    /**
     * Update a redirect link.
     */
    public function update(Request $request, RedirectLink $redirectLink)
    {
        $validated = $request->validate([
            'link_from' => ['required', 'string', 'max:2048'],
            'link_to' => ['required', 'string', 'max:2048'],
            'is_direct' => ['nullable', 'boolean'],
        ]);

        $redirectLink->update([
            'link_from' => $validated['link_from'],
            'link_to' => $validated['link_to'],
            'is_direct' => $validated['is_direct'] ?? true,
        ]);

        return redirect()->back()->with('success', 'Redirect link updated successfully.');
    }

    /**
     * Delete a redirect link.
     */
    public function destroy(RedirectLink $redirectLink)
    {
        $redirectLink->delete();

        return redirect()->back()->with('success', 'Redirect link deleted successfully.');
    }
}
