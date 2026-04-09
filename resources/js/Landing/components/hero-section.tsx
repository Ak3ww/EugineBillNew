"use client"

import { ArrowRight, Wifi, ShieldCheck, Zap } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { DotPattern } from '@/components/dot-pattern'
import { getAppUrl } from "@/lib/utils"

export function HeroSection() {
  return (
    <section id="hero" className="relative overflow-hidden bg-gradient-to-b from-background to-background/80 pt-16 sm:pt-20 pb-16 transition-colors duration-300">
      <div className="absolute inset-0 pointer-events-none">
        <DotPattern className="opacity-100" size="md" fadeStyle="ellipse" />
      </div>

      <div className="container mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div className="mx-auto max-w-4xl text-center">
          <div className="mb-8 flex justify-center">
            <Badge variant="outline" className="px-4 py-2 border-primary/30 bg-primary/5 text-primary">
              <Wifi className="w-3 h-3 mr-2 fill-current" />
              Infrastruktur Fiber Optik Murni 100%
              <ArrowRight className="w-3 h-3 ml-2" />
            </Badge>
          </div>

          <h1 className="mb-6 text-4xl font-bold tracking-tight sm:text-6xl lg:text-7xl">
            Solusi Digital 
            <span className="bg-gradient-to-r from-primary to-primary/60 bg-clip-text text-transparent">
              {" "}Untuk Masa Depan{" "}
            </span>
            Tanpa Batas
          </h1>

          <p className="mx-auto mb-10 max-w-2xl text-lg text-muted-foreground sm:text-xl font-medium">
            Eugine Media Group menyediakan layanan internet fiber optik berkecepatan tinggi dengan keandalan mission-critical untuk kebutuhan rumah dan bisnis Anda di era digital.
          </p>

          <div className="flex flex-col gap-4 sm:flex-row sm:justify-center">
            <Button size="lg" className="text-base cursor-pointer shadow-xl shadow-primary/20 h-14 px-8 font-bold" asChild>
              <a href={getAppUrl("/register")}>
                Berlangganan Sekarang
                <ArrowRight className="ml-2 h-4 w-4" />
              </a>
            </Button>
            <Button variant="outline" size="lg" className="text-base cursor-pointer h-14 px-8 font-bold" asChild>
              <a href="#pricing">
                Cek Paket Tersedia
              </a>
            </Button>
          </div>
        </div>

        {/* Hero Visual */}
        <div className="mx-auto mt-20 max-w-6xl">
          <div className="relative group">
            <div className="absolute top-2 lg:-top-8 left-1/2 transform -translate-x-1/2 w-[90%] mx-auto h-24 lg:h-80 bg-primary/50 rounded-full blur-3xl opacity-20"></div>
            <div className="relative rounded-xl border border-border/10 bg-card/30 backdrop-blur-sm shadow-2xl overflow-hidden">
               <div className="aspect-video bg-muted/20 flex items-center justify-center p-8">
                  <div className="grid grid-cols-3 gap-8 text-center opacity-50">
                    <div className="flex flex-col items-center gap-4">
                        <Zap className="size-16 text-primary" />
                        <span className="font-bold text-xs uppercase tracking-widest">Ultra Fast</span>
                    </div>
                    <div className="flex flex-col items-center gap-4">
                        <ShieldCheck className="size-16 text-primary" />
                        <span className="font-bold text-xs uppercase tracking-widest">Reliable</span>
                    </div>
                    <div className="flex flex-col items-center gap-4">
                        <Wifi className="size-16 text-primary" />
                        <span className="font-bold text-xs uppercase tracking-widest">Unlimited</span>
                    </div>
                  </div>
               </div>
               <div className="absolute bottom-0 left-0 w-full h-32 md:h-40 lg:h-48 bg-gradient-to-b from-transparent via-background/50 to-background"></div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
