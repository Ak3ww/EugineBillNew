import { LandingNavbar } from "./components/navbar";
import { HeroSection } from "./components/hero-section";
import { LogoCarousel } from "./components/logo-carousel";
import { FeaturesSection } from "./components/features-section";
import { AboutSection } from "./components/about-section";
import { StatsSection } from "./components/stats-section";
import { TestimonialsSection } from "./components/testimonials-section";
import { TeamSection } from "./components/team-section";
import { PricingSection } from "./components/pricing-section";
import { BlogSection } from "./components/blog-section";
import { FaqSection } from "./components/faq-section";
import { CTASection } from "./components/cta-section";
import { ContactSection } from "./components/contact-section";
import { LandingFooter } from "./components/footer";
import { LandingThemeCustomizer } from "./components/landing-theme-customizer";
import { getContent } from "./lib/utils";
import { useState } from "react";

export default function LandingPage() {
  const [isCustomizerOpen, setIsCustomizerOpen] = useState(false);
  const isVisible = (section: string) => getContent(`section_visibility.${section}`, true)

  return (
    <div className="flex min-h-screen flex-col bg-background font-sans selection:bg-primary/10 selection:text-primary">
      <LandingNavbar />
      <main className="flex-1">
        <HeroSection />
        {isVisible('logos') && <LogoCarousel />}
        {isVisible('features') && <FeaturesSection />}
        {isVisible('about') && <AboutSection />}
        {isVisible('stats') && <StatsSection />}
        {isVisible('testimonials') && <TestimonialsSection />}
        {isVisible('team') && <TeamSection />}
        {isVisible('pricing') && <PricingSection />}
        {isVisible('blog') && <BlogSection />}
        {isVisible('faq') && <FaqSection />}
        {isVisible('cta') && <CTASection />}
        {isVisible('contact') && <ContactSection />}
      </main>
      <LandingFooter />
      <LandingThemeCustomizer open={isCustomizerOpen} onOpenChange={setIsCustomizerOpen} />
    </div>
  );
}
