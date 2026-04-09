"use client"

import { Logo } from '@/components/logo'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Facebook, Instagram, Twitter, Youtube, Send } from 'lucide-react'
import { getContent } from '@/lib/utils'

const footerLinks = [
  {
    title: "Layanan",
    links: [
      { name: "Internet Fiber", href: "#features" },
      { name: "Paket Bisnis", href: "#pricing" },
      { name: "IP Public", href: "#features" },
      { name: "Managed Service", href: "#pricing" },
    ],
  },
  {
    title: "Perusahaan",
    links: [
      { name: "Tentang Kami", href: "#about" },
      { name: "Karir", href: "#" },
      { name: "Kontak", href: "#contact" },
      { name: "Syarat & Ketentuan", href: "#" },
    ],
  },
  {
    title: "Bantuan",
    links: [
      { name: "Pusat Bantuan", href: "#faq" },
      { name: "Cek Gangguan", href: "#" },
      { name: "Lapor Masalah", href: "#contact" },
      { name: "Portal Pelanggan", href: "/login" },
    ],
  },
]

export function LandingFooter() {
  const siteName = getContent('site_name', 'Eugine Media')
  
  return (
    <footer className="bg-background border-t border-border/10 py-16 lg:py-24">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 gap-12 lg:grid-cols-2 lg:gap-24 mb-16">
          {/* Brand & Newsletter */}
          <div className="flex flex-col gap-8">
            <div className="flex items-center gap-3">
              <div className="bg-primary p-2 rounded-lg text-primary-foreground">
                <Logo size={24} />
              </div>
              <span className="text-2xl font-bold tracking-tighter text-foreground uppercase">{siteName}</span>
            </div>
            <p className="max-w-md text-muted-foreground font-medium text-lg">
              Solusi internet fiber optik terdepan untuk menghadirkan masa depan digital yang lebih cepat dan terpercaya di rumah Anda.
            </p>
            <div className="flex flex-col gap-4">
              <h4 className="font-bold text-foreground uppercase tracking-widest text-sm">Berlangganan Newsletter</h4>
              <div className="flex gap-2 max-w-sm">
                <Input placeholder="Alamat email Anda" className="bg-muted/30 border-border/50 h-12" />
                <Button className="cursor-pointer h-12 px-6 shadow-lg shadow-primary/20"><Send className="h-4 w-4" /></Button>
              </div>
            </div>
          </div>

          {/* Links Grid */}
          <div className="grid grid-cols-2 gap-8 sm:grid-cols-3">
            {footerLinks.map((section) => (
              <div key={section.title} className="flex flex-col gap-4">
                <h4 className="font-extrabold text-foreground uppercase tracking-tighter text-lg">{section.title}</h4>
                <ul className="flex flex-col gap-3">
                  {section.links.map((link) => (
                    <li key={link.name}>
                      <a href={link.href} className="text-muted-foreground font-medium hover:text-primary transition-colors text-sm">
                        {link.name}
                      </a>
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>
        </div>

        {/* Footer Bottom */}
        <div className="flex flex-col gap-8 border-t border-border/10 pt-12 items-center justify-between sm:flex-row">
          <p className="text-xs font-bold text-muted-foreground uppercase tracking-widest">
            © {new Date().getFullYear()} {siteName} - All rights reserved.
          </p>
          <div className="flex items-center gap-6">
            <a href="#" className="text-muted-foreground hover:text-primary transition-colors"><Facebook className="h-5 w-5" /></a>
            <a href="#" className="text-muted-foreground hover:text-primary transition-colors"><Instagram className="h-5 w-5" /></a>
            <a href="#" className="text-muted-foreground hover:text-primary transition-colors"><Twitter className="h-5 w-5" /></a>
            <a href="#" className="text-muted-foreground hover:text-primary transition-colors"><Youtube className="h-5 w-5" /></a>
          </div>
        </div>
      </div>
    </footer>
  )
}
