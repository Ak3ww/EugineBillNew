import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import '@/Landing/index.css'
import Daftar from '@/Landing/pages/daftar'

// Get config injected from Laravel Blade
const config = (window as any).daftarConfig || {};

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <Daftar {...config} />
  </StrictMode>,
)
