import { lazy } from 'react'
import { Navigate } from 'react-router-dom'

// Lazy load components for better performance
const Landing = lazy(() => import('@/page'))
const NotFound = lazy(() => import('@/components/ui/loading-spinner')) // Temporary fallback for 404

export interface RouteConfig {
  path: string
  element: React.ReactNode
  children?: RouteConfig[]
}

export const routes: RouteConfig[] = [
  // Default route - Landing Page
  {
    path: "/",
    element: <Landing />
  },

  // Admin Preview Route
  {
    path: "/admin/settings/homepage/preview",
    element: <Landing />
  },

  // Catch-all route for 404
  {
    path: "*",
    element: <Landing /> // Default to landing for any unknown subpath in this view
  }
]
