// Eventos de GA4 (prompt de 828, "SEO y técnico"; auditoría de Eunice 2026-12-07, punto 4):
// - generate_lead: solo cuando un formulario se envía con éxito (ContactForm / InspectionForm).
// - click_to_call: cualquier enlace tel: del sitio.
// - click_whatsapp: cualquier enlace a WhatsApp (wa.me / whatsapp.com), incluido el del chatbot.
// Funciona con gtag.js o con Google Tag Manager (dataLayer, inc/analytics.php). Si no hay ninguno instalado, no hace nada.

import { getConsent } from "./consent"

export function track(name, params = {}) {
  if (!getConsent().analytics) return // Cookie settings (src/scripts/consent.js)
  if (typeof window.gtag === "function") {
    window.gtag("event", name, params)
  } else if (Array.isArray(window.dataLayer)) {
    window.dataLayer.push({ event: name, ...params })
  }
}

// Zona de la página donde está el enlace (header, footer, main, aside)
function where(el) {
  const zone = el.closest("header, footer, main, aside")
  return zone ? zone.tagName.toLowerCase() : "page"
}

export default function initAnalytics() {
  document.addEventListener("click", e => {
    if (!e.target.closest) return
    const tel = e.target.closest('a[href^="tel:"]')
    if (tel) {
      track("click_to_call", { phone_number: tel.getAttribute("href").slice(4), link_location: where(tel) })
      return
    }
    const wa = e.target.closest('a[href*="wa.me/"], a[href*="whatsapp.com"]')
    if (wa) track("click_whatsapp", { link_location: where(wa) })
  })
}
