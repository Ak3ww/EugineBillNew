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
    role: 'Home Office Professional',
    image: '/assets/avatars/female-dev.svg',
    quote:
      'Layanan internet yang luar biasa! Kecepatannya sangat stabil untuk Zoom meeting setiap hari. Dukungan teknisnya juga sangat responsif saat ada kendala.',
  },
  {
    name: 'Budi Santoso',
    role: 'Gamer Enthusiast',
    image: '/assets/avatars/male-gamer.svg',
    quote: 'Ping-nya sangat rendah dan stabil. Sangat cocok buat mabar ML atau Valorant tanpa lag. Gak nyesel pindah ke Eugine Media!',
  },
  {
    name: 'Siti Aminah',
    role: 'Ibu Rumah Tangga',
    image: '/assets/avatars/female-mom.svg',
    quote:
      'Anak-anak senang bisa belajar online dan nonton YouTube tanpa buffering. Harganya juga ramah di kantong dibandingkan provider sebelah.',
  },
  {
    name: 'James Rodriguez',
    role: 'Digital Nomad',
    image: '/assets/avatars/male-normal.svg',
    quote:
      'Sebagai pekerja remote, koneksi internet adalah segalanya. Eugine Media memberikan uptime yang hampir sempurna selama 6 bulan terakhir.',
  },
  {
    name: 'Maria Ulfa',
    role: 'Online Shop Owner',
    image: '/assets/avatars/female-socialita.svg',
    quote:
      'Bisnis jualan online saya jadi lebih lancar. Upload katalog foto dan video produk jadi sekejap. Sangat membantu operasional harian toko kami.',
  },
  {
    name: 'Thomas Edison',
    role: 'Entrepreneur',
    image: '/assets/avatars/male-businessman.svg',
    quote: 'Integrasi layanan bisnis untuk kantor kami sangat mudah dan profesional. Sangat direkomendasikan untuk segmen enterprise.',
  },
  {
    name: 'Lisa Wang',
    role: 'Content Creator',
    image: '/assets/avatars/female-gamer.svg',
    quote:
      'Streaming 4K nggak pernah selancar ini! Upload video ke YouTube juga cepet banget. Benar-benar mendukung passion saya di dunia digital.',
  },
  {
    name: 'Michael Chen',
    role: 'Freelance Designer',
    image: '/assets/avatars/male-dev.svg',
    quote: 'Download asset desain yang besar-besar jadi nggak kerasa nunggunya. Uptime-nya mantap, jarang banget ada gangguan.',
  },
  {
    name: 'Sophie Laurent',
    role: 'Social Media Manager',
    image: '/assets/avatars/female-normal.svg',
    quote:
      'Dunia digital bergerak cepat, dan Eugine Media memastikan saya selalu terhubung dengan tren terbaru tanpa gangguan koneksi.',
  },
]

export function TestimonialsSection() {
  return (
    <section id="testimonials" className="py-24 sm:py-32 bg-background">
      <div className="container mx-auto px-8 sm:px-6">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Testimonial Pelanggan</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground">
            Apa Kata Mereka Tentang Kami?
          </h2>
          <p className="text-lg text-muted-foreground font-medium">
            Bergabunglah dengan ribuan keluarga dan bisnis yang telah mempercayakan koneksi internetnya kepada Eugine Media.
          </p>
        </div>

        {/* Testimonials Masonry Grid - EXACT 1:1 STYLING */}
        <div className="columns-1 gap-4 md:columns-2 md:gap-6 lg:columns-3 lg:gap-4">
          {testimonials.map((testimonial, index) => (
            <Card key={index} className="mb-6 break-inside-avoid shadow-none lg:mb-4 border-border/50 bg-card/50 backdrop-blur-sm">
              <CardContent className="p-6">
                <div className="flex items-start gap-4">
                  <Avatar className="bg-muted size-12 shrink-0 border border-border/10 shadow-sm">
                    <AvatarImage
                      alt={testimonial.name}
                      src={testimonial.image}
                      loading="lazy"
                    />
                    <AvatarFallback className="font-bold">
                      {testimonial.name
                        .split(' ')
                        .map(n => n[0])
                        .join('')}
                    </AvatarFallback>
                  </Avatar>

                  <div className="min-w-0 flex-1">
                    <a href="#" onClick={e => e.preventDefault()} className="cursor-pointer group">
                      <h3 className="font-bold text-foreground group-hover:text-primary transition-colors">{testimonial.name}</h3>
                    </a>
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
