import React, { useState } from 'react'
import { LandingNavbar } from '@/components/navbar'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Wifi, Send, History } from 'lucide-react'
import { toast } from 'sonner'
import axios from 'axios'

interface Package {
  id: number
  name: string
  price: number
}

interface DaftarProps {
  packages: Package[]
  initial_ref?: string
}

export default function Daftar({ packages, initial_ref }: DaftarProps) {
  const [processing, setProcessing] = useState(false)
  const [data, setData] = useState({
    customer_name: '',
    customer_nik: '',
    customer_phone: '',
    customer_email: '',
    customer_address: '',
    package_id: '',
    wifi_ssid: '',
    wifi_password: '',
    referral_code: initial_ref || '',
  })

  const [errors, setErrors] = useState<Record<string, string>>({})

  const handleChange = (key: string, value: string) => {
    setData(prev => ({ ...prev, [key]: value }))
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setProcessing(true)
    setErrors({})

    try {
      const response = await axios.post('/daftar', data)
      toast.success("Pendaftaran Berhasil! Tim kami akan segera menghubungi Anda.")
      // Reset form
      setData({
        customer_name: '',
        customer_nik: '',
        customer_phone: '',
        customer_email: '',
        customer_address: '',
        package_id: '',
        wifi_ssid: '',
        wifi_password: '',
        referral_code: initial_ref || '',
      })
    } catch (err: any) {
      if (err.response && err.response.data.errors) {
        setErrors(err.response.data.errors)
        toast.error("Mohon periksa kembali formulir Anda")
      } else {
        toast.error("Terjadi kesalahan sistem. Silakan coba lagi nanti.")
      }
    } finally {
      setProcessing(false)
    }
  }

  return (
    <div className="min-h-screen bg-background font-sans text-foreground">
      <LandingNavbar />

      <main className="container max-w-2xl mx-auto py-12 px-4">
        <div className="space-y-8 mb-10 text-center">
            <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Formulir Pendaftaran</h1>
            <p className="text-muted-foreground">
                Halo, silakan isi data berikut untuk proses pendaftaran internet Eugine Media Group.
            </p>
        </div>

        <Card className="border-border/50 shadow-xl overflow-hidden">
          <div className="bg-primary h-2 w-full" />
          <CardHeader className="space-y-1">
            <CardTitle className="text-2xl">Data Pendaftar</CardTitle>
            <CardDescription>Tim kami akan menghubungi Anda setelah lokasi tercover.</CardDescription>
          </CardHeader>
          <CardContent>
            <form onSubmit={handleSubmit} className="space-y-6">
              {/* Personal Info */}
              <div className="space-y-4">
                <div className="grid gap-2">
                  <Label htmlFor="customer_name">Nama Lengkap</Label>
                  <Input 
                    id="customer_name" 
                    placeholder="Contoh: Abdul Rosyad" 
                    value={data.customer_name}
                    onChange={e => handleChange('customer_name', e.target.value)}
                    required 
                  />
                  {errors.customer_name && <p className="text-xs text-destructive">{errors.customer_name}</p>}
                </div>

                <div className="grid gap-2">
                  <Label htmlFor="customer_nik">No. KTP / NIK</Label>
                  <Input 
                    id="customer_nik" 
                    placeholder="16 Digit NIK" 
                    maxLength={16}
                    value={data.customer_nik}
                    onChange={e => handleChange('customer_nik', e.target.value)}
                    required 
                  />
                  {errors.customer_nik && <p className="text-xs text-destructive">{errors.customer_nik}</p>}
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div className="grid gap-2">
                    <Label htmlFor="customer_phone">No. WhatsApp</Label>
                    <Input 
                      id="customer_phone" 
                      placeholder="0812xxxx" 
                      value={data.customer_phone}
                      onChange={e => handleChange('customer_phone', e.target.value)}
                      required 
                    />
                     {errors.customer_phone && <p className="text-xs text-destructive">{errors.customer_phone}</p>}
                  </div>
                  <div className="grid gap-2">
                    <Label htmlFor="customer_email">Email (Opsional)</Label>
                    <Input 
                      id="customer_email" 
                      type="email" 
                      placeholder="email@anda.com" 
                      value={data.customer_email}
                      onChange={e => handleChange('customer_email', e.target.value)}
                    />
                  </div>
                </div>

                <div className="grid gap-2">
                  <Label htmlFor="customer_address">Alamat Lengkap</Label>
                  <Textarea 
                    id="customer_address" 
                    placeholder="Nama jalan, Blok, No. Rumah, Desa/Kelurahan..." 
                    className="min-h-[100px]"
                    value={data.customer_address}
                    onChange={e => handleChange('customer_address', e.target.value)}
                    required
                  />
                </div>
              </div>

              <div className="bg-muted py-1 h-px w-full" />

              {/* Service Info */}
              <div className="space-y-4">
                <div className="grid gap-2">
                    <Label>Paket Internet yang dipilih</Label>
                    <Select value={data.package_id} onValueChange={val => handleChange('package_id', val)}>
                        <SelectTrigger className="w-full">
                            <SelectValue placeholder="Pilih paket..." />
                        </SelectTrigger>
                        <SelectContent>
                            {packages.map((pkg) => (
                                <SelectItem key={pkg.id} value={pkg.id.toString()}>
                                    {pkg.name}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                </div>

                <div className="p-4 bg-muted/40 rounded-lg border border-dashed flex items-start gap-4">
                    <div className="p-2 bg-primary/10 rounded-full">
                        <Wifi className="h-5 w-5 text-primary" />
                    </div>
                    <div className="space-y-1">
                        <p className="text-sm font-semibold">Setting Router di Kantor</p>
                        <p className="text-xs text-muted-foreground leading-relaxed">
                            Router langsung di setting di kantor, harap di isi nama wifi dan passwordnya agar saat teknisi datang bisa langsung aktif.
                        </p>
                    </div>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div className="grid gap-2">
                    <Label htmlFor="wifi_ssid">Nama WiFi</Label>
                    <Input 
                      id="wifi_ssid" 
                      placeholder="Ssid WiFi Anda" 
                      value={data.wifi_ssid}
                      onChange={e => handleChange('wifi_ssid', e.target.value)}
                      required 
                    />
                  </div>
                  <div className="grid gap-2">
                    <Label htmlFor="wifi_password">Password WiFi</Label>
                    <Input 
                      id="wifi_password" 
                      placeholder="Password minima 8 karakter" 
                      value={data.wifi_password}
                      onChange={e => handleChange('wifi_password', e.target.value)}
                      required 
                    />
                  </div>
                </div>
              </div>

              {/* Referral Code Indicator */}
              {data.referral_code && (
                  <div className="flex items-center gap-2 px-3 py-2 bg-blue-50 dark:bg-blue-950 text-blue-700 dark:text-blue-300 rounded text-xs font-medium">
                      <History className="h-3 w-3" />
                      Referral Teknisi: {data.referral_code}
                  </div>
              )}

              <Button type="submit" className="w-full py-6 text-lg font-bold" disabled={processing}>
                {processing ? (
                    "Mengirim data..."
                ) : (
                    <>
                        <Send className="h-5 w-5 mr-2" />
                        Kirim Pendaftaran
                    </>
                )}
              </Button>
            </form>
          </CardContent>
        </Card>

        <div className="mt-12 text-center text-sm text-muted-foreground">
          &copy; {new Date().getFullYear()} Eugine Media Group. All rights reserved.
        </div>
      </main>
    </div>
  )
}
