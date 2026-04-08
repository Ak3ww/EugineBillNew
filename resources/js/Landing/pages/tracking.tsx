"use client"

import React, { useState, useEffect } from 'react'
import { LandingNavbar } from '@/components/navbar'
import { LandingFooter } from '@/components/footer'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import { 
  Search, 
  MapPin, 
  Settings, 
  Wifi, 
  CheckCircle2, 
  Clock, 
  Truck, 
  ShieldCheck, 
  Info,
  ChevronRight,
  ArrowRight,
  Calendar,
  User,
  Package as PackageIcon
} from 'lucide-react'
import { cn } from '@/lib/utils'
import axios from 'axios'
import { toast } from 'sonner'

export default function TrackingPage() {
  const [orderNumber, setOrderNumber] = useState('')
  const [loading, setLoading] = useState(false)
  const [order, setOrder] = useState<any>(null)
  const [searched, setSearched] = useState(false)

  // Auto-search if URL has number
  useEffect(() => {
    const urlParams = new URLSearchParams(window.location.search)
    const num = urlParams.get('number')
    if (num) {
      setOrderNumber(num)
      handleSearch(num)
    }
  }, [])

  const handleSearch = async (num?: string) => {
    const targetNum = num || orderNumber
    if (!targetNum) return

    setLoading(true)
    setSearched(true)
    try {
      const response = await axios.get(`/order/track-json/${targetNum}`)
      if (response.data.order) {
        setOrder(response.data.order)
      } else {
        setOrder(null)
        toast.error("Nomor pesanan tidak ditemukan.")
      }
    } catch (err) {
      setOrder(null)
      toast.error("Gagal melacak pesanan. Pastikan nomor benar.")
    } finally {
      setLoading(false)
    }
  }

  const steps = [
    { key: 'pending', label: 'Terkirim', icon: Clock, desc: 'Pesanan Anda telah masuk di sistem kami.' },
    { key: 'confirmed', label: 'Dikonfirmasi', icon: ShieldCheck, desc: 'Tim admin telah memverifikasi pesanan Anda.' },
    { key: 'scheduled', label: 'Dijadwalkan', icon: Calendar, desc: 'Pemasangan telah dijadwalkan oleh tim teknis.' },
    { key: 'installing', label: 'Pemasangan', icon: Truck, desc: 'Teknisi sedang melakukan instalasi di lokasi Anda.' },
    { key: 'completed', label: 'Selesai', icon: CheckCircle2, desc: 'Layanan aktif. Selamat berselancar!' },
  ]

  const getStepStatus = (stepKey: string) => {
    if (!order) return 'upcoming'
    
    const statuses = steps.map(s => s.key)
    const currentIdx = statuses.indexOf(order.status)
    const stepIdx = statuses.indexOf(stepKey)

    if (order.status === 'cancelled') return 'cancelled'
    if (stepIdx < currentIdx) return 'completed'
    if (stepIdx === currentIdx) return 'active'
    return 'upcoming'
  }

  const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount)
  }

  return (
    <div className="min-h-screen bg-muted/30 font-sans">
      <LandingNavbar />

      <main className="container max-w-4xl mx-auto py-12 px-4 sm:py-20">
        <div className="space-y-4 text-center mb-12">
            <Badge variant="outline" className="bg-background px-4 py-1 text-xs tracking-widest font-black uppercase text-primary border-primary/20">
                Tracking System
            </Badge>
            <h1 className="text-4xl font-black tracking-tight sm:text-5xl text-foreground">
                Pantau Pesanan Anda
            </h1>
            <p className="max-w-xl mx-auto text-muted-foreground font-medium text-lg leading-relaxed">
                Masukkan nomor pesanan atau nomor WhatsApp untuk melihat status real-time pemasangan internet Anda.
            </p>
        </div>

        {/* Search Bar */}
        <div className="relative max-w-md mx-auto mb-16">
            <div className="flex bg-card p-2 rounded-2xl shadow-xl shadow-primary/5 ring-1 ring-border/50">
                <Input 
                    placeholder="EMG-ORDxxxxxxxx" 
                    className="flex-1 border-none bg-transparent shadow-none focus-visible:ring-0 font-bold tracking-wider placeholder:tracking-normal"
                    value={orderNumber}
                    onChange={e => setOrderNumber(e.target.value)}
                    onKeyDown={e => e.key === 'Enter' && handleSearch()}
                />
                <Button 
                    onClick={() => handleSearch()} 
                    disabled={loading}
                    className="px-6 rounded-xl font-black text-xs uppercase tracking-widest transition-all active:scale-95"
                >
                    {loading ? "..." : <Search className="size-4" />}
                </Button>
            </div>
            <p className="text-[10px] text-center mt-3 text-muted-foreground font-bold uppercase tracking-widest opacity-60">
                Contoh: EMG-ORD202604080001
            </p>
        </div>

        {searched && !loading && !order && (
            <Card className="border-dashed border-2 bg-muted/20 text-center py-12">
                <CardContent className="space-y-4">
                    <div className="p-4 bg-background rounded-full w-fit mx-auto shadow-sm">
                        <Search className="size-10 text-muted-foreground opacity-20" />
                    </div>
                    <div className="space-y-1">
                        <p className="text-xl font-black opacity-80 uppercase tracking-tighter">DATA TIDAK DITEMUKAN</p>
                        <p className="text-sm font-medium text-muted-foreground leading-relaxed">
                            Pastikan format nomor pesanan sudah benar atau hubungi admin WhatsApp jika Anda merasa sudah melakukan pemesanan.
                        </p>
                    </div>
                </CardContent>
            </Card>
        )}

        {order && (
            <div className="space-y-8 animate-in fade-in slide-in-from-bottom-6 duration-700">
                {/* Status Dashboard */}
                <Card className="border-none shadow-2xl bg-card/80 backdrop-blur-xl relative overflow-hidden">
                    <div className="h-2 w-full bg-primary" />
                    <CardHeader className="p-8">
                        <div className="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div className="space-y-1.5">
                                <div className="flex items-center gap-2">
                                    <Badge className="bg-primary/10 text-primary border-none font-black text-[10px] tracking-widest">
                                        NO. PESANAN
                                    </Badge>
                                    <span className="text-xs font-black text-muted-foreground/60">{order.created_at_human}</span>
                                </div>
                                <h2 className="text-3xl font-black tracking-tighter uppercase text-foreground">
                                    {order.order_number}
                                </h2>
                            </div>
                            <div className="flex flex-col items-start md:items-end gap-1.5">
                                <span className="text-xs font-black text-muted-foreground/40 uppercase tracking-widest">Status Saat Ini</span>
                                <Badge className={cn(
                                    "px-6 py-2 rounded-full font-black text-xs uppercase tracking-widest shadow-lg",
                                    order.status === 'completed' ? "bg-green-500 text-white" : "bg-primary text-white"
                                )}>
                                    {steps.find(s => s.key === order.status)?.label || order.status}
                                </Badge>
                            </div>
                        </div>
                    </CardHeader>
                    
                    <CardContent className="p-8 pt-0 grid md:grid-cols-2 gap-8">
                        <div className="space-y-6">
                            <div className="flex items-start gap-4 p-4 rounded-2xl bg-muted/30 border border-border/50">
                                <div className="p-3 bg-primary/10 rounded-xl">
                                    <User className="size-5 text-primary" />
                                </div>
                                <div>
                                    <p className="text-[10px] font-black uppercase tracking-widest text-muted-foreground mb-0.5">Pelanggan</p>
                                    <p className="font-black text-foreground">{order.customer_name}</p>
                                    <p className="text-xs font-bold text-muted-foreground">{order.customer_phone}</p>
                                </div>
                            </div>

                            <div className="flex items-start gap-4 p-4 rounded-2xl bg-muted/30 border border-border/50">
                                <div className="p-3 bg-primary/10 rounded-xl">
                                    <MapPin className="size-5 text-primary" />
                                </div>
                                <div>
                                    <p className="text-[10px] font-black uppercase tracking-widest text-muted-foreground mb-0.5">Lokasi Pemasangan</p>
                                    <p className="text-xs font-bold text-foreground leading-relaxed italic">{order.customer_address}</p>
                                </div>
                            </div>
                        </div>

                        <div className="space-y-6">
                            <div className="flex items-start gap-4 p-4 rounded-2xl bg-muted/30 border border-border/50">
                                <div className="p-3 bg-primary/10 rounded-xl">
                                    <PackageIcon className="size-5 text-primary" />
                                </div>
                                <div className="flex-1">
                                    <p className="text-[10px] font-black uppercase tracking-widest text-muted-foreground mb-0.5">Detail Layanan</p>
                                    <div className="flex justify-between items-center">
                                        <p className="font-black text-foreground">{order.package?.name}</p>
                                        <Badge variant="outline" className="font-bold text-[10px] border-primary/20 text-primary uppercase">{order.package?.speed_limit || 'UNLIMITED'}</Badge>
                                    </div>
                                    <p className="text-xs font-bold text-muted-foreground mt-1">Estimasi Tagihan: {formatCurrency(order.total_amount)}</p>
                                </div>
                            </div>

                            {order.technician && (
                                <div className="flex items-start gap-4 p-4 rounded-2xl bg-blue-50 border border-blue-100">
                                    <div className="p-3 bg-blue-500 rounded-xl text-white shadow-lg shadow-blue-500/20">
                                        <User className="size-5" />
                                    </div>
                                    <div>
                                        <p className="text-[10px] font-black uppercase tracking-widest text-blue-800 mb-0.5">Teknisi Bertugas</p>
                                        <p className="font-black text-blue-900">{order.technician.name}</p>
                                        <div className="flex items-center gap-2 mt-1">
                                            <Badge className="bg-blue-600 text-white border-none font-bold text-[9px] px-2 py-0">AKTIF</Badge>
                                        </div>
                                    </div>
                                </div>
                            )}
                        </div>
                    </CardContent>
                </Card>

                {/* Tracking Progress Timeline */}
                <div className="py-8">
                    <h3 className="text-xs font-black text-foreground/40 uppercase tracking-[0.2em] mb-12 text-center flex items-center gap-4">
                        <div className="h-px bg-border flex-grow"></div>
                        ORDER PROGRESS TIMELINE
                        <div className="h-px bg-border flex-grow"></div>
                    </h3>
                    
                    <div className="space-y-12 max-w-lg mx-auto relative px-4">
                        {/* Vertical Progress Line */}
                        <div className="absolute left-[2.2rem] top-4 bottom-4 w-1 bg-border/40 rounded-full overflow-hidden">
                            <div 
                                className="absolute top-0 left-0 w-full bg-primary transition-all duration-1000 shadow-[0_0_15px_rgba(var(--primary),0.5)]" 
                                style={{ 
                                    height: `${(steps.findIndex(s => s.key === order.status)) * 25}%` 
                                }}
                            />
                        </div>

                        {steps.map((step, idx) => {
                            const status = getStepStatus(step.key);
                            return (
                                <div key={step.key} className={cn(
                                    "flex gap-8 relative z-10 transition-all duration-500",
                                    status === 'upcoming' ? 'opacity-40 grayscale' : 'opacity-100'
                                )}>
                                    <div className={cn(
                                        "size-12 rounded-2xl flex items-center justify-center shrink-0 transition-all shadow-xl",
                                        status === 'completed' ? "bg-green-500 text-white" : 
                                        status === 'active' ? "bg-primary text-white scale-110 ring-8 ring-primary/10 shadow-primary/25" : 
                                        "bg-card border border-border text-muted-foreground"
                                    )}>
                                        <step.icon className="size-5" strokeWidth={status === 'active' ? 3 : 2} />
                                    </div>

                                    <div className="space-y-1.5 pt-1.5">
                                        <div className="flex items-center gap-3">
                                            <h4 className={cn(
                                                "text-lg font-black tracking-tight",
                                                status === 'completed' ? "text-green-600" :
                                                status === 'active' ? "text-primary" : "text-foreground/60"
                                            )}>
                                                {step.label}
                                            </h4>
                                            {status === 'active' && (
                                                <Badge className="animate-pulse bg-primary/10 text-primary border-none text-[8px] font-black tracking-tighter py-0">
                                                    IN PROGRESS
                                                </Badge>
                                            )}
                                        </div>
                                        <p className="text-sm font-medium text-muted-foreground leading-relaxed pr-4">
                                            {step.desc}
                                        </p>
                                        
                                        {status === 'active' && order.status === 'scheduled' && order.installation_date && (
                                            <div className="mt-4 p-3 rounded-lg bg-primary/5 border border-primary/10 flex items-center gap-3 w-fit">
                                                <Calendar className="size-4 text-primary" />
                                                <span className="text-xs font-bold text-primary italic">Dijadwalkan: {order.installation_date_human}</span>
                                            </div>
                                        )}
                                    </div>
                                </div>
                            )
                        })}
                    </div>
                </div>

                <div className="pt-12 text-center space-y-4">
                    <p className="text-sm font-medium text-muted-foreground bg-background/50 py-3 px-6 rounded-full border border-border/50 inline-block shadow-sm">
                        Pertanyaan tentang pemasangan? <Button variant="link" className="px-1 h-auto font-black italic underline decoration-primary/30">Hubungi Kami via WhatsApp</Button>
                    </p>
                </div>
            </div>
        )}
      </main>

      <LandingFooter />
    </div>
  )
}
