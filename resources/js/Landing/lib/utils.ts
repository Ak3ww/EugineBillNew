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
