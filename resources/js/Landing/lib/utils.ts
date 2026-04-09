import { clsx, type ClassValue } from "clsx"
import { twMerge } from "tailwind-merge"

export function cn(...inputs: ClassValue[]) {
  return twMerge(clsx(inputs))
}

/**
 * Get content from the CMS (window.landingConfig.content) with fallback.
 * Returns the value from the database if available, otherwise the default.
 */
export function getContent<T>(key: string, fallback: T): T {
  const config = (window as any).landingConfig || {}
  const content = config.content || {}
  const value = content[key]
  
  // Check if value exists and is not an empty string
  const hasValue = value !== undefined && value !== null && value !== ''

  // Extra safety: If fallback is an array, ensure the returned value is also an array
  if (hasValue && Array.isArray(fallback) && !Array.isArray(value)) {
    return fallback
  }
  
  return hasValue ? value : fallback
}

/**
 * Get the correct URL for public assets
 * Handles both development and production asset paths
 */
export function assetUrl(path: string): string {
  const baseUrl = (import.meta as any).env?.BASE_URL || '/'
  const cleanPath = path.startsWith('/') ? path.slice(1) : path
  return baseUrl + cleanPath
}

/**
 * Get the correct URL path with basename prefix for internal navigation
 * @param path - The internal path (e.g., "/dashboard", "/auth/sign-in")
 * @returns The full path with basename prefix
 */
export function getAppUrl(path: string): string {
  const basename = (import.meta as any).env?.VITE_BASENAME || ''
  const cleanPath = path.startsWith('/') ? path : `/${path}`
  return basename + cleanPath
}
