import { Zap, Shield, Headphones, Globe, Activity, Wifi } from 'lucide-react'
import { Card } from '@/components/ui/card'

// Tech companies data (Repurposed for ISP Service Pillars)
const servicePillars = [
  { name: 'Fiber Optic', icon: Wifi },
  { name: '24/7 Support', icon: Headphones },
  { name: 'Secure Net', icon: Shield },
  { name: 'High Speed', icon: Zap },
  { name: 'Global Peering', icon: Globe },
  { name: '99.9% Uptime', icon: Activity },
  { name: 'Smart Home', icon: Wifi },
  { name: 'Enterprise IT', icon: Shield },
] as const

export function LogoCarousel() {
  return (
    <section className="pb-12 sm:pb-16 lg:pb-20 pt-12">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center">
          <p className="text-sm font-medium text-muted-foreground mb-8">
            Pilar Layanan & Kepercayaan Kami
          </p>

          {/* Logo Carousel with Fade Effect */}
          <div className="relative">
            {/* Left Fade */}
            <div className="absolute left-0 top-0 bottom-0 w-20 bg-gradient-to-r from-background to-transparent z-10 pointer-events-none" />

            {/* Right Fade */}
            <div className="absolute right-0 top-0 bottom-0 w-20 bg-gradient-to-l from-background to-transparent z-10 pointer-events-none" />

            {/* Logo Container */}
            <div className="overflow-hidden">
              <div className="flex animate-logo-scroll space-x-8 sm:space-x-12">
                {/* First set of logos */}
                {servicePillars.map((pillar, index) => (
                  <Card
                    key={`first-${index}`}
                    className="flex-shrink-0 flex items-center justify-center h-16 w-48 opacity-60 hover:opacity-100 transition-opacity duration-300 border-0 shadow-none bg-transparent"
                  >
                    <div className="flex items-center gap-3">
                      <pillar.icon className="size-6 text-primary" />
                      <span className="text-foreground text-lg font-semibold whitespace-nowrap">
                        {pillar.name}
                      </span>
                    </div>
                  </Card>
                ))}
                {/* Second set for seamless loop - identical to first */}
                {servicePillars.map((pillar, index) => (
                  <Card
                    key={`second-${index}`}
                    className="flex-shrink-0 flex items-center justify-center h-16 w-48 opacity-60 hover:opacity-100 transition-opacity duration-300 border-0 shadow-none bg-transparent"
                  >
                    <div className="flex items-center gap-3">
                      <pillar.icon className="size-6 text-primary" />
                      <span className="text-foreground text-lg font-semibold whitespace-nowrap">
                        {pillar.name}
                      </span>
                    </div>
                  </Card>
                ))}
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
