"use client"

import {
  Star,
  Users,
  Zap,
  Activity
} from 'lucide-react'
import { Card, CardContent } from '@/components/ui/card'
import { DotPattern } from '@/components/dot-pattern'
import { getContent } from '@/lib/utils'

const defaultStats = [
  {
    icon: Star,
    value: '10+',
    label: 'Tahun Pengalaman',
    description: 'Terpercaya sejak 2014'
  },
  {
    icon: Users,
    value: '5000+',
    label: 'Pelanggan Setia',
    description: 'Rumahan & Korporat'
  },
  {
    icon: Zap,
    value: '24/7',
    label: 'Dukungan Teknis',
    description: 'Siap membantu kapan saja'
  },
  {
    icon: Activity,
    value: '99.9%',
    label: 'Uptime Jaringan',
    description: 'Koneksi stabil tanpa henti'
  }
]

export function StatsSection() {
  const items = getContent('stats', defaultStats)

  return (
    <section className="py-12 sm:py-16 relative overflow-hidden">
      {/* Background with transparency */}
      <div className="absolute inset-0 bg-gradient-to-r from-primary/8 via-transparent to-secondary/20" />
      <div className="absolute inset-0">
        <DotPattern className="opacity-75" size="md" fadeStyle="circle" />
      </div>

      <div className="container mx-auto px-4 sm:px-6 lg:px-8 relative">
        {/* Stats Grid */}
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
          {items.map((stat: any, index: number) => {
            const Icon = { Star, Users, Zap, Activity }[stat.icon] || Activity
            return (
              <Card
                key={index}
                className="text-center bg-background/60 backdrop-blur-sm border-border/50 py-0 overflow-hidden shadow-sm"
              >
                <CardContent className="p-6">
                  <div className="flex justify-center mb-4">
                    <div className="p-3 bg-primary/10 rounded-xl">
                      <Icon className="h-6 w-6 text-primary" />
                    </div>
                  </div>
                  <div className="space-y-1">
                    <h3 className="text-2xl sm:text-3xl font-bold text-foreground font-sans">
                      {stat.value}
                    </h3>
                    <p className="font-semibold text-foreground text-sm uppercase tracking-wider">{stat.label}</p>
                    <p className="text-xs text-muted-foreground">{stat.description}</p>
                  </div>
                </CardContent>
              </Card>
            )
          })}
        </div>
      </div>
    </section>
  )
}
