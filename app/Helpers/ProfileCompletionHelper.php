<?php

namespace App\Helpers;

use App\Models\User;

class ProfileCompletionHelper
{
    /**
     * Calculate profile completion percentage
     * 
     * @param User $user
     * @return array
     */
    public static function calculate(User $user): array
    {
        $completion = 0;
        $steps = [];
        
        // Step 1: User Info (10%) - form_of_address, name (with both first and last), birthday, company_name
        $nameParts = !empty($user->name) ? explode(' ', trim($user->name)) : [];
        $hasFullName = count($nameParts) >= 2; // At least first and last name
        
        $userInfoComplete = !empty($user->form_of_address) 
            && $hasFullName
            && !empty($user->birthday) 
            && !empty($user->company_name);
        
        if ($userInfoComplete) {
            $completion += 10;
            $steps['userInfo'] = ['completed' => true, 'percentage' => 10];
        } else {
            $steps['userInfo'] = ['completed' => false, 'percentage' => 10];
        }
        
        // Step 2: Profile Image (30%) - profile_image
        $profileImageComplete = !empty($user->profile_image);
        
        if ($profileImageComplete) {
            $completion += 30;
            $steps['profileImage'] = ['completed' => true, 'percentage' => 30];
        } else {
            $steps['profileImage'] = ['completed' => false, 'percentage' => 30];
        }
        
        // Step 3: Profile Info (60%) - about
        $profileInfoComplete = !empty($user->about);
        
        if ($profileInfoComplete) {
            $completion += 60;
            $steps['profileInfo'] = ['completed' => true, 'percentage' => 60];
        } else {
            $steps['profileInfo'] = ['completed' => false, 'percentage' => 60];
        }
        
        // Step 4: Contact Info (100%) - address with street, postcode, city, country_id
        $address = $user->address;
        $contactInfoComplete = $address 
            && !empty($address->street) 
            && !empty($address->postcode) 
            && !empty($address->city) 
            && !empty($address->country_id);
        
        if ($contactInfoComplete) {
            $completion = 100;
            $steps['contactInfo'] = ['completed' => true, 'percentage' => 100];
        } else {
            $steps['contactInfo'] = ['completed' => false, 'percentage' => 100];
        }
        
        return [
            'percentage' => $completion,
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

