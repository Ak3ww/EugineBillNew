"use client"

import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Card, CardContent } from '@/components/ui/card'
import { CardDecorator } from '@/components/ui/card-decorator'
import { Layout, Crown, Zap, Users } from 'lucide-react'
import { getContent } from '@/lib/utils'

const values = [
  {
    icon: Layout,
    title: 'IT & Network Service',
    description: 'Pengelolaan infrastruktur jaringan (kabel optik, router, akses poin) dan pemeliharaan berkala.'
  },
  {
    icon: Zap,
    title: 'PC & Laptop Repair',
    description: 'Servis ahli untuk komputer, laptop, dan perangkat pendukung lainnya dengan diagnosa tepat.'
  },
  {
    icon: Users,
    title: '24/7 Support',
    description: 'Layanan bantuan pelanggan 24 jam untuk identifikasi masalah dan solusi kebutuhan digital Anda.'
  },
  {
    icon: Crown,
    title: 'Supplier Hardware',
    description: 'Pengadaan berbagai macam perangkat keras IT berkualitas mulai dari PC hingga aksesoris.'
  }
]

export function AboutSection() {
  const aboutBadge = getContent('about_badge', 'Tentang Eugine Media Group')
  const aboutTitle = getContent('about_title', 'Membangun Masa Depan Digital Bersama Anda')
  const aboutDescription = getContent('about_description', 'Berdiri sejak 2014, Eugine Media Group telah berkonsisten memberikan layanan informasi dan teknologi terbaik. Misi kami adalah mempercepat digitalisasi dan menyediakan konektivitas berkualitas tinggi di seluruh lapisan masyarakat.')
  const ctaText = getContent('about_cta_text', 'Arsitektur konektivitas mutakhir untuk era digital.')

  return (
    <section id="about" className="py-24 sm:py-32">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-4xl text-center mb-16">
          <Badge variant="outline" className="mb-4">
            {aboutBadge}
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-6 text-foreground">
            {aboutTitle}
          </h2>
          <p className="text-lg text-muted-foreground mb-8">
            {aboutDescription}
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
                  <h3 className='mt-6 font-medium text-balance text-foreground'>{value.title}</h3>
                  <p className='text-muted-foreground mt-3 text-sm'>{value.description}</p>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>

        {/* Call to Action */}
        <div className="mt-16 text-center">
          <div className="flex items-center justify-center gap-2 mb-6">
            <span className="text-muted-foreground">{ctaText}</span>
          </div>
          <div className="flex flex-col sm:flex-row gap-4 justify-center">
            <Button size="lg" className="cursor-pointer" asChild>
              <a href="#contact">
                Hubungi Kami
              </a>
            </Button>
            <Button size="lg" variant="outline" className="cursor-pointer" asChild>
              <a href="#features">
                Pelajari Layanan
              </a>
            </Button>
          </div>
        </div>
      </div>
    </section>
  )
}
