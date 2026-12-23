<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MpesaService
{
    public function __construct(
        private DarajaAuthService $authService
    ) {}

    /**
     * Initiate an M-PESA STK Push request.
     */
    public function initiateStkPush(
        string $phoneNumber,
        int $amount,
        string $accountReference,
        string $transactionDescription,
        string $callbackUrl
    ): array {

        $shortcode = config('services.daraja.shortcode');
        $passkey = config('services.daraja.passkey');
        $baseUrl = rtrim(
            (string) config('services.daraja.base_url'),
            '/'
        );

        // Validate Daraja configuration.
        if (!$shortcode || !$passkey) {
            throw new RuntimeException(
                'Daraja shortcode or Passkey is missing.'
            );
        }

        if (!$baseUrl || !filter_var($baseUrl, FILTER_VALIDATE_URL)) {
            throw new RuntimeException(
                'Invalid Daraja API base URL.'
            );
        }

        if (parse_url($baseUrl, PHP_URL_SCHEME) !== 'https') {
            throw new RuntimeException(
                'Daraja API must use HTTPS.'
            );
        }

        // Validate callback URL.
        if (
            !filter_var($callbackUrl, FILTER_VALIDATE_URL) ||
            parse_url($callbackUrl, PHP_URL_SCHEME) !== 'https'
        ) {
            throw new RuntimeException(
                'A valid HTTPS M-PESA callback URL is required.'
            );
        }

        // Validate payment amount.
        if ($amount < 1) {
            throw new RuntimeException(
                'Payment amount must be at least KSh 1.'
            );
        }

        // Normalize Kenyan phone numbers.
        $phoneNumber = preg_replace(
            '/[\s\-\+]/',
            '',
            $phoneNumber
        );

        if (preg_match('/^0([17]\d{8})$/', $phoneNumber, $matches)) {
            $phoneNumber = '254' . $matches[1];
        }

        if (!preg_match('/^254[17]\d{8}$/', $phoneNumber)) {
            throw new RuntimeException(
                'Invalid Kenyan M-PESA phone number.'
            );
        }

        // Daraja AccountReference and TransactionDesc limits.
        $accountReference = preg_replace(
            '/[^A-Za-z0-9]/',
            '',
            $accountReference
        );

        $accountReference = substr($accountReference, 0, 12);

        $transactionDescription = substr(
            trim($transactionDescription),
            0,
            13
        );

        if (!$accountReference || !$transactionDescription) {
            throw new RuntimeException(
                'Payment reference or description is invalid.'
            );
        }

        // Generate the timestamp and STK Push password.
        $timestamp = now()->format('YmdHis');

        $password = base64_encode(
            $shortcode . $passkey . $timestamp
        );

        try {

            // Obtain OAuth access token.
            $accessToken = $this->authService->getAccessToken();

            // Prepare the STK Push request.
            $payload = [
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phoneNumber,
                'PartyB' => $shortcode,
                'PhoneNumber' => $phoneNumber,
                'CallBackURL' => $callbackUrl,
                'AccountReference' => $accountReference,
                'TransactionDesc' => $transactionDescription,
            ];

            
$endpoint = "{$baseUrl}/mpesa/stkpush/v1/processrequest";

// Record the outgoing request without exposing credentials or full phone number.
Log::info('Daraja STK Push request initiated.', [
    'endpoint' => $endpoint,
    'amount' => $amount,
    'phone_last_four' => substr($phoneNumber, -4),
    'account_reference' => $accountReference,
]);

$response = Http::timeout(60)
    ->withToken($accessToken)
    ->acceptJson()
    ->post($endpoint, $payload);

$responseData = $response->json();

// Record Safaricom's response.
Log::info('Daraja STK Push response received.', [
    'http_status' => $response->status(),
    'response_code' => is_array($responseData)
        ? ($responseData['ResponseCode'] ?? $responseData['errorCode'] ?? null)
        : null,
    'response_description' => is_array($responseData)
        ? ($responseData['ResponseDescription'] ?? $responseData['errorMessage'] ?? null)
        : null,
    'merchant_request_id' => is_array($responseData)
        ? ($responseData['MerchantRequestID'] ?? null)
        : null,
    'checkout_request_id' => is_array($responseData)
        ? ($responseData['CheckoutRequestID'] ?? null)
        : null,
]);


            if ($response->failed()) {

                Log::error('Daraja STK Push HTTP request failed.', [
                    'status' => $response->status(),
                    'response_code' => is_array($responseData)
                        ? ($responseData['errorCode'] ?? null)
                        : null,
                ]);

                throw new RuntimeException(
                    'Safaricom could not process the STK Push request.'
                );
            }

            if (!is_array($responseData)) {

                Log::error('Daraja returned an invalid STK Push response.', [
                    'status' => $response->status(),
                ]);

                throw new RuntimeException(
                    'Safaricom returned an invalid payment response.'
                );
            }

            return $responseData;

        } catch (\Throwable $e) {

            Log::error('M-PESA STK Push error.', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
