"use client"

import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Card, CardContent } from '@/components/ui/card'
import { CardDecorator } from '@/components/card-decorator'
import { Linkedin, Globe } from 'lucide-react'

const team = [
  {
    id: 1,
    name: 'Andi Pratama',
    role: 'CEO & Founder',
    description: 'Visi mioner di balik ekosistem digital Eugine Media Group.',
    image: '/assets/avatars/male-businessman.svg',
    fallback: 'AP'
  },
  {
    id: 2,
    name: 'Siti Aminah',
    role: 'CTO',
    description: 'Pakar infrastruktur jaringan dengan 15 tahun pengalaman di ISP.',
    image: '/assets/avatars/female-dev.svg',
    fallback: 'SA'
  },
  {
    id: 3,
    name: 'Bagus Kusuma',
    role: 'Head of Marketing',
    description: 'Berdedikasi untuk memberikan layanan internet terbaik bagi masyarakat.',
    image: '/assets/avatars/male-dev.svg',
    fallback: 'BK'
  },
  {
    id: 4,
    name: 'Rina Kartika',
    role: 'Customer Success',
    description: 'Memastikan setiap pelanggan mendapatkan pengalaman internet terbaik.',
    image: '/assets/avatars/female-socialita.svg',
    fallback: 'RK'
  }
]

export function TeamSection() {
  return (
    <section id="team" className="py-24 sm:py-32">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="mx-auto max-w-4xl text-center mb-16">
          <Badge variant="outline" className="mb-4">Tim Kami</Badge>
          <h2 className="text-3xl font-bold tracking-tight sm:text-4xl mb-6 text-foreground">
            Wajah di Balik Koneksi Terbaik Anda
          </h2>
          <p className="text-lg text-muted-foreground mb-8 font-medium">
            Kami adalah tim ahli yang berdedikasi untuk menghadirkan inovasi digital tanpa batas bagi Indonesia.
          </p>
        </div>

        {/* Team Grid - EXACT 1:1 STYLING */}
        <div className="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
          {team.map((member) => (
            <Card key={member.id} className="shadow-none border-border/50 bg-card/50 backdrop-blur-sm py-4">
              <CardContent className="p-4">
                <div className="text-center">
                  <div className="flex justify-center mb-6">
                    <CardDecorator>
                      <Avatar className="h-24 w-24 border-2 border-primary/20 shadow-xl">
                        <AvatarImage src={member.image} alt={member.name} className="object-cover" />
                        <AvatarFallback className="font-bold bg-primary/10 text-primary">{member.fallback}</AvatarFallback>
                      </Avatar>
                    </CardDecorator>
                  </div>
                  <h3 className="text-lg font-bold text-foreground mb-1">{member.name}</h3>
                  <p className="text-xs font-bold text-primary mb-4 uppercase tracking-widest">{member.role}</p>
                  <p className="text-sm text-muted-foreground mb-6 font-medium px-4">{member.description}</p>
                  <div className="flex items-center justify-center gap-3">
                    <Button variant="ghost" size="icon" className="h-10 w-10 cursor-pointer bg-primary/5 hover:text-primary"><Linkedin className="h-5 w-5" /></Button>
                    <Button variant="ghost" size="icon" className="h-10 w-10 cursor-pointer bg-primary/5 hover:text-primary"><Globe className="h-5 w-5" /></Button>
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
