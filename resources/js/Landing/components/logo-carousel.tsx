"use client"

import { Card } from '@/components/ui/card'

// Simple icon component for company logos
const SimpleIcon = ({ iconSlug, size = 24 }: { iconSlug: string; size?: number }) => {
  const iconMap = {
    mikrotik: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z', // Placeholder for Mikrotik
    cisco: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z',
    huawei: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z',
    ubiquiti: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z',
    fiberhome: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z',
    juniper: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z',
  } as const

  const iconPath = iconMap[iconSlug as keyof typeof iconMap]

  return (
    <svg role='img' viewBox='0 0 24 24' className='fill-black dark:fill-white' style={{ width: size, height: size }}>
      <path d={iconPath || 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z'} />
    </svg>
  )
}

// Tech companies data (EMG Partners)
const techCompanies = [
  { name: 'MikroTik', id: 'mikrotik' },
  { name: 'Cisco', id: 'cisco' },
  { name: 'Huawei', id: 'huawei' },
  { name: 'Ubiquiti', id: 'ubiquiti' },
  { name: 'FiberHome', id: 'fiberhome' },
  { name: 'Juniper', id: 'juniper' },
] as const

export function LogoCarousel() {
  return (
    <section className="pb-12 sm:pb-16 lg:pb-20 pt-12">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center">
          <p className="text-sm font-medium text-muted-foreground mb-8">
            Infrastruktur kami didukung oleh vendor kelas dunia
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
                {techCompanies.map((company, index) => (
                  <Card
                    key={`first-${index}`}
                    className="flex-shrink-0 flex items-center justify-center h-16 w-40 opacity-60 hover:opacity-100 transition-opacity duration-300 border-0 shadow-none bg-transparent"
                  >
                    <div className="flex items-center gap-3">
                      <SimpleIcon iconSlug={company.id} size={28} />
                      <span className="text-foreground text-lg font-semibold whitespace-nowrap">
                        {company.name}
                      </span>
                    </div>
                  </Card>
                ))}
                {/* Second set for seamless loop - identical to first */}
                {techCompanies.map((company, index) => (
                  <Card
                    key={`second-${index}`}
                    className="flex-shrink-0 flex items-center justify-center h-16 w-40 opacity-60 hover:opacity-100 transition-opacity duration-300 border-0 shadow-none bg-transparent"
                  >
                    <div className="flex items-center gap-3">
                      <SimpleIcon iconSlug={company.id} size={28} />
                      <span className="text-foreground text-lg font-semibold whitespace-nowrap">
                        {company.name}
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
