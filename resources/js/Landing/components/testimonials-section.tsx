"use client"

import { Card, CardContent } from '@/components/ui/card'
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar'
import { Badge } from '@/components/ui/badge'

export function TestimonialsSection() {
  const config = (window as any).landingConfig || {}
  const dbPackages = config.packages || []
  
  // Pivot: Map Packages to Testimonials as requested
  const packagesReviews = dbPackages.map((pkg: any, index: number) => ({
    name: pkg.name || `Paket ${pkg.speed_limit}Mbps`,
    role: "Layanan Terpopuler",
    image: `/assets/avatars/${index % 2 === 0 ? 'male' : 'female'}-${(index % 6) + 1}.svg`,
    quote: `Paket ${pkg.name} ini bener-bener stabil buat kebutuhan rumah saya. Kecepatan ${pkg.speed_limit} Mbps-nya murni tanpa gangguan, sangat rekomen untuk WFH!`
  }))

  const testimonials = packagesReviews.length > 0 ? packagesReviews : [
    {
      name: 'Paket Elite 100Mbps',
      role: 'Layanan Dedicated',
      image: '/assets/avatars/male-dev.svg',
      quote: 'Performa luar biasa untuk kebutuhan backbone kantor kami. Support teknis Eugine Media sangat responsif 24/7.'
    }
  ]

  return (
    <section id="testimonials" className="py-24 sm:py-32 transition-colors duration-300">
      <div className="container mx-auto px-8 sm:px-6">
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Ulasan Layanan</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            Kepercayaan Pelanggan Kami
          </h2>
          <p className="text-lg text-muted-foreground">
            Lihat bagaimana paket-paket internet kami membantu mempercepat transformasi digital pelanggan di seluruh penjuru.
          </p>
        </div>

        <div className="columns-1 gap-4 md:columns-2 md:gap-6 lg:columns-3 lg:gap-4">
          {testimonials.map((testimonial, index) => (
            <Card key={index} className="mb-6 break-inside-avoid shadow-none lg:mb-4 border-border/50 bg-card/50 backdrop-blur-sm">
              <CardContent className="p-6">
                <div className="flex items-start gap-4">
                  <Avatar className="bg-muted size-12 shrink-0 border border-border/10 shadow-sm">
                    <AvatarImage alt={testimonial.name} src={testimonial.image} loading="lazy" />
                    <AvatarFallback className="font-bold">
                        {testimonial.name.substring(0, 2).toUpperCase()}
                    </AvatarFallback>
                  </Avatar>
                  <div className="min-w-0 flex-1">
                    <h3 className="font-bold text-foreground">{testimonial.name}</h3>
                    <span className="text-muted-foreground block text-xs font-bold uppercase tracking-widest mt-0.5">
                      {testimonial.role}
                    </span>
                  </div>
                </div>
                <blockquote className="mt-6">
                  <p className="text-sm leading-relaxed text-balance text-muted-foreground font-medium italic">
                    "{testimonial.quote}"
                  </p>
                </blockquote>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
