"use client"

import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Card, CardContent } from '@/components/ui/card'
import { CardDecorator } from '@/components/card-decorator'
import { Rocket, Shield, Users, Trophy } from 'lucide-react'

const values = [
  {
    icon: Rocket,
    title: 'Infrastruktur Murni',
    description: 'Kami membangun jaringan dari nol menggunakan teknologi fiber optik murni terbaru untuk menjamin keunggulan performa.'
  },
  {
    icon: Shield,
    title: 'Keamanan Data',
    description: 'Privasi pelanggan adalah prioritas. Kami menerapkan standar enkripsi terbaru untuk menjaga setiap bit data Anda.'
  },
  {
    icon: Users,
    title: 'Layanan Personal',
    description: 'Setiap pelanggan adalah mitra bagi kami. Bantuan teknis kami berikan secara personal dan penuh dedikasi.'
  },
  {
    icon: Trophy,
    title: 'Pelopor Inovasi',
    description: 'Terus berinovasi menghadirkan solusi digital yang memudahkan kehidupan masyarakat Indonesia di era modern.'
  }
]

export function AboutSection() {
  return (
    <section id="about" className="py-24 sm:py-32 bg-background">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-4xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Tentang Eugine Media</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-6 text-foreground">
            Mitra Transformasi Digital Terpercaya di Indonesia
          </h2>
          <p className="text-lg text-muted-foreground mb-8 font-medium">
            Eugine Media Group lahir dari semangat untuk memberikan akses internet berkualitas tinggi tanpa batas. Kami mengintegrasikan infrastruktur fiber ke dalam ekosistem digital yang cerdas dan handal.
          </p>
        </div>

        {/* Modern Values Grid - EXACT 1:1 STYLING */}
        <div className="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
          {values.map((value, index) => (
            <Card key={index} className='group shadow-none border-border/50 bg-card/50 backdrop-blur-sm'>
              <CardContent className='p-8'>
                <div className='flex flex-col items-center text-center'>
                  <CardDecorator>
                    <value.icon className='h-8 w-8 text-primary' aria-hidden />
                  </CardDecorator>
                  <h3 className='mt-8 text-lg font-bold text-foreground'>{value.title}</h3>
                  <p className='text-muted-foreground mt-4 text-sm font-medium leading-relaxed'>{value.description}</p>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>

        {/* Call to Action */}
        <div className="mt-20 text-center">
          <p className="mb-8 font-bold text-primary animate-pulse">
            Bersama Membangun Konektivitas Bangsa yang Lebih Baik
          </p>
          <div className="flex flex-col sm:flex-row gap-4 justify-center">
            <Button size="lg" className="cursor-pointer font-bold px-10 h-12" asChild>
              <a href="/register">Mulai Langganan</a>
            </Button>
            <Button size="lg" variant="outline" className="cursor-pointer font-bold px-10 h-12" asChild>
              <a href="#contact">Cek Jangkauan</a>
            </Button>
          </div>
        </div>
      </div>
    </section>
  )
}
