"use client"

import React from 'react'
import '../../css/landing.css' // Isolated scoped CSS
import { LandingNavbar } from './components/navbar'
import { HeroSection } from './components/hero-section'
import { LogoCarousel } from './components/logo-carousel'
import { StatsSection } from './components/stats-section'
import { FeaturesSection } from './components/features-section'
import { TeamSection } from './components/team-section'
import { TestimonialsSection } from './components/testimonials-section'
import { PricingSection } from './components/pricing-section'
import { CTASection } from './components/cta-section'
import { ContactSection } from './components/contact-section'
import { FaqSection } from './components/faq-section'
import { LandingFooter } from './components/footer'
import { AboutSection } from './components/about-section'

export default function LandingPage() {
  return (
    <div className="landing-theme">
      <div className="min-h-screen bg-background text-foreground font-sans antialiased selection:bg-primary/20 selection:text-primary">
        {/* Navigation */}
        <LandingNavbar />

        {/* Main Content */}
        <main>
          <HeroSection />
          <LogoCarousel />
          <StatsSection />
          <div className="relative">
            <AboutSection />
            <FeaturesSection />
            <TeamSection />
            <PricingSection />
            <TestimonialsSection />
            <FaqSection />
            <CTASection />
            <ContactSection />
          </div>
        </main>

        {/* Footer */}
        <LandingFooter />
      </div>
    </div>
  )
}
