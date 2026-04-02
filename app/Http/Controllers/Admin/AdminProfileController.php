<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MediaSettingsHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class AdminProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        /** @var \App\Models\Admin $admin */
        $admin = $request->user('admin');

        return Inertia::render('admin/Profile/Edit', [
            'adminProfile' => [
                'name' => $admin->name,
                'email' => $admin->email,
                'profile_image_url' => $admin->profile_image_url,
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\Admin $admin */
        $admin = $request->user('admin');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profile_image' => ['nullable', 'image', 'mimes:'.MediaSettingsHelper::getAllowedMimesRule('profiles'), 'max:'.MediaSettingsHelper::getMaxSizeKb('profiles')],
        ]);

        $admin->name = $validated['name'];

        if ($request->hasFile('profile_image')) {
            // Some environments may not have the latest migration yet.
            // Skip image persistence gracefully instead of throwing SQL errors.
            if (Schema::hasColumn('admin_users', 'profile_image')) {
                if (! empty($admin->profile_image)) {
                    Storage::disk('public')->delete($admin->profile_image);
                }

                $filename = 'admin_profile_'.$admin->id.'_'.Str::uuid()->toString().'.webp';
                $targetBytes = MediaSettingsHelper::getTargetMaxBytes('profiles') ?? (500 * 1024);
                $targetWidth = MediaSettingsHelper::getMaxWidth('profiles');
                $targetHeight = MediaSettingsHelper::getMaxHeight('profiles');

                $path = app(\App\Services\ImageUploadService::class)->upload(
                    $request->file('profile_image'),
                    'admin/profile-images',
                    'public',
                    $filename,
                    true,
                    $targetBytes,
                    $targetWidth,
                    $targetHeight,
                    'webp'
                );

                if ($path === false) {
                    return back()->withErrors([
                        'profile_image' => 'Failed to compress/save profile image.',
                    ]);
                }

                $admin->profile_image = $path;

            }
        }

        $admin->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    public function accountSettings(): Response
    {
        /** @var \App\Models\Admin $admin */
        $admin = request()->user('admin');

        return Inertia::render('admin/Profile/AccountSettings', [
            'adminProfile' => [
                'name' => $admin->name,
                'email' => $admin->email,
                'profile_image_url' => $admin->profile_image_url,
            ],
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var \App\Models\Admin $admin */
        $admin = $request->user('admin');

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        if (! Hash::check($validated['current_password'], $admin->password)) {
            return back()->withErrors([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        $admin->password = $validated['password'];
        $admin->save();

        return back()->with('success', 'Password changed successfully.');
    }
}
