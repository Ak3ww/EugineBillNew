"use client"

import { useState, useMemo } from 'react'
import { Menu, LayoutDashboard, ChevronDown, X, Moon, Sun, LogIn } from 'lucide-react'
import { Button } from '@/components/ui/button'
import {
  NavigationMenu,
  NavigationMenuContent,
  NavigationMenuItem,
  NavigationMenuLink,
  NavigationMenuList,
  NavigationMenuTrigger,
} from '@/components/ui/navigation-menu'
import {
  Sheet,
  SheetContent,
  SheetTrigger,
  SheetHeader,
  SheetTitle
} from '@/components/ui/sheet'
import {
  Collapsible,
  CollapsibleContent,
  CollapsibleTrigger,
} from '@/components/ui/collapsible'
import { getAppUrl } from '@/lib/utils'
import { Logo } from '@/components/logo'
import { MegaMenu } from '@/components/landing/mega-menu'
import { ModeToggle } from '@/components/mode-toggle'
import { useTheme } from '@/hooks/use-theme'

const navigationItems = [
  { name: 'Home', href: '#hero' },
  { name: 'Fitur', href: '#features' },
  { name: 'Solusi', href: '#features', hasMegaMenu: true },
  { name: 'Paket', href: '#pricing' },
  { name: 'Testimoni', href: '#testimonials' },
  { name: 'FAQ', href: '#faq' },
  { name: 'Kontak', href: '#contact' },
  { name: 'Tim', href: '#team' },
]

const solutionsItems = [
  { title: 'Layanan Utama' },
  { name: 'Internet Residansial', href: '#pricing' },
  { name: 'Internet Dedicated', href: '#pricing' },
  { name: 'Solution IT Biz', href: '#features' },
  { title: 'Infrastruktur' },
  { name: 'Fiber To The Home', href: '#about' },
  { name: 'Metro Ethernet', href: '#about' },
  { title: 'Dukungan' },
  { name: 'Pusat Bantuan', href: '#faq' },
  { name: 'Cek Area Cover', href: '#contact' },
]

const smoothScrollTo = (targetId: string) => {
  if (targetId.startsWith('#')) {
    const element = document.querySelector(targetId)
    if (element) {
      const top = element.getBoundingClientRect().top + window.pageYOffset - 80 // Offset for header
      window.scrollTo({
        top,
        behavior: 'smooth',
      })
    }
  }
}

