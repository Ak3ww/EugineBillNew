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
    quote: 'Order PC buat kebutuhan kantor, pengiriman cepat dan instalasi gratis barang bagus. Rekomendasi untuk pengadaan IT perusahaan. Tim support mereka juga sangat kooperatif untuk konsultasi spesifikasi hardware sebelum pembelian.',
  },
  {
    name: 'Wijaya Kusuma',
    packageName: 'Paket Platinum 75 Mbps',
    quote: 'Pemasangan UPS di BSI cabang Bogor, pengerjaan cepat dan bekerja dengan baik dan lancar. Teknisi sangat profesional dan rapih.',
  },
  {
    name: 'Roby Kusna',
    packageName: 'Paket Hemat 20 Mbps',
    quote: 'COD PC selernya santai ngejelasinnya juga jelas, barang sesuai dengan deskripsi. Transaksi aman dan nyaman.',
  },
  {
    name: 'Hayati Nur',
    packageName: 'Paket Spesial 30 Mbps',
    quote: 'Kabel Wifi putus tengah malem, kontak Admin teknisinya langsung dateng pelayanannya cepat. Support 24/7 nya luar biasa. Jarang ISP yang bisa begini responsifnya di jam-jam tidak wajar.',
  },
  {
    name: 'Andi Wijaya',
    packageName: 'Paket Spesial 30 Mbps',
    quote: 'Internet paling stabil untuk mabar Mobile Legends. Ping selalu hijau di bawah 20ms. Mantap Eugine Media!',
  },
  {
    name: 'Siska Pratama',
    packageName: 'Paket Hemat 20 Mbps',
    quote: 'Sangat terbantu untuk WFH dan sekolah daring anak-anak. Harganya terjangkau banget buat kantong keluarga.',
  },
  {
    name: 'Rizky Ramadhan',
    packageName: 'Paket Premium 50 Mbps',
    quote: 'Uptime-nya luar biasa. Sejak pasang EMG, cafe saya gak pernah dapet komplain wifi lemot lagi dari pelanggan. Bandwidth simetris sangat membantu untuk POS system dan streaming musik sekaligus.',
  },
  {
    name: 'Budi Santoso',
    packageName: 'Paket Platinum 75 Mbps',
    quote: 'Streaming 4K lancar jaya tanpa buffering. Teknisi pasangnya juga rapih dan ramah.',
  },
  {
    name: 'Dewi Lestari',
    packageName: 'Paket Hemat 20 Mbps',
    quote: 'Layanannya responsif. Pernah ada kendala router, langsung dikirim teknisi di hari yang sama. Customer service terbaik yang pernah saya alami dari ISP manapun.',
  },
  {
    name: 'Agus Setiawan',
    packageName: 'Paket Premium 50 Mbps',
    quote: 'Bandwidth simetris sangat ngebantu buat upload file kerjaan yang gede-gede ke cloud server.',
  },
]

export function TestimonialsSection() {
  const items: Testimonial[] = getContent('testimonials', defaultTestimonials)

  return (
    <section id="testimonials" className="py-24 sm:py-32">
      <div className="container mx-auto px-8 sm:px-6">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Testimoni Pelanggan</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            Dipercaya Pelanggan di Seluruh Jaringan
          </h2>
          <p className="text-lg text-muted-foreground">
            Ribuan pelanggan telah mempercayakan konektivitas dan solusi IT mereka kepada Eugine Media Group.
          </p>
        </div>

        {/* Testimonials Masonry Grid */}
        <div className="columns-1 gap-4 md:columns-2 md:gap-6 lg:columns-3 lg:gap-4">
          {items.map((testimonial, index) => (
            <Card key={index} className="mb-6 break-inside-avoid shadow-none lg:mb-4">
              <CardContent>
                <div className="flex items-start gap-4">
                  <Avatar className="bg-primary/10 text-primary size-12 shrink-0 border border-primary/20">
                    <AvatarFallback className="font-bold uppercase">
                      {testimonial.name ? (
                        testimonial.name
                          .split(' ')
                          .map(n => n[0])
                          .join('')
                          .substring(0, 2)
                      ) : '??'}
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

