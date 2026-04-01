import React from 'react'
import { createRoot } from 'react-dom/client'
import LandingPage from './LandingPage'

// Access the Laravel-injected config
const config = (window as any).landingConfig || {};

const rootElement = document.getElementById('root');
if (rootElement) {
  createRoot(rootElement).render(
    <React.StrictMode>
      <LandingPage {...config} />
    </React.StrictMode>
  );
}
