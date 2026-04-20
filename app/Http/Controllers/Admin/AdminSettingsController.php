<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MediaSettingsHelper;
use App\Helpers\SettingsHelper;
use App\Http\Controllers\Controller;
use App\Models\Country;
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
            $rawAdsMimes = SettingsHelper::get('image_allowed_mimes_ads');
            $rawProfilesMimes = SettingsHelper::get('image_allowed_mimes_profiles');
            $rawCategoriesMimes = SettingsHelper::get('image_allowed_mimes_categories');
            $settings = [
                'country_id' => $countryId ? (string) $countryId : null,
                'currency' => SettingsHelper::get('currency', 'PKR'),
                'phone' => SettingsHelper::get('phone'),
                'email' => SettingsHelper::get('email'),
                'address' => SettingsHelper::get('address'),
                'footer_message' => SettingsHelper::get('footer_message'),
                'footer_copyright' => SettingsHelper::get('footer_copyright'),
                'image_compression_enabled' => filter_var(SettingsHelper::get('image_compression_enabled', false), FILTER_VALIDATE_BOOLEAN),
                'image_compression_quality' => (int) SettingsHelper::get('image_compression_quality', 80),
                'image_max_size_mb_general' => MediaSettingsHelper::getMaxSizeMb('general'),
                'image_max_width_general' => MediaSettingsHelper::getMaxWidth('general'),
                'image_max_height_general' => MediaSettingsHelper::getMaxHeight('general'),
                'image_max_size_mb_ads' => MediaSettingsHelper::getMaxSizeMb('ads'),
                'image_max_width_ads' => MediaSettingsHelper::getMaxWidth('ads'),
                'image_max_height_ads' => MediaSettingsHelper::getMaxHeight('ads'),
                'image_max_size_mb_profiles' => MediaSettingsHelper::getMaxSizeMb('profiles'),
                'image_max_width_profiles' => MediaSettingsHelper::getMaxWidth('profiles'),
                'image_max_height_profiles' => MediaSettingsHelper::getMaxHeight('profiles'),
                'image_max_size_mb_categories' => MediaSettingsHelper::getMaxSizeMb('categories'),
                'image_max_width_categories' => MediaSettingsHelper::getMaxWidth('categories'),
                'image_max_height_categories' => MediaSettingsHelper::getMaxHeight('categories'),
                'image_target_max_kb_general' => MediaSettingsHelper::getTargetMaxKb('general'),
                'image_allowed_mimes_general' => (string) SettingsHelper::get('image_allowed_mimes_general', 'jpeg,jpg,png,gif,webp,svg,heic,heif'),
                'image_target_max_kb_ads' => MediaSettingsHelper::getTargetMaxKb('ads'),
                'image_allowed_mimes_ads' => $rawAdsMimes !== null && $rawAdsMimes !== '' ? (string) $rawAdsMimes : null,
                'image_allowed_mimes_profiles' => $rawProfilesMimes !== null && $rawProfilesMimes !== '' ? (string) $rawProfilesMimes : null,
                'image_allowed_mimes_categories' => $rawCategoriesMimes !== null && $rawCategoriesMimes !== '' ? (string) $rawCategoriesMimes : null,
                'image_target_max_kb_profiles' => MediaSettingsHelper::getTargetMaxKb('profiles'),
                'image_target_max_kb_categories' => MediaSettingsHelper::getTargetMaxKb('categories'),
                'image_max_size_mb_ads_main' => MediaSettingsHelper::getMaxSizeMb('ads_main'),
                'image_max_width_ads_main' => MediaSettingsHelper::getMaxWidth('ads_main'),
                'image_max_height_ads_main' => MediaSettingsHelper::getMaxHeight('ads_main'),
                'image_target_max_kb_ads_main' => MediaSettingsHelper::getTargetMaxKb('ads_main'),
                'image_max_size_mb_ads_thumb' => MediaSettingsHelper::getMaxSizeMb('ads_thumb'),
                'image_max_width_ads_thumb' => MediaSettingsHelper::getMaxWidth('ads_thumb'),
                'image_max_height_ads_thumb' => MediaSettingsHelper::getMaxHeight('ads_thumb'),
                'image_target_max_kb_ads_thumb' => MediaSettingsHelper::getTargetMaxKb('ads_thumb'),
                'image_max_size_mb_ads_mobile_thumb' => MediaSettingsHelper::getMaxSizeMb('ads_mobile_thumb'),
                'image_max_width_ads_mobile_thumb' => MediaSettingsHelper::getMaxWidth('ads_mobile_thumb'),
                'image_max_height_ads_mobile_thumb' => MediaSettingsHelper::getMaxHeight('ads_mobile_thumb'),
                'image_target_max_kb_ads_mobile_thumb' => MediaSettingsHelper::getTargetMaxKb('ads_mobile_thumb'),
                'image_max_size_mb_ads_detail' => MediaSettingsHelper::getMaxSizeMb('ads_detail'),
                'image_max_width_ads_detail' => MediaSettingsHelper::getMaxWidth('ads_detail'),
                'image_max_height_ads_detail' => MediaSettingsHelper::getMaxHeight('ads_detail'),
                'image_target_max_kb_ads_detail' => MediaSettingsHelper::getTargetMaxKb('ads_detail'),
            ];
            $emailSettings = [
                'mail_driver' => SettingsHelper::get('mail_driver', config('mail.default', 'smtp')),
                'smtp_host' => SettingsHelper::get('smtp_host'),
                'smtp_port' => SettingsHelper::get('smtp_port'),
                'smtp_username' => SettingsHelper::get('smtp_username'),
                'smtp_password' => SettingsHelper::get('smtp_password'),
                'smtp_encryption' => SettingsHelper::get('smtp_encryption', 'tls'),
                'smtp_timeout' => SettingsHelper::get('smtp_timeout'),
                'sendmail_path' => SettingsHelper::get('sendmail_path', config('mail.mailers.sendmail.path', '/usr/sbin/sendmail -bs -i')),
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
            Log::error('Admin settings index failed: '.$e->getMessage());

            return redirect()->route('admin.dashboard')->withErrors(['settings' => 'Failed to load settings.']);
        }
    }

    /**
     * Update website settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'currency' => ['required', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'footer_message' => ['nullable', 'string', 'max:2000'],
            'footer_copyright' => ['nullable', 'string', 'max:500'],
            'image_compression_enabled' => ['nullable', 'boolean'],
            'image_compression_quality' => ['nullable', 'integer', 'min:1', 'max:100'],
            'image_max_size_mb_general' => ['nullable', 'integer', 'min:1', 'max:50'],
            'image_max_width_general' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_height_general' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_size_mb_ads' => ['nullable', 'integer', 'min:1', 'max:50'],
            'image_max_width_ads' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_height_ads' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_size_mb_profiles' => ['nullable', 'integer', 'min:1', 'max:50'],
            'image_max_width_profiles' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_height_profiles' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_size_mb_categories' => ['nullable', 'integer', 'min:1', 'max:50'],
            'image_max_width_categories' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_height_categories' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_target_max_kb_general' => ['nullable', 'integer', 'min:1', 'max:10240'],
            'image_allowed_mimes_general' => ['nullable', 'string', 'max:200', 'regex:/^[a-zA-Z0-9,\s]+$/'],
            'image_target_max_kb_ads' => ['nullable', 'integer', 'min:1', 'max:10240'],
            'image_allowed_mimes_ads' => ['nullable', 'string', 'max:200', 'regex:/^[a-zA-Z0-9,\s]+$/'],
            'image_allowed_mimes_profiles' => ['nullable', 'string', 'max:200', 'regex:/^[a-zA-Z0-9,\s]+$/'],
            'image_allowed_mimes_categories' => ['nullable', 'string', 'max:200', 'regex:/^[a-zA-Z0-9,\s]+$/'],
            'image_target_max_kb_profiles' => ['nullable', 'integer', 'min:1', 'max:10240'],
            'image_target_max_kb_categories' => ['nullable', 'integer', 'min:1', 'max:10240'],
            'image_max_size_mb_ads_main' => ['nullable', 'integer', 'min:1', 'max:50'],
            'image_max_width_ads_main' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_height_ads_main' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_target_max_kb_ads_main' => ['nullable', 'integer', 'min:1', 'max:10240'],
            'image_max_size_mb_ads_thumb' => ['nullable', 'integer', 'min:1', 'max:50'],
            'image_max_width_ads_thumb' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_height_ads_thumb' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_target_max_kb_ads_thumb' => ['nullable', 'integer', 'min:1', 'max:10240'],
            'image_max_size_mb_ads_mobile_thumb' => ['nullable', 'integer', 'min:1', 'max:50'],
            'image_max_width_ads_mobile_thumb' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_height_ads_mobile_thumb' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_target_max_kb_ads_mobile_thumb' => ['nullable', 'integer', 'min:1', 'max:10240'],
            'image_max_size_mb_ads_detail' => ['nullable', 'integer', 'min:1', 'max:50'],
            'image_max_width_ads_detail' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_max_height_ads_detail' => ['nullable', 'integer', 'min:100', 'max:12000'],
            'image_target_max_kb_ads_detail' => ['nullable', 'integer', 'min:1', 'max:10240'],
        ]);
        try {
            $countryId = $validated['country_id'] ?? null;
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
            if (empty($validated['footer_copyright'])) {
                SettingsHelper::delete('footer_copyright');
            } else {
                SettingsHelper::set('footer_copyright', $validated['footer_copyright']);
            }
            SettingsHelper::set('image_compression_enabled', ! empty($validated['image_compression_enabled']) ? 'true' : 'false');
            SettingsHelper::set('image_compression_quality', (string) ($validated['image_compression_quality'] ?? 80));
            SettingsHelper::set('image_max_size_mb_general', (string) ($validated['image_max_size_mb_general'] ?? 10));
            SettingsHelper::set('image_max_width_general', (string) ($validated['image_max_width_general'] ?? 1024));
            SettingsHelper::set('image_max_height_general', (string) ($validated['image_max_height_general'] ?? 900));
            SettingsHelper::set('image_max_size_mb_ads', (string) ($validated['image_max_size_mb_ads'] ?? 10));
            SettingsHelper::set('image_max_width_ads', (string) ($validated['image_max_width_ads'] ?? 1024));
            SettingsHelper::set('image_max_height_ads', (string) ($validated['image_max_height_ads'] ?? 900));
            SettingsHelper::set('image_max_size_mb_profiles', (string) ($validated['image_max_size_mb_profiles'] ?? 10));
            SettingsHelper::set('image_max_width_profiles', (string) ($validated['image_max_width_profiles'] ?? 1024));
            SettingsHelper::set('image_max_height_profiles', (string) ($validated['image_max_height_profiles'] ?? 900));
            SettingsHelper::set('image_max_size_mb_categories', (string) ($validated['image_max_size_mb_categories'] ?? 10));
            SettingsHelper::set('image_max_width_categories', (string) ($validated['image_max_width_categories'] ?? 1024));
            SettingsHelper::set('image_max_height_categories', (string) ($validated['image_max_height_categories'] ?? 900));
            SettingsHelper::set('image_target_max_kb_general', (string) ($validated['image_target_max_kb_general'] ?? 500));
            $generalMimes = trim((string) ($validated['image_allowed_mimes_general'] ?? 'jpeg,jpg,png,gif,webp,svg,heic,heif'));
            SettingsHelper::set('image_allowed_mimes_general', $generalMimes !== '' ? $generalMimes : 'jpeg,jpg,png,gif,webp,svg,heic,heif');
            SettingsHelper::set('image_target_max_kb_ads', (string) ($validated['image_target_max_kb_ads'] ?? 500));
            $adsMimes = isset($validated['image_allowed_mimes_ads']) ? trim((string) $validated['image_allowed_mimes_ads']) : '';
            if ($adsMimes === '') {
                SettingsHelper::delete('image_allowed_mimes_ads');
            } else {
                SettingsHelper::set('image_allowed_mimes_ads', $adsMimes);
            }
            $profilesMimes = isset($validated['image_allowed_mimes_profiles']) ? trim((string) $validated['image_allowed_mimes_profiles']) : '';
            if ($profilesMimes === '') {
                SettingsHelper::delete('image_allowed_mimes_profiles');
            } else {
                SettingsHelper::set('image_allowed_mimes_profiles', $profilesMimes);
            }
            $categoriesMimes = isset($validated['image_allowed_mimes_categories']) ? trim((string) $validated['image_allowed_mimes_categories']) : '';
            if ($categoriesMimes === '') {
                SettingsHelper::delete('image_allowed_mimes_categories');
            } else {
                SettingsHelper::set('image_allowed_mimes_categories', $categoriesMimes);
            }
            SettingsHelper::set('image_target_max_kb_profiles', (string) ($validated['image_target_max_kb_profiles'] ?? 500));
            SettingsHelper::set('image_target_max_kb_categories', (string) ($validated['image_target_max_kb_categories'] ?? 500));
            SettingsHelper::set('image_max_size_mb_ads_main', (string) ($validated['image_max_size_mb_ads_main'] ?? 10));
            SettingsHelper::set('image_max_width_ads_main', (string) ($validated['image_max_width_ads_main'] ?? 1024));
            SettingsHelper::set('image_max_height_ads_main', (string) ($validated['image_max_height_ads_main'] ?? 900));
            SettingsHelper::set('image_target_max_kb_ads_main', (string) ($validated['image_target_max_kb_ads_main'] ?? 500));
            SettingsHelper::set('image_max_size_mb_ads_thumb', (string) ($validated['image_max_size_mb_ads_thumb'] ?? 10));
            SettingsHelper::set('image_max_width_ads_thumb', (string) ($validated['image_max_width_ads_thumb'] ?? 1024));
            SettingsHelper::set('image_max_height_ads_thumb', (string) ($validated['image_max_height_ads_thumb'] ?? 900));
            SettingsHelper::set('image_target_max_kb_ads_thumb', (string) ($validated['image_target_max_kb_ads_thumb'] ?? 500));
            SettingsHelper::set('image_max_size_mb_ads_mobile_thumb', (string) ($validated['image_max_size_mb_ads_mobile_thumb'] ?? 10));
            SettingsHelper::set('image_max_width_ads_mobile_thumb', (string) ($validated['image_max_width_ads_mobile_thumb'] ?? 1024));
            SettingsHelper::set('image_max_height_ads_mobile_thumb', (string) ($validated['image_max_height_ads_mobile_thumb'] ?? 900));
            SettingsHelper::set('image_target_max_kb_ads_mobile_thumb', (string) ($validated['image_target_max_kb_ads_mobile_thumb'] ?? 500));
            SettingsHelper::set('image_max_size_mb_ads_detail', (string) ($validated['image_max_size_mb_ads_detail'] ?? 10));
            SettingsHelper::set('image_max_width_ads_detail', (string) ($validated['image_max_width_ads_detail'] ?? 1024));
            SettingsHelper::set('image_max_height_ads_detail', (string) ($validated['image_max_height_ads_detail'] ?? 900));
            SettingsHelper::set('image_target_max_kb_ads_detail', (string) ($validated['image_target_max_kb_ads_detail'] ?? 500));

            return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
        } catch (\Throwable $e) {
            Log::warning('Admin settings update failed: '.$e->getMessage());

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update email settings.
     */
    public function updateEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mail_driver' => ['required', 'string', 'in:smtp,sendmail,log,array,failover'],
            'smtp_host' => ['nullable', 'string', 'max:255'],
            'smtp_port' => ['nullable', 'string', 'max:10'],
            'smtp_username' => ['nullable', 'string', 'max:255'],
            'smtp_password' => ['nullable', 'string', 'max:255'],
            'smtp_encryption' => ['nullable', 'string', 'in:tls,ssl'],
            'smtp_timeout' => ['nullable', 'integer', 'min:1', 'max:300'],
            'sendmail_path' => ['nullable', 'string', 'max:255'],
            'from_email' => ['nullable', 'email', 'max:255'],
            'from_name' => ['nullable', 'string', 'max:255'],
        ]);
        try {
            SettingsHelper::set('mail_driver', $validated['mail_driver']);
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
            if (empty($validated['smtp_timeout'])) {
                SettingsHelper::delete('smtp_timeout');
            } else {
                SettingsHelper::set('smtp_timeout', (string) $validated['smtp_timeout']);
            }
            if (empty($validated['sendmail_path'])) {
                SettingsHelper::delete('sendmail_path');
            } else {
                SettingsHelper::set('sendmail_path', $validated['sendmail_path']);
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
            Log::warning('Admin settings update email failed: '.$e->getMessage());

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
            Log::warning('Admin settings update payment methods failed: '.$e->getMessage());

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
            Log::warning('Admin settings clear cache failed: '.$e->getMessage());

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
