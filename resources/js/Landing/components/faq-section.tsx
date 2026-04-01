import React from 'react'
import { Badge } from './ui/badge'
import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from './ui/accordion'

const faqs = [
  {
    question: "Apa itu Eugine Media Group (EGM)?",
    answer: "Eugine Media Group adalah penyedia layanan IT dan Jaringan Terintegrasi yang menyediakan solusi Internet Fiber Optik, Managed Service Jaringan, dan berbagai kebutuhan IT lainnya sejak 2014."
  },
  {
    question: "Bagaimana cara berlangganan paket internet?",
    answer: "Sangat mudah! Anda dapat memilih paket di bagian 'Paket Internet', klik 'Pilih Paket', dan tim kami akan segera menghubungi Anda untuk proses instalasi yang cepat dan telaten."
  },
  {
    question: "Apakah internet EGM benar-benar unlimited?",
    answer: "Ya, layanan internet kami benar-benar unlimited tanpa FUP (Fair Usage Policy), sehingga Anda dapat menikmati koneksi stabil tanpa khwatir kecepatan menurun di akhir bulan."
  },
  {
    question: "Berapa lama proses instalasi jaringan?",
    answer: "Proses instalasi biasanya memakan waktu 1-2 hari kerja setelah pendaftaran, tergantung pada lokasi dan ketersediaan node infrastruktur di area Anda."
  },
  {
    question: "Bagaimana jika terjadi gangguan jaringan?",
    answer: "Kami memiliki tim Monitoring NOC 24/7. Anda dapat menghubungi WhatsApp Support kami langsung, dan teknisi kami akan segera merespon dengan cepat sesuai dengan Symmetry Support Protocol kami."
  }
]

export const FaqSection = () => {
  return (
    <section id="faq" className="container py-24 sm:py-32 relative overflow-hidden bg-muted/20">
      <div className="max-w-4xl mx-auto space-y-16">
        <div className="text-center space-y-6" data-aos="fade-up">
          <Badge variant="outline" className="text-[11px] font-black uppercase tracking-[0.8em]">
            Support Central
          </Badge>
          <h2 className="text-3xl md:text-5xl font-black italic uppercase tracking-tighter underline decoration-primary/5 underline-offset-[20px]">
            Frequently Asked Questions
          </h2>
          <p className="text-muted-foreground font-bold uppercase text-[12px] tracking-[0.3em] opacity-80">
            Segala Hal Yang Perlu Anda Ketahui Mengenai Layanan Kami
          </p>
        </div>

        <div className="rounded-[3rem] border border-border/50 bg-card p-8 md:p-14 shadow-2xl" data-aos="fade-up" data-aos-delay="200">
          <Accordion type="single" collapsible className="w-full space-y-4">
            {faqs.map((faq, index) => (
              <AccordionItem key={index} value={`item-${index}`} className="border-none">
                <AccordionTrigger className="text-lg font-black italic uppercase tracking-tighter hover:text-primary transition-all text-left py-6 px-4 hover:no-underline">
                  {faq.question}
                </AccordionTrigger>
                <AccordionContent className="text-[15px] font-bold text-muted-foreground leading-relaxed italic px-4 pb-6 opacity-90">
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
