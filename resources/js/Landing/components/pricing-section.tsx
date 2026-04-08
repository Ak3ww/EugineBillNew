"use client"

import { Check, Sparkles } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group'
import { Card, CardHeader, CardTitle, CardDescription, CardContent, CardFooter } from '@/components/ui/card'
import { useState } from 'react'
import { getContent, cn } from '@/lib/utils'

const defaultPlans = [
  {
    id: 1,
    name: 'PAKET HEMAT',
    description: 'Ideal untuk kebutuhan harian 1-4 device keluarga kecil.',
    monthlyPrice: '150.000',
    yearlyPrice: '1.500.000',
    speed: '20 Mbps',
    features: [
      'Internet UNLIMITED',
      'Termasuk ONT/Modem',
      'Gratis Instalasi',
      'Harga Flat & Net',
      '24/7 Support Fast Respon'
    ],
    cta: 'Daftar Sekarang',
    popular: false
  },
  {
    id: 2,
    name: 'PAKET SPESIAL',
    description: 'Koneksi stabil mendasar untuk 1-6 device bersamaan.',
    monthlyPrice: '180.000',
    yearlyPrice: '1.800.000',
    speed: '30 Mbps',
    features: [
      'Interner UNLIMITED',
      'Optimasi Latency',
      'Gratis Instalasi & ONT',
      'Ideal untuk 1-6 Device',
      'Harga Termasuk PPN'
    ],
    cta: 'Daftar Sekarang',
    popular: true
  },
  {
    id: 3,
    name: 'PAKET PREMIUM',
    description: 'Performa tinggi untuk 1-7 device, streaming 4K & Zoom lancar.',
    monthlyPrice: '200.000',
    yearlyPrice: '2.000.000',
    speed: '50 Mbps',
    features: [
      'High Priority Bandwidth',
      'Low Latency Routing',
      'Gratis Instalasi & ONT',
      'Ideal untuk 1-7 Device',
      'Unlimited Quota (No FUP)'
    ],
    cta: 'Daftar Sekarang',
    popular: false
  }
]

