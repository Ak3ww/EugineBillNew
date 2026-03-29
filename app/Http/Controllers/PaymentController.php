<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Services\Payment\MidtransGateway;
use App\Services\RadiusService;
use App\Services\MikrotikService;
use App\Models\IntegrationSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Tampilkan halaman checkout invoice untuk pelanggan
     */
    public function checkout($id)
    {
        $invoice = Invoice::with('customer', 'package')->findOrFail($id);

        if ($invoice->status === 'paid') {
            return redirect()->route('customer.invoice.show', $invoice->id)->with('success', 'Tagihan ini sudah lunas.');
        }

        try {
            $midtrans = new MidtransGateway();
            
            if (!$midtrans->isEnabled()) {
                return back()->with('error', 'Payment Gateway saat ini sedang dinonaktifkan.');
            }

            // Generate Snap Token
            $paymentData = $midtrans->createPayment($invoice);
            $snapToken = $paymentData['token'];

            $isProduction = $midtrans->isProduction();
            $clientKey = $midtrans->getClientKey();

            return view('payment.checkout', compact('invoice', 'snapToken', 'isProduction', 'clientKey'));

        } catch (\Exception $e) {
            Log::error("[Midtrans Checkout] Error: " . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan sistem pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint Webhook untuk menerima notifikasi dari Midtrans Server
     */
    public function webhook(Request $request)
    {
        $payload = $request->all();
        Log::info("[Midtrans Webhook] Received payload: ", $payload);

        try {
            $midtrans = new MidtransGateway();

            // 1. Verifikasi Signature String (SHA512)
            if (!$midtrans->verifyWebhook($payload)) {
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            // 2. Parsir Order ID (Format: INV-{id}-{timestamp})
            $orderIdRaw = $payload['order_id'];
            $parts = explode('-', $orderIdRaw);
            if (count($parts) < 2 || $parts[0] !== 'INV') {
                return response()->json(['message' => 'Invalid order ID format'], 400);
            }
            
            $invoiceId = $parts[1];
            $invoice = Invoice::find($invoiceId);

            if (!$invoice) {
                return response()->json(['message' => 'Invoice not found'], 404);
            }

            // 3. Tangani Status Transaksi
            $transactionStatus = $payload['transaction_status'];
            $fraudStatus = $payload['fraud_status'] ?? 'accept';

            Log::info("[Midtrans Webhook] Processing Invoice ID: {$invoiceId}, Status: {$transactionStatus}");

            DB::beginTransaction();

            if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
                if ($fraudStatus == 'challenge') {
                    $invoice->status = 'pending'; // Butuh review
                } else {
                    if ($invoice->status !== 'paid') {
                        $invoice->status = 'paid';
                        $invoice->payment_method = $payload['payment_type'];
                        $invoice->paid_at = now();
                        $invoice->save();

                        // 4. Auto-Unsuspend RADIUS (Lepas Isolir)
                        $this->unsuspendCustomer($invoice->customer_id);
                    }
                }
            } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
                $invoice->status = 'unpaid';
                $invoice->save();
            } else if ($transactionStatus == 'pending') {
                $invoice->status = 'unpaid';
                $invoice->save();
            }

            DB::commit();

            return response()->json(['message' => 'Notification successfully processed']);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("[Midtrans Webhook] Error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }
    
    /**
     * Menjalankan prosedur bypass isolir via Radius
     */
    private function unsuspendCustomer($customerId)
    {
        try {
            Log::info("[Midtrans Auto-Unsuspend] Starting for Customer ID: {$customerId}");
            $customer = \App\Models\Customer::find($customerId);
            if (!$customer) return;

            // 1. Validasi Profil Paket Customer
            $package = \App\Models\Package::find($customer->package_id);
            if (!$package) return;

            // 2. Dapatkan config RADIUS & update radusergroup ke Profil Asli
            $radiusSetting = IntegrationSetting::getByType('radius');
            if ($radiusSetting && $radiusSetting->getConfig('enabled', false)) {
                $radiusConfig = [
                    'host' => $radiusSetting->getConfig('host'),
                    'port' => $radiusSetting->getConfig('port'),
                    'database' => $radiusSetting->getConfig('database'),
                    'username' => $radiusSetting->getConfig('username'),
                    'password' => $radiusSetting->getConfig('password'),
                ];
                
                $radiusService = new RadiusService($radiusConfig);
                $radiusService->assignGroup($customer->username, $package->mikrotik_group ?? $package->name);
                Log::info("[Midtrans Auto-Unsuspend] Radius group restored to: " . ($package->mikrotik_group ?? $package->name));
                
                // Putus sesi (Disconnect) via PoD / CoA agar router Mikrotik merefresh IP & Limit
                $radiusService->disconnectUser($customer->username);
            }

        } catch (\Exception $e) {
            Log::error("[Midtrans Auto-Unsuspend] Failed: " . $e->getMessage());
        }
    }
}
