"use client"

import React from 'react'
import '../../css/landing.css' // Scoped mirror sync CSS
import { LandingNavbar } from './components/navbar'
import { HeroSection } from './components/hero-section'
import { LogoCarousel } from './components/logo-carousel'
import { StatsSection } from './components/stats-section'
import { AboutSection } from './components/about-section'
import { FeaturesSection } from './components/features-section'
import { TeamSection } from './components/team-section'
import { PricingSection } from './components/pricing-section'
import { TestimonialsSection } from './components/testimonials-section'
import { BlogSection } from './components/blog-section'
import { FaqSection } from './components/faq-section'
import { CTASection } from './components/cta-section'
import { ContactSection } from './components/contact-section'
import { LandingFooter } from './components/footer'
import { LandingThemeCustomizer } from './components/landing-theme-customizer'

export default function LandingPage() {
  const [themeCustomizerOpen, setThemeCustomizerOpen] = React.useState(false)

  return (
    <div className="landing-theme">
      <div className="min-h-screen bg-background font-sans antialiased selection:bg-primary/20 selection:text-primary">
        {/* Navigation */}
        <LandingNavbar />

        {/* Main Content - EXACT 1:1 MIRROR ORDER */}
        <main>
          <HeroSection />
          <LogoCarousel />
          <StatsSection />
          <AboutSection />
          <FeaturesSection />
          <TeamSection />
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
        
        {/* Floating Customizer Trigger (Handled inside LandingThemeCustomizer usually or separate component) */}
      </div>
    </div>
  )
}
