<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InquiryController extends Controller
{
    protected $whatsapp;

    public function __construct(WhatsAppService $whatsapp)
    {
        $this->whatsapp = $whatsapp;
    }

    /**
     * Store a new inquiry from the contact form.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        try {
            // Notify Admin via WhatsApp
            $this->whatsapp->sendInquiryNotification($validated);

            return response()->json([
                'success' => true,
                'message' => 'Pesan Anda telah terkirim! Tim kami akan segera menghubungi Anda.'
            ]);
        } catch (\Exception $e) {
            Log::error('Inquiry WA Notification failed: ' . $e->getMessage());
            
            // Still return success to user but log the error
            return response()->json([
                'success' => true,
                'message' => 'Pesan Anda telah diterima. Terima kasih!'
            ]);
        }
    }
}
