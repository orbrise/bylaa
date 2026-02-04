<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\SettingsHelper;
use App\Models\Country;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class AdminSettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index(): Response|RedirectResponse
    {
        try {
            $countries = Country::orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'iso_code']);
            $countryId = SettingsHelper::get('country_id');
            $settings = [
                'country_id' => $countryId ? (string) $countryId : null,
                'currency' => SettingsHelper::get('currency', 'PKR'),
                'phone' => SettingsHelper::get('phone'),
                'email' => SettingsHelper::get('email'),
                'address' => SettingsHelper::get('address'),
                'footer_message' => SettingsHelper::get('footer_message'),
            ];
            $emailSettings = [
                'smtp_host' => SettingsHelper::get('smtp_host'),
                'smtp_port' => SettingsHelper::get('smtp_port'),
                'smtp_username' => SettingsHelper::get('smtp_username'),
                'smtp_password' => SettingsHelper::get('smtp_password'),
                'smtp_encryption' => SettingsHelper::get('smtp_encryption', 'tls'),
                'from_email' => SettingsHelper::get('from_email'),
                'from_name' => SettingsHelper::get('from_name'),
            ];
            $paymentMethods = SettingsHelper::get('payment_methods', []);
            if (! is_array($paymentMethods)) {
                $paymentMethods = [];
            }
            $currencies = config('currencies.currencies', []);
            return Inertia::render('admin/Settings/Index', [
                'countries' => $countries,
                'settings' => $settings,
                'emailSettings' => $emailSettings,
                'paymentMethods' => $paymentMethods,
                'currencies' => $currencies,
            ]);
        } catch (\Throwable $e) {
            Log::error('Admin settings index failed: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')->withErrors(['settings' => 'Failed to load settings.']);
        }
    }

    /**
     * Update website settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'country_id' => ['nullable', 'string'],
            'currency' => ['required', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'footer_message' => ['nullable', 'string', 'max:2000'],
        ]);
        try {
            $countryId = ! empty($validated['country_id']) ? (int) $validated['country_id'] : null;
            if ($countryId && ! Country::where('id', $countryId)->exists()) {
                return back()->withErrors(['country_id' => 'The selected country is invalid.']);
            }
            if ($countryId === null) {
                SettingsHelper::delete('country_id');
            } else {
                SettingsHelper::set('country_id', (string) $countryId);
            }
            SettingsHelper::set('currency', $validated['currency']);
            if (empty($validated['phone'])) {
                SettingsHelper::delete('phone');
            } else {
                SettingsHelper::set('phone', $validated['phone']);
            }
            if (empty($validated['email'])) {
                SettingsHelper::delete('email');
            } else {
                SettingsHelper::set('email', $validated['email']);
            }
            if (empty($validated['address'])) {
                SettingsHelper::delete('address');
            } else {
                SettingsHelper::set('address', $validated['address']);
            }
            if (empty($validated['footer_message'])) {
                SettingsHelper::delete('footer_message');
            } else {
                SettingsHelper::set('footer_message', $validated['footer_message']);
            }
            return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
        } catch (\Throwable $e) {
            Log::warning('Admin settings update failed: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update email settings.
     */
    public function updateEmail(Request $request): RedirectResponse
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
        try {
            if (empty($validated['smtp_host'])) {
                SettingsHelper::delete('smtp_host');
            } else {
                SettingsHelper::set('smtp_host', $validated['smtp_host']);
            }
            if (empty($validated['smtp_port'])) {
                SettingsHelper::delete('smtp_port');
            } else {
                SettingsHelper::set('smtp_port', $validated['smtp_port']);
            }
            if (empty($validated['smtp_username'])) {
                SettingsHelper::delete('smtp_username');
            } else {
                SettingsHelper::set('smtp_username', $validated['smtp_username']);
            }
            if (empty($validated['smtp_password'])) {
                SettingsHelper::delete('smtp_password');
            } else {
                SettingsHelper::set('smtp_password', $validated['smtp_password']);
            }
            if (empty($validated['smtp_encryption'])) {
                SettingsHelper::delete('smtp_encryption');
            } else {
                SettingsHelper::set('smtp_encryption', $validated['smtp_encryption']);
            }
            if (empty($validated['from_email'])) {
                SettingsHelper::delete('from_email');
            } else {
                SettingsHelper::set('from_email', $validated['from_email']);
            }
            if (empty($validated['from_name'])) {
                SettingsHelper::delete('from_name');
            } else {
                SettingsHelper::set('from_name', $validated['from_name']);
            }
            return redirect()->route('admin.settings.index')->with('success', 'Email settings updated successfully.');
        } catch (\Throwable $e) {
            Log::warning('Admin settings update email failed: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update payment methods settings.
     */
    public function updatePaymentMethods(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payment_methods' => ['nullable', 'array'],
            'payment_methods.*' => ['string', 'in:wallet,card'],
        ]);
        try {
            $paymentMethods = $validated['payment_methods'] ?? [];
            if (empty($paymentMethods)) {
                SettingsHelper::delete('payment_methods');
            } else {
                SettingsHelper::set('payment_methods', $paymentMethods, true);
            }
            return redirect()->route('admin.settings.index')->with('success', 'Payment methods updated successfully.');
        } catch (\Throwable $e) {
            Log::warning('Admin settings update payment methods failed: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Clear settings cache.
     */
    public function clearCache(): RedirectResponse
    {
        try {
            SettingsHelper::clearCache();
            return redirect()->route('admin.settings.index')->with('success', 'Settings cache cleared successfully.');
        } catch (\Throwable $e) {
            Log::warning('Admin settings clear cache failed: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
