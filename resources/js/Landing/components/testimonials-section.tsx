"use client"

import { Card, CardContent } from '@/components/ui/card'
import { Avatar, AvatarFallback } from '@/components/ui/avatar'
import { Badge } from '@/components/ui/badge'
import { Star } from 'lucide-react'

type Testimonial = {
  name: string
  role: string
  content: string
  avatar: string
  stars: number
}

const testimonials: Testimonial[] = [
  {
    name: 'Ahmad',
    role: 'Pelanggan Internet',
    content: 'Pengiriman dan Pemasangan sangat efisien dan telaten, produk tidak ada gangguan. Layanan internetnya stabil untuk WFH.',
    avatar: 'A',
    stars: 5
  },
  {
    name: 'Iyan37',
    role: 'Pelanggan Servis IT',
    content: 'Malem" laptop rusak butuh buat kerja, pengerjaan cepat, ditingal malem paginya bisa diambil. Sangat membantu saat darurat.',
    avatar: 'I',
    stars: 5
  },
  {
    name: 'Cintya Dewi',
    role: 'Corporate Client',
    content: 'Order PC buat kebutuhan kantor, pengiriman cepat dan instalasi gratis barang bagus. Rekomendasi untuk pengadaan IT.',
    avatar: 'C',
    stars: 5
  },
  {
    name: 'Wijaya Kusuma',
    role: 'BSI Bogor',
    content: 'Pemasangan UPS di BSI cabang Bogor, pengerjaan cepat dan bekerja dengan baik dan lancar. Teknisi sangat profesional.',
    avatar: 'W',
    stars: 5
  },
  {
    name: 'Roby Kusna',
    role: 'Pelanggan Hardware',
    content: 'COD PC selernya santai ngejelasinnya juga jelas, barang sesuai dengan deskripsi. Transaksi aman dan nyaman.',
    avatar: 'R',
    stars: 5
  },
  {
    name: 'Hayati Nur',
    role: 'User Home Fiber',
    content: 'Kabel Wifi putus tengah malem, kontak Admin teknisinya langsung dateng pelayanannya cepat. Supportnya luar biasa.',
    avatar: 'H',
    stars: 5
  }
]

const UserIcon = () => (
  <svg
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    strokeWidth="1.5"
    strokeLinecap="round"
    strokeLinejoin="round"
    className="h-full w-full opacity-60 text-foreground"
  >
    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
    <circle cx="12" cy="7" r="4" />
  </svg>
)

export function TestimonialsSection() {
  return (
    <section id="testimonials" className="py-24 sm:py-32">
      <div className="container mx-auto px-8 sm:px-6">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Testimoni Pelanggan</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground">
            Apa Kata Mereka Tentang EMG?
          </h2>
          <p className="text-lg text-muted-foreground">
            Ribuan pelanggan telah mempercayakan konektivitas mereka kepada Eugine Media Group.
          </p>
        </div>

        {/* Testimonials Masonry Grid */}
        <div className="columns-1 gap-4 md:columns-2 md:gap-6 lg:columns-3 lg:gap-4">
          {testimonials.map((testimonial, index) => (
            <Card key={index} className="mb-6 break-inside-avoid shadow-none lg:mb-4 bg-muted/40">
              <CardContent className="pt-6">
                <div className="flex items-start gap-4">
                  <Avatar className="bg-primary/10 text-primary size-12 shrink-0 border border-primary/20">
                    <AvatarFallback className="font-bold">
                      <UserIcon />
                    </AvatarFallback>
                  </Avatar>

                  <div className="min-w-0 flex-1">
                    <div className="flex items-center gap-1 mb-1">
                      {[...Array(testimonial.stars)].map((_, i) => (
                        <Star key={i} className="h-3 w-3 fill-primary text-primary" />
                      ))}
                    </div>
                    <h3 className="font-bold text-foreground">{testimonial.name}</h3>
                    <div className="text-xs text-muted-foreground">{testimonial.role}</div>
                  </div>
                </div>

                <blockquote className="mt-4 text-sm leading-relaxed text-foreground italic">
                  "{testimonial.content}"
                </blockquote>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
