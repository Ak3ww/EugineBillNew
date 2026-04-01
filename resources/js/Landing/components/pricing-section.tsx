import React from 'react'
import { Check } from 'lucide-react'
import { Button } from './ui/button'
import { Badge } from './ui/badge'

const packages = [
  {
    name: "PAKET HEMAT",
    speed: "20 Mbps",
    price: "150.000",
    description: "Ideal untuk 1-4 Device",
    features: [
      "Internet UNLIMITED",
      "Include ONT/Modem",
      "Gratis Instalasi",
      "Harga Flat & Termasuk PPN"
    ],
    cta: "Pilih Paket",
    popular: false
  },
  {
    name: "PAKET SPESIAL",
    speed: "30 Mbps",
    price: "180.000",
    description: "Ideal untuk 1-6 Device",
    features: [
      "Internet UNLIMITED",
      "Include ONT/Modem",
      "Gratis Instalasi",
      "Harga Flat & Termasuk PPN"
    ],
    cta: "Pilih Paket",
    popular: true
  },
  {
    name: "PAKET PREMIUM",
    speed: "50 Mbps",
    price: "200.000",
    description: "Ideal untuk 1-7 Device",
    features: [
      "Internet UNLIMITED",
      "Include ONT/Modem",
      "Gratis Instalasi",
      "Harga Flat & Termasuk PPN"
    ],
    cta: "Pilih Paket",
    popular: false
  },
  {
    name: "PAKET PLATINUM",
    speed: "75 Mbps",
    price: "250.000",
    description: "Ideal untuk 1-9 Device",
    features: [
      "Internet UNLIMITED",
      "Include ONT/Modem",
      "Gratis Instalasi",
      "Harga Flat & Termasuk PPN"
    ],
    cta: "Pilih Paket",
    popular: false
  }
]

export const PricingSection = () => {
  return (
    <section id="pricing" className="container py-24 sm:py-32">
      <div className="text-center space-y-4 mb-12">
        <Badge variant="outline" className="text-sm font-medium">
          Daftar Paket
        </Badge>
        <h2 className="text-3xl md:text-5xl font-bold tracking-tighter italic uppercase underline decoration-primary/10 underline-offset-[12px]">
          Pilih Kecepatan Yang Anda Butuhkan
        </h2>
        <p className="text-muted-foreground text-lg max-w-[600px] mx-auto uppercase font-bold tracking-widest opacity-70">
          Arsitektur paket internet premium yang dirancang untuk performa tak tertandingi di era digital.
        </p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        {packages.map((pkg) => (
          <div
            key={pkg.name}
            className={`flex flex-col p-8 rounded-3xl border bg-card transition-all hover:shadow-2xl hover:-translate-y-2 ${
              pkg.popular ? "border-primary ring-1 ring-primary/20 shadow-xl" : "border-border"
            }`}
          >
            {pkg.popular && (
              <Badge className="w-fit mb-4 bg-primary text-primary-foreground uppercase tracking-widest font-black">
                Paling Populer
              </Badge>
            )}
            <div className="space-y-3 pb-8 border-b border-border/50">
              <h3 className="text-xl font-black tracking-tighter uppercase italic">{pkg.name}</h3>
              <div className="flex items-baseline gap-1">
                <span className="text-4xl font-black tracking-tighter italic">Rp {pkg.price}</span>
                <span className="text-muted-foreground font-black uppercase text-[10px] tracking-widest">/bln</span>
              </div>
              <p className="text-sm font-black text-primary uppercase tracking-[0.2em]">{pkg.speed}</p>
              <p className="text-[12px] text-muted-foreground italic font-medium">{pkg.description}</p>
            </div>

            <ul className="grid gap-4 mt-8 grow">
              {pkg.features.map((feature) => (
                <li key={feature} className="flex items-center gap-3 text-[13px] font-bold uppercase tracking-wide">
                  <div className="rounded-full bg-primary/10 p-1">
                    <Check className="h-3.5 w-3.5 text-primary" />
                  </div>
                  {feature}
                </li>
              ))}
            </ul>

            <Button
              onClick={() => {
                const config = (window as any).landingConfig || {};
                const orderRoute = config.routes?.order || "#";
                // Replace the placeholder with the actual package name (or ID if available)
                const finalUrl = orderRoute.replace('REPLACE_ME', pkg.name.toLowerCase().replace(/\s+/g, '-'));
                window.location.href = finalUrl;
              }}
              className={`mt-10 rounded-2xl h-14 text-[11px] font-black tracking-widest uppercase transition-all shadow-md ${
                pkg.popular 
                  ? "bg-primary hover:bg-primary/90 text-white" 
                  : "bg-slate-950 hover:bg-primary text-white"
              }`}
            >
              {pkg.cta}
            </Button>
          </div>
        ))}
      </div>
    </section>
  )
}
