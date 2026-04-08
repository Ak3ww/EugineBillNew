<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use App\Services\PaymentGatewayService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $payment;
    protected $whatsapp;

    public function __construct(PaymentGatewayService $payment, WhatsAppService $whatsapp)
    {
        $this->payment = $payment;
        $this->whatsapp = $whatsapp;
    }

    /**
     * Show order form (Direct Package Link)
     */
    public function create(Package $package)
    {
        $packages = Package::where('is_active', true)->get();
        return view('landing.order', [
            'packages' => $packages,
            'initial_package' => $package->id,
            'mode' => 'direct'
        ]);
    }

    /**
     * Store new order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => 'required|string',
            'customer_nik' => 'required|string|size:16', // Mandatory per request
            'wifi_ssid' => 'required|string|max:255',
            'wifi_password' => 'required|string|min:8',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'referral_code' => 'nullable|string',
            'customer_notes' => 'nullable|string|max:500',
        ]);

        $package = Package::findOrFail($validated['package_id']);
        
        // Calculate pricing
        $installationFee = $package->installation_fee ?? 150000;
        $packagePrice = $package->price;
        $totalAmount = $packagePrice + $installationFee;

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'customer_address' => $validated['customer_address'],
            'customer_nik' => $validated['customer_nik'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'package_id' => $package->id,
            'connection_type' => 'pppoe', // Default to pppoe
            'package_price' => $packagePrice,
            'installation_fee' => $installationFee,
            'total_amount' => $totalAmount,
            'payment_method' => 'manual', // Default to Bayar di Admin
            'payment_status' => 'pending',
            'customer_notes' => $validated['customer_notes'],
            'wifi_ssid' => $validated['wifi_ssid'],
            'wifi_password' => $validated['wifi_password'],
            'referral_code' => $validated['referral_code'],
            'status' => 'pending',
        ]);

        // Send WhatsApp notification to admin
        $this->notifyAdmin($order);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat',
                'order_number' => $order->order_number
            ]);
        }

        return redirect()->route('order.success', $order->order_number);
    }

    /**
     * Order success page
     */
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->with('package')->firstOrFail();
        
        // If it's a direct HTML request, show a beautiful success page or redirect to track
        return view('landing.success', compact('order'));
    }

    /**
     * Track order status (View)
     */
    public function track(Request $request)
    {
        return view('landing.track');
    }

    /**
     * Get order status as JSON for React Tracking Page
     */
    public function trackJson($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->orWhere('customer_phone', $orderNumber)
            ->with(['package', 'technician:id,name'])
            ->latest()
            ->first();

        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Add human-readable date
        $order->created_at_human = $order->created_at->format('d M Y, H:i');
        $order->installation_date_human = $order->installation_date ? $order->installation_date->format('d M Y') : null;

        return response()->json([
            'order' => $order
        ]);
    }

    /**
     * Notify admin about new order
     */
    protected function notifyAdmin(Order $order)
    {
        $adminPhone = config('services.whatsapp.admin_phone');
        
        if ($adminPhone) {
            $message = "🆕 *PESANAN BARU (SHADCN)*\n\n";
            $message .= "📋 *Order:* `{$order->order_number}`\n";
            $message .= "👤 *Nama:* {$order->customer_name}\n";
            $message .= "📱 *WhatsApp:* {$order->customer_phone}\n";
            $message .= "📦 *Paket:* {$order->package->name}\n";
            $message .= "💰 *Estimasi Total:* Rp " . number_format($order->total_amount, 0, ',', '.') . "\n\n";
            $message .= "📍 *Alamat:*\n{$order->customer_address}\n\n";
            $message .= "🔑 *WiFi:* {$order->wifi_ssid} / {$order->wifi_password}\n";
            if ($order->referral_code) {
                $message .= "🎟️ *Referral:* {$order->referral_code}\n";
            }
            $message .= "\nBuka Admin Panel untuk Approve.";

            try {
                $this->whatsapp->send($adminPhone, $message);
            } catch (\Exception $e) {
                \Log::error('WhatsApp Admin Notify failed: ' . $e->getMessage());
            }
        }
    }
}
