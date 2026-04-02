"use client"

import { Check } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group'
import { useState } from 'react'
import { getContent } from '@/lib/utils'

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
  },
  {
    id: 4,
    name: 'PAKET PLATINUM',
    description: 'Kecepatan maksimal untuk 1-9+ device, gaming & heavy download.',
    monthlyPrice: '250.000',
    yearlyPrice: '2.500.000',
    speed: '75 Mbps',
    features: [
      'Max Velocity 75 Mbps',
      'Dedicated Routing Priority',
      'Gratis Instalasi & ONT',
      'Ideal untuk 1-9 Device',
      'Layanan Support VIP'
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
  const dynamicPlans = dbPackages.map((pkg: any) => {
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
      window.location.href = `/register?package=${packageId}`;
    }
  }

  return (
    <section id="pricing" className="py-24 sm:py-32 bg-muted/40 font-sans">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-12">
          <Badge variant="outline" className="mb-4">
            {getContent('pricing_badge', 'Paket Internet')}
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground">
            {getContent('pricing_title', 'Pilih Paket Kecepatan Anda')}
          </h2>
          <p className="text-lg text-muted-foreground mb-8 text-balance">
            {getContent('pricing_description', 'Nikmati internet cepat tanpa batas kuota dengan harga transparan dan layanan bantuan 24 jam bersama EMG.')}
          </p>

          {/* Billing Toggle */}
          <div className="flex items-center justify-center mb-2">
            <ToggleGroup
              type="single"
              value={isYearly ? "yearly" : "monthly"}
              onValueChange={(value) => {
                if (value) setIsYearly(value === "yearly")
              }}
              className="bg-secondary text-secondary-foreground border-none rounded-full p-1 cursor-pointer shadow-none"
            >
              <ToggleGroupItem
                value="monthly"
                className="data-[state=on]:bg-background data-[state=on]:border-border border-transparent border px-6 !rounded-full data-[state=on]:text-foreground hover:bg-transparent cursor-pointer transition-colors"
              >
                Bulanan
              </ToggleGroupItem>
              <ToggleGroupItem
                value="yearly"
                className="data-[state=on]:bg-background data-[state=on]:border-border border-transparent border px-6 !rounded-full data-[state=on]:text-foreground hover:bg-transparent cursor-pointer transition-colors"
              >
                Tahunan
              </ToggleGroupItem>
            </ToggleGroup>
          </div>

          <p className="text-sm text-muted-foreground">
            <span className="text-primary font-semibold">Hemat 20%</span> Untuk Pembayaran Tahunan
          </p>
        </div>

        {/* Pricing Cards */}
        <div className="mx-auto max-w-6xl">
          <div className="rounded-xl border">
            <div className={`grid lg:grid-cols-${plans.length}`}>
              {plans.map((plan: any, index: number) => (
                <div
                  key={index}
                  className={`p-8 grid grid-rows-subgrid row-span-4 gap-6 ${
                    plan.popular
                      ? 'my-2 mx-4 rounded-xl bg-card border-transparent shadow-xl ring-1 ring-foreground/10 backdrop-blur'
                      : index < plans.length - 1 ? 'border-r' : ''
                  }`}
                >
                  {/* Plan Header */}
                  <div>
                    <div className="text-lg font-bold tracking-tight mb-2 uppercase">{plan.name}</div>
                    <div className="text-muted-foreground text-balance text-sm">{plan.description}</div>
                  </div>

                  {/* Pricing */}
                  <div>
                    <div className="text-3xl font-bold mb-1">
                      Rp {isYearly ? plan.yearlyPrice : plan.monthlyPrice}
                    </div>
                    <div className="text-muted-foreground text-sm font-medium">
                      {isYearly ? 'Per tahun' : 'Per bulan'}
                    </div>
                  </div>

                  {/* CTA Button */}
                  <div>
                    <Button
                      onClick={() => handleOrder(plan.id)}
                      className={`w-full cursor-pointer my-2 font-bold ${
                        plan.popular
                          ? 'shadow-lg bg-primary text-primary-foreground hover:bg-primary/90'
                          : 'shadow-sm border border-transparent bg-background ring-1 ring-foreground/10 hover:bg-muted/50'
                      }`}
                      variant={plan.popular ? 'default' : 'secondary'}
                    >
                      {plan.cta}
                    </Button>
                  </div>

                  {/* Features */}
                  <div>
                    <ul role="list" className="space-y-3 text-sm">
                      {plan.features.map((feature: string, featureIndex: number) => (
                        <li key={featureIndex} className="flex items-center gap-3">
                          <Check className="text-primary size-4 flex-shrink-0" strokeWidth={3} />
                          <span className="text-muted-foreground">{feature}</span>
                        </li>
                      ))}
                    </ul>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>

        {/* Support Note */}
        <div className="mt-16 text-center">
          <p className="text-muted-foreground">
            Butuh paket khusus atau punya pertanyaan? {' '}
            <Button variant="link" className="p-0 h-auto cursor-pointer font-semibold" asChild>
              <a href="#contact">
                Hubungi tim kami
              </a>
            </Button>
          </p>
        </div>
      </div>
    </section>
  )
}
