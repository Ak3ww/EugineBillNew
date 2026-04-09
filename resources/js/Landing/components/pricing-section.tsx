"use client"

import { Check } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { ToggleGroup, ToggleGroupItem } from '@/components/ui/toggle-group'
import { useState } from 'react'
import { cn } from '@/lib/utils'

export function PricingSection() {
  const [isYearly, setIsYearly] = useState(false)
  const config = (window as any).landingConfig || {}
  const dbPackages = config.packages || []
  
  const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID').format(price)
  }

  // Forensic Mirror Logic: Keep the mapping identical to reference
  const plans = dbPackages
    .filter((pkg: any) => pkg && (pkg.price || 0) > 0)
    .map((pkg: any, index: number) => {
      const speedLimit = pkg.speed_limit || "";
      const price = pkg.price || 0;
      const isPopular = speedLimit.includes('50') || (price >= 200000 && price <= 400000);
      
      return {
        id: pkg.id,
        name: pkg.name || "Internet Plan",
        description: pkg.description || `Nikmati kecepatan internet stabil hingga ${speedLimit} Mbps.`,
        monthlyPrice: price,
        yearlyPrice: Math.round(price * 10),
        features: [
            `Kecepatan ${speedLimit} Mbps`,
            'Akses Internet SEPUASNYA',
            'Tanpa Batasan Kuota (FUP)',
            'Termasuk Sewa ONT/Modem',
            'Bantuan Teknis 24 Jam'
        ],
        cta: 'Daftar Sekarang',
        popular: isPopular,
        includesPrevious: index > 0 ? "All basic features, plus" : undefined
      };
    })

  const handleOrder = (packageId: number) => {
    if (config.package_url) {
      const orderUrl = config.package_url.replace('REPLACE_ME', packageId.toString());
      window.location.href = orderUrl;
    } else {
      window.location.href = `/register?package=${packageId}`;
    }
  }

  return (
    <section id="pricing" className="py-24 sm:py-32 bg-muted/40">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-12">
          <Badge variant="outline" className="mb-4">Pricing Plans</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            Daftar Paket Internet
          </h2>
          <p className="text-lg text-muted-foreground mb-8">
            Pilih paket internet terbaik untuk kebutuhan rumah atau bisnis Anda dengan teknologi fiber optik murni.
          </p>

          {/* Billing Toggle */}
          <div className="flex items-center justify-center mb-2">
            <ToggleGroup
              type="single"
              value={isYearly ? "yearly" : "monthly"}
              onValueChange={(value) => setIsYearly(value === "yearly")}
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
            <span className="text-primary font-semibold">Hemat 20%</span> Dengan Pembayaran Tahunan
          </p>
        </div>

        {/* Pricing Cards - ABSOLUTE 1:1 REPLICATION */}
        <div className="mx-auto max-w-6xl">
          <div className="rounded-xl border">
            <div className={`grid lg:grid-cols-${plans.length <= 3 ? (plans.length || 3) : 3}`}>
              {plans.map((plan: any, index: number) => (
                <div
                  key={index}
                  className={cn(
                    "p-8 grid grid-rows-subgrid row-span-4 gap-6 transition-all duration-300",
                    plan.popular
                      ? "my-2 mx-4 rounded-xl bg-card border-transparent shadow-xl ring-1 ring-foreground/10 backdrop-blur"
                      : "border-b lg:border-b-0 lg:border-r last:border-0 bg-transparent"
                  )}
                >
                  {/* Plan Header */}
                  <div>
                    <div className="text-lg font-medium tracking-tight mb-2">{plan.name}</div>
                    <div className="text-muted-foreground text-balance text-sm">{plan.description}</div>
                  </div>

                  {/* Pricing */}
                  <div>
                    <div className="text-4xl font-bold mb-1">
                      Rp {formatPrice(isYearly ? plan.yearlyPrice : plan.monthlyPrice)}
                    </div>
                    <div className="text-muted-foreground text-sm">
                      /{isYearly ? 'tahun' : 'bulan'}
                    </div>
                  </div>

                  {/* CTA Button - EXACT MIRROR CLASSES */}
                  <div>
                    <Button
                      onClick={() => handleOrder(plan.id)}
                      className={`w-full cursor-pointer my-2 ${
                        plan.popular
                          ? 'shadow-md border-[0.5px] border-white/25 shadow-black/20 bg-primary ring-1 ring-primary/15 text-primary-foreground hover:bg-primary/90'
                          : 'shadow-sm shadow-black/15 border border-transparent bg-background ring-1 ring-foreground/10 hover:bg-muted/50'
                      }`}
                      variant={plan.popular ? 'default' : 'secondary'}
                    >
                      {plan.cta}
                    </Button>
                  </div>

                  {/* Features */}
                  <div>
                    <ul role="list" className="space-y-3 text-sm">
                      {index > 0 && (
                        <li className="flex items-center gap-3 font-medium">
                          All basic features, plus:
                        </li>
                      )}
                      {plan.features.map((feature: any, featureIndex: number) => (
                        <li key={featureIndex} className="flex items-center gap-3">
                          <Check className="text-muted-foreground size-4 flex-shrink-0" strokeWidth={2.5} />
                          <span>{feature}</span>
                        </li>
                      ))}
                    </ul>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>

        {/* Enterprise Note */}
        <div className="mt-16 text-center">
          <p className="text-muted-foreground">
            Butuh paket khusus untuk gedung atau kantor? {' '}
            <Button variant="link" className="p-0 h-auto cursor-pointer" asChild>
              <a href="#contact">
                Hubungi Tim Marketing Kami
              </a>
            </Button>
          </p>
        </div>
      </div>
    </section>
  )
}
