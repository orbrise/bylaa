<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationEmailLog;
use App\Models\NotificationTemplate;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminNotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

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
    public function create(Request $request): Response
    {
        $activeChannels = $this->notificationService->getActiveChannels();
        $templates = NotificationTemplate::with('creator:id,name')
            ->latest()
            ->get(['id', 'name', 'title', 'message', 'created_by', 'created_at']);

        $initialTemplate = null;
        if ($templateId = $request->query('template')) {
            $t = NotificationTemplate::find($templateId);
            if ($t) {
                $initialTemplate = ['id' => $t->id, 'name' => $t->name, 'title' => $t->title, 'message' => $t->message];
            }
        }

        return Inertia::render('admin/Notifications/Create', [
            'activeChannels' => $activeChannels,
            'templates' => $templates,
            'initialTemplate' => $initialTemplate,
        ]);
    }

    /**
     * Send notification via selected channels.
     */
    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'channels' => ['required', 'array', 'min:1'],
            'channels.*' => ['in:email,sms,app'],
            'target_audience' => ['required', 'in:all,custom'],
            'target_user_ids' => ['nullable', 'array'],
            'target_user_ids.*' => ['integer', 'exists:users,id'],
            'target_user_input' => ['nullable', 'string'],
        ]);

        $targetUserIds = $validated['target_user_ids'] ?? [];
        if ($validated['target_audience'] === 'custom' && ! empty($validated['target_user_input'] ?? '')) {
            $input = trim($validated['target_user_input']);
            $parts = array_map('trim', explode(',', $input));
            $ids = array_filter(array_map('intval', $parts), fn ($id) => $id > 0);
            $emails = array_filter($parts, fn ($p) => filter_var($p, FILTER_VALIDATE_EMAIL));
            if (! empty($emails)) {
                $idsFromEmails = User::whereIn('email', $emails)->pluck('id')->toArray();
                $targetUserIds = array_unique(array_merge($targetUserIds, $idsFromEmails));
            } else {
                $targetUserIds = array_unique(array_merge($targetUserIds, $ids));
            }
        }

        $userIds = $this->notificationService->resolveRecipientIds(
            $validated['target_audience'],
            ! empty($targetUserIds) ? $targetUserIds : null
        );

        if (empty($userIds)) {
            return redirect()->route('admin.notifications.create')
                ->withInput()
                ->with('error', 'No recipients found. Please select "All Users" or enter valid user IDs/emails.');
        }

        $notification = Notification::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => 'announcement',
            'channels' => $validated['channels'],
            'target_audience' => $validated['target_audience'],
            'target_user_ids' => $targetUserIds ?: null,
            'is_published' => true,
            'published_at' => now(),
            'created_by' => auth('admin')->id(),
        ]);

        $results = $this->notificationService->send(
            $validated['channels'],
            $userIds,
            $validated['title'],
            $validated['message'],
            $notification->id
        );

        $totalSent = array_sum(array_column($results, 'sent'));
        $totalFailed = array_sum(array_column($results, 'failed'));

        $message = "Notification sent. {$totalSent} delivered";
        if ($totalFailed > 0) {
            $message .= ", {$totalFailed} failed";
        }
        $message .= '.';

        return redirect()->route('admin.notifications.index')
            ->with('success', $message);
    }

    /**
     * Display email logs.
     */
    public function emailLogs(Request $request): Response
    {
        $logs = NotificationEmailLog::query()
            ->with(['notification:id,title', 'user:id,name,email'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('sent_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('admin/Notifications/EmailLogs', [
            'logs' => $logs,
            'filters' => $request->only(['status']),
        ]);
    }

    /**
     * List templates.
     */
    public function templates(): Response
    {
        $templates = NotificationTemplate::with('creator:id,name')->latest()->paginate(15);

        return Inertia::render('admin/Notifications/Templates', [
            'templates' => $templates,
        ]);
    }

    /**
     * Get single template (for loading into form).
     */
    public function getTemplate(NotificationTemplate $template): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'id' => $template->id,
            'name' => $template->name,
            'title' => $template->title,
            'message' => $template->message,
        ]);
    }

    /**
     * Store template.
     */
    public function storeTemplate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $validated['created_by'] = auth('admin')->id();
        NotificationTemplate::create($validated);

        return redirect()->route('admin.notifications.create')
            ->with('success', 'Template saved successfully.');
    }

    /**
     * Update template.
     */
    public function updateTemplate(Request $request, NotificationTemplate $template): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $template->update($validated);

        return redirect()->route('admin.notifications.create')
            ->with('success', 'Template updated successfully.');
    }

    /**
     * Destroy template.
     */
    public function destroyTemplate(NotificationTemplate $template): RedirectResponse
    {
        $template->delete();

        return redirect()->route('admin.notifications.templates')
            ->with('success', 'Template deleted successfully.');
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
            'channels' => ['nullable', 'array'],
            'channels.*' => ['in:email,sms,app'],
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

        $recipientUsers = [];
        if ($notification->target_audience === 'custom' && ! empty($notification->target_user_ids)) {
            $recipientUsers = User::whereIn('id', $notification->target_user_ids)
                ->get(['id', 'name', 'email'])
                ->sortBy(fn ($u) => array_search($u->id, $notification->target_user_ids))
                ->values()
                ->all();
        }

        return Inertia::render('admin/Notifications/Show', [
            'notification' => $notification,
            'recipientUsers' => $recipientUsers,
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
            'channels' => ['nullable', 'array'],
            'channels.*' => ['in:email,sms,app'],
            'target_audience' => ['required', 'in:all,users,admins,custom'],
            'target_user_ids' => ['nullable', 'array'],
            'target_user_ids.*' => ['exists:users,id'],
            'is_published' => ['boolean'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        // Set published_at if published and not scheduled
        if ($validated['is_published'] && empty($validated['scheduled_at']) && ! $notification->published_at) {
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
