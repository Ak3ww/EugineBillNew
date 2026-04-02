import { shadcnThemePresets } from '@/utils/shadcn-ui-theme-presets'

export const tweakcnPresets: Record<string, any> = {
  "modern-minimal": {
    label: "Modern Minimal",
    styles: {
      light: {
        primary: "#3b82f6",
        background: "#ffffff",
        foreground: "#333333",
        radius: "0.375rem",
      },
      dark: {
        primary: "#3b82f6",
        background: "#171717",
        foreground: "#e5e5e5",
        radius: "0.375rem",
      }
    }
  }
}

export const colorThemes = Object.entries(shadcnThemePresets).map(([key, preset]) => ({
  name: preset.label || key,
  value: key,
  preset: preset
}))

export const tweakcnThemes = Object.entries(tweakcnPresets).map(([key, preset]) => ({
  name: preset.label || key,
  value: key,
  preset: preset
}))
