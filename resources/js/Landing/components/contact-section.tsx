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
import { Mail, MessageCircle, MapPin } from 'lucide-react'
import { getContent } from '@/lib/utils'

const contactFormSchema = z.object({
  firstName: z.string().min(2, {
    message: "Nama depan minimal 2 karakter.",
  }),
  lastName: z.string().min(2, {
    message: "Nama belakang minimal 2 karakter.",
  }),
  email: z.string().email({
    message: "Masukkan alamat email yang valid.",
  }),
  subject: z.string().min(5, {
    message: "Subjek minimal 5 karakter.",
  }),
  message: z.string().min(10, {
    message: "Pesan minimal 10 karakter.",
  }),
})

export function ContactSection() {
  const form = useForm<z.infer<typeof contactFormSchema>>({
    resolver: zodResolver(contactFormSchema),
    defaultValues: {
      firstName: "",
      lastName: "",
      email: "",
      subject: "",
      message: "",
    },
  })

  function onSubmit(values: z.infer<typeof contactFormSchema>) {
    console.log(values)
    form.reset()
  }

  const siteEmail = getContent('site_email', 'support@euginemedia.com')
  const sitePhone = getContent('site_phone', '+62 812 3456 7890')
  const siteAddress = getContent('site_address', 'Bogor, Jawa Barat, Indonesia')

  return (
    <section id="contact" className="py-24 sm:py-32 font-sans">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">
            {getContent('contact_badge', 'Hubungi Kami')}
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            {getContent('contact_title', 'Butuh bantuan atau ingin berlangganan?')}
          </h2>
          <p className="text-lg text-muted-foreground text-balance">
            {getContent('contact_description', 'Tim kami siap membantu Anda mendapatkan koneksi terbaik. Pilih cara yang paling nyaman bagi Anda untuk menghubungi kami.')}
          </p>
        </div>

        <div className="grid gap-8 lg:grid-cols-3">
          {/* Contact Options */}
          <div className="space-y-6 order-2 lg:order-1">
            <Card className="hover:shadow-md transition-shadow group border">
              <CardHeader className="pb-2">
                <CardTitle className="flex items-center gap-3 text-lg font-bold">
                  <div className="p-2 bg-primary/10 rounded-lg group-hover:bg-primary/20 transition-colors">
                    <MessageCircle className="h-5 w-5 text-primary" />
                  </div>
                  WhatsApp Support
                </CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-muted-foreground text-sm mb-4 leading-relaxed">
                  Hubungi dukungan teknis dan layanan pelanggan kami melalui WhatsApp untuk respon cepat.
                </p>
                <Button variant="outline" size="sm" className="cursor-pointer w-full font-bold group-hover:bg-accent" asChild>
                  <a href={`https://wa.me/${sitePhone.replace(/[^0-9]/g, '')}`} target="_blank" rel="noopener noreferrer">
                    Chat WhatsApp
                  </a>
                </Button>
              </CardContent>
            </Card>

            <Card className="hover:shadow-md transition-shadow group border">
              <CardHeader className="pb-2">
                <CardTitle className="flex items-center gap-3 text-lg font-bold">
                  <div className="p-2 bg-primary/10 rounded-lg group-hover:bg-primary/20 transition-colors">
                    <Mail className="h-5 w-5 text-primary" />
                  </div>
                  Email Layanan
                </CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-muted-foreground text-sm mb-4 leading-relaxed">
                  Kirimkan pertanyaan, keluhan, atau permintaan penawaran bisnis melalui email resmi kami.
                </p>
                <Button variant="outline" size="sm" className="cursor-pointer w-full font-bold group-hover:bg-accent" asChild>
                  <a href={`mailto:${siteEmail}`}>
                    Kirim Email
                  </a>
                </Button>
              </CardContent>
            </Card>

            <Card className="hover:shadow-md transition-shadow group border">
              <CardHeader className="pb-2">
                <CardTitle className="flex items-center gap-3 text-lg font-bold">
                  <div className="p-2 bg-primary/10 rounded-lg group-hover:bg-primary/20 transition-colors">
                    <MapPin className="h-5 w-5 text-primary" />
                  </div>
                  Kantor Pusat
                </CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-muted-foreground text-sm mb-4 leading-relaxed">
                  {siteAddress}
                </p>
                <Button variant="outline" size="sm" className="cursor-pointer w-full font-bold group-hover:bg-accent" asChild>
                  <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer">
                    Lihat Peta
                  </a>
                </Button>
              </CardContent>
            </Card>
          </div>

          {/* Contact Form */}
          <div className="lg:col-span-2 order-1 lg:order-2">
            <Card className="border shadow-lg">
              <CardHeader>
                <CardTitle className="flex items-center gap-3 text-2xl font-bold">
                  <Mail className="h-6 w-6 text-primary" />
                  Kirim Pesan
                </CardTitle>
              </CardHeader>
              <CardContent>
                <Form {...form}>
                  <form onSubmit={form.handleSubmit(onSubmit)} className="space-y-6">
                    <div className="grid gap-6 sm:grid-cols-2">
                      <FormField
                        control={form.control}
                        name="firstName"
                        render={({ field }) => (
                          <FormItem>
                            <FormLabel className="font-bold">Nama Depan</FormLabel>
                            <FormControl>
                              <Input placeholder="Budi" className="bg-muted/30 focus-visible:ring-primary" {...field} />
                            </FormControl>
                            <FormMessage />
                          </FormItem>
                        )}
                      />
                      <FormField
                        control={form.control}
                        name="lastName"
                        render={({ field }) => (
                          <FormItem>
                            <FormLabel className="font-bold">Nama Belakang</FormLabel>
                            <FormControl>
                              <Input placeholder="Santoso" className="bg-muted/30 focus-visible:ring-primary" {...field} />
                            </FormControl>
                            <FormMessage />
                          </FormItem>
                        )}
                      />
                    </div>
                    <FormField
                      control={form.control}
                      name="email"
                      render={({ field }) => (
                        <FormItem>
                          <FormLabel className="font-bold">Email</FormLabel>
                          <FormControl>
                            <Input type="email" placeholder="budi@example.com" className="bg-muted/30 focus-visible:ring-primary" {...field} />
                          </FormControl>
                          <FormMessage />
                        </FormItem>
                      )}
                    />
                    <FormField
                      control={form.control}
                      name="subject"
                      render={({ field }) => (
                        <FormItem>
                          <FormLabel className="font-bold">Subjek</FormLabel>
                          <FormControl>
                            <Input placeholder="Pasang baru, cek area, info promo..." className="bg-muted/30 focus-visible:ring-primary" {...field} />
                          </FormControl>
                          <FormMessage />
                        </FormItem>
                      )}
                    />
                    <FormField
                      control={form.control}
                      name="message"
                      render={({ field }) => (
                        <FormItem>
                          <FormLabel className="font-bold">Pesan</FormLabel>
                          <FormControl>
                            <Textarea
                              placeholder="Ceritakan apa yang bisa kami bantu..."
                              rows={6}
                              className="min-h-[150px] bg-muted/30 focus-visible:ring-primary resize-none"
                              {...field}
                            />
                          </FormControl>
                          <FormMessage />
                        </FormItem>
                      )}
                    />
                    <Button type="submit" className="w-full cursor-pointer py-6 text-lg font-bold shadow-xl shadow-primary/20">
                      Kirim Pesan
                    </Button>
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
