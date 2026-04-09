"use client"

import { Badge } from '@/components/ui/badge'
import { Card, CardContent } from '@/components/ui/card'
import { Wifi, ShieldCheck, Zap, Headphones, Globe, Smartphone } from 'lucide-react'

const features = [
  {
    icon: Wifi,
    title: 'Fiber Optik Murni',
    description: 'Koneksi internet tanpa gangguan menggunakan infrastruktur fiber optik 100% sampai ke dalam rumah Anda.'
  },
  {
    icon: Zap,
    title: 'Kecepatan Simetris',
    description: 'Kecepatan unggah (upload) dan unduh (download) yang seimbang untuk performa maksimal di semua aktivitas digital.'
  },
  {
    icon: ShieldCheck,
    title: 'Keamanan Tingkat Tinggi',
    description: 'Proteksi jaringan proaktif untuk menjaga privasi data Anda selama berselancar di internet.'
  },
  {
    icon: Headphones,
    title: 'Dukungan Prioritas',
    description: 'Tim bantuan teknis siap sedia 24 jam sehari, 7 hari seminggu untuk memastikan koneksi Anda tetap lancar.'
  },
  {
    icon: Globe,
    title: 'IP Public Dynamic',
    description: 'Dukungan IP public untuk kebutuhan remote akses, server rumahan, atau perangkat pintar (IoT) Anda.'
  },
  {
    icon: Smartphone,
    title: 'Aplikasi Manajemen',
    description: 'Kontrol penuh akun Anda, cek tagihan, dan lapor gangguan dalam satu genggaman melalui aplikasi mobile.'
  }
]

export function FeaturesSection() {
  return (
    <section id="features" className="py-24 sm:py-32">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Kenapa Pilih Kami?</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground">
            Layanan Internet Tanpa Kompromi
          </h2>
          <p className="text-lg text-muted-foreground font-medium">
            Kami menghadirkan standar baru dalam layanan internet residensial dan bisnis dengan teknologi tercanggih.
          </p>
        </div>

        {/* Features Grid - EXACT 1:1 STYLING */}
        <div className="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
          {features.map((feature, index) => (
            <Card key={index} className="group border-border/50 bg-card/30 backdrop-blur-sm hover:border-primary/50 transition-all duration-300 shadow-none">
              <CardContent className="p-8">
                <div className="mb-6 flex size-12 items-center justify-center rounded-2xl bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-primary-foreground">
                  <feature.icon className="h-6 w-6" />
                </div>
                <h3 className="text-xl font-bold text-foreground mb-3 tracking-tight">
                  {feature.title}
                </h3>
                <p className="text-sm font-medium leading-relaxed text-muted-foreground">
                  {feature.description}
                </p>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
