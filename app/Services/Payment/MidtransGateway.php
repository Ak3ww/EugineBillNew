<?php

namespace App\Services\Payment;

use App\Models\IntegrationSetting;
use App\Models\Invoice;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\CoreApi;
use Illuminate\Support\Facades\Log;

class MidtransGateway
{
    protected $serverKey;
    protected $clientKey;
    protected $isProduction;

    public function __construct()
    {
        $this->initialize();
    }

    public function initialize()
    {
        // Fallback to testing keys if database hasn't been set up yet
        $setting = IntegrationSetting::where('type', 'midtrans')->first();
        
        if ($setting && $setting->config) {
            $this->serverKey    = $setting->config['server_key'] ?? env('MIDTRANS_SERVER_KEY');
            $this->clientKey    = $setting->config['client_key'] ?? env('MIDTRANS_CLIENT_KEY');
            $this->isProduction = $setting->config['is_production'] ?? env('MIDTRANS_IS_PRODUCTION', false);
        } else {
            $this->serverKey    = env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-YOUR_TEST_KEY');
            $this->clientKey    = env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-YOUR_TEST_KEY');
            $this->isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        }

        // Apply config to Midtrans global configuration
        Config::$serverKey = $this->serverKey;
        Config::$isProduction = $this->isProduction;
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$appendNotifUrl = url('/api/payment/webhook/midtrans'); 
        Config::$overrideNotifUrl = url('/api/payment/webhook/midtrans');
    }

    public function getClientKey()
    {
        return $this->clientKey;
    }

    public function isProduction()
    {
        return $this->isProduction;
    }

    public function isEnabled()
    {
        $setting = IntegrationSetting::where('type', 'midtrans')->first();
        return $setting ? (bool) ($setting->enabled ?? false) : false;
    }

    /**
     * Create a Snap Token from an Invoice
     */
    public function createPayment(Invoice $invoice)
    {
        if (!$this->isEnabled()) {
            throw new \Exception("Midtrans Gateway is not enabled in settings.");
        }

        if (empty($this->serverKey)) {
            throw new \Exception("Midtrans Server Key is not configured.");
        }

        // Build Payload
        $customer = $invoice->customer;
        
        $params = array(
            'transaction_details' => array(
                'order_id' => 'INV-' . $invoice->id . '-' . time(), // Append timestamp to prevent duplicate ID issues in sandbox
                'gross_amount' => (int) $invoice->total_amount,
            ),
            'customer_details' => array(
                'first_name' => $customer ? substr($customer->name, 0, 50) : 'Pelanggan',
                'email'      => $customer && $customer->email ? $customer->email : 'customer@example.com',
                'phone'      => $customer && $customer->phone ? preg_replace('/[^0-9]/', '', $customer->phone) : '0800000000',
            ),
            'item_details' => array(
                array(
                    'id' => 'PKG-' . ($invoice->package_id ?? 'custom'),
                    'price' => (int) $invoice->total_amount,
                    'quantity' => 1,
                    'name' => substr($invoice->description ?? 'Tagihan Internet', 0, 50)
                )
            ),
            'callbacks' => array(
                'finish' => url('/api/payment/finish'),
                'unfinish' => url('/api/payment/failed'),
                'error' => url('/api/payment/failed'),
            )
        );

        try {
            $snapToken = Snap::getSnapToken($params);
            return [
                'token' => $snapToken,
                'order_id' => $params['transaction_details']['order_id'],
            ];
        } catch (\Exception $e) {
            Log::error("[Midtrans] Failed to generate Snap Token: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Charge via Core API (Direct Payment)
     */
    public function directCharge(Invoice $invoice, $paymentType, $bank = null)
    {
        if (!$this->isEnabled()) {
            throw new \Exception("Midtrans Gateway is not enabled.");
        }

        $customer = $invoice->customer;
        $orderId = 'INV-' . $invoice->id . '-' . time();

        $params = [
            'payment_type' => $paymentType,
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $invoice->total_amount,
            ],
            'customer_details' => [
                'first_name' => $customer ? substr($customer->name, 0, 50) : 'Pelanggan',
                'email'      => $customer && $customer->email ? $customer->email : 'customer@example.com',
                'phone'      => $customer && $customer->phone ? preg_replace('/[^0-9]/', '', $customer->phone) : '0800000000',
            ],
            'item_details' => [
                [
                    'id' => 'PKG-' . ($invoice->package_id ?? 'custom'),
                    'price' => (int) $invoice->total_amount,
                    'quantity' => 1,
                    'name' => substr($invoice->description ?? 'Tagihan Internet', 0, 50)
                ]
            ]
        ];

        // Add bank transfer specific details
        if ($paymentType === 'bank_transfer' && $bank) {
            $params['bank_transfer'] = ['bank' => $bank];
        }

        // Add e-channel (Mandiri) specific details
        if ($paymentType === 'echannel') {
            $params['echannel'] = [
                'bill_info1' => 'Payment For',
                'bill_info2' => 'Internet Bill'
            ];
        }

        try {
            $response = CoreApi::charge($params);
            return (array) $response;
        } catch (\Exception $e) {
            Log::error("[Midtrans CoreAPI] Charge failed: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Verify Midtrans Signature from HTTP POST
     */
    public function verifyWebhook(array $payload)
    {
        $orderId = $payload['order_id'] ?? '';
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $receivedSignature = $payload['signature_key'] ?? '';

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        if ($expectedSignature !== $receivedSignature) {
            Log::warning("[Midtrans] Webhook Signature mismatch! Expected: $expectedSignature, Received: $receivedSignature");
            return false;
        }

        return true;
    }
}
