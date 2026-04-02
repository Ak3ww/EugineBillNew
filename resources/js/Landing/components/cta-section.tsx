"use client"

import { ArrowRight, TrendingUp, Package } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Separator } from '@/components/ui/separator'
import { getContent } from '@/lib/utils'

export function CTASection() {
  const ctaTitle = getContent('cta_title', 'Siap Terhubung dengan Kecepatan Tinggi Sekarang')
  const ctaDescription = getContent('cta_description', 'Dapatkan paket internet terbaik dengan teknologi fiber optik tercanggih. Nikmati koneksi stabil tanpa batas kuota untuk rumah maupun bisnis Anda.')
  const ctaButtonLabel = getContent('cta_button_label', 'Pilih Paket')

  return (
    <section className='py-16 lg:py-24 bg-muted/80 font-sans'>
      <div className='container mx-auto px-4 lg:px-8'>
        <div className='mx-auto max-w-4xl'>
          <div className='text-center'>
            <div className='space-y-8'>
              {/* Badge and Stats */}
              <div className='flex flex-col items-center gap-4'>
                <Badge variant='outline' className='flex items-center gap-2 border-primary/20 bg-primary/5 text-primary'>
                  <TrendingUp className='size-3' />
                  Layanan Terpercaya
                </Badge>

                <div className='text-muted-foreground flex items-center gap-4 text-sm font-medium'>
                  <span className='flex items-center gap-2'>
                    <div className='size-2 rounded-full bg-green-500 animate-pulse' />
                    99.9% Uptime
                  </span>
                  <Separator orientation='vertical' className='!h-4' />
                  <span className="flex items-center gap-2">5000+ Pelanggan</span>
                  <Separator orientation='vertical' className='!h-4' />
                  <span className="flex items-center gap-2">24/7 Support</span>
                </div>
              </div>

              {/* Main Content */}
              <div className='space-y-6'>
                <h2 className='text-4xl font-bold tracking-tight text-balance sm:text-5xl lg:text-6xl text-foreground'>
                  {ctaTitle.includes(' ') ? (
                    <>
                      {ctaTitle.split(' ').slice(0, -2).join(' ')}{' '}
                      <span className='relative mx-1 inline-block'>
                        <span className='bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent'>
                          {ctaTitle.split(' ').slice(-2).join(' ')}
                        </span>
                        <div className='absolute start-0 -bottom-1 h-1 w-full bg-gradient-to-r from-primary/30 to-secondary/30 rounded-full' />
                      </span>
                    </>
                  ) : ctaTitle}
                </h2>

                <p className='text-muted-foreground mx-auto max-w-2xl text-balance lg:text-xl leading-relaxed'>
                  {ctaDescription}
                </p>
              </div>

              {/* CTA Buttons */}
              <div className='flex flex-col justify-center gap-4 sm:flex-row sm:gap-6 pt-4'>
                <Button size='lg' className='cursor-pointer px-10 py-7 text-lg font-bold shadow-xl shadow-primary/20' asChild>
                  <a href='#pricing'>
                    <Package className='me-2 size-5' />
                    {ctaButtonLabel}
                  </a>
                </Button>
                <Button variant='outline' size='lg' className='cursor-pointer px-10 py-7 text-lg font-bold group border-2' asChild>
                  <a href='#contact'>
                    Hubungi Kami
                    <ArrowRight className='ms-2 size-5 transition-transform group-hover:translate-x-1' />
                  </a>
                </Button>
              </div>

              {/* Trust Indicators */}
              <div className='text-muted-foreground flex flex-wrap items-center justify-center gap-8 text-xs sm:text-sm font-medium pt-8'>
                <div className='flex items-center gap-2'>
                  <div className='size-2 rounded-full bg-green-600 dark:bg-green-400' />
                  <span>Gratis Biaya Instalasi</span>
                </div>
                <div className='flex items-center gap-2'>
                  <div className='size-2 rounded-full bg-blue-600 dark:bg-blue-400' />
                  <span>Tanpa Batasan FUP</span>
                </div>
                <div className='flex items-center gap-2'>
                  <div className='size-2 rounded-full bg-purple-600 dark:bg-purple-400' />
                  <span>Dukungan Teknis 24/7</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
