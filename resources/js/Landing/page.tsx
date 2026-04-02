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

export default function LandingPage() {
  return (
    <div className="flex min-h-screen flex-col bg-background font-sans selection:bg-primary/10 selection:text-primary">
      <LandingNavbar />
      <main className="flex-1">
        <HeroSection />
        <LogoCarousel />
        <FeaturesSection />
        <AboutSection />
        <StatsSection />
        <TestimonialsSection />
        <TeamSection />
        <PricingSection />
        <BlogSection />
        <FaqSection />
        <CTASection />
        <ContactSection />
      </main>
      <LandingFooter />
      <LandingThemeCustomizer />
    </div>
  );
}
