"use client"

import { Card, CardContent } from '@/components/ui/card'
import { Avatar, AvatarFallback } from '@/components/ui/avatar'
import { Badge } from '@/components/ui/badge'

type Testimonial = {
  name: string
  packageName: string
  quote: string
}

const testimonials: Testimonial[] = [
  {
    name: 'Andi Wijaya',
    packageName: 'Paket Gamer 30 Mbps',
    quote: 'Internet paling stabil untuk mabar Mobile Legends. Ping selalu hijau di bawah 20ms. Mantap Eugine Media!',
  },
  {
    name: 'Siska Pratama',
    packageName: 'Paket Home 10 Mbps',
    quote: 'Sangat terbantu untuk WFH dan sekolah daring anak-anak. Harganya terjangkau banget buat kantong keluarga.',
  },
  {
    name: 'Rizky Ramadhan',
    packageName: 'Paket Business 50 Mbps',
    quote: 'Uptime-nya luar biasa. Sejak pasang EGM, cafe saya gak pernah dapet komplain wifi lemot lagi dari pelanggan.',
  },
  {
    name: 'Budi Santoso',
    packageName: 'Paket Gamer 30 Mbps',
    quote: 'Streaming 4K lancar jaya tanpa buffering. Teknisi pasangnya juga rapi dan ramah.',
  },
  {
    name: 'Dewi Lestari',
    packageName: 'Paket Home 10 Mbps',
    quote: 'Layanannya responsif. Pernah ada kendala router, langsung dikirim teknisi di hari yang sama.',
  },
  {
    name: 'Agus Setiawan',
    packageName: 'Paket Business 50 Mbps',
    quote: 'Bandwidth simetris sangat ngebantu buat upload file kerjaan yang gede-gede ke cloud server.',
  },
]

export function TestimonialsSection() {
  return (
    <section id="testimonials" className="py-24 sm:py-32">
      <div className="container mx-auto px-8 sm:px-6">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Testimoni Pelanggan</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            Apa Kata Mereka Tentang EGM?
          </h2>
          <p className="text-lg text-muted-foreground">
            Ribuan pelanggan telah mempercayakan konektivitas mereka kepada Eugine Media Group.
          </p>
        </div>

        {/* Testimonials Masonry Grid */}
        <div className="columns-1 gap-4 md:columns-2 md:gap-6 lg:columns-3 lg:gap-4">
          {testimonials.map((testimonial, index) => (
            <Card key={index} className="mb-6 break-inside-avoid shadow-none lg:mb-4">
              <CardContent>
                <div className="flex items-start gap-4">
                  <Avatar className="bg-primary/10 text-primary size-12 shrink-0 border border-primary/20">
                    <AvatarFallback className="font-bold">
                      {testimonial.name
                        .split(' ')
                        .map(n => n[0])
                        .join('')}
                    </AvatarFallback>
                  </Avatar>

                  <div className="min-w-0 flex-1">
                    <a href="#" onClick={e => e.preventDefault()} className="cursor-pointer">
                      <h3 className="font-bold hover:text-primary transition-colors">{testimonial.name}</h3>
                    </a>
                    <Badge variant="secondary" className="mt-1 text-[10px] font-black uppercase tracking-wider">
                      {testimonial.packageName}
                    </Badge>
                  </div>
                </div>

                <blockquote className="mt-4">
                  <p className="text-sm leading-relaxed text-balance">{testimonial.quote}</p>
                </blockquote>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
