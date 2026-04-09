"use client"

import React from 'react'
import { useTheme } from './use-theme'
import { baseColors } from '@/config/theme-customizer-constants'
import { colorThemes } from '@/config/theme-data'
import type { ThemePreset, ImportedTheme } from '@/types/theme-customizer'

export function useThemeManager() {
  const { theme, setTheme } = useTheme()
  const [brandColorsValues, setBrandColorsValues] = React.useState<Record<string, string>>({})

  // Simple, reliable theme detection - just follow the theme provider
  const isDarkMode = React.useMemo(() => {
    if (theme === "dark") return true
    if (theme === "light") return false
    if (typeof window !== "undefined") {
      return window.matchMedia("(prefers-color-scheme: dark)").matches
    }
    return false
  }, [theme])

  // ISOLATION: Target the landing-theme container instead of the whole document
  const getContainer = React.useCallback(() => {
    return document.querySelector('.landing-theme') as HTMLElement
  }, [])

  const resetTheme = React.useCallback(() => {
    const container = getContainer()
    if (!container) return

    const allPossibleVars = [
      'background', 'foreground', 'card', 'card-foreground', 'popover', 'popover-foreground',
      'primary', 'primary-foreground', 'secondary', 'secondary-foreground', 'muted', 'muted-foreground',
      'accent', 'accent-foreground', 'destructive', 'destructive-foreground', 'border', 'input',
      'ring', 'radius'
    ]
    
    allPossibleVars.forEach(varName => {
      container.style.removeProperty(`--${varName}`)
      container.style.removeProperty(`--color-${varName}`)
    })
  }, [getContainer])

  const updateBrandColorsFromTheme = React.useCallback((styles: Record<string, string>) => {
    const newValues: Record<string, string> = {}
    baseColors.forEach(color => {
      const cssVar = color.cssVar.replace('--', '')
      if (styles[cssVar]) {
        newValues[color.cssVar] = styles[cssVar]
      }
    })
    setBrandColorsValues(newValues)
  }, [])

  const applyTheme = React.useCallback((themeValue: string, darkMode: boolean) => {
    const themeData = colorThemes.find(t => t.value === themeValue)
    if (!themeData) return

    resetTheme()
    const styles = darkMode ? themeData.preset.styles.dark : themeData.preset.styles.light
    const container = getContainer()

    if (container) {
      Object.entries(styles).forEach(([key, value]) => {
        container.style.setProperty(`--${key}`, value)
        // Also set --color-* version for tailwind v4 compatibility
        container.style.setProperty(`--color-${key}`, value)
      })
    }

    updateBrandColorsFromTheme(styles)
  }, [resetTheme, updateBrandColorsFromTheme, getContainer])

  const applyTweakcnTheme = React.useCallback((themePreset: ThemePreset, darkMode: boolean) => {
    resetTheme()
    const styles = darkMode ? themePreset.styles.dark : themePreset.styles.light
    const container = getContainer()

    if (container) {
      Object.entries(styles).forEach(([key, value]) => {
        container.style.setProperty(`--${key}`, value)
        container.style.setProperty(`--color-${key}`, value)
      })
    }

    updateBrandColorsFromTheme(styles)
  }, [resetTheme, updateBrandColorsFromTheme, getContainer])

  const applyImportedTheme = React.useCallback((themeData: ImportedTheme, darkMode: boolean) => {
    const container = getContainer()
    if (!container) return

    const themeVars = darkMode ? themeData.dark : themeData.light
    
    Object.entries(themeVars).forEach(([variable, value]) => {
      container.style.setProperty(`--${variable}`, value)
      container.style.setProperty(`--color-${variable}`, value)
    })
    
    const newBrandColors: Record<string, string> = {}
    baseColors.forEach(color => {
      const varName = color.cssVar.replace('--', '')
      if (themeVars[varName]) {
        newBrandColors[color.cssVar] = themeVars[varName]
      }
    })
    setBrandColorsValues(newBrandColors)
  }, [getContainer])

  const applyRadius = (radius: string) => {
    const container = getContainer()
    if (container) {
      container.style.setProperty('--radius', radius)
    }
  }

  const handleColorChange = (cssVar: string, value: string) => {
    const container = getContainer()
    if (container) {
      container.style.setProperty(cssVar, value)
      // Mirror to --color-*
      const colorVar = cssVar.startsWith('--color-') ? cssVar : cssVar.replace('--', '--color-')
      container.style.setProperty(colorVar, value)
    }
  }

  return {
    theme,
    setTheme,
    isDarkMode,
    brandColorsValues,
    setBrandColorsValues,
    resetTheme,
    applyTheme,
    applyTweakcnTheme,
    applyImportedTheme,
    applyRadius,
    handleColorChange,
    updateBrandColorsFromTheme
  }
}
