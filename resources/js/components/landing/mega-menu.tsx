"use client"

import {
  Wifi,
  ShieldCheck,
  Zap,
  Package,
  Headphones,
  Globe,
  Radio,
  Server,
  Cloud,
  FileText
} from 'lucide-react'

const menuSections = [
  {
    title: 'Layanan Utama',
    items: [
      {
        title: 'Fiber Optic',
        description: 'Internet rumah berkecepatan tinggi.',
        icon: Wifi,
        href: '#pricing'
      },
      {
        title: 'Dedicated Internet',
        description: 'Koneksi stabil untuk bisnis Anda.',
        icon: Zap,
        href: '#pricing'
      },
      {
        title: 'IT Solutions',
        description: 'Solusi teknologi terintegrasi.',
        icon: Package,
        href: '#about'
      },
      {
        title: 'Network Setup',
        description: 'Instalasi jaringan profesional.',
        icon: Radio,
        href: '#about'
      }
    ]
  },
  {
    title: 'Kategori',
    items: [
      {
        title: 'Residansial',
        description: 'Koneksi terbaik untuk seluruh keluarga.',
        icon: Globe,
        href: '#pricing'
      },
      {
        title: 'Bisnis & UMKM',
        description: 'Mendukung pertumbuhan bisnis lokal.',
        icon: ShieldCheck,
        href: '#pricing'
      },
      {
        title: 'Enterprise',
        description: 'Infrastruktur skala besar & handal.',
        icon: Server,
        href: '#pricing'
      },
      {
        title: 'Cloud Services',
        description: 'Penyimpanan & komputasi awan.',
        icon: Cloud,
        href: '#about'
      }
    ]
  },
  {
    title: 'Sumber Daya',
    items: [
      {
        title: 'Pusat Bantuan',
        description: 'Informasi teknis & panduan layanan.',
        icon: Headphones,
        href: '#faq'
      },
      {
        title: 'Blog & Berita',
        description: 'Update terbaru teknologi jaringan.',
        icon: FileText,
        href: '#blog'
      }
    ]
  }
]

export function MegaMenu() {
  return (
    <div className="w-[700px] max-w-[95vw] p-4 sm:p-6 lg:p-8 bg-background">
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 lg:gap-12">
        {menuSections.map((section) => (
          <div key={section.title} className="space-y-4 lg:space-y-6">
            {/* Section Header */}
            <h3 className="text-sm font-medium text-muted-foreground uppercase tracking-wide">
              {section.title}
            </h3>

            {/* Section Links */}
            <div className="space-y-3 lg:space-y-4">
              {section.items.map((item) => (
                <a
                  key={item.title}
                  href={item.href}
                  className="group block space-y-1 lg:space-y-2 hover:bg-accent rounded-md p-2 lg:p-3 -mx-2 lg:-mx-3 transition-colors my-0"
                >
                  <div className="flex items-center gap-2 lg:gap-3">
                    <item.icon className="w-4 h-4 text-muted-foreground group-hover:text-primary transition-colors" />
                    <span className="text-sm font-medium text-foreground group-hover:text-primary transition-colors">
                      {item.title}
                    </span>
                  </div>
                  <p className="text-xs text-muted-foreground leading-relaxed ml-6 lg:ml-7">
                    {item.description}
                  </p>
                </a>
              ))}
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
