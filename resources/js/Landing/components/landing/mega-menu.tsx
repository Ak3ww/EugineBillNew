"use client"

import {
  Shield,
  BarChart3,
  Database,
  Building2,
  Rocket,
  Zap,
  Globe,
  Wifi,
  Smartphone,
  Headphones,
  MapPin,
  Cpu
} from 'lucide-react'

const menuSections = [
  {
    title: 'Layanan Utama',
    items: [
      {
        title: 'Internet Rumah',
        description: 'FTTH Fiber Optik 100% tanpa FUP',
        icon: Wifi,
        href: '#pricing'
      },
      {
        title: 'Dedicated Business',
        description: 'Jaringan simetris SLA 99.9%',
        icon: Building2,
        href: '#pricing'
      },
      {
        title: 'Metro Ethernet',
        description: 'Interkoneksi antar cabang kecepatan tinggi',
        icon: Globe,
        href: '#pricing'
      },
      {
        title: 'Cloud Managed',
        description: 'Dashboard manajemen WiFi terpadu',
        icon: BarChart3,
        href: '#features'
      }
    ]
  },
  {
    title: 'Infrastruktur',
    items: [
      {
        title: 'Fiber Optic FTTH',
        description: 'Teknologi GPON/XG-PON terbaru',
        icon: Zap,
        href: '#about'
      },
      {
        title: 'Data Center',
        description: 'Colocation aman dengan power redundan',
        icon: Database,
        href: '#about'
      },
      {
        title: 'Cyber Security',
        description: 'Proteksi DDoS & Firewall terkelola',
        icon: Shield,
        href: '#features'
      },
      {
        title: 'IoT Solution',
        description: 'Integrasi smart home & smart office',
        icon: Cpu,
        href: '#features'
      }
    ]
  },
  {
    title: 'Resources',
    items: [
      {
        title: 'Pusat Bantuan',
        description: 'Panduan setting & troubleshooting',
        icon: Headphones,
        href: '#faq'
      },
      {
        title: 'Cek Jangkauan',
        description: 'Verifikasi ketersediaan di area Anda',
        icon: MapPin,
        href: '#contact'
      },
      {
        title: 'Mobile App',
        description: 'Kontrol tagihan dalam satu genggaman',
        icon: Smartphone,
        href: '#features'
      },
      {
        title: 'Tentang EMG',
        description: 'Visi & Misi Eugine Media Group',
        icon: Rocket,
        href: '#about'
      }
    ]
  }
]

export function MegaMenu() {
  return (
    <div className="w-[700px] max-w-[95vw] p-4 sm:p-6 lg:p-8 bg-background transition-colors duration-300">
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 lg:gap-12">
        {menuSections.map((section) => (
          <div key={section.title} className="space-y-4 lg:space-y-6">
            <h3 className="text-[10px] font-bold text-muted-foreground uppercase tracking-widest border-b border-border/10 pb-2">
              {section.title}
            </h3>

            <div className="space-y-3 lg:space-y-4">
              {section.items.map((item) => (
                <a
                  key={item.title}
                  href={item.href}
                  className="group block space-y-1 lg:space-y-2 hover:bg-accent rounded-md p-2 lg:p-3 -mx-2 lg:-mx-3 transition-colors my-0"
                >
                  <div className="flex items-center gap-2 lg:gap-3">
                    <item.icon className="w-4 h-4 text-muted-foreground group-hover:text-primary transition-colors" />
                    <span className="text-sm font-bold text-foreground group-hover:text-primary transition-colors">
                      {item.title}
                    </span>
                  </div>
                  <p className="text-[11px] text-muted-foreground leading-relaxed ml-6 lg:ml-7 font-medium">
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
