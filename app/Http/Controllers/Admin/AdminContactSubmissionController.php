<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminContactSubmissionController extends Controller
{
    /**
     * Display a listing of contact form submissions.
     */
    public function index(Request $request): Response
    {
        $submissions = ContactSubmission::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('enquiry', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/ContactSubmissions/Index', [
            'submissions' => $submissions,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Display the specified contact submission.
     */
    public function show(ContactSubmission $contactSubmission): Response
    {
        return Inertia::render('admin/ContactSubmissions/Show', [
            'submission' => $contactSubmission,
        ]);
    }
}