export function LandingNavbar() {
  const [isOpen, setIsOpen] = useState(false)
  const [solutionsOpen, setSolutionsOpen] = useState(false)
  const { setTheme, theme } = useTheme()
  const config = useMemo(() => (window as any).landingConfig || {}, [])
  const companyName = config.companyName || "Eugine Media Group"

  return (
    <header className="sticky top-0 z-50 w-full border-b bg-background/80 backdrop-blur-xl supports-[backdrop-filter]:bg-background/60 transition-colors duration-300">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8 flex h-16 items-center justify-between">
        {/* Logo */}
        <div className="flex items-center space-x-2">
          <a href="/" className="flex items-center space-x-2 cursor-pointer">
            <Logo size={28} />
            <span className="font-extrabold tracking-tighter text-xl">
              {companyName}
            </span>
          </a>
        </div>

        {/* Desktop Navigation */}
        <NavigationMenu className="hidden xl:flex">
          <NavigationMenuList>
            {navigationItems.map((item) => (
              <NavigationMenuItem key={item.name}>
                {item.hasMegaMenu ? (
                  <>
                    <NavigationMenuTrigger className="bg-transparent hover:bg-transparent focus:bg-transparent data-[active]:bg-transparent data-[state=open]:bg-transparent px-4 py-2 text-sm font-bold transition-colors hover:text-primary focus:text-primary cursor-pointer uppercase tracking-widest text-[11px]">
                      {item.name}
                    </NavigationMenuTrigger>
                    <NavigationMenuContent>
                      <MegaMenu />
                    </NavigationMenuContent>
                  </>
                ) : (
                  <NavigationMenuLink
                    className="group inline-flex h-10 w-max items-center justify-center px-4 py-2 text-[11px] font-bold uppercase tracking-widest transition-colors hover:text-primary focus:text-primary focus:outline-none cursor-pointer"
                    onClick={(e) => {
                      e.preventDefault()
                      if (item.href.startsWith('#')) {
                        smoothScrollTo(item.href)
                      }
                    }}
                  >
                    {item.name}
                  </NavigationMenuLink>
                )}
              </NavigationMenuItem>
            ))}
          </NavigationMenuList>
        </NavigationMenu>

        {/* Desktop CTA */}
        <div className="hidden xl:flex items-center space-x-3">
          <ModeToggle variant="ghost" />
          <Button variant="ghost" className="cursor-pointer font-bold uppercase tracking-widest text-[10px]" asChild>
            <a href={getAppUrl("/login")}>
                <LogIn className="size-3 mr-2" />
                Masuk
            </a>
          </Button>
          <Button className="cursor-pointer font-bold uppercase tracking-widest text-[10px] shadow-lg shadow-primary/20" asChild>
            <a href={getAppUrl("/register")}>Area Pelanggan</a>
          </Button>
        </div>

        {/* Mobile Menu */}
        <Sheet open={isOpen} onOpenChange={setIsOpen}>
          <SheetTrigger asChild className="xl:hidden">
            <Button variant="ghost" size="icon" className="cursor-pointer">
              <Menu className="h-5 w-5" />
              <span className="sr-only">Toggle menu</span>
            </Button>
          </SheetTrigger>
          <SheetContent side="right" className="w-full sm:w-[400px] p-0 gap-0 [&>button]:hidden overflow-hidden flex flex-col">
            <div className="flex flex-col h-full bg-background transition-colors duration-300">
              <SheetHeader className="space-y-0 p-4 pb-2 border-b">
                <div className="flex items-center gap-2">
                  <Logo size={24} />
                  <SheetTitle className="text-lg font-extrabold tracking-tighter">{companyName}</SheetTitle>
                  <div className="ml-auto flex items-center gap-2">
                    <Button
                      variant="ghost"
                      size="icon"
                      onClick={() => setTheme(theme === "light" ? "dark" : "light")}
                      className="cursor-pointer h-10 w-10"
                    >
                      <Moon className="h-5 w-5 rotate-0 scale-100 transition-all dark:-rotate-90 dark:scale-0" />
                      <Sun className="absolute h-5 w-5 rotate-90 scale-0 transition-all dark:rotate-0 dark:scale-100" />
                    </Button>
                    <Button variant="ghost" size="icon" onClick={() => setIsOpen(false)} className="cursor-pointer h-10 w-10">
                      <X className="h-5 w-5" />
                    </Button>
                  </div>
                </div>
              </SheetHeader>

              <div className="flex-1 overflow-y-auto">
                <nav className="p-6 space-y-1">
                  {navigationItems.map((item) => (
                    <div key={item.name}>
                      {item.hasMegaMenu ? (
                        <Collapsible open={solutionsOpen} onOpenChange={setSolutionsOpen}>
                          <CollapsibleTrigger className="flex items-center justify-between w-full px-4 py-3 text-base font-bold rounded-lg transition-colors hover:bg-accent hover:text-accent-foreground cursor-pointer uppercase tracking-tight">
                            {item.name}
                            <ChevronDown className={`h-4 w-4 transition-transform ${solutionsOpen ? 'rotate-180' : ''}`} />
                          </CollapsibleTrigger>
                          <CollapsibleContent className="pl-4 space-y-1">
                            {solutionsItems.map((solution, index) => (
                              solution.title ? (
                                <div key={`title-${index}`} className="px-4 mt-5 py-2 text-[10px] font-bold text-muted-foreground/50 uppercase tracking-widest">
                                  {solution.title}
                                </div>
                              ) : (
                                <a
                                  key={solution.name}
                                  href={solution.href}
                                  className="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors hover:bg-accent hover:text-accent-foreground cursor-pointer"
                                  onClick={(e) => {
                                    setIsOpen(false)
                                    if (solution.href?.startsWith('#')) {
                                      e.preventDefault()
                                      setTimeout(() => smoothScrollTo(solution.href), 100)
                                    }
                                  }}
                                >
                                  {solution.name}
                                </a>
                              )
                            ))}
                          </CollapsibleContent>
                        </Collapsible>
                      ) : (
                        <a
                          href={item.href}
                          className="flex items-center px-4 py-3 text-base font-bold rounded-lg transition-colors hover:bg-accent hover:text-accent-foreground cursor-pointer uppercase tracking-tight"
                          onClick={(e) => {
                            setIsOpen(false)
                            if (item.href.startsWith('#')) {
                              e.preventDefault()
                              setTimeout(() => smoothScrollTo(item.href), 100)
                            }
                          }}
                        >
                          {item.name}
                        </a>
                      )}
                    </div>
                  ))}
                </nav>
              </div>

              <div className="border-t p-6 space-y-4">
                  <Button variant="outline" size="lg" asChild className="w-full cursor-pointer font-bold uppercase tracking-widest text-xs h-14">
                    <a href={getAppUrl("/login")}><LogIn className="size-4 mr-2" />Masuk</a>
                  </Button>
                  <Button asChild size="lg" className="w-full cursor-pointer font-bold uppercase tracking-widest text-xs h-14 shadow-lg shadow-primary/20">
                    <a href={getAppUrl("/register")}>Daftar Area Pelanggan</a>
                  </Button>
              </div>
            </div>
          </SheetContent>
        </Sheet>
      </div>
    </header>
  )
}
