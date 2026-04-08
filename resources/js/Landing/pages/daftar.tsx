"use client"

import React from 'react'
import { LandingNavbar } from '@/components/navbar'
import { LandingFooter } from '@/components/footer'
import { UnifiedOrderForm } from '@/components/unified-order-form'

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
  return (
    <div className="min-h-screen bg-muted/30 font-sans text-foreground">
      <LandingNavbar />

      <main className="container max-w-6xl mx-auto py-12 px-4 sm:py-20">
        <div className="space-y-4 text-center mb-16">
            <h1 className="text-4xl font-black tracking-tight sm:text-5xl text-foreground uppercase">Formulir Pesanan</h1>
            <p className="max-w-xl mx-auto text-muted-foreground font-medium text-lg leading-relaxed">
                Bergabunglah dengan jaringan internet tercepat di wilayah Anda. Isi data di bawah untuk memulai.
            </p>
        </div>

        <UnifiedOrderForm 
          mode="general" 
          packages={packages} 
          initialRef={initial_ref} 
        />
      </main>

      <LandingFooter />
    </div>
  )
}
