"use client"

import { Card, CardContent } from '@/components/ui/card'
import { Avatar, AvatarFallback } from '@/components/ui/avatar'
import { Badge } from '@/components/ui/badge'
import { getContent } from '@/lib/utils'

type Testimonial = {
  name: string
  packageName: string
  quote: string
}

const defaultTestimonials: Testimonial[] = [
  {
    name: 'Ahmad',
    packageName: 'Paket Hemat 20 Mbps',
    quote: 'Pengiriman dan Pemasangan sangat efisien dan telaten, produk tidak ada gangguan. Layanan internetnya stabil untuk WFH setiap hari tanpa kendala.',
  },
  {
    name: 'Iyan37',
    packageName: 'Paket Spesial 30 Mbps',
    quote: 'Malem-malem laptop rusak butuh buat kerja, pengerjaan cepat, ditinggal malem paginya bisa diambil. Sangat membantu saat darurat.',
  },
  {
    name: 'Cintya Dewi',
    packageName: 'Paket Premium 50 Mbps',
    quote: 'Order PC buat kebutuhan kantor, pengiriman cepat dan instalasi gratis barang bagus. Rekomendasi untuk pengadaan IT perusahaan.',
  },
  {
    name: 'Wijaya Kusuma',
    packageName: 'Paket Platinum 75 Mbps',
    quote: 'Pemasangan UPS di BSI cabang Bogor, pengerjaan cepat dan bekerja dengan baik dan lancar. Teknisi sangat profesional.',
  },
  {
    name: 'Roby Kusna',
    packageName: 'Paket Hemat 20 Mbps',
    quote: 'COD PC selernya santai ngejelasinnya juga jelas, barang sesuai dengan deskripsi. Transaksi aman dan nyaman.',
  },
  {
    name: 'Hayati Nur',
    packageName: 'Paket Spesial 30 Mbps',
    quote: 'Kabel Wifi putus tengah malem, kontak Admin teknisinya langsung dateng pelayanannya cepat. Support 24/7 nya luar biasa.',
  }
]

export function TestimonialsSection() {
  const items: Testimonial[] = getContent('testimonials', defaultTestimonials)

  return (
    <section id="testimonials" className="py-24 sm:py-32">
      <div className="container mx-auto px-8 sm:px-6">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">
            {getContent('testimonials_badge', 'Testimoni Pelanggan')}
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground">
            {getContent('testimonials_title', 'Apa Kata Mereka Tentang EGM?')}
          </h2>
          <p className="text-lg text-muted-foreground">
            {getContent('testimonials_description', 'Ribuan pelanggan telah mempercayakan konektivitas mereka kepada Eugine Media Group.')}
          </p>
        </div>

        {/* Testimonials Masonry Grid */}
        <div className="columns-1 gap-4 md:columns-2 md:gap-6 lg:columns-3 lg:gap-4">
          {items.map((testimonial, index) => (
            <Card key={index} className="mb-6 break-inside-avoid shadow-none lg:mb-4 border">
              <CardContent className="pt-6">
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
                  <p className="text-sm leading-relaxed text-balance text-muted-foreground">{testimonial.quote}</p>
                </blockquote>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
