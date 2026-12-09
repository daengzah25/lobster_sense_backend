<?php

namespace App\Services;

use App\Exceptions\GoogleAuthException;
use App\Models\User;

class GoogleAccountService
{
    public function __construct(private readonly GoogleTokenVerifier $verifier) {}

    public function resolve(string $idToken): User
    {
        $profile = $this->verifier->verify($idToken);

        $user = User::where('google_id', $profile['sub'])->first()
            ?? User::where('email', $profile['email'])->first();

        if ($user && $user->google_id && $user->google_id !== $profile['sub']) {
            throw new GoogleAuthException(
                'Email ini sudah terhubung dengan akun Google lain.',
                409,
            );
        }

        if (! $user) {
            $user = new User([
                'name' => $profile['name'],
                'email' => $profile['email'],
            ]);
        }

        $user->google_id = $profile['sub'];

        if (! $user->email_verified_at) {
            $user->email_verified_at = now();
        }

        $user->save();

        return $user;
    }
}
