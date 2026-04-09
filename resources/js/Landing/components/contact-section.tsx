"use client"

import { zodResolver } from "@hookform/resolvers/zod"
import { useForm } from "react-hook-form"
import { z } from "zod"
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from "@/components/ui/form"
import { Mail, MessageCircle, Phone, MapPin } from 'lucide-react'

const contactFormSchema = z.object({
  firstName: z.string().min(2, { message: "Nama depan minimal 2 karakter." }),
  lastName: z.string().min(2, { message: "Nama belakang minimal 2 karakter." }),
  email: z.string().email({ message: "Masukkan email yang valid." }),
  subject: z.string().min(5, { message: "Subjek minimal 5 karakter." }),
  message: z.string().min(10, { message: "Pesan minimal 10 karakter." }),
})

export function ContactSection() {
  const form = useForm<z.infer<typeof contactFormSchema>>({
    resolver: zodResolver(contactFormSchema),
    defaultValues: { firstName: "", lastName: "", email: "", subject: "", message: "" },
  })

  function onSubmit(values: z.infer<typeof contactFormSchema>) {
    console.log(values)
    alert("Pesan Anda telah terkirim! Tim kami akan segera menghubungi Anda.")
    form.reset()
  }

  return (
    <section id="contact" className="py-24 sm:py-32 bg-background transition-colors duration-300">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Hubungi Kami</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground text-balance">
            Bantuan & Layanan Konsumen
          </h2>
          <p className="text-lg text-muted-foreground font-medium">
            Tim kami siap membantu Anda mendapatkan solusi internet terbaik. Pilih kanal komunikasi yang paling nyaman bagi Anda.
          </p>
        </div>

        <div className="grid gap-8 lg:grid-cols-3">
          <div className="space-y-6 order-2 lg:order-1">
            <Card className="hover:shadow-md transition-shadow cursor-pointer border-border/50 bg-card/30 backdrop-blur-sm">
              <CardHeader>
                <CardTitle className="flex items-center gap-2 font-bold"><Phone className="h-5 w-5 text-primary" />Hotline Prioritas</CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-muted-foreground mb-4 font-medium text-sm">Hubungi layanan kami kapan saja untuk bantuan teknis dan billing.</p>
                <Button variant="outline" size="sm" className="cursor-pointer font-bold w-full" asChild><a href="tel:02112345678">021-1234-5678</a></Button>
              </CardContent>
            </Card>

            <Card className="hover:shadow-md transition-shadow cursor-pointer border-border/50 bg-card/30 backdrop-blur-sm">
              <CardHeader>
                <CardTitle className="flex items-center gap-2 font-bold"><MessageCircle className="h-5 w-5 text-primary" />WhatsApp Business</CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-muted-foreground mb-4 font-medium text-sm">Update paket dan cek jangkauan via WhatsApp Resmi.</p>
                <Button variant="outline" size="sm" className="cursor-pointer font-bold w-full" asChild><a href="#">Chat WhatsApp</a></Button>
              </CardContent>
            </Card>

            <Card className="hover:shadow-md transition-shadow cursor-pointer border-border/50 bg-card/30 backdrop-blur-sm">
              <CardHeader>
                <CardTitle className="flex items-center gap-2 font-bold"><MapPin className="h-5 w-5 text-primary" />Kantor Pusat</CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-muted-foreground mb-1 text-sm font-medium">Jl. Telekomunikasi No. 123, Bandung</p>
                <p className="text-foreground text-xs font-bold mb-4 uppercase tracking-widest text-primary/80">Jawa Barat, Indonesia</p>
                <Button variant="outline" size="sm" className="cursor-pointer font-bold w-full" asChild><a href="#">Lihat Peta</a></Button>
              </CardContent>
            </Card>
          </div>

          <div className="lg:col-span-2 order-1 lg:order-2">
            <Card className="border-border/50 bg-card/30 backdrop-blur-sm shadow-xl h-full transition-colors">
              <CardHeader>
                <CardTitle className="flex items-center gap-2 font-bold uppercase tracking-tighter"><Mail className="h-6 w-6 text-primary" />Kirim Inquiry Professional</CardTitle>
              </CardHeader>
              <CardContent>
                <Form {...form}>
                  <form onSubmit={form.handleSubmit(onSubmit)} className="space-y-6">
                    <div className="grid gap-4 sm:grid-cols-2">
                      <FormField control={form.control} name="firstName" render={({ field }) => (
                        <FormItem><FormLabel className="font-bold uppercase text-[10px] tracking-widest">Nama Depan</FormLabel>
                        <FormControl><Input placeholder="John" {...field} className="h-12 bg-background/50" /></FormControl><FormMessage /></FormItem>
                      )} />
                      <FormField control={form.control} name="lastName" render={({ field }) => (
                        <FormItem><FormLabel className="font-bold uppercase text-[10px] tracking-widest">Nama Belakang</FormLabel>
                        <FormControl><Input placeholder="Doe" {...field} className="h-12 bg-background/50" /></FormControl><FormMessage /></FormItem>
                      )} />
                    </div>
                    <FormField control={form.control} name="email" render={({ field }) => (
                      <FormItem><FormLabel className="font-bold uppercase text-[10px] tracking-widest">Email Bisnis</FormLabel>
                      <FormControl><Input type="email" placeholder="john@example.com" {...field} className="h-12 bg-background/50" /></FormControl><FormMessage /></FormItem>
                    )} />
                    <FormField control={form.control} name="message" render={({ field }) => (
                      <FormItem><FormLabel className="font-bold uppercase text-[10px] tracking-widest">Detail Pesan</FormLabel>
                      <FormControl><Textarea placeholder="Bagaimana kami bisa membantu?" {...field} className="min-h-[150px] bg-background/50" /></FormControl><FormMessage /></FormItem>
                    )} />
                    <Button type="submit" className="w-full h-14 text-lg font-extrabold uppercase tracking-tight shadow-lg shadow-primary/20 cursor-pointer">Kirim Permintaan</Button>
                  </form>
                </Form>
              </CardContent>
            </Card>
          </div>
        </div>
      </div>
    </section>
  )
}
