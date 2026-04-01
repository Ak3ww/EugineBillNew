import React from 'react'
import { ArrowRight, Play, Shield, Zap, Globe } from 'lucide-react'
import { Button } from './ui/button'
import { Badge } from './ui/badge'

export function HeroSection() {
  return (
    <section id="hero" className="relative overflow-hidden bg-background pt-24 sm:pt-32 pb-16">
      {/* Background Glow */}
      <div className="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[500px] bg-primary/5 blur-[120px] pointer-events-none" />

      <div className="container mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div className="mx-auto max-w-5xl text-center space-y-10">
          {/* Announcement Badge */}
          <div className="flex justify-center" data-aos="fade-down">
            <Badge variant="outline" className="px-4 py-2 border-primary/20 bg-primary/5 text-primary text-[10px] font-black uppercase tracking-[0.5em]">
              <Shield className="w-3 h-3 mr-2 animate-pulse" />
              Symmetry Protocol Ready
            </Badge>
          </div>

          {/* Main Headline */}
          <h1 className="text-5xl md:text-8xl font-black tracking-tighter italic uppercase leading-[0.85]" data-aos="zoom-out-up">
            <span className="block opacity-90 mb-4">Konektivitas</span>
            <span className="block text-primary drop-shadow-sm">Tanpa Batas</span>
          </h1>

          {/* Subheading */}
          <p className="mx-auto max-w-3xl text-lg md:text-2xl text-muted-foreground font-bold leading-relaxed tracking-tight" data-aos="fade-up" data-aos-delay="400">
            Eugine Media Group menyediakan infrastruktur fiber optik berkecepatan tinggi dengan keandalan mission-critical untuk kebutuhan IT dan Digital Anda.
          </p>

          {/* CTA Buttons */}
          <div className="flex flex-col gap-6 sm:flex-row sm:justify-center items-center pt-8" data-aos="fade-up" data-aos-delay="600">
            <Button size="lg" className="h-16 px-12 rounded-2xl bg-primary text-white font-black uppercase tracking-widest text-xs shadow-2xl shadow-primary/30 hover:scale-105 transition-all duration-300">
              <a href="#pricing" className="flex items-center">
                Lihat Paket Internet
                <Zap className="ml-3 h-4 w-4 fill-current" />
              </a>
            </Button>
            <Button variant="outline" size="lg" className="h-16 px-12 rounded-2xl border-2 border-border text-foreground font-black uppercase tracking-widest text-xs hover:bg-muted transition-all duration-300">
              <a href="/login" className="flex items-center">
                Portal Pelanggan
                <Globe className="ml-3 h-4 w-4" />
              </a>
            </Button>
          </div>
        </div>

        {/* Visual Impact */}
        <div className="mx-auto mt-24 max-w-6xl relative" data-aos="fade-up" data-aos-delay="800">
          <div className="absolute -inset-4 bg-primary/10 blur-3xl opacity-50 rounded-[4rem]" />
          <div className="relative rounded-[3rem] border bg-card/50 backdrop-blur-sm overflow-hidden shadow-2xl">
            <div className="aspect-video w-full bg-slate-900 flex items-center justify-center relative group">
               {/* Placeholder for Hero Video/Image */}
               <div className="absolute inset-0 bg-gradient-to-tr from-slate-950 to-slate-800 opacity-90" />
               <div className="relative z-10 text-center space-y-4">
                  <div className="w-20 h-20 rounded-full bg-primary/20 flex items-center justify-center border border-primary/30 group-hover:scale-110 transition-transform duration-500">
                    <Play className="w-8 h-8 text-primary fill-current ml-1" />
                  </div>
                  <p className="text-white/50 text-[10px] font-black uppercase tracking-[0.5em]">Watch EMG Protocol Demo</p>
               </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
