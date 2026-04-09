"use client"

import { Badge } from '@/components/ui/badge'
import { Card, CardContent } from '@/components/ui/card'
import { Wifi, ShieldCheck, Zap, Headphones, Globe, Smartphone } from 'lucide-react'

const features = [
  {
    icon: Wifi,
    title: 'Fiber Optik Murni',
    description: 'Infrastruktur 100% fiber optik hingga ke dalam rumah tanpa interferensi elektromagnetik.'
  },
  {
    icon: Zap,
    title: 'Kecepatan Simetris',
    description: 'Nkmati rasio upload dan download yang seimbang untuk kelancaran video conference dan gaming.'
  },
  {
    icon: ShieldCheck,
    title: 'Mission-Critical Reliability',
    description: 'Jaringan dengan tingkat keandalan tinggi dan proteksi DDoS proaktif untuk keamanan data Anda.'
  },
  {
    icon: Headphones,
    title: 'Support 24/7',
    description: 'Tim bantuan teknis profesional yang siap membantu Anda kapan saja melalui hotline prioritas.'
  },
  {
    icon: Globe,
    title: 'IP Public Dynamic',
    description: 'Dukungan IP public untuk kebutuhan remote akses CCTV dan perangkat smart home Anda.'
  },
  {
    icon: Smartphone,
    title: 'Smart Application',
    description: 'Kelola tagihan, cek pemakaian, dan lapor gangguan dalam satu aplikasi mobile yang intuitif.'
  }
]

export function FeaturesSection() {
  return (
    <section id="features" className="py-24 sm:py-32 transition-colors duration-300">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Fitur Layanan</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            Teknologi Terdepan untuk Anda
          </h2>
          <p className="text-lg text-muted-foreground font-medium">
            Kami menghadirkan fitur-fitur kelas enterprise ke dalam jaringan residensial untuk performa internet maksimal.
          </p>
        </div>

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
