"use client"

import { useRef, useCallback } from "react"
import { useTheme } from "./use-theme"

interface CircularTransitionHook {
  startTransition: (coords: { x: number; y: number }, callback: () => void) => void
  toggleTheme: (event: React.MouseEvent) => void
  isTransitioning: () => boolean
}

export function useCircularTransition(): CircularTransitionHook {
  const { theme, setTheme } = useTheme()
  const isTransitioningRef = useRef(false)

  const startTransition = useCallback((coords: { x: number; y: number }, callback: () => void) => {
    if (isTransitioningRef.current) return

    isTransitioningRef.current = true

    // Target the landing-theme container for isolation
    const container = document.querySelector('.landing-theme') as HTMLElement
    if (!container) {
      callback()
      isTransitioningRef.current = false
      return
    }

    // Set CSS variables for the circular reveal animation on the container
    const rect = container.getBoundingClientRect()
    const x = ((coords.x - rect.left) / rect.width) * 100
    const y = ((coords.y - rect.top) / rect.height) * 100

    container.style.setProperty('--x', `${x}%`)
    container.style.setProperty('--y', `${y}%`)

    // Check if View Transitions API is supported
    if ('startViewTransition' in document) {
      const transition = (document as any).startViewTransition(() => {
        callback()
      })

      transition.finished.finally(() => {
        isTransitioningRef.current = false
      })
    } else {
      // Fallback for browsers without View Transitions API
      callback()
      setTimeout(() => {
        isTransitioningRef.current = false
      }, 400)
    }
  }, [])

  const toggleTheme = useCallback((event: React.MouseEvent) => {
    const coords = {
      x: event.clientX,
      y: event.clientY
    }

    startTransition(coords, () => {
      setTheme(theme === "dark" ? "light" : "dark")
    })
  }, [theme, setTheme, startTransition])

  const isTransitioning = useCallback(() => {
    return isTransitioningRef.current
  }, [])

  return {
    startTransition,
    toggleTheme,
    isTransitioning
  }
}
