import React from 'react'
import { Star, User, Quote, Shield, Award, CheckCircle } from 'lucide-react'
import { Badge } from './ui/badge'

const testimonials = [
  {
    name: "Ahmad",
    comment: "Pengiriman dan Pemasangan sangat efisien dan telaten, produk tidak ada gangguan sama sekali. Sangat direkomendasikan!",
    role: "Verified Hub",
    icon: <Shield className="w-3 h-3" />,
    rating: 5
  },
  {
    name: "Hayati Nur",
    comment: "Kabel Wifi putus tengah malem, kontak Admin teknisinya langsung dateng pelayanannya cepat dan fast respon banget.",
    role: "Mission Critical Client",
    icon: <Award className="w-3 h-3" />,
    rating: 5,
    featured: true
  },
  {
    name: "Dedy Djatmoko",
    comment: "Sudah 1 minggu pemakaian Wifi Paket Platinum, tidak ada kendala internet lancar, adminnya ramah dan sangat membantu.",
    role: "Verified Hub",
    icon: <CheckCircle className="w-3 h-3" />,
    rating: 5
  }
]

export const TestimonialsSection = () => {
  return (
    <section id="testimonials" className="container py-24 sm:py-32 border-t border-border/50 bg-background/50">
      <div className="text-center space-y-6 mb-24">
        <Badge variant="outline" className="text-[11px] font-black uppercase tracking-[0.8em]">
          Verified Trust Matrix
        </Badge>
        <h2 className="text-3xl md:text-5xl font-black italic uppercase tracking-tighter underline decoration-primary/5 underline-offset-[25px]">
          Apa Kata Mereka?
        </h2>
        <p className="text-muted-foreground font-bold uppercase text-[12px] tracking-[0.3em] opacity-80">
          Penilaian Pelanggan Terhadap Produk dan Layanan Kami
        </p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-14 items-stretch">
        {testimonials.map((testimonial, index) => (
          <div
            key={index}
            className={`flex flex-col p-14 rounded-[3.5rem] transition-all group duration-500 ${
              testimonial.featured 
                ? "bg-primary/[0.03] border-2 border-primary/10 shadow-2xl shadow-primary/5" 
                : "bg-card border-border border hover:shadow-2xl hover:-translate-y-2"
            }`}
          >
            <div className="grow space-y-10">
              <div className="flex justify-between items-start">
                <Quote className="w-12 h-12 text-primary opacity-20 group-hover:opacity-100 transition-opacity duration-700" />
                <div className="flex gap-1">
                  {[...Array(testimonial.rating)].map((_, i) => (
                    <Star key={i} className="w-3.5 h-3.5 fill-amber-400 text-amber-400" />
                  ))}
                </div>
              </div>
              <p className="text-2xl font-bold text-foreground italic leading-relaxed tracking-tight group-hover:text-primary transition-colors duration-500">
                "{testimonial.comment}"
              </p>
            </div>

            <div className="mt-14 flex items-center gap-6 pt-12 border-t border-border/50">
              <div className={`w-14 h-14 rounded-full flex items-center justify-center border transition-all duration-700 ${
                testimonial.featured ? "bg-white border-primary/20 opacity-100 shadow-xl" : "bg-primary/5 border-primary/10 group-hover:opacity-100"
              }`}>
                <User className="w-8 h-8 text-primary" />
              </div>
              <div>
                <p className="text-[17px] font-black text-foreground uppercase tracking-tighter leading-none mb-2">
                  {testimonial.name}
                </p>
                <span className="text-[10px] font-black text-primary uppercase tracking-[0.3em] flex items-center gap-2">
                  {testimonial.icon} {testimonial.role}
                </span>
              </div>
            </div>
          </div>
        ))}
      </div>
    </section>
  )
}
