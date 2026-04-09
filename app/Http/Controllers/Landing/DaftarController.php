<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Order;
use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DaftarController extends Controller
{
    /**
     * Show registration page.
     */
    public function index($referral_code = null)
    {
        $packages = Package::all();
        
        return view('landing.daftar', [
            'packages' => $packages,
            'initial_ref' => $referral_code ?: request()->query('ref')
        ]);
    }

    /**
     * Store new customer registration from public form.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_nik' => 'required|string|size:16',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => 'required|string',
            'package_id' => 'required|exists:packages,id',
            'wifi_ssid' => 'required|string|max:255',
            'wifi_password' => 'required|string|max:255',
            'referral_code' => 'nullable|string|exists:technicians,referral_code',
        ]);

        // Auto-detect source platform from Referer header
        $referer = request()->header('referer', 'Direct/WhatsApp');
        $detectedSource = 'Direct/WhatsApp';

        if (Str::contains($referer, 'facebook.com')) {
            $detectedSource = 'Facebook';
        } elseif (Str::contains($referer, 't.co') || Str::contains($referer, 'twitter.com')) {
            $detectedSource = 'Twitter';
        } elseif (Str::contains($referer, 'instagram.com')) {
            $detectedSource = 'Instagram';
        } elseif (Str::contains($referer, 'google.com')) {
            $detectedSource = 'Google';
        }

        $package = Package::find($validated['package_id']);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'customer_address' => $validated['customer_address'],
            'customer_nik' => $validated['customer_nik'],
            'package_id' => $validated['package_id'],
            'package_price' => $package->price ?? 0,
            'installation_fee' => $package->installation_fee ?? 0,
            'total_amount' => ($package->price ?? 0) + ($package->installation_fee ?? 0),
            'status' => 'pending',
            'payment_status' => 'pending',
            'wifi_ssid' => $validated['wifi_ssid'],
            'wifi_password' => $validated['wifi_password'],
            'referral_code' => $validated['referral_code'],
            'detected_source' => $detectedSource,
            'utm_source' => $request->query('utm_source'),
            'utm_medium' => $request->query('utm_medium'),
            'utm_campaign' => $request->query('utm_campaign'),
        ]);

        // Trigger WhatsApp Notifications
        try {
            $wa = app(\App\Services\WhatsAppService::class);
            $wa->sendRegistrationWelcome($order->customer_name, $order->customer_phone, $order->order_number);
            $wa->sendAdminNewOrderAlert($order);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('WA Notification failed for Order ' . $order->order_number . ': ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Pendaftaran berhasil! Tim kami akan segera menghubungi Anda melalui WhatsApp.');
    }
}
