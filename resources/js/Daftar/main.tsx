import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import '@/index.css'
import Daftar from '@/pages/daftar'

// Get config injected from Laravel Blade
const config = (window as any).daftarConfig || {};

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    {/* mode: 'direct' or 'general' */}
    <Daftar 
      packages={config.packages || []} 
      initial_ref={config.initial_ref}
      initial_package_id={config.initial_package_id}
      mode={config.mode || 'general'}
    />
  </StrictMode>,
)
