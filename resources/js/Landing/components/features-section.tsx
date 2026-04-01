import React from 'react'
import { Badge } from './ui/badge'
import { Zap, ShieldCheck, Activity, Globe, Headset, HardDrive } from 'lucide-react'

const features = [
  {
    title: "Hyper-Speed Fiber",
    description: "Backbone fiber optik dengan latensi ultra-rendah untuk operasional real-time 24/7.",
    icon: <Zap className="w-6 h-6 text-primary" />,
    delay: 100
  },
  {
    title: "Ultra Uptime",
    description: "Pemantauan proaktif dan sistem redundansi menjamin stabilitas node infrastruktur Anda.",
    icon: <Activity className="w-6 h-6 text-primary" />,
    delay: 200
  },
  {
    title: "Security Elite",
    description: "Arsitektur berlapis menjaga integritas dan keamanan data digital Anda dari ancaman luar.",
    icon: <ShieldCheck className="w-6 h-6 text-primary" />,
    delay: 300
  },
  {
    title: "Global Connectivity",
    description: "Terhubung langsung dengan IIX dan OpenPeering untuk akses konten global yang lebih cepat.",
    icon: <Globe className="w-6 h-6 text-primary" />,
    delay: 400
  },
  {
    title: "Expert Support",
    description: "Tim teknis NOC yang bersertifikat siap membantu permasalahan jaringan Anda kapan saja.",
    icon: <Headset className="w-6 h-6 text-primary" />,
    delay: 500
  },
  {
    title: "Managed Infrastructure",
    description: "Solusi end-to-end untuk kebutuhan IT Enterprise, Networking, dan Cloud Server.",
    icon: <HardDrive className="w-6 h-6 text-primary" />,
    delay: 600
  }
]

export const FeaturesSection = () => {
  return (
    <section id="features" className="container py-24 sm:py-32 bg-muted/30 border-y border-border/50">
      <div className="text-center space-y-6 mb-24">
        <Badge variant="outline" className="text-[11px] font-black uppercase tracking-[0.8em]">
           Layanan Unggulan
        </Badge>
        <h2 className="text-3xl md:text-5xl font-black italic uppercase tracking-tighter underline decoration-primary/5 underline-offset-[25px]">
          Solusi IT Terintegrasi
        </h2>
        <p className="text-muted-foreground font-bold uppercase text-[12px] tracking-[0.3em] opacity-80 max-w-[700px] mx-auto">
          Infrastruktur Masa Depan Untuk Bisnis dan Kebutuhan Personal Anda
        </p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        {features.map((feature, index) => (
          <div
            key={index}
            className="p-10 rounded-[3rem] bg-card border border-border/50 hover:border-primary/20 transition-all hover:shadow-2xl hover:-translate-y-2 group"
          >
            <div className="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center mb-8 group-hover:scale-110 transition-transform duration-500">
               {feature.icon}
            </div>
            <h3 className="text-2xl font-black italic uppercase tracking-tighter mb-4 group-hover:text-primary transition-colors">
              {feature.title}
            </h3>
            <p className="text-sm font-medium text-muted-foreground leading-relaxed uppercase tracking-wide italic leading-relaxed">
              {feature.description}
            </p>
          </div>
        ))}
      </div>
    </section>
  )
}
