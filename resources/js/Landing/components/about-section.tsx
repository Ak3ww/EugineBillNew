"use client"

import { Badge } from '@/components/ui/badge'
import { Card, CardContent } from '@/components/ui/card'
import { CardDecorator } from '@/components/card-decorator'
import { Rocket, Shield, Users, Trophy } from 'lucide-react'

const values = [
  {
    icon: Rocket,
    title: 'Inovasi Tanpa Henti',
    description: 'Kami terus memperbarui infrastruktur untuk menghadirkan teknologi internet terbaru bagi pelanggan kami.'
  },
  {
    icon: Shield,
    title: 'Keamanan Data',
    description: 'Proteksi privasi dan data pelanggan adalah prioritas utama dalam setiap lapisan infrastruktur kami.'
  },
  {
    icon: Users,
    title: 'Layanan Personal',
    description: 'Kami percaya setiap pelanggan berhak mendapatkan dukungan teknis yang personal dan berdedikasi.'
  },
  {
    icon: Trophy,
    title: 'Kualitas Teruji',
    description: 'Pengalaman bertahun-tahun dalam mengoperasikan jaringan ISP dengan standar kualitas internasional.'
  }
]

export function AboutSection() {
  return (
    <section id="about" className="py-24 sm:py-32 transition-colors duration-300">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-4xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Tentang Kami</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-6">
            Membangun Masa Depan Digital Indonesia
          </h2>
          <p className="text-lg text-muted-foreground mb-8 font-medium">
            Eugine Media Group didirikan dengan visi untuk mendemokratisasi akses internet berkecepatan tinggi. Kami mengombinasikan keunggulan teknis dengan empati pelanggan untuk memberikan pengalaman konektivitas yang sesungguhnya.
          </p>
        </div>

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
      </div>
    </section>
  )
}
