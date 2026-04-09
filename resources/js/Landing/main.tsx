import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import './index.css'
import LandingPage from './page'

// Get config injected from Laravel Blade
const config = (window as any).landingConfig || {};

// Render the synced Landing Page (Forensic Mirror)
createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <LandingPage />
  </StrictMode>,
)
