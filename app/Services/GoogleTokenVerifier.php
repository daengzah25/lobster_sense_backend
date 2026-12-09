<?php

namespace App\Services;

use App\Exceptions\GoogleAuthException;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class GoogleTokenVerifier
{
    private const JWKS_URL = 'https://www.googleapis.com/oauth2/v3/certs';

    private const CACHE_KEY = 'google_jwks';

    private const ISSUERS = ['https://accounts.google.com', 'accounts.google.com'];

    /**
     * @return array{sub: string, email: string, name: string}
     */
    public function verify(string $idToken): array
    {
        $clientId = config('google.client_id');

        if (! $clientId) {
            throw new GoogleAuthException('Login Google belum dikonfigurasi di server.', 500);
        }

        $payload = $this->decode($idToken);

        if (! in_array($payload->iss ?? null, self::ISSUERS, true)) {
            throw new GoogleAuthException('Token Google tidak valid.');
        }

        if (($payload->aud ?? null) !== $clientId) {
            throw new GoogleAuthException('Token Google tidak valid.');
        }

        $emailVerified = filter_var($payload->email_verified ?? false, FILTER_VALIDATE_BOOLEAN);

        if (empty($payload->sub) || empty($payload->email) || ! $emailVerified) {
            throw new GoogleAuthException('Email Google belum terverifikasi.');
        }

        $email = strtolower((string) $payload->email);

        return [
            'sub' => (string) $payload->sub,
            'email' => $email,
            'name' => (string) ($payload->name ?? strstr($email, '@', true)),
        ];
    }

    private function decode(string $idToken): object
    {
        JWT::$leeway = 60;

        try {
            return JWT::decode($idToken, JWK::parseKeySet($this->keys(), 'RS256'));
        } catch (GoogleAuthException $e) {
            throw $e;
        } catch (Throwable) {
            // Kunci Google bisa berganti: ambil ulang sekali, lalu coba lagi.
            Cache::forget(self::CACHE_KEY);
        }

        try {
            return JWT::decode($idToken, JWK::parseKeySet($this->keys(), 'RS256'));
        } catch (GoogleAuthException $e) {
            throw $e;
        } catch (Throwable) {
            throw new GoogleAuthException('Token Google tidak valid atau sudah kedaluwarsa.');
        }
    }

    private function keys(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addHour(), function () {
            try {
                return Http::timeout(5)->get(self::JWKS_URL)->throw()->json() ?? [];
            } catch (ConnectionException|RequestException) {
                throw new GoogleAuthException('Tidak bisa menghubungi Google. Coba lagi.', 503);
            }
        });
    }
}