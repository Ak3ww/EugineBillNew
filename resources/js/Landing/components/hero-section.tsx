"use client"

import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { ArrowRight, Play } from 'lucide-react'
import { DotPattern } from '@/components/dot-pattern'
import { cn, getContent } from '@/lib/utils'

export function HeroSection() {
  const siteName = getContent('site_name', 'Eugine Media')
  const heroTitle = getContent('hero_title', 'Internet Cepat, Stabil, & Terjangkau untuk Semua')
  const heroSubtitle = getContent('hero_subtitle', 'Nikmati layanan internet fiber optik murni dengan teknologi terbaru untuk mendukung produktivitas dan hiburan Anda di rumah.')

  return (
    <section className="relative flex min-h-[calc(100vh-4rem)] flex-col items-center justify-center overflow-hidden bg-background py-20 lg:py-32">
      <DotPattern
        className={cn(
          "[mask-image:radial-gradient(500px_circle_at_center,white,transparent)]",
        )}
      />
      
      <div className="container relative z-10 mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col items-center text-center">
          {/* Announcement Badge */}
          <Badge 
            variant="outline" 
            className="mb-8 animate-fade-in border-primary/20 bg-primary/5 px-4 py-1.5 text-sm font-medium text-primary backdrop-blur-sm"
          >
            <span className="mr-2">🚀</span>
            Promo Pasang Baru: Diskon Instalasi 50%
          </Badge>

          {/* Hero Title */}
          <h1 className="max-w-4xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl md:text-6xl lg:text-7xl">
            {heroTitle}
          </h1>

          {/* Hero Subtitle */}
          <p className="mt-8 max-w-2xl text-balance text-lg font-medium text-muted-foreground sm:text-xl">
            {heroSubtitle}
          </p>

          {/* CTA Buttons */}
          <div className="mt-12 flex flex-col items-center justify-center gap-4 sm:flex-row">
            <Button size="lg" className="h-14 cursor-pointer gap-2 bg-primary px-8 text-lg font-bold shadow-xl shadow-primary/20 transition-all hover:scale-105 active:scale-95" asChild>
              <a href="/register">
                Daftar Sekarang
                <ArrowRight className="h-5 w-5" />
              </a>
            </Button>
            <Button size="lg" variant="outline" className="h-14 cursor-pointer gap-2 border-border/50 bg-background/50 px-8 text-lg font-bold backdrop-blur-sm transition-all hover:bg-accent active:scale-95" asChild>
              <a href="#pricing">
                <Play className="h-5 w-5 fill-current" />
                Lihat Paket
              </a>
            </Button>
          </div>

          {/* Trust Indicators */}
          <div className="mt-16 flex flex-col items-center gap-4 sm:flex-row sm:gap-8">
            <div className="flex -space-x-3">
              {[1, 2, 3, 4].map((i) => (
                <div key={i} className="size-10 rounded-full border-2 border-background bg-muted ring-2 ring-primary/10">
                  <img 
                    src={`/assets/avatars/notion-${i}.png`} 
                    alt="User" 
                    className="size-full rounded-full object-cover"
                    onError={(e) => {
                        (e.target as HTMLImageElement).src = `https://api.dicebear.com/7.x/avataaars/svg?seed=${i}`
                    }}
                  />
                </div>
              ))}
            </div>
            <div className="text-sm font-medium text-muted-foreground">
              <span className="font-bold text-foreground">1,000+</span> Pelanggan Puas di Seluruh Indonesia
            </div>
          </div>
        </div>
      </div>

      {/* Hero Visual Ornament */}
      <div className="absolute bottom-0 left-1/2 h-px w-full max-w-6xl -translate-x-1/2 bg-gradient-to-r from-transparent via-primary/20 to-transparent" />
    </section>
  )
}
