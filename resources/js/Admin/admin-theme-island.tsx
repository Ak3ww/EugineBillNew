import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import { LandingThemeCustomizer } from '@/components/landing-theme-customizer'
import '@/index.css'

// This island will be mounted on the Dashboard (Admin/Technician)
// to provide the floating theme customizer experience.

const container = document.getElementById('admin-theme-customizer-island');

if (container) {
    createRoot(container).render(
        <StrictMode>
            <LandingThemeCustomizer floating={true} />
        </StrictMode>
    )
}
