import React from 'react'
import { Shield, Menu, X } from 'lucide-react'
import { Button } from './ui/button'

export const LandingNavbar = () => {
  const [isOpen, setIsOpen] = React.useState(false)

  return (
    <nav className="fixed top-0 w-full z-50 bg-background/80 backdrop-blur-md border-b border-border/50">
      <div className="container mx-auto px-4 h-20 flex items-center justify-between">
        {/* Logo */}
        <div className="flex items-center gap-3 group cursor-pointer">
          <div className="w-10 h-10 rounded-xl bg-primary flex items-center justify-center shadow-lg shadow-primary/20 transition-transform group-hover:rotate-6">
            <Shield className="w-6 h-6 text-primary-foreground" />
          </div>
          <div className="flex flex-col">
            <span className="text-xl font-black text-foreground tracking-tighter uppercase leading-none">
              Eugine Media
            </span>
            <span className="text-[9px] font-black text-primary uppercase tracking-[0.4em] mt-1">
              IT & Network Solution
            </span>
          </div>
        </div>

        {/* Desktop Menu */}
        <div className="hidden lg:flex items-center gap-10">
          <a href="#about" className="text-[11px] font-black text-muted-foreground uppercase tracking-widest hover:text-primary transition-all">Tentang</a>
          <a href="#features" className="text-[11px] font-black text-muted-foreground uppercase tracking-widest hover:text-primary transition-all">Layanan</a>
          <a href="#pricing" className="text-[11px] font-black text-muted-foreground uppercase tracking-widest hover:text-primary transition-all">Produk</a>
          <a href="#testimonials" className="text-[11px] font-black text-muted-foreground uppercase tracking-widest hover:text-primary transition-all">Testimoni</a>
          <div className="h-4 w-px bg-border" />
          <Button size="sm" className="rounded-xl px-8 font-black uppercase text-[10px] tracking-widest" asChild>
            <a href="/login">Portal Login</a>
          </Button>
        </div>

        {/* Mobile Trigger */}
        <button 
          className="lg:hidden p-2 text-foreground"
          onClick={() => setIsOpen(!isOpen)}
        >
          {isOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
        </button>
      </div>

      {/* Mobile Menu */}
      {isOpen && (
        <div className="lg:hidden absolute top-20 left-0 w-full bg-background border-b border-border p-8 space-y-6 animate-in slide-in-from-top duration-300">
          <a href="#about" onClick={() => setIsOpen(false)} className="block text-lg font-bold text-foreground">Tentang Kami</a>
          <a href="#features" onClick={() => setIsOpen(false)} className="block text-lg font-bold text-foreground">Layanan IT</a>
          <a href="#pricing" onClick={() => setIsOpen(false)} className="block text-lg font-bold text-foreground">Paket Internet</a>
          <a href="#testimonials" onClick={() => setIsOpen(false)} className="block text-lg font-bold text-foreground">Testimoni</a>
          <Button className="w-full rounded-xl h-14 font-black uppercase tracking-widest" asChild>
            <a href="/login">Portal Pelanggan</a>
          </Button>
        </div>
      )}
    </nav>
  )
}
