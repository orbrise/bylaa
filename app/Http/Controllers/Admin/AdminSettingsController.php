<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminSettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index(): Response
    {
        $countries = Country::orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'iso_code']);

        $countryId = Setting::get('country_id');
        $settings = [
            'country_id' => $countryId ? (string) $countryId : null,
            'currency' => Setting::get('currency', 'USD'),
            'phone' => Setting::get('phone'),
            'email' => Setting::get('email'),
            'address' => Setting::get('address'),
        ];

        $emailSettings = [
            'smtp_host' => Setting::get('smtp_host'),
            'smtp_port' => Setting::get('smtp_port'),
            'smtp_username' => Setting::get('smtp_username'),
            'smtp_password' => Setting::get('smtp_password'),
            'smtp_encryption' => Setting::get('smtp_encryption', 'tls'),
            'from_email' => Setting::get('from_email'),
            'from_name' => Setting::get('from_name'),
        ];

        return Inertia::render('admin/Settings/Index', [
            'countries' => $countries,
            'settings' => $settings,
            'emailSettings' => $emailSettings,
        ]);
    }

    /**
     * Update website settings.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'country_id' => ['nullable', 'string'],
            'currency' => ['required', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        // Convert empty string to null and validate country_id exists if provided
        $countryId = !empty($validated['country_id']) ? (int) $validated['country_id'] : null;
        if ($countryId && !Country::where('id', $countryId)->exists()) {
            return back()->withErrors(['country_id' => 'The selected country is invalid.']);
        }

        // Store settings - delete if null, otherwise set
        if ($countryId === null) {
            Setting::where('key', 'country_id')->delete();
        } else {
            Setting::set('country_id', (string) $countryId);
        }
        
        Setting::set('currency', $validated['currency']);
        
        if (empty($validated['phone'])) {
            Setting::where('key', 'phone')->delete();
        } else {
            Setting::set('phone', $validated['phone']);
        }
        
        if (empty($validated['email'])) {
            Setting::where('key', 'email')->delete();
        } else {
            Setting::set('email', $validated['email']);
        }
        
        if (empty($validated['address'])) {
            Setting::where('key', 'address')->delete();
        } else {
            Setting::set('address', $validated['address']);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully.');
    }

    /**
     * Update email settings.
     */
    public function updateEmail(Request $request)
    {
        $validated = $request->validate([
            'smtp_host' => ['nullable', 'string', 'max:255'],
            'smtp_port' => ['nullable', 'string', 'max:10'],
            'smtp_username' => ['nullable', 'string', 'max:255'],
            'smtp_password' => ['nullable', 'string', 'max:255'],
            'smtp_encryption' => ['nullable', 'string', 'in:tls,ssl'],
            'from_email' => ['nullable', 'email', 'max:255'],
            'from_name' => ['nullable', 'string', 'max:255'],
        ]);

        // Store email settings - delete if empty, otherwise set
        if (empty($validated['smtp_host'])) {
            Setting::where('key', 'smtp_host')->delete();
        } else {
            Setting::set('smtp_host', $validated['smtp_host']);
        }
        
        if (empty($validated['smtp_port'])) {
            Setting::where('key', 'smtp_port')->delete();
        } else {
            Setting::set('smtp_port', $validated['smtp_port']);
        }
        
        if (empty($validated['smtp_username'])) {
            Setting::where('key', 'smtp_username')->delete();
        } else {
            Setting::set('smtp_username', $validated['smtp_username']);
        }
        
        if (empty($validated['smtp_password'])) {
            Setting::where('key', 'smtp_password')->delete();
        } else {
            Setting::set('smtp_password', $validated['smtp_password']);
        }
        
        if (empty($validated['smtp_encryption'])) {
            Setting::where('key', 'smtp_encryption')->delete();
        } else {
            Setting::set('smtp_encryption', $validated['smtp_encryption']);
        }
        
        if (empty($validated['from_email'])) {
            Setting::where('key', 'from_email')->delete();
        } else {
            Setting::set('from_email', $validated['from_email']);
        }
        
        if (empty($validated['from_name'])) {
            Setting::where('key', 'from_name')->delete();
        } else {
            Setting::set('from_name', $validated['from_name']);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Email settings updated successfully.');
    }
}
