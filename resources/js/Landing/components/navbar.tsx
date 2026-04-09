"use client"

import { useState, useEffect } from 'react'
import { Menu, X } from 'lucide-react'
import { Button } from '@/components/ui/button'
import {
  NavigationMenu,
  NavigationMenuItem,
  NavigationMenuLink,
  NavigationMenuList,
} from '@/components/ui/navigation-menu'
import {
  Sheet,
  SheetContent,
  SheetHeader,
  SheetTitle,
  SheetTrigger,
} from '@/components/ui/sheet'
import { Logo } from '@/components/logo'
import { cn, getContent } from '@/lib/utils'

const navigationItems = [
  { name: 'Fitur', href: '#features' },
  { name: 'Harga', href: '#pricing' },
  { name: 'Tentang', href: '#about' },
  { name: 'FAQ', href: '#faq' },
  { name: 'Kontak', href: '#contact' },
]

export function LandingNavbar() {
  const [isOpen, setIsOpen] = useState(false)
  const [isScrolled, setIsScrolled] = useState(false)
  const siteName = getContent('site_name', 'Eugine Media')

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 20)
    }
    window.addEventListener("scroll", handleScroll)
    return () => window.removeEventListener("scroll", handleScroll)
  }, [])

  const smoothScrollTo = (targetId: string) => {
    const element = document.querySelector(targetId)
    if (element) {
      element.scrollIntoView({ behavior: 'smooth' })
    }
  }

  return (
    <header className={cn(
        "sticky top-0 z-50 w-full transition-all duration-300",
        isScrolled
          ? "bg-background/80 border-b border-border/50 backdrop-blur-md shadow-sm"
          : "bg-transparent"
    )}>
      <div className="container mx-auto px-4 sm:px-6 lg:px-8 flex h-16 items-center justify-between">
        {/* Logo */}
        <div className="flex items-center space-x-2">
          <a href="/" className="flex items-center space-x-3 cursor-pointer">
            <div className="bg-primary p-2 rounded-lg text-primary-foreground">
              <Logo size={24} />
            </div>
            <span className="font-bold text-xl tracking-tighter text-foreground uppercase">
              {siteName}
            </span>
          </a>
        </div>

        {/* Desktop Navigation */}
        <NavigationMenu className="hidden lg:flex">
          <NavigationMenuList className="gap-2">
            {navigationItems.map((item) => (
              <NavigationMenuItem key={item.name}>
                <NavigationMenuLink
                    className="group inline-flex h-10 w-max items-center justify-center px-4 py-2 text-sm font-bold uppercase tracking-tight transition-colors hover:text-primary focus:text-primary focus:outline-none cursor-pointer"
                    onClick={(e) => {
                        e.preventDefault()
                        smoothScrollTo(item.href)
                    }}
                >
                    {item.name}
                </NavigationMenuLink>
              </NavigationMenuItem>
            ))}
          </NavigationMenuList>
        </NavigationMenu>

        {/* Desktop CTA */}
        <div className="hidden lg:flex items-center space-x-4">
          <Button variant="ghost" asChild className="cursor-pointer font-bold text-muted-foreground transition-colors hover:text-primary">
            <a href="/login">Masuk</a>
          </Button>
          <Button asChild className="cursor-pointer shadow-lg shadow-primary/20 font-extrabold uppercase tracking-tight transition-all active:scale-95 px-6">
            <a href="/register">Berlangganan</a>
          </Button>
        </div>

        {/* Mobile Menu */}
        <Sheet open={isOpen} onOpenChange={setIsOpen}>
          <SheetTrigger asChild className="lg:hidden">
            <Button variant="ghost" size="icon" className="cursor-pointer">
              <Menu className="h-6 w-6" />
              <span className="sr-only">Menu Utama</span>
            </Button>
          </SheetTrigger>
          <SheetContent side="right" className="w-full sm:w-[400px] p-0 border-l border-border/50">
            <div className="flex flex-col h-full bg-background">
              {/* Mobile Header */}
              <SheetHeader className="p-6 border-b border-border/10 bg-muted/20">
                <div className="flex items-center justify-between">
                  <div className="flex items-center gap-3">
                    <div className="p-2 bg-primary rounded-lg text-primary-foreground shadow-inner">
                      <Logo size={20} />
                    </div>
                    <SheetTitle className="text-xl font-bold tracking-tighter uppercase">{siteName}</SheetTitle>
                  </div>
                  <X className="h-6 w-6 cursor-pointer text-muted-foreground hover:text-foreground transition-colors" onClick={() => setIsOpen(false)} />
                </div>
              </SheetHeader>

              {/* Mobile Links */}
              <div className="flex-1 overflow-y-auto p-6">
                <nav className="flex flex-col gap-2">
                  {navigationItems.map((item) => (
                    <a
                      key={item.name}
                      href={item.href}
                      className="flex items-center px-4 py-4 text-lg font-bold uppercase tracking-wide rounded-xl transition-all hover:bg-muted hover:text-primary cursor-pointer active:scale-95"
                      onClick={(e) => {
                        e.preventDefault()
                        setIsOpen(false)
                        setTimeout(() => smoothScrollTo(item.href), 300)
                      }}
                    >
                      {item.name}
                    </a>
                  ))}
                </nav>
              </div>

              {/* Mobile Footer Actions */}
              <div className="p-8 border-t border-border/10 bg-muted/10 space-y-4">
                <Button variant="outline" size="lg" asChild className="w-full cursor-pointer h-14 font-extrabold uppercase tracking-tight text-foreground border-border/50">
                  <a href="/login">Masuk ke Portal</a>
                </Button>
                <Button asChild size="lg" className="w-full cursor-pointer h-14 font-extrabold uppercase tracking-tight shadow-xl shadow-primary/20">
                  <a href="/register">Daftar Sekarang</a>
                </Button>
              </div>
            </div>
          </SheetContent>
        </Sheet>
      </div>
    </header>
  )
}
