"use client"

import { CircleHelp } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion'
import { Badge } from '@/components/ui/badge'

type FaqItem = {
  value: string
  question: string
  answer: string
}

const faqItems: FaqItem[] = [
  {
    value: 'item-1',
    question: 'Berapa lama proses instalasi internet?',
    answer:
      'Proses instalasi standarnya memakan waktu 1-3 hari kerja setelah pendaftaran disetujui, tergantung pada tingkat kerumitan di lokasi pelanggan.',
  },
  {
    value: 'item-2',
    question: 'Apakah ada batasan kuota atau FUP?',
    answer:
      'Semua paket internet kami bersifat Truly Unlimited. Kami tidak menerapkan kebijakan FUP (Fair Usage Policy) sehingga kecepatan internet Anda tidak akan turun meskipun pemakaian banyak.',
  },
  {
    value: 'item-3',
    question: 'Bagaimana cara melakukan pembayaran tagihan?',
    answer:
      'Pembayaran dapat dilakukan dengan mudah melalui Transfer Bank, E-Wallet (OVO, Dana, LinkAja), minimarket (Indomaret/Alfamart), atau melalui portal pelanggan kami.',
  },
  {
    value: 'item-4',
    question: 'Apakah tersedia bantuan teknis di hari libur?',
    answer:
      'Ya, tim Technical Support kami siap membantu Anda 24 jam sehari, 7 hari seminggu, termasuk di hari libur nasional.',
  },
  {
    value: 'item-5',
    question: 'Apa keunggulan EMG dibanding ISP lain?',
    answer:
      'Kami menggunakan infrastruktur fiber optik murni (FTTH) 100% dengan rasio bandwidth simetris dan SLA jaringan 99.9% untuk memastikan koneksi Anda selalu dalam performa terbaik.',
  },
]

const FaqSection = () => {
  return (
    <section id="faq" className="py-24 sm:py-32">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">FAQ</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            Frequently Asked Questions
          </h2>
          <p className="text-lg text-muted-foreground">
            Semua yang perlu Anda ketahui tentang layanan internet Eugine Media Group. Masih punya pertanyaan? Kami siap membantu!
          </p>
        </div>

        {/* FAQ Content */}
        <div className="max-w-4xl mx-auto">
          <div className='bg-transparent'>
            <div className='p-0'>
              <Accordion type='single' collapsible className='space-y-5'>
                {faqItems.map(item => (
                  <AccordionItem key={item.value} value={item.value} className='rounded-md !border bg-transparent'>
                    <AccordionTrigger className='cursor-pointer items-center gap-4 rounded-none bg-transparent py-2 ps-3 pe-4 hover:no-underline data-[state=open]:border-b'>
                      <div className='flex items-center gap-4'>
                        <div className='bg-primary/10 text-primary flex size-9 shrink-0 items-center justify-center rounded-full'>
                          <CircleHelp className='size-5' />
                        </div>
                        <span className='text-start font-semibold'>{item.question}</span>
                      </div>
                    </AccordionTrigger>
                    <AccordionContent className='p-4 bg-transparent'>{item.answer}</AccordionContent>
                  </AccordionItem>
                ))}
              </Accordion>
            </div>
          </div>

          {/* Contact Support CTA */}
          <div className="text-center mt-12">
            <p className="text-muted-foreground mb-4">
              Masih punya pertanyaan? Kami siap membantu.
            </p>
            <Button className='cursor-pointer' asChild>
              <a href="#contact">
                Hubungi Support
              </a>
            </Button>
          </div>
        </div>
      </div>
    </section>
  )
}

export { FaqSection }
