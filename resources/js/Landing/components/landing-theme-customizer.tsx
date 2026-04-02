"use client"

import React from 'react'
import { Palette, RotateCcw, Settings, X, Dices, Upload, ExternalLink, Sun, Moon } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Sheet, SheetContent, SheetDescription, SheetHeader, SheetTitle } from '@/components/ui/sheet'
import { Label } from '@/components/ui/label'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Separator } from '@/components/ui/separator'
import { Accordion, AccordionContent, AccordionItem, AccordionTrigger } from '@/components/ui/accordion'
import { useThemeManager } from '@/hooks/use-theme-manager'
import { useCircularTransition } from '@/hooks/use-circular-transition'
import { colorThemes, tweakcnThemes } from '@/config/theme-data'
import { radiusOptions, baseColors } from '@/config/theme-customizer-constants'
import { ColorPicker } from '@/components/color-picker'
import { ImportModal } from '@/components/theme-customizer/import-modal'
import { cn } from '@/lib/utils'
import type { ImportedTheme } from '@/types/theme-customizer'
import "@/components/theme-customizer/circular-transition.css"

interface LandingThemeCustomizerProps {
  open?: boolean
  onOpenChange?: (open: boolean) => void
  floating?: boolean
}

export function LandingThemeCustomizer({ open: controlledOpen, onOpenChange: controlledOnOpenChange, floating }: LandingThemeCustomizerProps) {
  const [internalOpen, setInternalOpen] = React.useState(false)
  const open = controlledOpen !== undefined ? controlledOpen : internalOpen
  const onOpenChange = controlledOnOpenChange !== undefined ? controlledOnOpenChange : setInternalOpen

  const {
    applyImportedTheme,
    isDarkMode,
    resetTheme,
    applyRadius,
    setBrandColorsValues,
    applyTheme,
    applyTweakcnTheme,
    brandColorsValues,
    handleColorChange
  } = useThemeManager()

  const { toggleTheme } = useCircularTransition()

  const [selectedTheme, setSelectedTheme] = React.useState("default")
  const [selectedTweakcnTheme, setSelectedTweakcnTheme] = React.useState("")
  const [selectedRadius, setSelectedRadius] = React.useState("0.5rem")
  const [importModalOpen, setImportModalOpen] = React.useState(false)
  const [importedTheme, setImportedTheme] = React.useState<ImportedTheme | null>(null)

  const handleReset = () => {
    setSelectedTheme("")
    setSelectedTweakcnTheme("")
    setSelectedRadius("0.5rem")
    setImportedTheme(null)
    setBrandColorsValues({})
    resetTheme()
    applyRadius("0.5rem")
  }

  const handleImport = (themeData: ImportedTheme) => {
    setImportedTheme(themeData)
    setSelectedTheme("")
    setSelectedTweakcnTheme("")
    applyImportedTheme(themeData, isDarkMode)
  }

  const handleRadiusSelect = (radius: string) => {
    setSelectedRadius(radius)
    applyRadius(radius)
  }

  const handleLightMode = (event: React.MouseEvent<HTMLButtonElement>) => {
    if (isDarkMode === false) return
    toggleTheme(event)
  }

  const handleDarkMode = (event: React.MouseEvent<HTMLButtonElement>) => {
    if (isDarkMode === true) return
    toggleTheme(event)
  }

  React.useEffect(() => {
    if (importedTheme) {
      applyImportedTheme(importedTheme, isDarkMode)
    } else if (selectedTheme) {
      applyTheme(selectedTheme, isDarkMode)
    } else if (selectedTweakcnTheme) {
      const selectedPreset = tweakcnThemes.find(t => t.value === selectedTweakcnTheme)?.preset
      if (selectedPreset) {
        applyTweakcnTheme(selectedPreset, isDarkMode)
      }
    }
  }, [isDarkMode, importedTheme, selectedTheme, selectedTweakcnTheme, applyImportedTheme, applyTheme, applyTweakcnTheme])

  return (
    <>
      {floating && (
        <Button
          onClick={() => onOpenChange(true)}
          size="icon"
          className="fixed bottom-6 right-6 h-12 w-12 rounded-full shadow-2xl z-50 bg-primary hover:bg-primary/90 text-primary-foreground hover:scale-110 transition-transform active:scale-95"
          title="Customize Theme"
        >
          <Settings className="h-6 w-6 animate-spin-slow" />
        </Button>
      )}

      <Sheet open={open} onOpenChange={onOpenChange} modal={false}>
        <SheetContent
          side="right"
          className="w-[400px] p-0 gap-0 pointer-events-auto [&>button]:hidden overflow-hidden flex flex-col saas-theme"
          onInteractOutside={(e) => {
            if (importModalOpen) e.preventDefault()
          }}
        >
          <SheetHeader className="space-y-0 p-4 pb-2">
            <div className="flex items-center gap-2">
              <div className="p-2 bg-primary/10 rounded-lg">
                <Settings className="h-4 w-4" />
              </div>
              <SheetTitle className="text-lg font-semibold">Theme Customizer</SheetTitle>
              <div className="ml-auto flex items-center gap-2">
                <Button variant="outline" size="icon" onClick={handleReset} className="h-8 w-8">
                  <RotateCcw className="h-4 w-4" />
                </Button>
                <Button variant="outline" size="icon" onClick={() => onOpenChange(false)} className="h-8 w-8">
                  <X className="h-4 w-4" />
                </Button>
              </div>
            </div>
            <SheetDescription className="text-xs text-muted-foreground px-1">
              Customize colors, spacing, and borders in real-time.
            </SheetDescription>
          </SheetHeader>

          <div className="flex-1 overflow-y-auto p-4 space-y-6">
            <div className="space-y-3">
              <Label className="text-xs font-semibold uppercase tracking-wider text-muted-foreground/70">Mode</Label>
              <div className="grid grid-cols-2 gap-2">
                <Button variant={!isDarkMode ? "secondary" : "outline"} size="sm" onClick={handleLightMode} className="mode-toggle-button">
                  <Sun className="h-4 w-4 mr-1.5" /> Light
                </Button>
                <Button variant={isDarkMode ? "secondary" : "outline"} size="sm" onClick={handleDarkMode} className="mode-toggle-button">
                  <Moon className="h-4 w-4 mr-1.5" /> Dark
                </Button>
              </div>
            </div>

            <Separator />

            <div className="space-y-3">
              <Label className="text-xs font-semibold uppercase tracking-wider text-muted-foreground/70">Theme Presets</Label>
              <Select value={selectedTheme} onValueChange={(value) => {
                setSelectedTheme(value)
                setSelectedTweakcnTheme("")
                setBrandColorsValues({})
                setImportedTheme(null)
                applyTheme(value, isDarkMode)
              }}>
                <SelectTrigger className="w-full">
                  <SelectValue placeholder="Choose Standard Theme" />
                </SelectTrigger>
                <SelectContent className="max-h-60">
                  {colorThemes.map((theme) => (
                    <SelectItem key={theme.value} value={theme.value}>
                      <div className="flex items-center gap-2">
                        <div className="w-3 h-3 rounded-full" style={{ backgroundColor: theme.preset.styles.light.primary }} />
                        <span>{theme.name}</span>
                      </div>
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            <div className="space-y-3">
              <Select value={selectedTweakcnTheme} onValueChange={(value) => {
                setSelectedTweakcnTheme(value)
                setSelectedTheme("")
                setBrandColorsValues({})
                setImportedTheme(null)
                const selectedPreset = tweakcnThemes.find(t => t.value === value)?.preset
                if (selectedPreset) applyTweakcnTheme(selectedPreset, isDarkMode)
              }}>
                <SelectTrigger className="w-full">
                  <SelectValue placeholder="Choose Professional Theme" />
                </SelectTrigger>
                <SelectContent className="max-h-60">
                   {tweakcnThemes.map((theme) => (
                    <SelectItem key={theme.value} value={theme.value}>
                       <div className="flex items-center gap-2">
                        <div className="w-3 h-3 rounded-full" style={{ backgroundColor: theme.preset.styles.light.primary }} />
                        <span>{theme.name}</span>
                      </div>
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            <Separator />

            <div className="space-y-3">
              <Label className="text-xs font-semibold uppercase tracking-wider text-muted-foreground/70">Radius & Border</Label>
              <div className="grid grid-cols-5 gap-2">
                {radiusOptions.map((option) => (
                  <button
                    key={option.value}
                    className={cn(
                      "rounded-md p-2 border text-[10px] font-medium transition-all",
                      selectedRadius === option.value ? "border-primary bg-primary/10" : "border-border hover:bg-muted"
                    )}
                    onClick={() => handleRadiusSelect(option.value)}
                  >
                    {option.name}
                  </button>
                ))}
              </div>
            </div>

            <Separator />

            <Accordion type="single" collapsible className="w-full">
              <AccordionItem value="brand-colors" className="border-none">
                <AccordionTrigger className="py-2 hover:no-underline">
                  <Label className="text-xs font-semibold uppercase tracking-wider text-muted-foreground/70 cursor-pointer">Brand Colors (Manual)</Label>
                </AccordionTrigger>
                <AccordionContent className="pt-2 space-y-3">
                  {baseColors.map((color) => (
                    <ColorPicker
                      key={color.cssVar}
                      label={color.name}
                      cssVar={color.cssVar}
                      value={brandColorsValues[color.cssVar] || ""}
                      onChange={handleColorChange}
                    />
                  ))}
                </AccordionContent>
              </AccordionItem>
            </Accordion>

            <Separator />

            <Button variant="outline" size="sm" onClick={() => setImportModalOpen(true)} className="w-full text-xs">
              <Upload className="h-3 w-3 mr-1.5" /> Import CSS Theme
            </Button>

            <div className="p-3 bg-muted/50 rounded-lg space-y-2">
              <div className="flex items-center gap-2">
                <Palette className="h-3.5 w-3.5 text-primary" />
                <span className="text-xs font-semibold uppercase tracking-wider">Tweakcn.com</span>
              </div>
              <p className="text-[11px] text-muted-foreground leading-relaxed">
                For infinite themes and 1-click CSS export, visit tweakcn.com editor.
              </p>
              <Button
                variant="ghost"
                size="sm"
                className="w-full text-[10px] h-7"
                onClick={() => window.open('https://tweakcn.com/editor/theme', '_blank')}
              >
                <ExternalLink className="h-3 w-3 mr-1.5" /> Open Editor
              </Button>
            </div>
          </div>
        </SheetContent>
      </Sheet>

      <ImportModal open={importModalOpen} onOpenChange={setImportModalOpen} onImport={handleImport} />
    </>
  )
}

export function LandingThemeCustomizerTrigger({ onClick }: { onClick: () => void }) {
  return (
    <Button
      onClick={onClick}
      size="icon"
      className="fixed top-1/2 -translate-y-1/2 h-10 w-10 rounded-full shadow-lg z-50 bg-primary hover:bg-primary/90 text-primary-foreground right-4"
    >
      <Settings className="h-4 w-4 animate-spin-slow" />
    </Button>
  )
}