export function PricingSection() {
  const [isYearly, setIsYearly] = useState(false)
  const config = (window as any).landingConfig || {}
  const dbPackages = config.packages || []
  
  // Format price with thousands separator
  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID').format(price)
  }

  // Map database packages to Shadcn design structure
  // CRITICAL: Filter out packages with price 0
  const dynamicPlans = dbPackages
    .filter((pkg: any) => pkg.price > 0)
    .map((pkg: any) => {
      const speedNum = parseInt(pkg.speed_limit);
      let defaultDesc = `Koneksi unlimited berkecepatan ${pkg.speed_limit}.`;
      
      if (speedNum <= 25) {
        defaultDesc = "Koneksi stabil & ekonomis untuk browsing harian dan media sosial keluarga.";
      } else if (speedNum <= 60) {
        defaultDesc = "Ideal untuk streaming film 4K dan belajar daring tanpa gangguan di banyak perangkat.";
      } else {
        defaultDesc = "Performa maksimal untuk gaming low-ping, kantor, dan kafe dengan trafik tinggi.";
      }

      return {
        id: pkg.id,
        name: pkg.name,
        description: pkg.description || defaultDesc,
        monthlyPrice: formatPrice(pkg.price),
        yearlyPrice: formatPrice(Math.round(pkg.price * 10)), // 10 months for yearly (20% off)
        speed: pkg.speed_limit,
        features: [
          'Internet UNLIMITED',
          'Termasuk ONT/Modem',
          'Gratis Instalasi',
          'Harga Flat & Net',
          '24/7 Support Fast Respon'
        ],
        cta: 'Daftar Sekarang',
        popular: pkg.price >= 180000 && pkg.price <= 220000 // Simple heuristic for "popular"
      };
    })

  const plans = dynamicPlans.length > 0 ? dynamicPlans : getContent('pricing_plans', defaultPlans)

  const handleOrder = (packageId: number) => {
    if (config.package_url) {
      const orderUrl = config.package_url.replace('REPLACE_ME', packageId.toString());
      window.location.href = orderUrl;
    } else {
      window.location.href = `/order/package/${packageId}`;
    }
  }

  return (
    <section id="pricing" className="py-24 sm:py-32 bg-muted/30 font-sans overflow-hidden">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8 relative">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16 px-4">
          <Badge variant="outline" className="mb-4 bg-background px-4 py-1 text-xs tracking-widest font-bold uppercase border-primary/20">
            {getContent('pricing_badge', 'PAKET LAYANAN')}
          </Badge>
          <h2 className="text-4xl font-black tracking-tight sm:text-5xl mb-6 text-foreground text-balance">
            {getContent('pricing_title', 'Investasi Internet Terbaik')}
          </h2>
          <p className="text-lg text-muted-foreground mb-10 text-balance leading-relaxed">
            {getContent('pricing_description', 'Pilih paket yang paling sesuai dengan kebutuhan Anda. Harga jujur, koneksi stabil, tanpa kejutan tagihan.')}
          </p>

          {/* Billing Toggle */}
          <div className="flex flex-col items-center gap-4">
            <ToggleGroup
              type="single"
              value={isYearly ? "yearly" : "monthly"}
              onValueChange={(value) => {
                if (value) setIsYearly(value === "yearly")
              }}
              className="bg-card border rounded-full p-1.5 cursor-pointer shadow-sm ring-1 ring-border/50"
            >
              <ToggleGroupItem
                value="monthly"
                className="data-[state=on]:bg-primary data-[state=on]:text-primary-foreground text-muted-foreground px-8 !rounded-full font-bold cursor-pointer transition-all duration-300"
              >
                Bulanan
              </ToggleGroupItem>
              <ToggleGroupItem
                value="yearly"
                className="data-[state=on]:bg-primary data-[state=on]:text-primary-foreground text-muted-foreground px-8 !rounded-full font-bold cursor-pointer transition-all duration-300"
              >
                Tahunan
              </ToggleGroupItem>
            </ToggleGroup>
            
            <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-primary/10 text-primary text-sm font-bold animate-pulse">
              <Sparkles className="size-4" />
              Hemat 20% dengan Pembayaran Tahunan
            </div>
          </div>
        </div>

        {/* Pricing Cards Grid */}
        <div className={cn(
          "grid gap-8 items-stretch mx-auto max-w-7xl",
          plans.length === 1 ? "max-w-md" : 
          plans.length === 2 ? "max-w-4xl grid-cols-1 md:grid-cols-2" : 
          "grid-cols-1 md:grid-cols-2 lg:grid-cols-3"
        )}>
          {plans.map((plan: any, index: number) => (
            <Card
              key={index}
              className={cn(
                "flex flex-col relative transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 group",
                plan.popular 
                  ? "border-primary shadow-xl ring-2 ring-primary/20 bg-card z-10 scale-105" 
                  : "bg-card/50 backdrop-blur-sm border-border"
              )}
            >
              {plan.popular && (
                <div className="absolute -top-5 left-1/2 -translate-x-1/2 z-20">
                  <Badge className="bg-primary text-primary-foreground px-6 py-1.5 rounded-full font-black text-xs shadow-lg uppercase tracking-tighter">
                    Paling Laris
                  </Badge>
                </div>
              )}

              <CardHeader className="space-y-4 pt-10 text-center flex-none">
                <CardTitle className="text-2xl font-black tracking-tight flex flex-col items-center gap-1 uppercase">
                   {plan.name}
                   {plan.speed && (
                     <span className="text-primary text-sm tracking-normal font-bold">Speed Up to {plan.speed}</span>
                   )}
                </CardTitle>
                <CardDescription className="text-muted-foreground px-4 text-sm leading-relaxed min-h-[40px]">
                  {plan.description}
                </CardDescription>
              </CardHeader>

              <CardContent className="flex-grow flex flex-col gap-10">
                <div className="text-center">
                  <span className="text-muted-foreground text-sm font-bold uppercase tracking-widest block mb-1">Mulai Dari</span>
                  <div className="flex items-baseline justify-center gap-1">
                    <span className="text-4xl sm:text-5xl font-black text-foreground">Rp {isYearly ? plan.yearlyPrice : plan.monthlyPrice}</span>
                  </div>
                  <span className="text-muted-foreground text-xs font-medium uppercase mt-2 block tracking-widest">
                    {isYearly ? '/ Tahun (Sudah Termasuk Diskon)' : '/ Bulan'}
                  </span>
                </div>

                <div className="space-y-4">
                  <div className="text-xs font-black text-foreground/50 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <div className="h-px bg-border flex-grow"></div>
                    <span>FITUR UTAMA</span>
                    <div className="h-px bg-border flex-grow"></div>
                  </div>
                  <ul className="space-y-3">
                    {plan.features.map((feature: string, fIndex: number) => (
                      <li key={fIndex} className="flex items-start gap-3 group/item">
                        <div className="mt-1 flex-none rounded-full bg-primary/10 p-1 group-hover/item:bg-primary/20 transition-colors">
                          <Check className="size-3 text-primary" strokeWidth={4} />
                        </div>
                        <span className="text-sm text-foreground/80 group-hover/item:text-foreground transition-colors leading-snug">
                          {feature}
                        </span>
                      </li>
                    ))}
                  </ul>
                </div>
              </CardContent>

              <CardFooter className="pt-8 pb-10 flex-none px-8">
                <Button
                  onClick={() => handleOrder(plan.id)}
                  size="xl"
                  className={cn(
                    "w-full font-black uppercase tracking-tight text-sm py-8 group/btn relative overflow-hidden",
                    plan.popular 
                      ? "bg-primary text-primary-foreground hover:bg-primary/90 shadow-xl" 
                      : "bg-background ring-1 ring-border hover:bg-muted font-bold"
                  )}
                  variant={plan.popular ? "default" : "outline"}
                >
                  <span className="relative z-10">{plan.cta}</span>
                  {plan.popular && (
                    <div className="absolute top-0 -inset-full h-full w-1/2 z-5 block transform -skew-x-12 bg-gradient-to-r from-transparent to-white/10 opacity-40 group-hover/btn:animate-shine"></div>
                  )}
                </Button>
              </CardFooter>
            </Card>
          ))}
        </div>

        {/* Bottom Callout */}
        <div className="mt-20 flex flex-col items-center gap-6">
           <div className="flex -space-x-3">
             {[1,2,3,4].map(i => (
               <div key={i} className="size-10 rounded-full border-2 border-background bg-muted ring-1 ring-border flex items-center justify-center text-[10px] font-bold overflow-hidden grayscale hover:grayscale-0 transition-all cursor-pointer">
                 <img src={`https://api.dicebear.com/7.x/avataaars/svg?seed=${i * 123}`} alt="User" />
               </div>
             ))}
             <div className="size-10 rounded-full border-2 border-background bg-primary text-primary-foreground ring-1 ring-border flex items-center justify-center text-[10px] font-bold">
               +99
             </div>
           </div>
           
           <p className="text-sm text-muted-foreground font-medium text-center">
             Bergabunglah dengan <span className="text-foreground font-bold italic underline decoration-primary/50 underline-offset-4">ratusan pelanggan puas</span> EMG lainnya.
           </p>

           <div className="flex gap-4 mt-2">
             <Button variant="link" className="text-muted-foreground hover:text-primary transition-colors text-sm font-bold" asChild>
               <a href="#contact">Ada Pertanyaan? Hubungi Kami</a>
             </Button>
           </div>
        </div>
      </div>
    </section>
  )
}
