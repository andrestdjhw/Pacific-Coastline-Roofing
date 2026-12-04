// Eventos de GA4 (prompt de 828, "SEO y técnico"):
// - generate_lead: solo cuando un formulario se envía con éxito (ContactForm / InspectionForm).
// - click_to_call: cualquier enlace tel: del sitio.
// Funciona con gtag.js o con Google Tag Manager (dataLayer). Si no hay ninguno instalado, no hace nada.

import { getConsent } from "./consent"

export function track(name, params = {}) {
  if (!getConsent().analytics) return // Cookie settings (src/scripts/consent.js)
  if (typeof window.gtag === "function") {
    window.gtag("event", name, params)
  } else if (Array.isArray(window.dataLayer)) {
    window.dataLayer.push({ event: name, ...params })
  }
}

export default function initAnalytics() {
  document.addEventListener("click", e => {
    const link = e.target.closest && e.target.closest('a[href^="tel:"]')
    if (link) track("click_to_call", { phone_number: link.getAttribute("href").slice(4), link_location: link.closest("header, footer, main, aside") ? link.closest("header, footer, main, aside").tagName.toLowerCase() : "page" })
  })
}
