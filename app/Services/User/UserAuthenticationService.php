<?php

namespace App\Services\User;

use App\Models\User;
use Carbon\Carbon;

/**
 * A class defines the user authentication service
 */
class UserAuthenticationService
{
    /**
     * Get authentication token
     *
     * @param User $user
     *
     * @return array
     */
    public static function getToken(User $user): array
    {
        $tokenResult = $user->createToken('Personal Access Token UID: ' . $user->getAttribute('id'));
        $token = $tokenResult->token;
        $token->save();
        $user->load('country');

        return [
            'access_token' => $tokenResult->accessToken,
            'email_verified' => !is_null($user->getAttribute('email_verified_at')),
            'mobile_verified' => !is_null($user->getAttribute('mobile_verified_at')),
            'expires_at' => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString(),
            'user_data' => [
                'name' => $user->getAttribute('name'),
                'email' => $user->getAttribute('email'),
                'mobile' => $user->getAttribute('mobile')
            ],
            'country' => [
                'id' => $user->country?->id,
                'iso' => $user->country?->iso,
                'iso3' => $user->country?->iso3,
                'name' => app()->getLocale() == 'ar' ? $user->country?->arabic_name : $user->country?->english_name
            ],
        ];
    }
}
