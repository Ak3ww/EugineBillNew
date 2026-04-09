"use client"

import { ArrowRight } from 'lucide-react'
import { Card, CardContent } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'

const blogs = [
    {
      id: 1,
      image: 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=800&auto=format&fit=crop',
      category: 'Teknologi',
      title: 'Mengenal Fiber Optik Murni',
      description:
        'Pelajari rahasia dibalik kecepatan cahaya dan bagaimana infrastruktur fiber meningkatkan kualitas hidup digital Anda.',
    },
    {
      id: 2,
      image: 'https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=800&auto=format&fit=crop',
      category: 'Bisnis',
      title: 'Solusi Internet Corporate',
      description:
        'Bagaimana konektivitas stabil dapat meningkatkan produktivitas tim dan efisiensi operasional perusahaan Anda.',
    },
    {
      id: 3,
      image: 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=800&auto=format&fit=crop',
      category: 'Edukasi',
      title: 'Keamanan Internet Rumah',
      description:
        'Tips praktis melindungi jaringan WiFi rumah dari ancaman siber untuk keamanan data seluruh anggota keluarga.',
    },
  ]

export function BlogSection() {
  return (
    <section id="blog" className="py-24 sm:py-32 bg-muted/50 transition-colors duration-300">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Wawasan Terbaru</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            Blog & Berita
          </h2>
          <p className="text-lg text-muted-foreground font-medium">
            Ikuti update terbaru mengenai tren teknologi, tips internet stabil, dan berita eksklusif dari Eugine Media Group.
          </p>
        </div>

        <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
          {blogs.map(blog => (
            <Card key={blog.id} className="overflow-hidden py-0 border-border/50 bg-card/50 backdrop-blur-sm">
              <CardContent className="px-0">
                <div className="aspect-video">
                  <img
                    src={blog.image}
                    alt={blog.title}
                    className="size-full object-cover dark:grayscale-[0.5] dark:brightness-[0.85] transition-all hover:scale-105"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div className="space-y-3 p-6">
                  <p className="text-primary text-xs font-bold tracking-widest uppercase">
                    {blog.category}
                  </p>
                  <a href="#" onClick={e => e.preventDefault()} className="cursor-pointer group">
                    <h3 className="text-xl font-bold group-hover:text-primary transition-colors">{blog.title}</h3>
                  </a>
                  <p className="text-muted-foreground text-sm font-medium leading-relaxed">{blog.description}</p>
                  <a href="#" onClick={e => e.preventDefault()} className="inline-flex items-center gap-2 text-sm font-bold text-primary hover:underline cursor-pointer group">
                    Baca Selengkapnya
                    <ArrowRight className="size-4 transition-transform group-hover:translate-x-1" />
                  </a>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
