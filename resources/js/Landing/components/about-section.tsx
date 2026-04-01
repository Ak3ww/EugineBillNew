import React from 'react'
import { Badge } from './ui/badge'
import { CheckCircle2, History, Users2, Trophy } from 'lucide-react'

const stats = [
  { label: "Pengalaman", value: "10+ Tahun", icon: <History className="w-5 h-5 text-primary" /> },
  { label: "Pelanggan Senang", value: "120+", icon: <Users2 className="w-5 h-5 text-primary" /> },
  { label: "Produk Terjual", value: "250+", icon: <Trophy className="w-5 h-5 text-primary" /> },
]

export const AboutSection = () => {
  return (
    <section id="about" className="container py-24 sm:py-32 relative overflow-hidden">
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div className="space-y-8" data-aos="fade-right">
          <Badge variant="outline" className="text-[11px] font-black uppercase tracking-[0.8em]">
            Legacy of Excellence
          </Badge>
          <h2 className="text-4xl md:text-6xl font-black italic uppercase leading-tight tracking-tighter">
            Tentang Kami <br />
            <span className="text-primary tracking-normal">Eugine Media Group</span>
          </h2>
          <p className="text-lg text-muted-foreground font-bold leading-relaxed tracking-tight italic opacity-90">
            Berdiri sejak 2014, kami secara konsisten memberikan keunggulan dalam segala jenis informasi dan teknologi yang dibutuhkan.
          </p>
          
          <div className="grid grid-cols-1 sm:grid-cols-3 gap-8 pt-8">
            {stats.map((stat, i) => (
              <div key={i} className="space-y-3 p-6 rounded-3xl bg-muted/50 border border-border/50 hover:border-primary/20 transition-all">
                <div className="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                  {stat.icon}
                </div>
                <div>
                   <p className="text-2xl font-black italic">{stat.value}</p>
                   <p className="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{stat.label}</p>
                </div>
              </div>
            ))}
          </div>
        </div>

        <div className="relative group" data-aos="fade-left">
           <div className="absolute -inset-4 bg-primary/10 blur-3xl rounded-[3rem] opacity-50 group-hover:opacity-100 transition-opacity" />
           <div className="relative aspect-square rounded-[3rem] border border-border/50 bg-muted flex items-center justify-center overflow-hidden">
              <div className="absolute inset-0 bg-gradient-to-br from-primary/10 to-transparent" />
              <div className="text-center space-y-4 px-12 relative z-10">
                 <CheckCircle2 className="w-16 h-16 text-primary mx-auto mb-6" />
                 <h3 className="text-2xl font-black italic uppercase tracking-tighter">Symmetry Protocol</h3>
                 <p className="text-sm font-bold text-muted-foreground uppercase tracking-widest leading-relaxed">
                    Managed infrastructure for high-performance IT and Network solutions world-wide.
                 </p>
              </div>
           </div>
        </div>
      </div>
    </section>
  )
}
