"use client"

import { ArrowRight } from 'lucide-react'
import { Card, CardContent } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import { getContent } from '@/lib/utils'

const defaultBlogs = [
    {
      id: 1,
      image: 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=60&w=400&auto=format&fit=crop',
      category: 'Infrastruktur',
      title: 'Ekspansi Jaringan Fiber Optik 2024',
      description:
        'Kami terus memperluas jangkauan layanan fiber optik ke wilayah baru untuk memastikan akses internet merata.',
    },
    {
      id: 2,
      image: 'https://images.unsplash.com/photo-1563986768609-322da13575f3?q=60&w=400&auto=format&fit=crop',
      category: 'Edukasi',
      title: 'Tips Memilih Paket Internet Rumah',
      description:
        'Panduan lengkap cara memilih paket internet yang sesuai dengan kebutuhan aktivitas digital keluarga Anda.',
    },
    {
      id: 3,
      image: 'https://images.unsplash.com/photo-1558494949-ef010cbcbc95?q=60&w=400&auto=format&fit=crop',
      category: 'Teknologi',
      title: 'Keunggulan WiFi 6 untuk Gaming',
      description:
        'Mengenal teknologi WiFi 6 yang lebih stabil dan minim latensi untuk pengalaman bermain game online yang maksimal.',
    },
  ]

export function BlogSection() {
  const items = getContent('blogs', defaultBlogs)

  return (
    <section id="blog" className="py-24 sm:py-32 bg-muted/50">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-2xl text-center mb-16">
          <Badge variant="outline" className="mb-4">
            {getContent('blog_badge', 'Warta Terkini')}
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-4">
            {getContent('blog_title', 'Blog & Berita')}
          </h2>
          <p className="text-lg text-muted-foreground">
            {getContent('blog_description', 'Dapatkan informasi terbaru tentang perkembangan infrastruktur jaringan, tips teknologi, dan promo menarik dari kami.')}
          </p>
        </div>

        {/* Blog Grid */}
        <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
          {items.map((blog: any) => (
            <Card key={blog.id} className="overflow-hidden py-0 border flex flex-col group">
              <CardContent className="px-0 flex-1 flex flex-col">
                <div className="aspect-video overflow-hidden">
                  <img
                    src={blog.image}
                    alt={blog.title}
                    className="size-full object-cover transition-transform duration-500 group-hover:scale-105"
                    loading="lazy"
                    decoding="async"
                  />
                </div>
                <div className="space-y-3 p-6 flex-1 flex flex-col">
                  <p className="text-primary text-[10px] font-black tracking-widest uppercase mb-1">
                    {blog.category}
                  </p>
                  <a
                    href="#"
                    onClick={e => e.preventDefault()}
                    className="cursor-pointer block"
                  >
                    <h3 className="text-xl font-bold hover:text-primary transition-colors line-clamp-2">{blog.title}</h3>
                  </a>
                  <p className="text-muted-foreground text-sm line-clamp-3 mb-4">{blog.description}</p>
                  <div className="mt-auto pt-4">
                    <a
                      href="#"
                      onClick={e => e.preventDefault()}
                      className="inline-flex items-center gap-2 text-sm font-bold text-primary hover:gap-3 transition-all cursor-pointer group/link"
                    >
                      Learn More
                      <ArrowRight className="size-4 transition-transform group-hover/link:translate-x-1" />
                    </a>
                  </div>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
