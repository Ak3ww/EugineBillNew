"use client"

import React from "react"
import { Label } from "@/components/ui/label"
import { Input } from "@/components/ui/input"
import { Popover, PopoverContent, PopoverTrigger } from "@/components/ui/popover"

interface ColorPickerProps {
  label: string
  cssVar: string
  value: string
  onChange: (cssVar: string, value: string) => void
}

export function ColorPicker({ label, cssVar, value, onChange }: ColorPickerProps) {
  return (
    <div className="flex items-center justify-between gap-4">
      <Label className="text-xs font-medium">{label}</Label>
      <div className="flex items-center gap-2">
        <Popover>
          <PopoverTrigger asChild>
            <button
              className="h-6 w-6 rounded-md border border-border cursor-pointer shadow-sm"
              style={{ backgroundColor: value || "transparent" }}
            />
          </PopoverTrigger>
          <PopoverContent className="w-auto p-3">
            <div className="space-y-3">
              <div className="text-xs font-bold uppercase tracking-wider text-muted-foreground mb-2">Pick Color</div>
              <input
                type="color"
                value={value}
                onChange={(e) => onChange(cssVar, e.target.value)}
                className="w-full h-10 cursor-pointer rounded-md"
              />
              <Input
                size="sm"
                value={value}
                onChange={(e) => onChange(cssVar, e.target.value)}
                className="h-8 font-mono text-[10px]"
              />
            </div>
          </PopoverContent>
        </Popover>
      </div>
    </div>
  )
}
