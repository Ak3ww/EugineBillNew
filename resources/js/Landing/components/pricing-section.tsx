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

  const handleOrder = (packageId: number) => {
    if (config.package_url) {
      const orderUrl = config.package_url.replace('REPLACE_ME', packageId.toString());
      window.location.href = orderUrl;
    } else {
      window.location.href = `/register?package=${packageId}`;
    }
  }

  // Map database packages - 1:1 Mirror Parity
  const plans = dbPackages
    .filter((pkg: any) => pkg && (pkg.price || 0) > 0)
    .map((pkg: any) => {
      const speedLimit = pkg.speed_limit || "";
      const price = pkg.price || 0;
      const isPopular = speedLimit.includes('50') || (price >= 200000 && price <= 400000);
      
      return {
        id: pkg.id,
        name: pkg.name || "Paket Internet",
        description: pkg.description || `Koneksi fiber optik stabil hingga ${speedLimit} Mbps.`,
        monthlyPrice: formatPrice(price),
        yearlyPrice: formatPrice(Math.round(price * 10)),
        features: [
            `Kecepatan ${speedLimit} Mbps`,
            'Unlimited Tanpa FUP',
            'SLA Jaringan 99.9%',
            'Termasuk Sewa Modem',
            'Support Teknis 24/7'
        ],
        cta: 'Daftar Sekarang',
        popular: isPopular
      };
    })

  return (
    <section id="pricing" className="py-24 sm:py-32 bg-muted/40 transition-colors duration-300">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-2xl text-center mb-12">
          <Badge variant="outline" className="mb-4">Daftar Paket</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            Pilih Paket Internet Anda
          </h2>
          <p className="text-lg text-muted-foreground mb-8">
            Hadirkan keajaiban digital ke rumah Anda dengan infrastruktur fiber optik murni dari Eugine Media Group.
          </p>

          <div className="flex items-center justify-center mb-2">
            <ToggleGroup
              type="single"
              value={isYearly ? "yearly" : "monthly"}
              onValueChange={(value) => { if(value) setIsYearly(value === "yearly") }}
              className="bg-secondary text-secondary-foreground border-none rounded-full p-1 cursor-pointer shadow-none"
            >
              <ToggleGroupItem value="monthly" className="data-[state=on]:bg-background data-[state=on]:border-border border-transparent border px-6 !rounded-full data-[state=on]:text-foreground hover:bg-transparent cursor-pointer transition-colors">Bulanan</ToggleGroupItem>
              <ToggleGroupItem value="yearly" className="data-[state=on]:bg-background data-[state=on]:border-border border-transparent border px-6 !rounded-full data-[state=on]:text-foreground hover:bg-transparent cursor-pointer transition-colors">Tahunan</ToggleGroupItem>
            </ToggleGroup>
          </div>
          <p className="text-sm text-muted-foreground">
            <span className="text-primary font-semibold">Hemat 20%</span> Dengan Pembayaran Tahunan
          </p>
        </div>

        <div className="mx-auto max-w-6xl">
          <div className="rounded-xl border">
            <div className={cn("grid", plans.length <= 3 ? `lg:grid-cols-${plans.length || 3}` : "lg:grid-cols-3")}>
              {plans.map((plan, index) => (
                <div key={index} className={cn("p-8 grid grid-rows-subgrid row-span-4 gap-6", plan.popular ? 'my-2 mx-4 rounded-xl bg-card border-transparent shadow-xl ring-1 ring-foreground/10 backdrop-blur' : '')}>
                  <div>
                    <div className="text-lg font-medium tracking-tight mb-2 uppercase tracking-tighter">{plan.name}</div>
                    <div className="text-muted-foreground text-balance text-sm">{plan.description}</div>
                  </div>
                  <div>
                    <div className="text-4xl font-bold mb-1">Rp {isYearly ? plan.yearlyPrice : plan.monthlyPrice}</div>
                    <div className="text-muted-foreground text-sm">/{isYearly ? 'tahun' : 'bulan'}</div>
                  </div>
                  <div>
                    <Button onClick={() => handleOrder(plan.id)} className={cn("w-full cursor-pointer my-2", plan.popular ? 'shadow-md border-[0.5px] border-white/25 shadow-black/20 bg-primary ring-1 ring-primary/15 text-primary-foreground hover:bg-primary/90' : 'shadow-sm shadow-black/15 border border-transparent bg-background ring-1 ring-foreground/10 hover:bg-muted/50')} variant={plan.popular ? 'default' : 'secondary'}>
                      {plan.cta}
                    </Button>
                  </div>
                  <div>
                    <ul role="list" className="space-y-3 text-sm">
                      {plan.features.map((feature, featureIndex) => (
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
      </div>
    </section>
  )
}
