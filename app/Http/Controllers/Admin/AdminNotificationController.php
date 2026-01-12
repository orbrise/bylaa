<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminNotificationController extends Controller
{
    /**
     * Display a listing of notifications.
     */
    public function index(Request $request): Response
    {
        $notifications = Notification::query()
            ->with('creator:id,name')
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            })
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($request->status, function ($query, $status) {
                if ($status === 'published') {
                    $query->where('is_published', true);
                } elseif ($status === 'draft') {
                    $query->where('is_published', false);
                } elseif ($status === 'scheduled') {
                    $query->where('is_published', true)
                        ->where('scheduled_at', '>', now());
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Notifications/Index', [
            'notifications' => $notifications,
            'filters' => $request->only(['search', 'type', 'status']),
        ]);
    }

    /**
     * Show the form for creating a new notification.
     */
    public function create(): Response
    {
        return Inertia::render('admin/Notifications/Create');
    }

    /**
     * Store a newly created notification.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'type' => ['required', 'in:info,success,warning,error,announcement'],
            'target_audience' => ['required', 'in:all,users,admins,custom'],
            'target_user_ids' => ['nullable', 'array'],
            'target_user_ids.*' => ['exists:users,id'],
            'is_published' => ['boolean'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        $validated['created_by'] = auth('admin')->id();

        // Set published_at if published and not scheduled
        if ($validated['is_published'] && empty($validated['scheduled_at'])) {
            $validated['published_at'] = now();
        }

        $notification = Notification::create($validated);

        return redirect()->route('admin.notifications.show', $notification)
            ->with('success', 'Notification created successfully.');
    }

    /**
     * Display the specified notification.
     */
    public function show(Notification $notification): Response
    {
        $notification->load('creator:id,name,email');

        return Inertia::render('admin/Notifications/Show', [
            'notification' => $notification,
        ]);
    }

    /**
     * Show the form for editing the specified notification.
     */
    public function edit(Notification $notification): Response
    {
        return Inertia::render('admin/Notifications/Edit', [
            'notification' => $notification,
        ]);
    }

    /**
     * Update the specified notification.
     */
    public function update(Request $request, Notification $notification)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'type' => ['required', 'in:info,success,warning,error,announcement'],
            'target_audience' => ['required', 'in:all,users,admins,custom'],
            'target_user_ids' => ['nullable', 'array'],
            'target_user_ids.*' => ['exists:users,id'],
            'is_published' => ['boolean'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        // Set published_at if published and not scheduled
        if ($validated['is_published'] && empty($validated['scheduled_at']) && !$notification->published_at) {
            $validated['published_at'] = now();
        }

        $notification->update($validated);

        return redirect()->route('admin.notifications.show', $notification)
            ->with('success', 'Notification updated successfully.');
    }

    /**
     * Remove the specified notification.
     */
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification deleted successfully.');
    }
}
