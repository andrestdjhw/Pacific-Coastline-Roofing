/*
  Cookie settings (template-parts/cookie-settings.php) y contenido de terceros (pcr_consent_embed en inc/helpers.php).
  - Preferencias en localStorage "pcr-consent": { embeds, analytics, t }. Sin datos personales.
  - Por defecto lo opcional está permitido (modelo opt-out de California). Si el navegador envía
    Global Privacy Control, analytics arranca apagado.
  - Los mapas y el widget de reseñas viven en un <template> inerte hasta que "embeds" está permitido.
    Si se apagan, se muestra un aviso con "Load once" (solo esa vez) y el enlace al panel.
  - Apagar algo que ya cargó recarga la página para quitarlo de verdad.
*/
const KEY = "pcr-consent"

function defaults() {
  return { embeds: true, analytics: !navigator.globalPrivacyControl }
}

export function getConsent() {
  try {
    const saved = JSON.parse(localStorage.getItem(KEY) || "null")
    if (saved && typeof saved === "object") return { ...defaults(), ...saved }
  } catch (e) { /* storage bloqueado o JSON roto */ }
  return defaults()
}

function saveConsent(c) {
  try { localStorage.setItem(KEY, JSON.stringify({ embeds: !!c.embeds, analytics: !!c.analytics, t: Date.now() })) } catch (e) { /* modo privado */ }
}

// Mete el contenido del <template> en la página (los <script> clonados sí se ejecutan)
function activate(box) {
  const tpl = box.querySelector(":scope > template")
  if (!tpl) return
  box.querySelector(":scope > .pcr-consent-ph")?.setAttribute("hidden", "")
  box.append(document.importNode(tpl.content, true))
  tpl.remove()
  box.dataset.consentActive = "1"
}

function applyEmbeds(consent) {
  document.querySelectorAll("[data-consent-embed]").forEach(box => {
    if (box.dataset.consentActive) return
    if (consent.embeds) activate(box)
    else box.querySelector(":scope > .pcr-consent-ph")?.removeAttribute("hidden")
  })
}

function applyAnalytics(consent) {
  // Google Consent Mode, si hay gtag instalado
  if (typeof window.gtag === "function") {
    window.gtag("consent", "update", { analytics_storage: consent.analytics ? "granted" : "denied" })
  }
}

export default function initConsent() {
  let consent = getConsent()
  applyEmbeds(consent)
  applyAnalytics(consent)

  const dlg = document.getElementById("pcr-cookie-settings")

  // "Load once": solo ese bloque, sin cambiar la preferencia guardada
  document.addEventListener("click", e => {
    const btn = e.target.closest && e.target.closest("[data-consent-load]")
    if (btn) activate(btn.closest("[data-consent-embed]"))
  })

  if (!dlg || typeof dlg.showModal !== "function") return
  const form = dlg.querySelector("[data-consent-form]")
  const status = dlg.querySelector("[data-consent-status]")
  const field = name => form.elements.namedItem(name)
  let opener = null

  const sync = () => {
    ;["embeds", "analytics"].forEach(k => { if (field(k)) field(k).checked = !!consent[k] })
    if (status) status.textContent = ""
  }

  const close = () => {
    if (!dlg.open || dlg.classList.contains("is-closing")) return
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches
    dlg.classList.add("is-closing")
    setTimeout(() => { dlg.close(); dlg.classList.remove("is-closing") }, reduced ? 0 : 320)
  }

  const open = trigger => {
    opener = trigger || document.activeElement
    sync()
    // Si el modal de bienvenida está abierto, se cierra primero (un solo diálogo a la vez)
    const welcome = document.getElementById("pcr-welcome")
    if (welcome && welcome.open) welcome.close()
    dlg.showModal()
  }

  const commit = next => {
    const revoked = (consent.embeds && !next.embeds) || (consent.analytics && !next.analytics)
    consent = { ...consent, ...next }
    saveConsent(consent)
    applyAnalytics(consent)
    if (status) status.textContent = "Settings saved."
    if (revoked && document.querySelector("[data-consent-embed][data-consent-active]")) {
      setTimeout(() => window.location.reload(), 600) // quitar lo que ya cargó
      return
    }
    applyEmbeds(consent)
    setTimeout(close, 600)
  }

  // Abrir: enlace del footer, avisos de mapas / reseñas, o #cookie-settings en la URL
  document.addEventListener("click", e => {
    const t = e.target.closest && e.target.closest('[data-cookie-settings], a[href$="#cookie-settings"]')
    if (!t) return
    e.preventDefault()
    open(t)
  })
  if (window.location.hash === "#cookie-settings") open()

  dlg.querySelector("[data-consent-close]").addEventListener("click", close)
  dlg.querySelector("[data-consent-save]").addEventListener("click", () =>
    commit({ embeds: field("embeds") ? field("embeds").checked : consent.embeds, analytics: field("analytics") ? field("analytics").checked : consent.analytics }))
  dlg.querySelector("[data-consent-all]").addEventListener("click", () => { commit({ embeds: true, analytics: true }); sync() })
  dlg.querySelector("[data-consent-necessary]").addEventListener("click", () => { commit({ embeds: false, analytics: false }); sync() })
  dlg.addEventListener("cancel", e => { e.preventDefault(); close() })
  dlg.addEventListener("click", e => {
    if (e.target !== dlg) return
    const r = dlg.getBoundingClientRect()
    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) close()
  })
  dlg.addEventListener("close", () => { if (opener && opener.focus) opener.focus({ preventScroll: true }) })
}
