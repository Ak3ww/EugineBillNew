import React from 'react'
import { Shield, Mail, Phone, MapPin } from 'lucide-react'

export const LandingFooter = () => {
  return (
    <footer className="bg-card border-t border-border pt-24 pb-12 overflow-hidden">
      <div className="container mx-auto px-4 md:px-8">
        <div className="flex flex-col md:flex-row justify-between items-start gap-16 mb-24">
          <div className="space-y-10 max-w-sm">
            <div className="flex items-center gap-4 group cursor-pointer">
              <div className="w-14 h-14 rounded-2xl bg-foreground flex items-center justify-center shadow-2xl group-hover:bg-primary transition-all duration-700">
                <Shield className="w-8 h-8 text-background" />
              </div>
              <span className="text-3xl font-black text-foreground italic uppercase tracking-tighter">
                EMG <span className="text-primary italic">GROUP</span>
              </span>
            </div>
            <p className="text-[14px] text-muted-foreground font-bold uppercase tracking-[0.1em] leading-relaxed italic opacity-80">
              Arsitektur konektivitas mutakhir untuk era digital. Managed infrastructure for high-performance IT and Network solutions world-wide.
            </p>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-16 md:gap-24">
            <div>
              <h4 className="text-[11px] font-black text-muted-foreground uppercase tracking-[0.8em] mb-10">Portal Core</h4>
              <ul className="space-y-6 text-[12px] font-black text-foreground uppercase tracking-[0.25em]">
                <li><a href="/login" className="hover:text-primary transition-all">NOC TERMINAL</a></li>
                <li><a href="/billing" className="hover:text-primary transition-all">BILLING VAULT</a></li>
                <li><a href="/track" className="hover:text-primary transition-all">TRACK PROTOCOL</a></li>
              </ul>
            </div>

            <div>
              <h4 className="text-[11px] font-black text-muted-foreground uppercase tracking-[0.8em] mb-10">Communication</h4>
              <ul className="space-y-6 text-[12px] font-black text-foreground uppercase tracking-[0.25em]">
                <li className="flex items-center gap-3">
                   <Phone className="w-4 h-4 text-primary" />
                   <a href="https://wa.me/6285169990995" className="hover:text-primary transition-all">WHATSAPP DISPATCH</a>
                </li>
                <li className="flex items-center gap-3">
                   <Mail className="w-4 h-4 text-primary" />
                   <a href="mailto:official@euginemediagroup.id" className="hover:text-primary transition-all">SECURE MAIL</a>
                </li>
              </ul>
            </div>

            <div>
              <h4 className="text-[11px] font-black text-muted-foreground uppercase tracking-[0.8em] mb-10">Marketplace</h4>
              <ul className="space-y-6 text-[12px] font-black text-foreground uppercase tracking-[0.25em]">
                <li><a href="http://shopee.co.id/euginetwork" target="_blank" className="hover:text-primary transition-all">SHOPEE EGM</a></li>
                <li><a href="https://www.tokopedia.com/euginenetstore/" target="_blank" className="hover:text-primary transition-all">TOKOPEDIA EGM</a></li>
              </ul>
            </div>
          </div>
        </div>

        <div className="pt-12 border-t border-border/50 flex flex-col md:flex-row justify-between items-center gap-8 text-center md:text-left">
          <p className="text-[10px] font-black text-muted-foreground uppercase tracking-[0.6em]">
            &copy; {new Date().getFullYear()} EUGINE MEDIA GROUP. SYMMETRY PROTOCOL READY.
          </p>
          <div className="flex items-center gap-4 px-6 py-2.5 rounded-full bg-muted border border-border">
            <div className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" />
            <span className="text-[10px] font-black text-emerald-600 uppercase tracking-[1.2em] italic">
               PLATFORM_OPTIMIZED
            </span>
          </div>
        </div>
      </div>
    </footer>
  )
}
