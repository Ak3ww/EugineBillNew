"use client"

import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from "@/components/ui/accordion"
import { Badge } from '@/components/ui/badge'

const faqs = [
  {
    question: "Apa keunggulan Eugine Media Group dibanding ISP lain?",
    answer: "Kami menggunakan infrastruktur fiber optik murni (FTTH) 100% dengan rasio bandwidth simetris dan SLA jaringan 99.9% untuk memastikan koneksi Anda selalu dalam performa terbaik."
  },
  {
    question: "Berapa lama waktu proses instalasi?",
    answer: "Proses instalasi standarnya memakan waktu 1-3 hari kerja setelah pendaftaran disetujui, tergantung pada tingkat kerumitan di lokasi pelanggan."
  },
  {
    question: "Apakah ada batasan kuota atau FUP?",
    answer: "Semua paket internet kami bersifat Truly Unlimited. Kami tidak menerapkan kebijakan FUP (Fair Usage Policy) sehingga kecepatan internet Anda tidak akan turun meskipun pemakaian banyak."
  },
  {
    question: "Bagaimana cara melakukan pembayaran tagihan?",
    answer: "Pembayaran dapat dilakukan dengan mudah melalui Transfer Bank, E-Wallet (OVO, Dana, LinkAja), minimarket (Indomaret/Alfamart), atau melalui portal pelanggan kami."
  },
  {
    question: "Apakah tersedia bantuan teknis di hari libur?",
    answer: "Ya, tim Technical Support kami siap membantu Anda 24 jam sehari, 7 hari seminggu, termasuk di hari libur nasional."
  }
]

export function FaqSection() {
  return (
    <section id="faq" className="py-24 sm:py-32 bg-muted/30 transition-colors duration-300">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-4xl">
          <div className="text-center mb-16">
            <Badge variant="outline" className="mb-4">Edukasi</Badge>
            <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground text-balance">
              Pertanyaan yang Sering Diajukan
            </h2>
            <p className="text-lg text-muted-foreground font-medium">
              Temukan jawaban cepat mengenai layanan internet, instalasi, dan dukungan teknis kami.
            </p>
          </div>

          <Accordion type="single" collapsible className="w-full space-y-4">
            {faqs.map((faq, index) => (
              <AccordionItem key={index} value={`item-${index}`} className="border border-border/50 bg-background/50 rounded-xl px-4 transition-all hover:bg-background">
                <AccordionTrigger className="text-left font-bold text-foreground hover:no-underline py-6">
                  {faq.question}
                </AccordionTrigger>
                <AccordionContent className="text-muted-foreground font-medium pb-6 leading-relaxed">
                  {faq.answer}
                </AccordionContent>
              </AccordionItem>
            ))}
          </Accordion>
        </div>
      </div>
    </section>
  )
}
