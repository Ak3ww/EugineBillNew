"use client"

import { Logo } from '@/components/logo'

export function LogoCarousel() {
  // Triple the items to ensure smooth infinite scroll
  const items = Array(3).fill([
    { name: 'MikroTik', icon: Logo },
    { name: 'Cisco', icon: Logo },
    { name: 'Huawei', icon: Logo },
    { name: 'ZTE', icon: Logo },
    { name: 'Ubiquiti', icon: Logo },
    { name: 'Juniper', icon: Logo },
    { name: 'FiberHome', icon: Logo },
    { name: 'TP-Link', icon: Logo },
  ]).flat()

  return (
    <div className="bg-background relative py-12 lg:py-16 overflow-hidden border-b border-border/10">
      <div className="flex animate-logo-scroll gap-12 lg:gap-24 w-max px-12">
        {items.map((item, index) => (
          <div key={index} className="flex items-center gap-3 grayscale opacity-30 hover:grayscale-0 hover:opacity-100 transition-all duration-300">
            <div className="size-8 text-foreground">
               <item.icon size={32} />
            </div>
            <span className="text-xl font-bold tracking-tighter text-foreground uppercase opacity-70">
              {item.name}
            </span>
          </div>
        ))}
      </div>
    </div>
  )
}
