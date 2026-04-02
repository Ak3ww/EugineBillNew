"use client"

import React from 'react'
import { LandingNavbar } from './components/navbar'
import { HeroSection } from './components/hero-section'
import { LogoCarousel } from './components/logo-carousel'
import { TestimonialsSection } from './components/testimonials-section'
import { PricingSection } from './components/pricing-section'
import { ContactSection } from './components/contact-section'
import { LandingFooter } from './components/footer'
import { LandingThemeCustomizer, LandingThemeCustomizerTrigger } from './components/landing-theme-customizer'
import { AboutSection } from './components/about-section'
import { getContent } from './lib/utils'

export default function LandingPage() {
  const [themeCustomizerOpen, setThemeCustomizerOpen] = React.useState(false)

  // Section visibility from CMS (all visible by default)
  const visibility = getContent('section_visibility', {
    'hero': true,
    'logo-carousel': true,
    'pricing': true,
    'testimonials': true,
    'about': true,
    'contact': true,
  }) as Record<string, boolean>

  return (
    <div className="min-h-screen bg-background">
      {/* Navigation */}
      <LandingNavbar />

      {/* Main Content */}
      <main>
        {visibility['hero'] !== false && <HeroSection />}
        {visibility['logo-carousel'] !== false && <LogoCarousel />}
        {visibility['pricing'] !== false && <PricingSection />}
        {visibility['testimonials'] !== false && <TestimonialsSection />}
        {visibility['about'] !== false && <AboutSection />}
        {visibility['contact'] !== false && <ContactSection />}
      </main>

      {/* Footer */}
      <LandingFooter />

      {/* Theme Customizer */}
      <LandingThemeCustomizerTrigger onClick={() => setThemeCustomizerOpen(true)} />
      <LandingThemeCustomizer
        open={themeCustomizerOpen}
        onOpenChange={setThemeCustomizerOpen}
      />
    </div>
  )
}

