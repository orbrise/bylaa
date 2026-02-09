<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blacklist;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminBlacklistController extends Controller
{
    /**
     * Display blacklist entries with filters and pagination.
     */
    public function index(Request $request): Response
    {
        $perPage = (int) $request->get('per_page', 25);
        $perPage = in_array($perPage, [10, 15, 25, 50, 100], true) ? $perPage : 25;

        $query = Blacklist::query()->orderBy('type')->orderBy('entry');

        if ($request->filled('type')) {
            $query->where('type', $request->get('type'));
        }
        if ($request->filled('entry')) {
            $query->where('entry', 'like', '%' . $request->get('entry') . '%');
        }

        $blacklists = $query->paginate($perPage)->withQueryString();

        return Inertia::render('admin/Settings/Blacklists/Index', [
            'blacklists' => $blacklists,
            'filters' => $request->only(['type', 'entry', 'per_page']),
            'types' => Blacklist::types(),
        ]);
    }

    /**
     * Show the form for creating a new blacklist entry.
     */
    public function create(): Response
    {
        return Inertia::render('admin/Settings/Blacklists/Form', [
            'blacklist' => null,
            'types' => Blacklist::types(),
        ]);
    }

    /**
     * Store a newly created blacklist entry.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:domain,email,phone,ip,word'],
            'entry' => ['required', 'string', 'max:512'],
        ]);

        Blacklist::create([
            'type' => $validated['type'],
            'entry' => trim($validated['entry']),
        ]);

        return redirect()->route('admin.settings.blacklists.index')
            ->with('success', 'Blacklist entry added successfully.');
    }

    /**
     * Show the form for editing the specified blacklist entry.
     */
    public function edit(Blacklist $blacklist): Response
    {
        return Inertia::render('admin/Settings/Blacklists/Form', [
            'blacklist' => $blacklist,
            'types' => Blacklist::types(),
        ]);
    }

    /**
     * Update the specified blacklist entry.
     */
    public function update(Request $request, Blacklist $blacklist)
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:domain,email,phone,ip,word'],
            'entry' => ['required', 'string', 'max:512'],
        ]);

        $blacklist->update([
            'type' => $validated['type'],
            'entry' => trim($validated['entry']),
        ]);

        return redirect()->route('admin.settings.blacklists.index')
            ->with('success', 'Blacklist entry updated successfully.');
    }

    /**
     * Remove the specified blacklist entry.
     */
    public function destroy(Blacklist $blacklist)
    {
        $blacklist->delete();

        return redirect()->back()->with('success', 'Blacklist entry deleted successfully.');
    }

    /**
     * Bulk delete selected blacklist entries.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:blacklists,id'],
        ]);

        Blacklist::whereIn('id', $validated['ids'])->delete();

        return redirect()->back()->with('success', count($validated['ids']) . ' entry(ies) deleted successfully.');
    }
}
