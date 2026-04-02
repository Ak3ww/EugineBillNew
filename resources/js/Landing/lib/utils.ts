import { clsx, type ClassValue } from "clsx"
import { twMerge } from "tailwind-merge"

export function cn(...inputs: ClassValue[]) {
  return twMerge(clsx(inputs))
}

/**
 * Get the correct URL for public assets
 * Handles both development and production asset paths
 */
export function assetUrl(path: string): string {
  const baseUrl = import.meta.env.BASE_URL || '/'
  const cleanPath = path.startsWith('/') ? path.slice(1) : path
  return baseUrl + cleanPath
}

/**
 * Get the correct URL path with basename prefix for internal navigation
 * @param path - The internal path (e.g., "/dashboard", "/auth/sign-in")
 * @returns The full path with basename prefix
 */
export function getAppUrl(path: string): string {
  const basename = import.meta.env.VITE_BASENAME || ''
  const cleanPath = path.startsWith('/') ? path : `/${path}`
  return basename + cleanPath
}

/**
 * Get content from the CMS (window.landingConfig.content) with fallback.
 * Returns the value from the database if available, otherwise the default.
 */
export function getContent<T>(key: string, fallback: T): T {
  const config = (window as any).landingConfig || {}
  const content = config.content || {}
  const value = content[key]
  
  // Return fallback if value is null, undefined, or empty string
  return (value !== undefined && value !== null && value !== '') ? value : fallback
}

