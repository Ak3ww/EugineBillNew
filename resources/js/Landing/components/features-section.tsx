"use client"

import {
  BarChart3,
  Zap,
  Users,
  ArrowRight,
  Database,
  Package,
  Crown,
  Layout,
  Palette
} from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Image3D } from './image-3d'

const mainFeatures = [
  {
    icon: Package,
    title: 'Infrastruktur Fiber 100%',
    description: 'Infrastruktur murni fiber optik hingga ke dalam rumah tanpa interferensi.'
  },
  {
    icon: Crown,
    title: 'Layanan Premium',
    description: 'Dukungan teknis prioritas dan SLA jaringan yang terjamin 99.9%.'
  },
  {
    icon: Layout,
    title: 'Smart Home Ready',
    description: 'Koneksi stabil yang dirancang untuk ekosistem perangkat pintar Anda.'
  },
  {
    icon: Zap,
    title: 'Update Infrastruktur',
    description: 'Kami rutin memperbarui teknologi jaringan untuk performa maksimal.'
  }
]

const secondaryFeatures = [
  {
    icon: BarChart3,
    title: 'Monitoring Terpadu',
    description: 'Pantau penggunaan dan tagihan melalui portal pelanggan yang intuitif.'
  },
  {
    icon: Palette,
    title: 'Desain Jaringan Modern',
    description: 'Menggunakan perangkat hardware kelas enterprise (Cisco/Mikrotik).'
  },
  {
    icon: Users,
    title: 'Dukungan Lokal',
    description: 'Tim lapangan yang siap sedia di area Anda untuk bantuan cepat.'
  },
  {
    icon: Database,
    title: 'IP Public Dynamic',
    description: 'Dukungan untuk kebutuhan remote CCTV dan akses server rumah.'
  }
]

export function FeaturesSection() {
  return (
    <section id="features" className="py-24 sm:py-32 bg-muted/30">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Fitur Layanan</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-balance">
            Segala yang Anda butuhkan untuk konektivitas tanpa batas
          </h2>
          <p className="text-lg text-muted-foreground">
            Eugine Media Group menyediakan infrastruktur fiber optik, solusi IT, dan dukungan teknis 24/7 untuk memastikan Anda selalu terhubung dengan dunia.
          </p>
        </div>

        {/* First Feature Section */}
        <div className="grid items-center gap-12 lg:grid-cols-2 lg:gap-8 xl:gap-16 mb-24">
          <Image3D
            lightSrc="https://images.unsplash.com/photo-1558494949-ef010cbdcc4b?q=80&w=800&auto=format&fit=crop"
            darkSrc="https://images.unsplash.com/photo-1558494949-ef010cbdcc4b?q=80&w=800&auto=format&fit=crop"
            alt="Network infrastructure"
            direction="left"
          />
          <div className="space-y-6">
            <div className="space-y-4">
              <h3 className="text-2xl font-semibold tracking-tight text-balance sm:text-3xl">
                Infrastruktur yang mempercepat akselerasi digital
              </h3>
              <p className="text-muted-foreground text-base text-pretty">
                Kami membangun jaringan dengan standar industri untuk memastikan setiap bit data terkirim dengan latensi terendah.
              </p>
            </div>

            <ul className="grid gap-4 sm:grid-cols-2">
              {mainFeatures.map((feature, index) => (
                <li key={index} className="group hover:bg-accent/5 flex items-start gap-3 p-2 rounded-lg transition-colors">
                  <div className="mt-0.5 flex shrink-0 items-center justify-center">
                    <feature.icon className="size-5 text-primary" aria-hidden="true" />
                  </div>
                  <div>
                    <h3 className="text-foreground font-medium">{feature.title}</h3>
                    <p className="text-muted-foreground mt-1 text-sm">{feature.description}</p>
                  </div>
                </li>
              ))}
            </ul>

            <div className="flex flex-col sm:flex-row gap-4 pe-4 pt-2">
              <Button size="lg" className="cursor-pointer" asChild>
                <a href="#pricing" className='flex items-center'>
                  Cek Paket Internet
                  <ArrowRight className="ms-2 size-4" aria-hidden="true" />
                </a>
              </Button>
              <Button size="lg" variant="outline" className="cursor-pointer" asChild>
                <a href="#about">
                  Pelajari Teknologi Kami
                </a>
              </Button>
            </div>
          </div>
        </div>

        {/* Second Feature Section - Flipped Layout */}
        <div className="grid items-center gap-12 lg:grid-cols-2 lg:gap-8 xl:gap-16">
          <div className="space-y-6 order-2 lg:order-1">
            <div className="space-y-4">
              <h3 className="text-2xl font-semibold tracking-tight text-balance sm:text-3xl">
                Dirancang untuk kebutuhan digital masa depan
              </h3>
              <p className="text-muted-foreground text-base text-pretty">
                Setiap komponen jaringan kami mengikuti standar internasional dengan redundansi tinggi untuk meminimalkan gangguan.
              </p>
            </div>

            <ul className="grid gap-4 sm:grid-cols-2">
              {secondaryFeatures.map((feature, index) => (
                <li key={index} className="group hover:bg-accent/5 flex items-start gap-3 p-2 rounded-lg transition-colors">
                  <div className="mt-0.5 flex shrink-0 items-center justify-center">
                    <feature.icon className="size-5 text-primary" aria-hidden="true" />
                  </div>
                  <div>
                    <h3 className="text-foreground font-medium">{feature.title}</h3>
                    <p className="text-muted-foreground mt-1 text-sm">{feature.description}</p>
                  </div>
                </li>
              ))}
            </ul>

            <div className="flex flex-col sm:flex-row gap-4 pe-4 pt-2">
              <Button size="lg" className="cursor-pointer" asChild>
                <a href="#faq" className='flex items-center'>
                  Lihat Dokumentasi Layanan
                  <ArrowRight className="ms-2 size-4" aria-hidden="true" />
                </a>
              </Button>
              <Button size="lg" variant="outline" className="cursor-pointer" asChild>
                <a href="#contact">
                  Hubungi Tim Ahli
                </a>
              </Button>
            </div>
          </div>

          <Image3D
            lightSrc="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=800&auto=format&fit=crop"
            darkSrc="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=800&auto=format&fit=crop"
            alt="Performance monitoring"
            direction="right"
            className="order-1 lg:order-2"
          />
        </div>
      </div>
    </section>
  )
}
