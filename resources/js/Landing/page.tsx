"use client"

import React from 'react'
import '../../css/landing.css' // Scoped mirror sync CSS
import { LandingNavbar } from './components/navbar'
import { HeroSection } from './components/hero-section'
import { LogoCarousel } from './components/logo-carousel'
import { StatsSection } from './components/stats-section'
import { AboutSection } from './components/about-section'
import { FeaturesSection } from './components/features-section'
import { PricingSection } from './components/pricing-section'
import { TestimonialsSection } from './components/testimonials-section'
import { BlogSection } from './components/blog-section'
import { FaqSection } from './components/faq-section'
import { CTASection } from './components/cta-section'
import { ContactSection } from './components/contact-section'
import { LandingFooter } from './components/footer'
import { LandingThemeCustomizer } from './components/landing-theme-customizer'
import { WhatsAppWidget } from './components/whatsapp-widget'
import { ThemeProvider, useTheme } from './hooks/use-theme'
import { cn } from '@/lib/utils'

function LandingContent() {
  const [themeCustomizerOpen, setThemeCustomizerOpen] = React.useState(false)
  const { theme } = useTheme()

  // Apply "dark" or "light" class based on theme state or system preference
  const effectiveTheme = React.useMemo(() => {
    if (theme === "system") {
      return typeof window !== "undefined" && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"
    }
    return theme
  }, [theme])

  return (
    <div className={cn("landing-theme", effectiveTheme)}>
      <div className="min-h-screen bg-background font-sans antialiased selection:bg-primary/20 selection:text-primary transition-colors duration-300">
        {/* Navigation */}
        <LandingNavbar />

        {/* Main Content - REORDERED: Team Hidden per request */}
        <main>
          <HeroSection />
          <LogoCarousel />
          <StatsSection />
          <AboutSection />
          <FeaturesSection />
          <PricingSection />
          <TestimonialsSection />
          <BlogSection />
          <FaqSection />
          <CTASection />
          <ContactSection />
        </main>

        {/* Footer */}
        <LandingFooter />

        {/* Theme Customizer - 1:1 Parity */}
        <LandingThemeCustomizer
          open={themeCustomizerOpen}
          onOpenChange={setThemeCustomizerOpen}
        />

        {/* Floating Actions */}
        <WhatsAppWidget />
      </div>
    </div>
  )
}

export default function LandingPage() {
  return (
    <ThemeProvider defaultTheme="light" storageKey="landing-ui-theme">
      <LandingContent />
    </ThemeProvider>
  )
}
