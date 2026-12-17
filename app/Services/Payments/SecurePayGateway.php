<?php

namespace App\Services\Payments;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * SecurePay.my FPX online banking — https://docs.securepay.my
 *
 * Flow: browser POSTs a signed form to SecurePay → buyer pays at their bank →
 * SecurePay calls our callback (server-to-server, trusted after checksum check)
 * and POSTs the browser back to our return URL (display only, never trusted).
 */
final class SecurePayGateway
{
    public function isConfigured(): bool
    {
        return filled($this->config('uid')) && filled($this->config('auth_token')) && filled($this->config('checksum_token'));
    }

    public function baseUrl(): string
    {
        return $this->config('sandbox') ? 'https://sandbox.securepay.my/api' : 'https://securepay.my/api';
    }

    public function paymentUrl(): string
    {
        return $this->baseUrl().'/v1/payments';
    }

    /** Fields for the auto-submitting form that sends the buyer to SecurePay. */
    public function paymentFields(Order $order): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('SecurePay is not configured: set SECUREPAY_* in .env');
        }

        $fields = [
            'buyer_email' => $order->email,
            'buyer_name' => $order->name,
            'buyer_phone' => $order->phone,
            'callback_url' => route('payment.securepay.callback'),
            'order_number' => $order->order_no,
            'product_description' => 'EK Preloved order '.$order->order_no,
            'redirect_url' => route('payment.securepay.return'),
            'transaction_amount' => self::amount($order->grand_total),
        ];

        return $fields + [
            'cancel_url' => route('payment.securepay.cancel', $order),
            'timeout_url' => route('payment.securepay.cancel', $order),
            'token' => $this->config('auth_token'),
            'checksum' => $this->requestChecksum($fields),
        ];
    }

    /**
     * Request checksum: fields in this exact alphabetical order, joined by "|",
     * uid last, empty values kept as empty strings; HMAC-SHA256 with the checksum token.
     */
    public function requestChecksum(array $fields): string
    {
        $order = ['buyer_email', 'buyer_name', 'buyer_phone', 'callback_url', 'order_number', 'product_description', 'redirect_url', 'transaction_amount'];
        $values = array_map(fn ($k) => (string) ($fields[$k] ?? ''), $order);
        $values[] = (string) $this->config('uid');

        return hash_hmac('sha256', implode('|', $values), (string) $this->config('checksum_token'));
    }

    /**
     * Verify a callback/redirect payload: remove checksum, sort keys, join values with "|",
     * HMAC-SHA256 with the checksum token, compare in constant time.
     *
     * NOTE (docs/BACKEND.md §4.7): SecurePay's docs are unclear on whether every posted field
     * is included. Confirm against a real sandbox callback before going live.
     */
    public function verifyPayload(array $payload): bool
    {
        $given = (string) ($payload['checksum'] ?? '');
        if ($given === '') {
            return false;
        }

        unset($payload['checksum']);
        ksort($payload);
        $string = implode('|', array_map(fn ($v) => is_array($v) ? json_encode($v) : (string) $v, $payload));

        return hash_equals(hash_hmac('sha256', $string, (string) $this->config('checksum_token')), $given);
    }

    /** True when the payload/status means money was received. */
    public static function isSuccessful(array $data): bool
    {
        $status = filter_var($data['payment_status'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $code = (string) ($data['fpx_debit_auth_code'] ?? '00');

        return $status && $code === '00';
    }

    /** Ask SecurePay directly (safety net for missed callbacks). Returns the status array or null. */
    public function queryStatus(string $orderNo): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        try {
            $response = Http::withBasicAuth((string) $this->config('uid'), (string) $this->config('auth_token'))
                ->acceptJson()->timeout(15)
                ->get($this->baseUrl().'/v1/payments/status/'.rawurlencode($orderNo));

            return $response->successful() ? $response->json() : null;
        } catch (\Throwable $e) {
            Log::warning('SecurePay status query failed', ['order' => $orderNo, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /** sen → "125.00" */
    public static function amount(int $sen): string
    {
        return number_format($sen / 100, 2, '.', '');
    }

    private function config(string $key): mixed
    {
        return config('services.securepay.'.$key);
    }
}
