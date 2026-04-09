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

  // Map database packages to the EXACT structure of the shadcn-reference repo
  const plans = dbPackages
    .filter((pkg: any) => pkg && (pkg.price || 0) > 0)
    .map((pkg: any) => {
      const speedLimit = pkg.speed_limit || "";
      const price = pkg.price || 0;
      const isPopular = speedLimit.includes('50') || (price >= 200000 && price <= 400000);
      
      return {
        id: pkg.id,
        name: pkg.name || "Paket Internet",
        description: pkg.description || `Nikmati kecepatan internet stabil hingga ${speedLimit} Mbps.`,
        monthlyPrice: formatPrice(price),
        yearlyPrice: formatPrice(Math.round(price * 10)), // 2 months free as "Save 20%"
        features: [
            `Kecepatan ${speedLimit} Mbps`,
            'Akses Internet SEPUASNYA',
            'Tanpa Batasan Kuota (FUP)',
            'Termasuk Sewa ONT/Modem',
            'Bantuan Teknis 24 Jam'
        ],
        cta: 'Daftar Sekarang',
        popular: isPopular
      };
    })

  const handleOrder = (packageId: number) => {
    if (config.package_url) {
      const orderUrl = config.package_url.replace('REPLACE_ME', packageId.toString());
      window.location.href = orderUrl;
    } else {
      window.location.href = `/order/package/${packageId}`;
    }
  }

  return (
    <section id="pricing" className="py-24 sm:py-32 bg-muted/40">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-12">
          <Badge variant="outline" className="mb-4">Daftar Harga</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4 text-foreground">
            Pilih Paket Internet Anda
          </h2>
          <p className="text-lg text-muted-foreground mb-8 font-medium">
            Koneksi fiber optik tercepat dengan harga terbaik untuk mendukung semua aktivitas digital Anda.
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
                className="data-[state=on]:bg-background data-[state=on]:border-border border-transparent border px-6 !rounded-full data-[state=on]:text-foreground hover:bg-transparent cursor-pointer transition-colors font-semibold"
              >
                Bulanan
              </ToggleGroupItem>
              <ToggleGroupItem
                value="yearly"
                className="data-[state=on]:bg-background data-[state=on]:border-border border-transparent border px-6 !rounded-full data-[state=on]:text-foreground hover:bg-transparent cursor-pointer transition-colors font-semibold"
              >
                Tahunan
              </ToggleGroupItem>
            </ToggleGroup>
          </div>

          <p className="text-sm text-muted-foreground font-medium">
            <span className="text-primary font-bold">Hemat 20%</span> Dengan Pembayaran Tahunan
          </p>
        </div>

        {/* Pricing Cards - EXACT 1:1 STYLING */}
        <div className="mx-auto max-w-6xl">
          <div className="rounded-xl border border-border/50 bg-background/30 backdrop-blur-sm">
            <div className={cn(
                "grid",
                plans.length <= 3 ? `lg:grid-cols-${plans.length}` : "lg:grid-cols-3"
            )}>
              {plans.map((plan, index) => (
                <div
                  key={index}
                  className={cn(
                    "p-8 grid grid-rows-subgrid row-span-4 gap-6",
                    plan.popular
                      ? 'my-2 mx-4 rounded-xl bg-card border-transparent shadow-xl ring-1 ring-primary/20 backdrop-blur'
                      : 'border-l border-border/30 first:border-l-0 max-lg:border-l-0 max-lg:border-t'
                  )}
                >
                  {/* Plan Header */}
                  <div>
                    <div className="text-lg font-bold tracking-tight mb-2 text-foreground uppercase tracking-tighter">{plan.name}</div>
                    <div className="text-muted-foreground text-balance text-sm font-medium">{plan.description}</div>
                  </div>

                  {/* Pricing */}
                  <div>
                    <div className="text-3xl font-bold mb-1 text-foreground">
                      Rp {isYearly ? plan.yearlyPrice : plan.monthlyPrice}
                    </div>
                    <div className="text-muted-foreground text-xs font-bold uppercase tracking-widest opacity-70">
                      /{isYearly ? 'tahun' : 'bulan'}
                    </div>
                  </div>

                  {/* CTA Button */}
                  <div>
                    <Button
                      onClick={() => handleOrder(plan.id)}
                      className={cn(
                        "w-full cursor-pointer my-2 font-bold uppercase tracking-tight h-12",
                        plan.popular
                          ? 'shadow-lg shadow-primary/20 bg-primary text-primary-foreground hover:bg-primary/90'
                          : 'bg-secondary text-secondary-foreground hover:bg-secondary/80'
                      )}
                      variant={plan.popular ? 'default' : 'secondary'}
                    >
                      {plan.cta}
                    </Button>
                  </div>

                  {/* Features */}
                  <div>
                    <ul role="list" className="space-y-3 text-sm">
                      {plan.features.map((feature, featureIndex) => (
                        <li key={featureIndex} className="flex items-center gap-3">
                          <Check className="text-primary size-4 flex-shrink-0" strokeWidth={3} />
                          <span className="font-medium text-foreground/90">{feature}</span>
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
          <p className="text-muted-foreground font-medium">
            Butuh paket khusus untuk gedung atau kantor? {' '}
            <Button variant="link" className="p-0 h-auto cursor-pointer font-bold text-primary" asChild>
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
