import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import './index.css'
import App from './App.tsx'

// Get config injected from Laravel Blade
const config = (window as any).landingConfig || {};

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <App {...config} />
  </StrictMode>,
)
