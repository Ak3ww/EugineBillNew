export type ThemePreset = {
  name: string
  value: string
  preset: {
    styles: {
      light: Record<string, string>
      dark: Record<string, string>
    }
  }
}

export type ImportedTheme = {
  name: string
  light: Record<string, string>
  dark: Record<string, string>
}
