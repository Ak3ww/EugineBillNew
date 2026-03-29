import './bootstrap';

import * as Turbo from '@hotwired/turbo';
import Alpine from 'alpinejs';
import NProgress from 'nprogress';
import 'nprogress/nprogress.css';

window.Turbo = Turbo;
window.Alpine = Alpine;

// Initialize Alpine
Alpine.start();

// Setup NProgress Interceptors with Turbo Events
document.addEventListener("turbo:click", () => NProgress.start());
document.addEventListener("turbo:load", () => NProgress.done());
document.addEventListener("turbo:fetch-request-error", () => NProgress.done());
