<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Handle contact form submission.
     */
    public function submit(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'enquiry' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            ContactSubmission::create([
                'name' => $request->name,
                'enquiry' => $request->enquiry,
                'email' => $request->email,
                'phone' => $request->phone,
                'message' => $request->message,
            ]);
            return back()->with('success', 'Your message has been sent successfully! We will get back to you soon.');
        } catch (\Throwable $e) {
            Log::warning('Contact form submit failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to send message. Please try again.'])->withInput();
        }
    }
}
