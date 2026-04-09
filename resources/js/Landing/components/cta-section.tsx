"use client"

import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { ArrowRight, Sparkles } from 'lucide-react'
import { getAppUrl } from "@/lib/utils"

export function CTASection() {
  return (
    <section className="py-24 sm:py-32 overflow-hidden bg-background transition-colors duration-300">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="relative isolate overflow-hidden bg-primary px-6 py-24 shadow-2xl rounded-3xl sm:px-24 xl:py-32">
          {/* Background Pattern */}
          <div className="absolute -top-24 right-0 -z-10 transform-gpu blur-3xl" aria-hidden="true">
            <div className="aspect-[1404/767] w-[87.75rem] bg-gradient-to-r from-primary-foreground/30 to-primary/0 opacity-25" />
          </div>

          <div className="mx-auto max-w-2xl text-center">
            <Badge variant="outline" className="mb-6 border-primary-foreground/30 text-primary-foreground bg-primary-foreground/10 px-4 py-1">
              <Sparkles className="mr-2 h-4 w-4" />
              Promo Aktivasi Gratis
            </Badge>
            <h2 className="text-3xl font-bold tracking-tight text-primary-foreground sm:text-4xl lg:text-5xl uppercase">
                Siap Menemukan Kecepatan Tanpa Batas?
            </h2>
            <p className="mx-auto mt-6 max-w-xl text-lg leading-8 text-primary-foreground/80 font-medium">
                Pilih paket internet Anda sekarang dan rasakan pengalaman digital terbaik dengan infrastruktur fiber optik murni dari Eugine Media Group.
            </p>
            <div className="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
              <Button size="lg" variant="secondary" className="h-14 cursor-pointer gap-2 px-10 text-lg font-bold shadow-xl shadow-black/10 transition-all hover:scale-105 active:scale-95" asChild>
                <a href={getAppUrl("/register")}>
                  Daftar Sekarang
                  <ArrowRight className="h-5 w-5" />
                </a>
              </Button>
              <Button size="lg" variant="outline" className="h-14 cursor-pointer border-primary-foreground/30 text-primary-foreground hover:bg-primary-foreground/10 px-10 text-lg font-bold" asChild>
                <a href="#contact">Konsultasi Layanan</a>
              </Button>
            </div>
          </div>
          
          <div className="absolute top-0 left-0 -z-10 h-full w-full opacity-10 bg-[radial-gradient(circle_at_center,white,transparent)]" />
        </div>
      </div>
    </section>
  )
}
