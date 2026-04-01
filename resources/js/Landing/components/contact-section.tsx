import React from 'react'
import { Badge } from './ui/badge'
import { Button } from './ui/button'
import { Input } from './ui/input'
import { Textarea } from './ui/textarea'
import { Phone, Mail, MapPin, Send } from 'lucide-react'

export const ContactSection = () => {
  return (
    <section id="contact" className="container py-24 sm:py-32 relative overflow-hidden">
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-16">
        <div className="space-y-10" data-aos="fade-right">
          <Badge variant="outline" className="text-[11px] font-black uppercase tracking-[0.8em]">
             Hubungi Kami
          </Badge>
          <h2 className="text-4xl md:text-6xl font-black italic uppercase leading-tight tracking-tighter">
            Mari Bicara <br />
            <span className="text-primary tracking-normal">Tentang Solusi IT Anda</span>
          </h2>
          <p className="text-lg text-muted-foreground font-bold leading-relaxed tracking-tight italic opacity-90">
            Kami siap membantu menjawab segala pertanyaan Anda mengenai produk, layanan, atau konsultasi infrastruktur jaringan.
          </p>

          <div className="space-y-8 pt-8">
            <div className="flex items-center gap-6 group">
              <div className="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center border border-primary/20 group-hover:scale-110 transition-transform">
                <Phone className="w-6 h-6 text-primary" />
              </div>
              <div>
                <p className="text-[10px] font-bold text-muted-foreground uppercase tracking-widest mb-1">WhatsApp Dispatch</p>
                <p className="text-lg font-black italic">0851-6999-0995</p>
              </div>
            </div>

            <div className="flex items-center gap-6 group">
              <div className="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center border border-primary/20 group-hover:scale-110 transition-transform">
                <Mail className="w-6 h-6 text-primary" />
              </div>
              <div>
                <p className="text-[10px] font-bold text-muted-foreground uppercase tracking-widest mb-1">Secure Mail</p>
                <p className="text-lg font-black italic">official@euginemediagroup.id</p>
              </div>
            </div>

            <div className="flex items-center gap-6 group">
              <div className="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center border border-primary/20 group-hover:scale-110 transition-transform">
                <MapPin className="w-6 h-6 text-primary" />
              </div>
              <div>
                <p className="text-[10px] font-bold text-muted-foreground uppercase tracking-widest mb-1">Headquarter</p>
                <p className="text-lg font-black italic uppercase">Cikarang, Jawa Barat, Indonesia</p>
              </div>
            </div>
          </div>
        </div>

        <div className="relative group" data-aos="fade-left">
           <div className="absolute -inset-4 bg-primary/10 blur-3xl rounded-[3rem] opacity-50" />
           <div className="relative rounded-[3rem] border border-border/50 bg-card p-10 md:p-14 shadow-2xl space-y-8">
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-6">
                 <div className="space-y-4">
                    <label className="text-[10px] font-black uppercase tracking-widest text-muted-foreground ml-2">Full Name</label>
                    <Input placeholder="Enter your name" className="h-14 rounded-2xl border-border/50 bg-muted/30 px-6 font-bold uppercase text-[12px] tracking-wide" />
                 </div>
                 <div className="space-y-4">
                    <label className="text-[10px] font-black uppercase tracking-widest text-muted-foreground ml-2">Email Address</label>
                    <Input placeholder="Enter your email" type="email" className="h-14 rounded-2xl border-border/50 bg-muted/30 px-6 font-bold uppercase text-[12px] tracking-wide" />
                 </div>
              </div>
              <div className="space-y-4">
                 <label className="text-[10px] font-black uppercase tracking-widest text-muted-foreground ml-2">Your Message</label>
                 <Textarea placeholder="How can we help?" className="min-h-[150px] rounded-[2rem] border-border/50 bg-muted/30 p-8 font-bold text-[14px] leading-relaxed italic" />
              </div>
              <Button className="w-full h-16 rounded-2xl bg-primary text-white font-black uppercase tracking-widest text-xs shadow-xl shadow-primary/20 group-hover:scale-[1.02] transition-all duration-500">
                 Send Protocol
                 <Send className="ml-3 w-4 h-4" />
              </Button>
           </div>
        </div>
      </div>
    </section>
  )
}
