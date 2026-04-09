"use client"

import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Card, CardContent } from '@/components/ui/card'
import { CardDecorator } from './card-decorator'
import { Wifi, ShieldCheck, Zap, Headphones } from 'lucide-react'

const values = [
  {
    icon: Wifi,
    title: 'Fiber Optic Murni',
    description: 'Infrastruktur 100% fiber optik hingga ke dalam rumah tanpa interferensi elektromagnetik.'
  },
  {
    icon: Zap,
    title: 'Kecepatan Simetris',
    description: 'Nikmati rasio upload dan download yang seimbang untuk kelancaran video conference dan gaming.'
  },
  {
    icon: ShieldCheck,
    title: 'High Reliability',
    description: 'Jaringan dengan tingkat keandalan tinggi dan proteksi DDoS proaktif untuk keamanan data Anda.'
  },
  {
    icon: Headphones,
    title: 'Support 24/7',
    description: 'Tim bantuan teknis profesional yang siap membantu Anda kapan saja melalui hotline prioritas.'
  }
]

export function AboutSection() {
  return (
    <section id="about" className="py-24 sm:py-32">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-4xl text-center mb-16">
          <Badge variant="outline" className="mb-4">
            Tentang EMG
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-6">
            Membangun masa depan digital Indonesia
          </h2>
          <p className="text-lg text-muted-foreground mb-8">
            Kami mendedikasikan diri untuk menyediakan akses internet berkecepatan tinggi bagi seluruh lapisan masyarakat.
            Misi kami adalah mempercepat akselerasi digital dan membantu bisnis tumbuh lebih cepat dengan konektivitas stabil.
          </p>
        </div>

        {/* Modern Values Grid with Enhanced Design */}
        <div className="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 xl:grid-cols-4 mb-12">
          {values.map((value, index) => (
            <Card key={index} className='group shadow-xs py-2'>
              <CardContent className='p-8'>
                <div className='flex flex-col items-center text-center'>
                  <CardDecorator>
                    <value.icon className='h-6 w-6' aria-hidden />
                  </CardDecorator>
                  <h3 className='mt-6 font-medium text-balance'>{value.title}</h3>
                  <p className='text-muted-foreground mt-3 text-sm'>{value.description}</p>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>

        {/* Call to Action */}
        <div className="mt-16 text-center">
          <div className="flex items-center justify-center gap-2 mb-6">
            <span className="text-muted-foreground">❤️ Melayani dengan sepenuh hati untuk komunitas digital</span>
          </div>
          <div className="flex flex-col sm:flex-row gap-4 justify-center">
            <Button size="lg" className="cursor-pointer" asChild>
              <a href="#pricing">
                Daftar Paket Sekarang
              </a>
            </Button>
            <Button size="lg" variant="outline" className="cursor-pointer" asChild>
              <a href="#contact">
                Cek Info Jangkauan
              </a>
            </Button>
          </div>
        </div>
      </div>
    </section>
  )
}
