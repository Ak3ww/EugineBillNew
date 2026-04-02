"use client"

import { CircleHelp } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion'
import { Badge } from '@/components/ui/badge'
import { getContent } from '@/lib/utils'

type FaqItem = {
  value: string
  question: string
  answer: string
}

const defaultFaqItems: FaqItem[] = [
  {
    value: 'item-1',
    question: 'Berapa lama proses pasang baru?',
    answer:
      'Proses aktivasi dan instalasi biasanya memakan waktu 1-3 hari kerja setelah survei lokasi dinyatakan lolos (tercover jaringan).',
  },
  {
    value: 'item-2',
    question: 'Apakah ada biaya instalasi?',
    answer:
      'Saat ini kami sedang mengadakan promo GRATIS biaya instalasi untuk semua paket Home dan Gamer di wilayah tertentu.',
  },
  {
    value: 'item-3',
    question: 'Apakah kuota internet benar-benar unlimited?',
    answer:
      'Ya! Semua paket internet Eugine Media Group benar-benar unlimited tanpa batas FUP (Fair Usage Policy). Anda bisa browsing sepuasnya tanpa takut kecepatan turun.',
  },
  {
    value: 'item-4',
    question: 'Bagaimana jika terjadi gangguan jaringan?',
    answer:
      'Tim dukungan teknis kami siap membantu 24/7. Anda bisa menghubungi kami melalui WhatsApp Messenger atau Call Center untuk penanganan cepat.',
  },
  {
    value: 'item-5',
    question: 'Apakah bisa upgrade atau downgrade paket?',
    answer:
      'Tentu! Anda bisa mengubah paket layanan kapan saja melalui Portal Pelanggan atau menghubungi layanan pelanggan kami.',
  },
  {
    value: 'item-6',
    question: 'Metode pembayaran apa saja yang didukung?',
    answer:
      'Kami mendukung berbagai metode pembayaran mulai dari Transfer Bank, E-Wallet (OVO, GoPay, Dana), hingga pembayaran tunai di gerai retail mitra kami.',
  },
]

export function FaqSection() {
  const items = getContent('faq', defaultFaqItems)

  return (
    <section id="faq" className="py-24 sm:py-32 font-sans">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">
            {getContent('faq_badge', 'FAQ')}
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            {getContent('faq_title', 'Pertanyaan Umum')}
          </h2>
          <p className="text-lg text-muted-foreground text-balance">
            {getContent('faq_description', 'Segala hal yang perlu Anda ketahui tentang layanan internet dan solusi IT kami. Masih punya pertanyaan? Kami siap membantu!')}
          </p>
        </div>

        {/* FAQ Content */}
        <div className="max-w-4xl mx-auto">
          <div className='bg-transparent'>
            <div className='p-0'>
              <Accordion type='single' collapsible className='space-y-4'>
                {items.map((item: any) => (
                  <AccordionItem key={item.value} value={item.value} className='rounded-xl border bg-card/50 overflow-hidden shadow-sm'>
                    <AccordionTrigger className='cursor-pointer items-center gap-4 py-4 px-6 hover:no-underline hover:bg-accent/5 transition-all text-start'>
                      <div className='flex items-center gap-4 text-start'>
                        <div className='bg-primary/10 text-primary flex size-10 shrink-0 items-center justify-center rounded-full'>
                          <CircleHelp className='size-5' />
                        </div>
                        <span className='font-bold text-foreground text-base sm:text-lg'>{item.question}</span>
                      </div>
                    </AccordionTrigger>
                    <AccordionContent className='px-6 pb-6 pt-0 text-muted-foreground leading-relaxed text-sm sm:text-base border-t mt-4 pt-4'>
                      {item.answer}
                    </AccordionContent>
                  </AccordionItem>
                ))}
              </Accordion>
            </div>
          </div>

          {/* Contact Support CTA */}
          <div className="text-center mt-12 bg-muted/30 p-8 rounded-2xl border border-dashed">
            <p className="text-muted-foreground mb-6 font-medium">
              Masih punya pertanyaan? Kami di sini untuk membantu.
            </p>
            <Button className='cursor-pointer px-8 font-bold' asChild>
              <a href="#contact">
                Hubungi Dukungan
              </a>
            </Button>
          </div>
        </div>
      </div>
    </section>
  )
}
