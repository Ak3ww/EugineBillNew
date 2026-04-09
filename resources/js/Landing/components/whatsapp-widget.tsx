"use client"

import { MessageCircle } from 'lucide-react'
import { useEffect, useState } from 'react'

export function WhatsAppWidget() {
  const [waNumber, setWaNumber] = useState('')
  const [waMessage] = useState('Halo Eugine Media Group, saya ingin tanya lebih lanjut tentang paket internet.')

  useEffect(() => {
    // Fetch from global landingConfig provided by welcome.blade.php
    const config = (window as any).landingConfig || {}
    const phone = config.contact_whatsapp || '6281234567890'
    // Ensure 62 format
    let formatted = phone.replace(/[^0-9]/g, '')
    if (formatted.startsWith('0')) {
      formatted = '62' + formatted.substring(1)
    }
    setWaNumber(formatted)
  }, [])

  const handleWAOpen = () => {
    const url = `https://wa.me/${waNumber}?text=${encodeURIComponent(waMessage)}`
    window.open(url, '_blank')
  }

  return (
    <div className="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-3 translate-x-[0%]">
      {/* Tooltip Label */}
      <div className="bg-white/90 backdrop-blur-md border border-white/20 px-4 py-2 rounded-2xl shadow-premium text-sm font-medium text-foreground animate-in fade-in slide-in-from-right-4 duration-500">
        Butuh bantuan cepat? 👋
      </div>
      
      {/* WA Button */}
      <button
        onClick={handleWAOpen}
        className="group relative flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-[0_8px_30px_rgb(37,211,102,0.4)] transition-all duration-300 hover:scale-110 active:scale-95"
        aria-label="Chat WhatsApp"
      >
        {/* Pulse effect */}
        <span className="absolute inset-0 rounded-full bg-[#25D366] opacity-40 animate-ping group-hover:animate-none"></span>
        
        <MessageCircle className="h-7 w-7 relative z-10" />
        
        {/* Glow effect on hover */}
        <div className="absolute inset-0 rounded-full group-hover:shadow-[0_0_30px_rgba(37,211,102,0.6)] transition-shadow duration-300"></div>
      </button>
    </div>
  )
}
