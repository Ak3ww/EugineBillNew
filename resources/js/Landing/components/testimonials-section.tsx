"use client"

import { Card, CardContent } from '@/components/ui/card'
import { Avatar, AvatarImage } from '@/components/ui/avatar'
import { Badge } from '@/components/ui/badge'

type Testimonial = {
  name: string
  packageName: string
  quote: string
  avatar: string
}

const testimonials: Testimonial[] = [
  {
    name: 'Budi Santoso',
    packageName: 'Paket Bisnis 100 Mbps',
    quote: 'Internetnya luar biasa stabil untuk operasional Cafe dan Warnet saya. Tidak pernah ada komplain dari pelanggan soal lag lagi!',
    avatar: '/assets/avatars/male-businessman.svg'
  },
  {
    name: 'Siti Aminah',
    packageName: 'Paket Home 50 Mbps',
    quote: 'Sangat membantu jualan online saya di rumah. Upload foto produk ribuan sekaligus tetap kencang tanpa hambatan.',
    avatar: '/assets/avatars/female-mom.svg'
  },
  {
    name: 'Agus Setiawan',
    packageName: 'Paket Home 30 Mbps',
    quote: 'Pemasangannya cepat dan rapi. Teknisi datang tepat waktu dan menjelaskan cara penggunaan dengan sangat detail.',
    avatar: '/assets/avatars/male-father.svg'
  },
  {
    name: 'Dewi Lestari',
    packageName: 'Paket Freelance 35 Mbps',
    quote: 'Sebagai desainer grafis yang WFH, saya butuh koneksi stabil buat kirim file besar ke klien luar negeri. EMG solusinya!',
    avatar: '/assets/avatars/female-dev.svg'
  },
  {
    name: 'Rian Hidayat',
    packageName: 'Paket Gamer Pro 100 Mbps',
    quote: 'Ping rendah dan stabil, sangat cocok buat push rank atau streaming di Twitch/YouTube tanpa takut frame drop.',
    avatar: '/assets/avatars/male-gamer.svg'
  },
  {
    name: 'Lestari Putri',
    packageName: 'Paket Home 20 Mbps',
    quote: 'Paketnya murah tapi kualitasnya nggak murahan. Pas banget buat anak-anak sekolah daring dan nonton streaming keluarga.',
    avatar: '/assets/avatars/female-normal.svg'
  },
  {
    name: 'Hendra Wijaya',
    packageName: 'Paket PlayStation 50 Mbps',
    quote: 'Update game puluhan GB di rental PS saya jadi kerasa ringan banget sejak pakai internet dari Eugine Media Group.',
    avatar: '/assets/avatars/male-normal.svg'
  },
  {
    name: 'Anita Sari',
    packageName: 'Paket Content Creator 75 Mbps',
    quote: 'Upload video 4K ke YouTube jadi lebih santai karena speed upload-nya simetris. Nggak pakai nunggu seharian lagi.',
    avatar: '/assets/avatars/female-socialita.svg'
  },
  {
    name: 'Faisal Akbar',
    packageName: 'Paket Biz Pro 200 Mbps',
    quote: 'Partner infrastruktur terbaik untuk kantor kami. Dokumentasi rapi dan uptime-nya bener-bener bisa diandalkan.',
    avatar: '/assets/avatars/male-dev.svg'
  },
  {
    name: 'Maya Indah',
    packageName: 'Paket Mahasiswa 20 Mbps',
    quote: 'Harganya pas di kantong mahasiswa, koneksinya lancar buat ngerjain tugas, riset, sampai kuliah online via Zoom.',
    avatar: '/assets/avatars/female-gamer.svg'
  },
  {
    name: 'Bambang Utomo',
    packageName: 'Paket Home 30 Mbps',
    quote: 'CCTV dirumah terpantau lancar dari jauh. Adminnya ramah dan penanganan gangguannya cepat, jempolan pokoknya.',
    avatar: '/assets/avatars/male-normal.svg'
  },
  {
    name: 'Sari Puspita',
    packageName: 'Paket Hemat 20 Mbps',
    quote: 'Bayar tagihan aman lewat aplikasi, internetan buat hiburan di rumah lancar jaya tanpa buffering.',
    avatar: '/assets/avatars/female-business.svg'
  }
]

export function TestimonialsSection() {
  return (
    <section id="testimonials" className="py-24 sm:py-32 bg-background">
      <div className="container mx-auto px-8 sm:px-6">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" data-slot="badge" className="mb-4 text-foreground">
            Testimonials
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground">
            Empowering Innovation Worldwide
          </h2>
          <p className="text-lg text-muted-foreground">
            Join thousands of developers and teams who trust our platform to build exceptional digital experiences.
          </p>
        </div>

        {/* Testimonials Masonry Grid */}
        <div className="columns-1 gap-4 md:columns-2 md:gap-6 lg:columns-3 lg:gap-4">
          {testimonials.map((testimonial, index) => (
            <Card key={index} data-slot="card" className="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border py-6 mb-6 break-inside-avoid shadow-none lg:mb-4">
              <CardContent data-slot="card-content" className="px-6">
                <div className="flex items-start gap-4">
                  <Avatar data-slot="avatar" className="relative flex overflow-hidden rounded-full bg-muted size-12 shrink-0">
                    <AvatarImage 
                      data-slot="avatar-image" 
                      className="aspect-square size-full" 
                      src={testimonial.avatar} 
                      alt={testimonial.name}
                      loading="lazy" 
                    />
                  </Avatar>
                  <div className="min-w-0 flex-1">
                    <a href="#" className="cursor-pointer">
                      <h3 className="font-medium hover:text-primary transition-colors text-foreground">
                        {testimonial.name}
                      </h3>
                    </a>
                    <span className="text-muted-foreground block text-sm tracking-wide">
                      {testimonial.packageName}
                    </span>
                  </div>
                </div>
                <blockquote className="mt-4">
                  <p className="text-sm leading-relaxed text-balance text-muted-foreground">
                    {testimonial.quote}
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
