<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class DarajaAuthService
{
    private string $consumerKey;
    private string $consumerSecret;
    private string $baseUrl;

    public function __construct()
    {
        $this->consumerKey = (string) config(
            'services.daraja.consumer_key'
        );

        $this->consumerSecret = (string) config(
            'services.daraja.consumer_secret'
        );

        $this->baseUrl = rtrim(
            (string) config('services.daraja.base_url'),
            '/'
        );
    }

    /**
     * Retrieve and cache a Daraja OAuth access token.
     */
    public function getAccessToken(): string
    {
        if (!$this->consumerKey || !$this->consumerSecret) {
            throw new RuntimeException(
                'Daraja credentials are missing.'
            );
        }

        if (
            !$this->baseUrl ||
            !filter_var($this->baseUrl, FILTER_VALIDATE_URL) ||
            parse_url($this->baseUrl, PHP_URL_SCHEME) !== 'https'
        ) {
            throw new RuntimeException(
                'Invalid Daraja API base URL.'
            );
        }

        // Keep tokens for different Daraja applications separate.
        $cacheKey = 'daraja_access_token_' . hash(
            'sha256',
            $this->consumerKey
        );

        $cachedToken = Cache::get($cacheKey);

        if (is_string($cachedToken) && $cachedToken !== '') {
            return $cachedToken;
        }

        try {

            $response = Http::timeout(30)
                ->acceptJson()
                ->withBasicAuth(
                    $this->consumerKey,
                    $this->consumerSecret
                )
                ->get(
                    "{$this->baseUrl}/oauth/v1/generate",
                    ['grant_type' => 'client_credentials']
                );

        } catch (ConnectionException $e) {

            Log::error('Daraja OAuth connection failed.', [
                'message' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Unable to connect to Safaricom Daraja.',
                0,
                $e
            );
        }

        if ($response->failed()) {

            Log::error('Daraja OAuth request failed.', [
                'status' => $response->status(),
            ]);

            throw new RuntimeException(
                'Unable to authenticate with Safaricom Daraja.'
            );
        }

        $responseData = $response->json();

        if (!is_array($responseData)) {
            throw new RuntimeException(
                'Safaricom returned an invalid OAuth response.'
            );
        }

        $token = $responseData['access_token'] ?? null;

        if (!is_string($token) || $token === '') {
            throw new RuntimeException(
                'Safaricom did not return a valid access token.'
            );
        }

        $expiresIn = (int) ($responseData['expires_in'] ?? 3600);

        Cache::put(
            $cacheKey,
            $token,
            now()->addSeconds(max(1, $expiresIn - 60))
        );

        return $token;
    }

    /**
     * Return the authorization headers.
     */
    public function getAuthHeader(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->getAccessToken(),
            'Content-Type' => 'application/json',
        ];
    }
}
