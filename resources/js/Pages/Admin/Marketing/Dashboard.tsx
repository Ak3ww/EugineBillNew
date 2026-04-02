import React, { useState } from 'react'
import { Head } from '@inertiajs/react'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs'
import { 
  Copy, 
  ExternalLink, 
  QrCode, 
  Share2, 
  Link as LinkIcon, 
  BarChart3, 
  Users, 
  Smartphone,
  Facebook,
  Instagram,
  Twitter,
  Globe
} from 'lucide-react'
import { toast } from 'sonner'
import { cn } from '@/lib/utils'

interface MarketingDashboardProps {
  auth: any
}

export default function MarketingDashboard({ auth }: MarketingDashboardProps) {
  // Mock data for initial UI, usually this comes from props
  const user = auth.user
  const refCode = user.referral_code || 'REF-T01' // Fallback for DEMO
  const baseUrl = window.location.origin
  
  const [selectedPlatform, setSelectedPlatform] = useState('whatsapp')
  
  const platforms = [
    { id: 'whatsapp', name: 'WhatsApp', icon: smartphone, color: 'text-green-500' },
    { id: 'facebook', name: 'Facebook', icon: Facebook, color: 'text-blue-600' },
    { id: 'instagram', name: 'Instagram', icon: Instagram, color: 'text-pink-600' },
    { id: 'twitter', name: 'Twitter', icon: Twitter, color: 'text-sky-500' },
    { id: 'direct', name: 'Direct/Web', icon: Globe, color: 'text-gray-500' },
  ]

  const generatedLink = `${baseUrl}/daftar/${refCode}`

  const copyToClipboard = (text: string) => {
    navigator.clipboard.writeText(text)
    toast.success("Link berhasil disalin ke clipboard!")
  }

  return (
    <AuthenticatedLayout
      header={
        <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
          Marketing & Referral System
        </h2>
      }
    >
      <Head title="Marketing Dashboard" />

      <div className="py-12">
        <div className="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
          
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {/* Referral Info */}
            <Card className="md:col-span-2 border-primary/20 shadow-lg">
              <CardHeader className="bg-primary/5">
                <CardTitle className="flex items-center gap-2">
                    <Share2 className="h-5 w-5 text-primary" />
                    Generator Link Referral
                </CardTitle>
                <CardDescription>
                  Gunakan link di bawah ini untuk mengundang pelanggan baru. Sistem akan otomatis mendeteksi platform asal klik.
                </CardDescription>
              </CardHeader>
              <CardContent className="pt-6 space-y-6">
                <div className="space-y-4">
                    <div className="p-4 bg-muted/50 rounded-lg flex flex-col md:flex-row items-center gap-4 border border-dashed border-primary/30">
                        <div className="flex-1 w-full space-y-2">
                             <Label className="text-xs font-bold uppercase text-muted-foreground">Link Pendaftaran Anda</Label>
                             <div className="flex items-center gap-2 p-2 bg-background border rounded-md">
                                <LinkIcon className="h-4 w-4 text-primary ml-2" />
                                <span className="text-sm font-medium truncate flex-1 px-2 select-all">
                                    {generatedLink}
                                </span>
                                <Button size="sm" variant="ghost" onClick={() => copyToClipboard(generatedLink)}>
                                    <Copy className="h-4 w-4" />
                                </Button>
                             </div>
                        </div>
                        <Button className="w-full md:w-auto h-12 px-8 font-bold" onClick={() => window.open(generatedLink, '_blank')}>
                            <ExternalLink className="h-4 w-4 mr-2" />
                            Buka Link
                        </Button>
                    </div>

                    <div className="grid grid-cols-2 sm:grid-cols-5 gap-3">
                        {platforms.map((p) => {
                            const Icon = p.icon
                            return (
                                <button
                                    key={p.id}
                                    onClick={() => setSelectedPlatform(p.id)}
                                    className={cn(
                                        "flex flex-col items-center justify-center p-4 rounded-xl border-2 transition-all",
                                        selectedPlatform === p.id 
                                            ? "border-primary bg-primary/5 shadow-inner" 
                                            : "border-transparent bg-muted/30 hover:bg-muted"
                                    )}
                                >
                                    {/* <Icon className={cn("h-6 w-6 mb-2", p.color)} /> */}
                                    <span className="text-[10px] font-bold uppercase">{p.name}</span>
                                </button>
                            )
                        })}
                    </div>
                </div>

                <div className="pt-4 border-t space-y-2">
                    <p className="text-xs text-muted-foreground flex items-center gap-1">
                        <BarChart3 className="h-3 w-3" />
                        Status: Link Aktif & Terverifikasi
                    </p>
                    <div className="p-3 bg-blue-50 dark:bg-blue-950/30 rounded text-xs text-blue-800 dark:text-blue-300">
                        <strong>Tips:</strong> Sebarkan link ini di bio Instagram atau status WhatsApp. Setiap pendaftaran melalui link ini akan otomatis dicatat atas nama Anda.
                    </div>
                </div>
              </CardContent>
            </Card>

            {/* Quick Stats */}
            <Card>
              <CardHeader>
                <CardTitle className="text-lg">Statistik Saya</CardTitle>
                <CardDescription>Performa bulan ini</CardDescription>
              </CardHeader>
              <CardContent className="space-y-4">
                <div className="p-4 bg-primary/10 rounded-2xl flex items-center gap-4">
                    <div className="h-10 w-10 bg-primary/20 rounded-full flex items-center justify-center">
                        <Users className="h-5 w-5 text-primary" />
                    </div>
                    <div>
                        <div className="text-2xl font-bold">0</div>
                        <div className="text-xs text-muted-foreground">Total Pendaftar</div>
                    </div>
                </div>
                
                <div className="space-y-2">
                    <div className="flex items-center justify-between text-sm">
                        <span className="text-muted-foreground">Kode Referral:</span>
                        <span className="font-mono font-bold text-primary bg-primary/5 px-2 py-0.5 rounded">{refCode}</span>
                    </div>
                    <div className="flex items-center justify-between text-sm">
                        <span className="text-muted-foreground">Rank Tim:</span>
                        <span className="font-semibold italic">Beginner</span>
                    </div>
                </div>

                <Separator />
                
                <Button variant="outline" className="w-full text-xs h-8" disabled>
                    <QrCode className="h-3 w-3 mr-2" />
                    Cetak QR Code (Soon)
                </Button>
              </CardContent>
            </Card>
          </div>

          {/* Lead Details (Filtered by Technician) */}
          <Card>
             <CardHeader>
                <CardTitle>Daftar Calon Pelanggan</CardTitle>
                <CardDescription>Daftar orang yang mengisi formulir melalui link Anda.</CardDescription>
             </CardHeader>
             <CardContent>
                <div className="flex flex-col items-center justify-center py-10 text-muted-foreground space-y-2">
                    <Users className="h-10 w-10 opacity-20" />
                    <p>Belum ada data pendaftar melalui link Anda.</p>
                </div>
             </CardContent>
          </Card>

        </div>
      </div>
    </AuthenticatedLayout>
  )
}

function Separator() {
    return <div className="h-px bg-muted w-full my-4" />
}
