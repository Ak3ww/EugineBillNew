<?php

namespace App\Services;

use App\Models\WhatsappLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $apiUrl;
    protected $apiKey;
    protected $sender;

    public function __construct()
    {
        $this->apiUrl = config('services.whatsapp.api_url');
        $this->apiKey = config('services.whatsapp.api_key');
        $this->sender = config('services.whatsapp.sender');
    }

    /**
     * Send WhatsApp message via Fonnte API
     */
    public function send($phone, $message)
    {
        try {
            $phone = $this->formatPhone($phone);

            // Fonnte API format
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
            ])->asForm()->post($this->apiUrl . '/send', [
                'target' => $phone,
                'message' => $message,
                'countryCode' => '62',
            ]);

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status'] === true) {
                Log::info('WhatsApp message sent via Fonnte', ['phone' => $phone]);
                return [
                    'success' => true,
                    'message' => 'Message sent successfully',
                    'data' => $result
                ];
            }

            Log::error('WhatsApp send failed', [
                'phone' => $phone,
                'response' => $response->body()
            ]);

            return [
                'success' => false,
                'message' => $result['reason'] ?? 'Failed to send message',
                'error' => $response->body()
            ];
        } catch (\Exception $e) {
            Log::error('WhatsApp exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get template from settings or return default
     */
    protected function getTemplate($type, $default)
    {
        $setting = \App\Models\IntegrationSetting::where('type', 'whatsapp')->first();
        if ($setting && isset($setting->config['templates'][$type]) && !empty($setting->config['templates'][$type])) {
            return $setting->config['templates'][$type];
        }
        return $default;
    }

    /**
     * Replace placeholders in template
     */
    protected function replacePlaceholders($template, $data = [])
    {
        $time = now()->format('H:i');
        $greeting = 'Selamat ';
        $hour = now()->hour;
        if ($hour < 11) $greeting .= 'Pagi';
        elseif ($hour < 15) $greeting .= 'Siang';
        elseif ($hour < 19) $greeting .= 'Sore';
        else $greeting .= 'Malam';

        $defaults = [
            '$time' => $time,
            '$greeting' => $greeting,
            '$company' => companyName(),
        ];

        $replaces = array_merge($defaults, $data);
        return str_replace(array_keys($replaces), array_values($replaces), $template);
    }

    /**
     * Send invoice notification
     */
    public function sendInvoiceNotification($customer, $invoice)
    {
        $default = '$greeting *$fullname*,' . "\n\n" . 'Tagihan internet Anda telah terbit:' . "\n\n" . '📋 *Invoice:* $invoice_number' . "\n" . '📦 *Paket:* $package_name' . "\n" . '💰 *Total:* Rp $amount' . "\n" . '📅 *Jatuh Tempo:* $due_date' . "\n\n" . 'Silakan lakukan pembayaran sebelum jatuh tempo.' . "\n\n" . 'Terima kasih,' . "\n" . '*$company*';
        $template = $this->getTemplate('invoice', $default);

        $message = $this->replacePlaceholders($template, [
            '$fullname' => $customer->name,
            '$invoice_number' => $invoice->invoice_number,
            '$package_name' => $invoice->package->name ?? '-',
            '$amount' => number_format($invoice->amount, 0, ',', '.'),
            '$due_date' => $invoice->due_date ? $invoice->due_date->format('d M Y') : '-',
        ]);

        $result = $this->send($customer->phone, $message);
        $this->logMessage($customer->phone, 'invoice', $message, $result, $customer->id, $invoice->id);
        return $result;
    }

    /**
     * Send payment confirmation
     */
    public function sendPaymentConfirmation($customer, $invoice)
    {
        $default = '$greeting *$fullname*,' . "\n\n" . '✅ Pembayaran Anda telah kami terima!' . "\n\n" . '📋 *Invoice:* $invoice_number' . "\n" . '💰 *Jumlah:* Rp $amount' . "\n" . '📅 *Tanggal Bayar:* $paid_date' . "\n\n" . 'Terima kasih atas pembayaran Anda.' . "\n\n" . '*$company*';
        $template = $this->getTemplate('payment_confirmation', $default);

        $message = $this->replacePlaceholders($template, [
            '$fullname' => $customer->name,
            '$invoice_number' => $invoice->invoice_number,
            '$amount' => number_format($invoice->amount, 0, ',', '.'),
            '$paid_date' => $invoice->paid_date ? $invoice->paid_date->format('d M Y') : now()->format('d M Y'),
        ]);

        return $this->send($customer->phone, $message);
    }

    /**
     * Send payment reminder
     */
    public function sendPaymentReminder($customer, $invoice)
    {
        $default = '⚠️ *Pengingat Pembayaran*' . "\n\n" . '$greeting *$fullname*,' . "\n\n" . 'Tagihan Anda belum dibayar:' . "\n\n" . '📋 *Invoice:* $invoice_number' . "\n" . '💰 *Total:* Rp $amount' . "\n" . '📅 *Jatuh Tempo:* $due_date' . "\n\n" . 'Mohon segera lakukan pembayaran untuk menghindari pemutusan layanan.' . "\n\n" . '*$company*';
        $template = $this->getTemplate('reminder', $default);

        $message = $this->replacePlaceholders($template, [
            '$fullname' => $customer->name,
            '$invoice_number' => $invoice->invoice_number,
            '$amount' => number_format($invoice->amount, 0, ',', '.'),
            '$due_date' => $invoice->due_date ? $invoice->due_date->format('d M Y') : '-',
        ]);

        $result = $this->send($customer->phone, $message);
        $this->logMessage($customer->phone, 'reminder', $message, $result, $customer->id, $invoice->id);
        return $result;
    }

    /**
     * Send suspension notice
     */
    public function sendSuspensionNotice($customer)
    {
        $default = '🚫 *Pemberitahuan Penangguhan Layanan*' . "\n\n" . '$greeting *$fullname*,' . "\n\n" . 'Layanan internet Anda telah ditangguhkan karena tunggakan pembayaran.' . "\n\n" . 'Silakan hubungi kami atau lakukan pembayaran untuk mengaktifkan kembali layanan Anda.' . "\n\n" . '*$company*';
        $template = $this->getTemplate('suspension', $default);

        $message = $this->replacePlaceholders($template, [
            '$fullname' => $customer->name,
        ]);

        $result = $this->send($customer->phone, $message);
        $this->logMessage($customer->phone, 'suspension', $message, $result, $customer->id);
        return $result;
    }

    /**
     * Send Maintenance Notice
     */
    public function sendMaintenanceNotice($customer, $reason = "Pemeliharaan Rutin")
    {
        $default = '🚧 *Pemberitahuan Pemeliharaan Jaringan*' . "\n\n" . '$greeting *$fullname*,' . "\n\n" . 'Kami akan melakukan pemeliharaan jaringan pada lokasi Anda untuk meningkatkan kualitas layanan.' . "\n\n" . '📝 *Keterangan:* $reason' . "\n\n" . 'Mohon maaf atas ketidaknyamanan ini.' . "\n\n" . '*$company*';
        $template = $this->getTemplate('maintenance', $default);

        $message = $this->replacePlaceholders($template, [
            '$fullname' => $customer->name,
            '$reason' => $reason,
        ]);

        return $this->send($customer->phone, $message);
    }

    /**
     * Send Registration Welcome
     */
    public function sendRegistrationWelcome($customerName, $phone, $orderNumber)
    {
        $default = '🎉 *Pendaftaran Berhasil!*' . "\n\n" . '$greeting *$fullname*,' . "\n\n" . 'Terima kasih telah mendaftar di *$company*.' . "\n\n" . '📋 *No. Pesanan:* $order_number' . "\n\n" . 'Tim teknisi kami akan segera menghubungi Anda untuk jadwal pemasangan.' . "\n\n" . 'Terima kasih,' . "\n" . '*$company*';
        $template = $this->getTemplate('registration', $default);

        $message = $this->replacePlaceholders($template, [
            '$fullname' => $customerName,
            '$order_number' => $orderNumber,
        ]);

        return $this->send($phone, $message);
    }

    /**
     * Send Admin New Order Alert
     */
    public function sendAdminNewOrderAlert($order)
    {
        $adminPhone = config('services.whatsapp.admin_phone');
        if (!$adminPhone) return null;

        $message = "🔔 *PESANAN BARU TERIMA*\n\n";
        $message .= "📋 *No. Pesanan:* {$order->order_number}\n";
        $message .= "👤 *Pelanggan:* {$order->customer_name}\n";
        $message .= "📞 *Telepon:* {$order->customer_phone}\n";
        $message .= "📍 *Alamat:* {$order->customer_address}\n";
        $message .= "📦 *Paket:* " . ($order->package->name ?? '-') . "\n\n";
        $message .= "Silakan cek dashboard admin untuk proses lebih lanjut.";

        return $this->send($adminPhone, $message);
    }

    /**
     * Send Inquiry Notification
     */
    public function sendInquiryNotification($data)
    {
        $adminPhone = config('services.whatsapp.admin_phone');
        if (!$adminPhone) return null;

        $message = "📧 *PERTANYAAN BARU (INQUIRY)*\n\n";
        $message .= "👤 *Nama:* {$data['firstName']} {$data['lastName']}\n";
        $message .= "📧 *Email:* {$data['email']}\n";
        $message .= "📌 *Subjek:* {$data['subject']}\n";
        $message .= "💬 *Pesan:* {$data['message']}\n\n";
        $message .= "Harap segera direspon.";

        return $this->send($adminPhone, $message);
    }

    /**
     * Send voucher to customer
     */
    public function sendVoucher($phone, $vouchers, $package)
    {
        $message = "🎫 *Voucher Internet Anda*\n\n";
        $message .= "Paket: *{$package}*\n\n";
        
        foreach ($vouchers as $index => $voucher) {
            $message .= "Voucher " . ($index + 1) . ":\n";
            $message .= "👤 Username: `{$voucher['code']}`\n";
            $message .= "🔑 Password: `{$voucher['password']}`\n\n";
        }
        
        $message .= "Cara pakai:\n";
        $message .= "1. Hubungkan ke WiFi\n";
        $message .= "2. Buka browser\n";
        $message .= "3. Masukkan username & password\n\n";
        $message .= "Terima kasih!\n";
        $message .= "*" . companyName() . "*";

        return $this->send($phone, $message);
    }

    /**
     * Log WhatsApp message
     */
    protected function logMessage($phone, $type, $message, $result, $customerId = null, $invoiceId = null)
    {
        try {
            WhatsappLog::create([
                'phone' => $phone,
                'type' => $type,
                'customer_id' => $customerId,
                'invoice_id' => $invoiceId,
                'message' => $message,
                'status' => $result['success'] ? 'sent' : 'failed',
                'response' => $result['data'] ?? null,
                'error_message' => $result['success'] ? null : ($result['message'] ?? 'Unknown error'),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log WhatsApp message: ' . $e->getMessage());
        }
    }

    /**
     * Format phone number to international format
     */
    protected function formatPhone($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }
        
        if (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }
        
        return $phone;
    }

    /**
     * Check connection status via Fonnte API
     */
    public function checkStatus()
    {
        try {
            // Fonnte device status endpoint
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
            ])->post($this->apiUrl . '/device');

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status'] === true) {
                return [
                    'connected' => true,
                    'device' => $result['device'] ?? null,
                    'status' => $result
                ];
            }

            return [
                'connected' => false,
                'message' => $result['reason'] ?? 'Device not connected'
            ];
        } catch (\Exception $e) {
            Log::error('WhatsApp status check failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Check if service is connected
     */
    public function isConnected()
    {
        $status = $this->checkStatus();
        return $status && isset($status['connected']) && $status['connected'] === true;
    }
}

