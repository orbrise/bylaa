<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Services\AdminCustomerServices;
use App\Services\UserNotificationService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);

        // Create wallet for the new user
        $walletService = app(AdminCustomerServices::class);
        $walletService->createWallet($user->id);

        // Send account created notification
        app(UserNotificationService::class)->sendAccountUpdate(
            $user,
            'account_created',
            'Welcome to ' . config('app.name'),
            'Your account has been created successfully. Start posting ads and exploring!',
            url('/post-ad')
        );

        return $user;
    }
}
