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
import { Image3D } from '@/components/image-3d'
import { getContent } from '@/lib/utils'

const mainFeatures = [
  {
    icon: Zap,
    title: 'High-Speed Fiber Optic',
    description: 'Infrastruktur internet cepat dan stabil dengan latency rendah.'
  },
  {
    icon: Database,
    title: 'Network Infrastructure',
    description: 'Layanan instalasi kabel optik, router, dan perangkat akses poin.'
  },
  {
    icon: Package,
    title: 'IT Supplier',
    description: 'Menyediakan perangkat keras IT berkualitas untuk kebutuhan Anda.'
  },
  {
    icon: Users,
    title: 'Managed Services',
    description: 'Pemantauan proaktif dan pemeliharaan sistem 24/7.'
  }
]

const secondaryFeatures = [
  {
    icon: BarChart3,
    title: 'Business Analytics',
    description: 'Dashboard analytics untuk memantau performa jaringan Anda.'
  },
  {
    icon: Palette,
    title: 'Premium Support',
    description: 'Bantuan teknis dari tim profesional dan berpengalaman.'
  },
  {
    icon: Layout,
    title: 'Custom Solutions',
    description: 'Solusi IT yang dirancang khusus untuk kebutuhan bisnis Anda.'
  },
  {
    icon: Crown,
    title: 'Service Excellence',
    description: 'Komitmen kami memberikan layanan terbaik dan terpercaya.'
  }
]

export function FeaturesSection() {
  return (
    <section id="features" className="py-24 sm:py-32 bg-muted/30">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">
            {getContent('features_badge', 'EMG Services')}
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            {getContent('features_title', 'Solusi Menyeluruh untuk Kebutuhan IT Anda')}
          </h2>
          <p className="text-lg text-muted-foreground">
            {getContent('features_description', 'Eugine Media Group menyediakan berbagai layanan teknologi informasi dan jaringan untuk mendukung transformasi digital bisnis Anda.')}
          </p>
        </div>

        {/* First Feature Section */}
        <div className="grid items-center gap-12 lg:grid-cols-2 lg:gap-8 xl:gap-16 mb-24">
          {/* Left Image */}
          <Image3D
            lightSrc="feature-1-light.png"
            darkSrc="feature-1-dark.png"
            alt="IT Services"
            direction="left"
          />
          {/* Right Content */}
          <div className="space-y-6">
            <div className="space-y-4">
              <h3 className="text-2xl font-semibold tracking-tight text-balance sm:text-3xl text-foreground">
                {getContent('features_left_title', 'Layanan Infrastruktur Jaringan Terbaik')}
              </h3>
              <p className="text-muted-foreground text-base text-pretty">
                {getContent('features_left_description', 'Kami membangun dan mengelola infrastruktur jaringan yang handal, memastikan bisnis Anda tetap terhubung tanpa hambatan.')}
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
              <Button size="lg" className="cursor-pointer text-foreground" asChild>
                <a href="#about" className='flex items-center'>
                  Tentang Kami
                  <ArrowRight className="ms-2 size-4" aria-hidden="true" />
                </a>
              </Button>
              <Button size="lg" variant="outline" className="cursor-pointer text-foreground" asChild>
                <a href="#pricing">
                  Lihat Paket
                </a>
              </Button>
            </div>
          </div>
        </div>

        {/* Second Feature Section - Flipped Layout */}
        <div className="grid items-center gap-12 lg:grid-cols-2 lg:gap-8 xl:gap-16">
          {/* Left Content */}
          <div className="space-y-6 order-2 lg:order-1">
            <div className="space-y-4">
              <h3 className="text-2xl font-semibold tracking-tight text-balance sm:text-3xl text-foreground">
                {getContent('features_right_title', 'Didukung oleh tim profesional berlisensi')}
              </h3>
              <p className="text-muted-foreground text-base text-pretty">
                {getContent('features_right_description', 'Setiap komponen infrastruktur kami mengikuti standar industri dengan dokumentasi lengkap dan arsitektur kode yang bersih untuk integrasi yang mulus.')}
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
              <Button size="lg" className="cursor-pointer">
                <a href="#contact" className='flex items-center'>
                  Hubungi Kami
                  <ArrowRight className="ms-2 size-4" aria-hidden="true" />
                </a>
              </Button>
              <Button size="lg" variant="outline" className="cursor-pointer">
                <a href="#">
                  Bantuan Teknis
                </a>
              </Button>
            </div>
          </div>

          {/* Right Image */}
          <Image3D
            lightSrc="feature-2-light.png"
            darkSrc="feature-2-dark.png"
            alt="Performance dashboard"
            direction="right"
            className="order-1 lg:order-2"
          />
        </div>
      </div>
    </section>
  )
}
