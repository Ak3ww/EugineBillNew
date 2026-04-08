"use client"

import React, { useState, useEffect } from 'react'
import { LandingNavbar } from '@/components/navbar'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Card, CardContent, CardDescription, CardHeader, CardTitle, CardFooter } from '@/components/ui/card'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Badge } from '@/components/ui/badge'
import { Wifi, Send, History, User, MapPin, ShieldCheck, Sparkles, CheckCircle2, ChevronRight, Info } from 'lucide-react'
import { toast } from 'sonner'
import axios from 'axios'
import { cn } from '@/lib/utils'

interface Package {
  id: number
  name: string
  price: number
  speed_limit?: string
  installation_fee?: number
}

interface UnifiedOrderFormProps {
  mode: 'direct' | 'general'
  packages: Package[]
  initialPackageId?: string
  initialRef?: string
}

export function UnifiedOrderForm({ mode, packages, initialPackageId, initialRef }: UnifiedOrderFormProps) {
  const [processing, setProcessing] = useState(false)
  const [data, setData] = useState({
    customer_name: '',
    customer_nik: '',
    customer_phone: '',
    customer_email: '',
    customer_address: '',
    package_id: initialPackageId || '',
    wifi_ssid: '',
    wifi_password: '',
    referral_code: initialRef || '',
    latitude: '',
    longitude: '',
  })

  const [errors, setErrors] = useState<Record<string, string>>({})
  const [currentStep, setCurrentStep] = useState(1)

  const selectedPackage = packages.find(p => p.id.toString() === data.package_id)

  const handleChange = (key: string, value: string) => {
    setData(prev => ({ ...prev, [key]: value }))
    if (errors[key]) {
      const newErrors = { ...errors }
      delete newErrors[key]
      setErrors(newErrors)
    }
  }

  const validateStep = (step: number) => {
    const newErrors: Record<string, string> = {}
    
    if (step === 1) {
      if (!data.customer_name) newErrors.customer_name = "Nama lengkap wajib diisi"
      if (!data.customer_nik || data.customer_nik.length !== 16) newErrors.customer_nik = "NIK harus 16 digit"
      if (!data.customer_phone) newErrors.customer_phone = "Nomor WhatsApp wajib diisi"
    } else if (step === 2) {
      if (!data.customer_address) newErrors.customer_address = "Alamat pemasangan wajib diisi"
      if (mode === 'general' && !data.package_id) newErrors.package_id = "Pilih paket internet terlebih dahulu"
    } else if (step === 3) {
      if (!data.wifi_ssid) newErrors.wifi_ssid = "Nama WiFi wajib diisi"
      if (!data.wifi_password || data.wifi_password.length < 8) newErrors.wifi_password = "Password minimal 8 karakter"
    }

    setErrors(newErrors)
    return Object.keys(newErrors).length === 0
  }

  const handleNext = () => {
    if (validateStep(currentStep)) {
      setCurrentStep(prev => prev + 1)
      window.scrollTo({ top: 0, behavior: 'smooth' })
    } else {
      toast.error("Mohon lengkapi data yang wajib diisi")
    }
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    if (!validateStep(3)) return

    setProcessing(true)
    try {
      const response = await axios.post(mode === 'direct' ? '/order/store' : '/daftar', data)
      const orderNumber = response.data.order_number || response.data.order?.order_number
      
      toast.success("Pendaftaran Berhasil! Mengalihkan ke halaman tracking...")
      
      setTimeout(() => {
        window.location.href = `/order/success/${orderNumber}`
      }, 1500)
    } catch (err: any) {
      if (err.response && err.response.data.errors) {
        setErrors(err.response.data.errors)
        toast.error("Cek kembali inputan Anda.")
      } else {
        toast.error("Gagal mengirim pesanan. Silakan hubungi admin.")
      }
      setProcessing(false)
    }
  }

  const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount)
  }

  return (
    <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      {/* progress flow desktop */}
      <div className="hidden lg:block lg:col-span-3 space-y-6 sticky top-24">
        <div className="space-y-4">
          {[
            { step: 1, label: 'Informasi Pribadi', icon: User },
            { step: 2, label: 'Lokasi & Paket', icon: MapPin },
            { step: 3, label: 'Konfigurasi WiFi', icon: Wifi },
          ].map((item) => (
            <div 
              key={item.step}
              className={cn(
                "flex items-center gap-4 p-4 rounded-xl transition-all border",
                currentStep === item.step ? "bg-primary text-primary-foreground border-primary shadow-lg scale-105" : "bg-card text-muted-foreground border-border opacity-60"
              )}
            >
              <item.icon className="size-5" />
              <span className="font-bold text-sm tracking-tight">{item.label}</span>
              {currentStep > item.step && (
                <CheckCircle2 className="size-4 ml-auto text-primary-foreground/80" />
              )}
            </div>
          ))}
        </div>

        <div className="p-4 rounded-xl bg-orange-50 border border-orange-100 text-orange-800 space-y-2">
            <div className="flex items-center gap-2 font-bold text-xs uppercase tracking-widest text-orange-900">
                <ShieldCheck className="size-4" />
                Data Aman & Terproteksi
            </div>
            <p className="text-[11px] leading-relaxed opacity-80 font-medium">
                Kami menjamin kerahasiaan data NIK dan Alamat Anda sesuai dengan kebijakan privasi EMG.
            </p>
        </div>
      </div>

      {/* Main Form Area */}
      <div className="lg:col-span-9 xl:col-span-6 space-y-6">
        <Card className="border-none shadow-2xl shadow-primary/5 bg-card/80 backdrop-blur overflow-hidden">
          <div className="h-2 w-full bg-gradient-to-r from-primary via-blue-500 to-cyan-500" />
          
          <CardHeader className="p-8">
            <div className="flex justify-between items-start mb-2">
                <Badge variant="secondary" className="font-black tracking-widest text-[10px] bg-primary/10 text-primary border-none py-1">
                    STEP {currentStep} OF 3
                </Badge>
                {data.referral_code && (
                    <Badge variant="outline" className="font-bold text-[10px] flex items-center gap-1.5 border-blue-200 text-blue-700 bg-blue-50/50">
                        <History className="size-3" />
                        REF: {data.referral_code}
                    </Badge>
                )}
            </div>
            <CardTitle className="text-3xl font-black tracking-tight text-foreground flex items-center gap-3">
              {currentStep === 1 && "Lengkapi Data Diri"}
              {currentStep === 2 && "Detail Pemasangan"}
              {currentStep === 3 && "Setting WiFi"}
              <Sparkles className="size-6 text-primary animate-pulse" />
            </CardTitle>
            <CardDescription className="text-sm font-medium text-muted-foreground/80 leading-relaxed">
              {currentStep === 1 && "Pastikan Nama dan NIK sesuai dengan KTP untuk memudahkan proses administrasi."}
              {currentStep === 2 && "Informasikan alamat lengkap agar teknisi kami dapat melakukan survei jaringan."}
              {currentStep === 3 && "Tentukan nama WiFi dan Password yang akan Anda gunakan di rumah."}
            </CardDescription>
          </CardHeader>

          <CardContent className="p-8 pt-0 space-y-8">
            {currentStep === 1 && (
              <div className="space-y-6 animate-in slide-in-from-right-4 duration-500">
                <div className="grid gap-2.5">
                  <Label htmlFor="customer_name" className="font-bold text-xs uppercase tracking-widest opacity-70">Nama Lengkap (Sesuai KTP) *</Label>
                  <Input 
                    id="customer_name"
                    placeholder="Contoh: Muhammad Rosyad"
                    className="py-6 bg-muted/30 border-none focus-visible:ring-2 focus-visible:ring-primary/40 font-semibold"
                    value={data.customer_name}
                    onChange={e => handleChange('customer_name', e.target.value)}
                  />
                  {errors.customer_name && <p className="text-xs font-bold text-destructive animate-bounce">{errors.customer_name}</p>}
                </div>

                <div className="grid gap-2.5">
                  <Label htmlFor="customer_nik" className="font-bold text-xs uppercase tracking-widest opacity-70">No. KTP / NIK (16 Digit) *</Label>
                  <Input 
                    id="customer_nik"
                    placeholder="xxxxxxxxxxxxxxxx"
                    maxLength={16}
                    className="py-6 bg-muted/30 border-none focus-visible:ring-2 focus-visible:ring-primary/40 font-mono tracking-widest"
                    value={data.customer_nik}
                    onChange={e => handleChange('customer_nik', e.target.value)}
                  />
                  {errors.customer_nik && <p className="text-xs font-bold text-destructive">{errors.customer_nik}</p>}
                </div>

                <div className="grid sm:grid-cols-2 gap-6">
                  <div className="grid gap-2.5">
                    <Label htmlFor="customer_phone" className="font-bold text-xs uppercase tracking-widest opacity-70">WhatsApp Aktif *</Label>
                    <Input 
                      id="customer_phone"
                      placeholder="08xxxxxxxxxx"
                      className="py-6 bg-muted/30 border-none focus-visible:ring-2 focus-visible:ring-primary/40 font-semibold"
                      value={data.customer_phone}
                      onChange={e => handleChange('customer_phone', e.target.value)}
                    />
                    {errors.customer_phone && <p className="text-xs font-bold text-destructive">{errors.customer_phone}</p>}
                  </div>
                  <div className="grid gap-2.5">
                    <Label htmlFor="customer_email" className="font-bold text-xs uppercase tracking-widest opacity-70">Email (Opsional)</Label>
                    <Input 
                      id="customer_email"
                      type="email"
                      placeholder="email@anda.com"
                      className="py-6 bg-muted/30 border-none focus-visible:ring-2 focus-visible:ring-primary/40 font-semibold text-muted-foreground"
                      value={data.customer_email}
                      onChange={e => handleChange('customer_email', e.target.value)}
                    />
                  </div>
                </div>
              </div>
            )}

            {currentStep === 2 && (
              <div className="space-y-6 animate-in slide-in-from-right-4 duration-500">
                <div className="grid gap-2.5">
                  <Label htmlFor="customer_address" className="font-bold text-xs uppercase tracking-widest opacity-70">Alamat Pemasangan *</Label>
                  <Textarea 
                    id="customer_address"
                    placeholder="Jalan, No. Rumah, RT/RW, Dusun, Kelurahan..."
                    className="min-h-[120px] bg-muted/30 border-none focus-visible:ring-2 focus-visible:ring-primary/40 py-4 font-semibold text-sm resize-none"
                    value={data.customer_address}
                    onChange={e => handleChange('customer_address', e.target.value)}
                  />
                  {errors.customer_address && <p className="text-xs font-bold text-destructive">{errors.customer_address}</p>}
                </div>

                <div className="grid gap-2.5">
                    <Label className="font-bold text-xs uppercase tracking-widest opacity-70">Paket Internet Pilihan *</Label>
                    <Select 
                      disabled={mode === 'direct'} 
                      value={data.package_id} 
                      onValueChange={val => handleChange('package_id', val)}
                    >
                        <SelectTrigger className="py-7 bg-muted/30 border-none focus-visible:ring-2 focus-visible:ring-primary/40 font-bold">
                            <SelectValue placeholder="Pilih kecepatan internet..." />
                        </SelectTrigger>
                        <SelectContent className="bg-card/95 backdrop-blur-md">
                            {packages.map((pkg) => (
                                <SelectItem key={pkg.id} value={pkg.id.toString()} className="py-3 font-semibold">
                                    Paket {pkg.name} - {formatCurrency(pkg.price)}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                    {errors.package_id && <p className="text-xs font-bold text-destructive">{errors.package_id}</p>}
                    {mode === 'direct' && (
                        <p className="text-[10px] text-muted-foreground font-bold flex items-center gap-1.5 opacity-60">
                            <Info className="size-3" /> PAUD: Paket terdeteksi otomatis dari pilihan Anda sebelumnya.
                        </p>
                    )}
                </div>

                {/* GPS Mockup for high visual impact */}
                <div className="p-5 rounded-2xl bg-muted/20 border border-dashed border-primary/20 flex flex-col items-center justify-center gap-3">
                   <div className="p-3 bg-primary/10 rounded-full">
                      <MapPin className="size-6 text-primary" />
                   </div>
                   <div className="text-center">
                      <p className="text-sm font-bold text-foreground">Gunakan Lokasi Saat Ini?</p>
                      <p className="text-[11px] text-muted-foreground font-semibold">Lokasi presisi memudahkan teknisi menemukan rumah Anda.</p>
                   </div>
                   <Button variant="secondary" size="sm" type="button" className="font-bold text-[10px] tracking-widest uppercase py-4 bg-primary/5 hover:bg-primary/10 text-primary border-none shadow-none">
                      Tag My Location
                   </Button>
                </div>
              </div>
            )}

            {currentStep === 3 && (
              <div className="space-y-6 animate-in slide-in-from-right-4 duration-500">
                <div className="p-5 rounded-2xl bg-primary/5 border border-primary/10 flex items-start gap-4">
                    <div className="p-3 bg-primary/20 rounded-xl">
                        <Wifi className="size-6 text-primary" />
                    </div>
                    <div className="space-y-1">
                        <p className="text-sm font-black text-foreground uppercase tracking-tight">Pre-Config System</p>
                        <p className="text-[11px] font-medium text-muted-foreground leading-relaxed italic">
                            Sistem kami akan melakukan setting router secara otomatis di kantor. Harap isi dengan benar agar saat teknisi datang internet langsung siap digunakan.
                        </p>
                    </div>
                </div>

                <div className="grid sm:grid-cols-2 gap-6">
                  <div className="grid gap-2.5">
                    <Label htmlFor="wifi_ssid" className="font-bold text-xs uppercase tracking-widest opacity-70">Nama WiFi (SSID) *</Label>
                    <Input 
                      id="wifi_ssid"
                      placeholder="Contoh: WiFi Keluarga"
                      className="py-6 bg-muted/30 border-none focus-visible:ring-2 focus-visible:ring-primary/40 font-bold"
                      value={data.wifi_ssid}
                      onChange={e => handleChange('wifi_ssid', e.target.value)}
                    />
                    {errors.wifi_ssid && <p className="text-xs font-bold text-destructive">{errors.wifi_ssid}</p>}
                  </div>
                  <div className="grid gap-2.5">
                    <Label htmlFor="wifi_password" className="font-bold text-xs uppercase tracking-widest opacity-70">Password WiFi *</Label>
                    <Input 
                      id="wifi_password"
                      placeholder="Min. 8 Karakter"
                      className="py-6 bg-muted/30 border-none focus-visible:ring-2 focus-visible:ring-primary/40 font-bold"
                      value={data.wifi_password}
                      onChange={e => handleChange('wifi_password', e.target.value)}
                    />
                    {errors.wifi_password && <p className="text-xs font-bold text-destructive">{errors.wifi_password}</p>}
                  </div>
                </div>

                <div className="bg-muted/30 p-6 rounded-2xl space-y-4">
                   <div className="flex items-center gap-2 font-black text-xs uppercase tracking-widest text-foreground/40">
                      <ChevronRight className="size-4 text-primary" /> Konfirmasi Akhir
                   </div>
                   <div className="space-y-2">
                      <div className="flex items-center gap-3">
                         <div className="size-2 rounded-full bg-primary shadow-sm shadow-primary/50"></div>
                         <p className="text-xs font-bold text-foreground/80 leading-snug">Metode bayar nanti ditagih saat pemasangan.</p>
                      </div>
                      <div className="flex items-center gap-3">
                         <div className="size-2 rounded-full bg-primary shadow-sm shadow-primary/50"></div>
                         <p className="text-xs font-bold text-foreground/80 leading-snug">Tim admin akan hubungi via WA dalam 1x24 jam.</p>
                      </div>
                   </div>
                </div>
              </div>
            )}
          </CardContent>

          <CardFooter className="p-8 pt-0 flex flex-col sm:flex-row gap-4">
            {currentStep > 1 && (
              <Button 
                variant="outline" 
                className="w-full sm:w-auto px-10 py-7 font-black text-xs uppercase tracking-widest transition-all duration-300 transform active:scale-95"
                onClick={() => setCurrentStep(prev => prev - 1)}
                disabled={processing}
              >
                Kembali
              </Button>
            )}
            
            {currentStep < 3 ? (
              <Button 
                className="w-full sm:flex-1 py-7 text-xs font-black uppercase tracking-widest transition-all duration-300 transform active:scale-95 shadow-xl shadow-primary/20"
                onClick={handleNext}
              >
                Lanjutkan
                <ChevronRight className="size-4 ml-2" />
              </Button>
            ) : (
              <Button 
                className="w-full sm:flex-1 py-7 text-sm font-black uppercase tracking-tight transition-all duration-300 transform active:scale-95 shadow-xl shadow-primary/25 bg-gradient-to-r from-primary to-blue-600 hover:opacity-90"
                onClick={handleSubmit}
                disabled={processing}
              >
                {processing ? (
                   "SINKRONISASI DATA..."
                ) : (
                   <>
                     <Send className="size-4 mr-2" />
                     KIRIM PENDAFTARAN & TRACK ORDER
                   </>
                )}
              </Button>
            )}
          </CardFooter>
        </Card>
      </div>

      {/* Sidebar Summary Desktop */}
      <div className="hidden xl:block lg:col-span-3 space-y-6 sticky top-24">
        <Card className="border-none shadow-xl bg-card/60 backdrop-blur-xl ring-1 ring-border/50">
           <CardHeader className="pb-4">
              <CardTitle className="text-sm font-black tracking-widest uppercase opacity-70">Ringkasan Pesanan</CardTitle>
           </CardHeader>
           <CardContent className="space-y-6">
              <div className="space-y-2">
                 <p className="text-[10px] font-black uppercase tracking-widest text-muted-foreground opacity-60">Paket Terpilih</p>
                 <div className="p-3 rounded-xl bg-primary/5 border border-primary/10">
                    {selectedPackage ? (
                       <div className="space-y-1">
                          <p className="text-sm font-black text-foreground">{selectedPackage.name}</p>
                          <p className="text-[10px] font-bold text-primary italic uppercase tracking-tighter">Speed Up to {selectedPackage.speed_limit || '---'}</p>
                       </div>
                    ) : (
                       <p className="text-xs font-bold text-muted-foreground italic">Pilih paket di Step 2</p>
                    )}
                 </div>
              </div>

              <div className="space-y-3 pt-4 border-t border-border/50">
                 <div className="flex justify-between items-center">
                    <span className="text-xs font-bold text-muted-foreground">Langganan</span>
                    <span className="text-xs font-black text-foreground">
                       {selectedPackage ? formatCurrency(selectedPackage.price) : '---'}
                    </span>
                 </div>
                 <div className="flex justify-between items-center">
                    <span className="text-xs font-bold text-muted-foreground">Pemasangan</span>
                    <span className="text-xs font-black text-foreground">
                       {selectedPackage ? formatCurrency(selectedPackage.installation_fee || 150000) : '---'}
                    </span>
                 </div>
                 <div className="mt-4 p-4 rounded-xl bg-muted/30 border border-border/50 flex flex-col items-center gap-1.5 shadow-inner">
                    <span className="text-[9px] font-black uppercase tracking-widest text-primary/70">Estimasi Tagihan Pertama</span>
                    <span className="text-xl font-black text-foreground tracking-tighter">
                       {selectedPackage ? formatCurrency(selectedPackage.price + (selectedPackage.installation_fee || 150000)) : '---'}
                    </span>
                 </div>
              </div>
           </CardContent>
           <CardFooter className="pb-6">
              <p className="text-[9px] leading-relaxed text-center w-full text-muted-foreground italic font-medium">
                * Pembayaran dilakukan saat alat sudah terpasang dan internet aktif. Bayar nanti di kontak admin WhatsApp.
              </p>
           </CardFooter>
        </Card>
      </div>
    </div>
  )
}
