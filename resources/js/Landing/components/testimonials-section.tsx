"use client"

import { Card, CardContent } from '@/components/ui/card'
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar'
import { Badge } from '@/components/ui/badge'

type Testimonial = {
  name: string
  role: string
  image: string
  quote: string
}

const testimonials: Testimonial[] = [
  {
    name: 'Alexandra Mitchell',
    role: 'Pelanggan Home 50 Mbps',
    image: 'https://notion-avatars.netlify.app/api/avatar?preset=female-1',
    quote:
      'Layanan internet yang luar biasa! Kecepatannya sangat stabil untuk kerja dari rumah dan meeting online tanpa hambatan.',
  },
  {
    name: 'James Thompson',
    role: 'Pemilik Kafe Digital',
    image: 'https://notion-avatars.netlify.app/api/avatar?preset=male-1',
    quote: 'Sudah mencoba berbagai provider, tapi hanya EMG yang benar-benar memberikan bandwidth simetris yang dijanjikan.',
  },
  {
    name: 'Priya Sharma',
    role: 'Content Creator',
    image: 'https://notion-avatars.netlify.app/api/avatar?preset=female-2',
    quote:
      'Proses upload video 4K jadi jauh lebih cepat sejak pindah ke EMG. Sangat merekomendasikan layanan ini untuk sesama kreator.',
  },
  {
    name: 'Robert Kim',
    role: 'IT Manager',
    image: 'https://notion-avatars.netlify.app/api/avatar?preset=male-2',
    quote:
      'Kami migrasi seluruh jaringan kantor ke EMG dalam waktu singkat. Uptime-nya benar-benar terjaga hampir 100%.',
  },
  {
    name: 'Maria Santos',
    role: 'Gamers Pro',
    image: 'https://notion-avatars.netlify.app/api/avatar?preset=female-3',
    quote:
      'Latency yang rendah bikin pengalaman gaming jadi makin seru. Gak pernah lagi ngerasa lag di saat-saat kritis pertarungan online.',
  },
  {
    name: 'Thomas Anderson',
    role: 'Wirausaha Muda',
    image: 'https://notion-avatars.netlify.app/api/avatar?preset=male-3',
    quote: 'Skalabilitas paketnya gampang banget diatur sesuai kebutuhan bisnis saya yang baru berkembang.',
  },
]

export function TestimonialsSection() {
  return (
    <section id="testimonials" className="py-24 sm:py-32">
      <div className="container mx-auto px-8 sm:px-6">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Testimonials</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            Terpercaya untuk Inovasi Digital
          </h2>
          <p className="text-lg text-muted-foreground">
            Bergabunglah dengan ribuan keluarga dan bisnis yang mempercayakan konektivitas mereka kepada Eugine Media Group.
          </p>
        </div>

        {/* Testimonials Masonry Grid - ABSOLUTE 1:1 MIRROR */}
        <div className="columns-1 gap-4 md:columns-2 md:gap-6 lg:columns-3 lg:gap-4">
          {testimonials.map((testimonial, index) => (
            <Card key={index} className="mb-6 break-inside-avoid shadow-none lg:mb-4">
              <CardContent>
                <div className="flex items-start gap-4">
                  <Avatar className="bg-muted size-12 shrink-0">
                    <AvatarImage
                      alt={testimonial.name}
                      src={testimonial.image}
                      loading="lazy"
                      width="120"
                      height="120"
                    />
                    <AvatarFallback>
                      {testimonial.name
                        .split(' ')
                        .map(n => n[0])
                        .join('')}
                    </AvatarFallback>
                  </Avatar>

                  <div className="min-w-0 flex-1">
                    <a href="#" onClick={e => e.preventDefault()} className="cursor-pointer">
                      <h3 className="font-medium hover:text-primary transition-colors">{testimonial.name}</h3>
                    </a>
                    <span className="text-muted-foreground block text-sm tracking-wide">
                      {testimonial.role}
                    </span>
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
