<?php

namespace App\Helpers;

use App\Models\User;

class ProfileCompletionHelper
{
    /** Total number of profile fields used for completion */
    private const TOTAL_FIELDS = 11;

    /**
     * Calculate profile completion from total fields vs filled fields.
     * Steps: User Info (5), Profile Image (1), Profile Info (1), Contact Info (4).
     *
     * @param User $user
     * @return array{percentage: int, steps: array, nextStep: string|null}
     */
    public static function calculate(User $user): array
    {
        $steps = [];

        // Step 1: User Info – form_of_address, first name, last name, birthday, company_name (5 fields).
        // Excluded (optional toggles, do not affect percentage): display_european_dispute, share_favorites.
        $nameParts = !empty($user->name) ? array_filter(explode(' ', trim($user->name))) : [];
        $hasFirstName = count($nameParts) >= 1;
        $hasLastName = count($nameParts) >= 2;
        $userInfoFilled = (
            (!empty($user->form_of_address) ? 1 : 0) +
            ($hasFirstName ? 1 : 0) +
            ($hasLastName ? 1 : 0) +
            (!empty($user->birthday) ? 1 : 0) +
            (!empty($user->company_name) ? 1 : 0)
        );
        $userInfoComplete = $userInfoFilled === 5;
        $steps['userInfo'] = ['completed' => $userInfoComplete, 'percentage' => 0];

        // Step 2: Profile Image (1 field)
        $profileImageComplete = !empty($user->profile_image);
        $steps['profileImage'] = ['completed' => $profileImageComplete, 'percentage' => 0];

        // Step 3: Profile Info – about (1 field)
        $profileInfoComplete = !empty(trim((string) ($user->about ?? '')));
        $steps['profileInfo'] = ['completed' => $profileInfoComplete, 'percentage' => 0];

        // Step 4: Contact Info – street, postcode, city, country_id (4 fields, from primary address)
        $address = $user->address;
        $contactFilled = 0;
        if ($address) {
            $contactFilled += !empty(trim((string) ($address->street ?? ''))) ? 1 : 0;
            $contactFilled += !empty(trim((string) ($address->postcode ?? ''))) ? 1 : 0;
            $contactFilled += !empty(trim((string) ($address->city ?? ''))) ? 1 : 0;
            $contactFilled += !empty($address->country_id) ? 1 : 0;
        }
        $contactInfoComplete = $contactFilled === 4;
        $steps['contactInfo'] = ['completed' => $contactInfoComplete, 'percentage' => 0];

        // Total filled = user info (up to 5) + profile image (0 or 1) + profile info (0 or 1) + contact (up to 4)
        $totalFilled = $userInfoFilled
            + ($profileImageComplete ? 1 : 0)
            + ($profileInfoComplete ? 1 : 0)
            + $contactFilled;

        $percentage = self::TOTAL_FIELDS > 0
            ? (int) round(($totalFilled / self::TOTAL_FIELDS) * 100)
            : 0;
        $percentage = min(100, max(0, $percentage));

        return [
            'percentage' => $percentage,
            'steps' => $steps,
            'nextStep' => self::getNextIncompleteStep($steps),
        ];
    }
    
    /**
     * Get the next incomplete step
     * 
     * @param array $steps
     * @return string|null
     */
    private static function getNextIncompleteStep(array $steps): ?string
    {
        if (!$steps['userInfo']['completed']) {
            return 'account';
        }
        if (!$steps['profileImage']['completed']) {
            return 'profile';
        }
        if (!$steps['profileInfo']['completed']) {
            return 'profile';
        }
        if (!$steps['contactInfo']['completed']) {
            return 'contact';
        }
        return null;
    }
}

