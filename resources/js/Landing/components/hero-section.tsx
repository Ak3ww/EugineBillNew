"use client"

import { ArrowRight, Play } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { DotPattern } from '@/components/dot-pattern'
import { assetUrl, getContent } from "@/lib/utils"

export function HeroSection() {
  const heroTitle = getContent('hero_title', 'Konektivitas Tanpa Batas')
  const heroDescription = getContent('hero_description', 'Eugine Media Group (EMG) menghadirkan infrastruktur digital masa depan dengan layanan IT & Media terintegrasi untuk mendukung pertumbuhan bisnis Anda.')
  const ctaPrimary = getContent('cta_primary_label', 'Lihat Paket Internet')
  const ctaSecondary = getContent('cta_secondary_label', 'Lacak Pesanan')
  const heroImageLight = getContent('hero_image_light', assetUrl("dashboard-light.png"))
  const heroImageDark = getContent('hero_image_dark', assetUrl("dashboard-dark.png"))
  const logoPath = getContent('logo_path', assetUrl('logo-em.png'))
  const config = (window as any).landingConfig || {}

  return (
    <section id="hero" className="relative overflow-hidden bg-gradient-to-b from-background to-background/80 pt-16 sm:pt-20 pb-16">
      {/* Background Pattern */}
      <div className="absolute inset-0">
        {/* Dot pattern overlay using reusable component */}
        <DotPattern className="opacity-100" size="md" fadeStyle="ellipse" />
      </div>

      <div className="container mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div className="mx-auto max-w-4xl text-center">
          {/* EMG Logo */}
          <div className="mb-8 flex justify-center">
            <img src={logoPath} alt="EMG Logo" className="h-16 w-auto rounded-lg shadow-sm border border-primary/20" />
          </div>

          {/* Main Headline */}
          <h1 className="mb-6 text-4xl font-bold tracking-tight sm:text-6xl lg:text-7xl text-foreground">
            {heroTitle}
          </h1>

          {/* Subheading */}
          <p className="mx-auto mb-10 max-w-2xl text-lg text-muted-foreground sm:text-xl">
            {heroDescription}
          </p>

          {/* CTA Buttons */}
          <div className="flex flex-col gap-4 sm:flex-row sm:justify-center">
            <Button size="lg" className="text-base cursor-pointer" asChild>
              <a href="#pricing">
                {ctaPrimary}
                <ArrowRight className="ml-2 h-4 w-4" />
              </a>
            </Button>
            <Button variant="outline" size="lg" className="text-base cursor-pointer" asChild>
              <a href={config.routes?.track || '#'}>
                <Play className="mr-2 h-4 w-4" />
                {ctaSecondary}
              </a>
            </Button>
          </div>
        </div>

        {/* Hero Image/Visual */}
        <div className="mx-auto mt-20 max-w-6xl">
          <div className="relative group">
            {/* Top background glow effect - positioned above the image */}
            <div className="absolute top-2 lg:-top-8 left-1/2 transform -translate-x-1/2 w-[90%] mx-auto h-24 lg:h-80 bg-primary/50 rounded-full blur-3xl"></div>

            <div className="relative rounded-xl border bg-card shadow-2xl">
              {/* Light mode dashboard image */}
              <img
                src={heroImageLight}
                alt="Dashboard Preview - Light Mode"
                className="w-full rounded-xl object-cover block dark:hidden"
              />

              {/* Dark mode dashboard image */}
              <img
                src={heroImageDark}
                alt="Dashboard Preview - Dark Mode"
                className="w-full rounded-xl object-cover hidden dark:block"
              />

              {/* Bottom fade effect - gradient overlay that fades the image to background */}
              <div className="absolute bottom-0 left-0 w-full h-32 md:h-40 lg:h-48 bg-gradient-to-b from-background/0 via-background/70 to-background rounded-b-xl"></div>

              {/* Overlay play button for demo */}
              <div className="absolute inset-0 flex items-center justify-center">
                <Button
                  size="lg"
                  className="rounded-full h-16 w-16 p-0 cursor-pointer hover:scale-105 transition-transform"
                  asChild
                >
                  <a href="#" aria-label="Watch demo video">
                    <Play className="h-6 w-6 fill-current" />
                  </a>
                </Button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
