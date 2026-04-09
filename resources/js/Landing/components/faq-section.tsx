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
    question: "Apa itu Eugine Media Group?",
    answer: "Eugine Media Group adalah penyedia layanan infrastruktur digital dan internet fiber optik yang berfokus memberikan koneksi cepat, stabil, dan terjangkau untuk rumah serta bisnis."
  },
  {
    question: "Berapa lama proses instalasi?",
    answer: "Proses instalasi biasanya memakan waktu 1-3 hari kerja setelah pendaftaran disetujui, tergantung pada tingkat kerumitan di lokasi pelanggan."
  },
  {
    question: "Apakah ada batasan kuota (FUP)?",
    answer: "Tidak ada. Semua paket internet kami bersifat Truly Unlimited tanpa batasan kuota atau penurunan kecepatan (FUP)."
  },
  {
    question: "Bagaimana cara melakukan pembayaran?",
    answer: "Pembayaran dapat dilakukan melalui transfer bank, minimarket (Indomaret/Alfamart), E-Wallet (OVO/Dana), atau melalui portal pelanggan kami."
  },
  {
    question: "Apa yang harus dilakukan jika terjadi gangguan?",
    answer: "Anda dapat menghubungi layanan pelanggan melalui WhatsApp atau portal keluhan di website kami yang tersedia 24 jam sehari."
  }
]

export function FaqSection() {
  return (
    <section id="faq" className="py-24 sm:py-32 bg-muted/30">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-4xl">
          {/* Section Header */}
          <div className="text-center mb-16">
            <Badge variant="outline" className="mb-4">FAQ</Badge>
            <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground">
              Pertanyaan yang Sering Diajukan
            </h2>
            <p className="text-lg text-muted-foreground font-medium">
              Semua yang perlu Anda ketahui tentang layanan internet kami.
            </p>
          </div>

          {/* Accordion - EXACT 1:1 STYLING */}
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
