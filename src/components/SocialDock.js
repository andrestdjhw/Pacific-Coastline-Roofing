import { useEffect, useRef, useState } from "react"
import { SOCIAL_ICONS } from "./Topbar"

// Ubicación de la oficina en Google Maps (geotag) y las redes elegidas, en dos formatos:
// - SocialDock (default): barra fija en el borde izquierdo, siempre visible desde md.
// - SocialToggle: en móvil, botón en la columna flotante (Chatbot.js) que al tocarlo despliega los iconos hacia arriba.

// Solo estas redes en la barra (el footer sigue mostrando todas las de site.social).
const RAIL_NETWORKS = ["facebook", "x", "tiktok"]

function PinIcon({ className }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className={className}>
      <path strokeLinejoin="round" d="M12 21s-7-6.2-7-11.5a7 7 0 1 1 14 0C19 14.8 12 21 12 21Z" />
      <circle cx="12" cy="9.5" r="2.5" />
    </svg>
  )
}

function buildItems(site) {
  const contact = (site && site.contact) || {}
  const social = (site && site.social) || {}
  const items = []
  if (contact.addressUrl) {
    items.push({ key: "map", url: contact.addressUrl, label: `Find us: ${contact.address || "office location"}`, tip: "find us", icon: <PinIcon className="h-5 w-5" />, pin: true })
  }
  RAIL_NETWORKS.forEach(key => {
    const url = social[key]
    if (!url || url === "#" || !SOCIAL_ICONS[key]) return
    items.push({
      key,
      url,
      label: SOCIAL_ICONS[key].label,
      tip: SOCIAL_ICONS[key].label.toLowerCase(),
      icon: <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" className="h-4 w-4"><path d={SOCIAL_ICONS[key].path} /></svg>
    })
  })
  return items
}

export default function SocialDock({ site }) {
  const items = buildItems(site)
  if (!items.length) return null

  return (
    <nav aria-label="Location and social media" className="pcr-rail fixed left-0 top-1/2 z-[55] hidden -translate-y-1/2 md:block">
      <ul className="flex flex-col shadow-lg shadow-ink/20">
        {items.map((item, i) => (
          <li key={item.key} className="pcr-rail-item" style={{ "--i": i }}>
            <a
              href={item.url}
              target="_blank"
              rel="noopener noreferrer"
              className={`group relative flex h-11 w-11 items-center justify-center transition-colors duration-200 ${item.pin ? "bg-bridge text-ink hover:bg-fog" : "border-t border-fog/10 bg-ink text-fog hover:bg-bridge hover:text-ink"}`}
            >
              {item.icon}
              <span className="sr-only">{item.label} (opens in a new tab)</span>
              <span aria-hidden="true" className="pointer-events-none absolute left-full ml-2 -translate-x-1 whitespace-nowrap bg-ink px-3 py-1.5 font-mono text-xs text-fog opacity-0 ring-1 ring-fog/15 transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100 group-focus-visible:translate-x-0 group-focus-visible:opacity-100">
                {item.tip}
              </span>
            </a>
          </li>
        ))}
      </ul>
    </nav>
  )
}

function ShareIcon({ className }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className={className}>
      <circle cx="18" cy="5" r="2.5" />
      <circle cx="6" cy="12" r="2.5" />
      <circle cx="18" cy="19" r="2.5" />
      <path strokeLinecap="round" d="m8.2 10.8 7.6-4.4M8.2 13.2l7.6 4.4" />
    </svg>
  )
}

function CloseIcon({ className }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className={className}>
      <path strokeLinecap="round" d="M6 6l12 12M18 6L6 18" />
    </svg>
  )
}

// Móvil (< md): botón que despliega hacia arriba la ubicación y las redes. Se cierra al tocar fuera o con Escape.
export function SocialToggle({ site }) {
  const [open, setOpen] = useState(false)
  const ref = useRef(null)
  const items = buildItems(site)

  useEffect(() => {
    if (!open) return
    const onDown = e => { if (ref.current && !ref.current.contains(e.target)) setOpen(false) }
    const onKey = e => { if (e.key === "Escape") setOpen(false) }
    document.addEventListener("pointerdown", onDown)
    document.addEventListener("keydown", onKey)
    return () => {
      document.removeEventListener("pointerdown", onDown)
      document.removeEventListener("keydown", onKey)
    }
  }, [open])

  if (!items.length) return null

  return (
    <div ref={ref} className="pcr-social-toggle relative md:hidden">
      <ul
        id="pcr-social-toggle"
        aria-label="Location and social media"
        className={`absolute bottom-full left-1/2 flex -translate-x-1/2 flex-col-reverse items-center gap-2 pb-3 ${open ? "" : "pointer-events-none"}`}
      >
        {items.map((item, i) => (
          <li
            key={item.key}
            className={`transition-all duration-300 ease-out motion-reduce:transition-none ${open ? "translate-y-0 scale-100 opacity-100" : "translate-y-3 scale-75 opacity-0"}`}
            style={{ transitionDelay: open ? `${i * 40}ms` : "0ms" }}
          >
            <a
              href={item.url}
              target="_blank"
              rel="noopener noreferrer"
              tabIndex={open ? undefined : -1}
              aria-hidden={!open}
              className={`flex h-11 w-11 items-center justify-center shadow-lg shadow-ink/20 ring-1 transition-colors duration-200 ${item.pin ? "bg-bridge text-ink ring-bridge" : "bg-ink text-fog ring-fog/20"}`}
            >
              {item.icon}
              <span className="sr-only">{item.label} (opens in a new tab)</span>
            </a>
          </li>
        ))}
      </ul>

      <button
        type="button"
        aria-expanded={open}
        aria-controls="pcr-social-toggle"
        onClick={() => setOpen(v => !v)}
        className={`flex h-14 w-14 items-center justify-center shadow-lg shadow-ink/20 ring-1 transition-colors duration-300 ${open ? "bg-fog text-ink ring-fog" : "bg-ink text-fog ring-fog/20"}`}
      >
        <span className="sr-only">{open ? "Hide location and social links" : "Show location and social links"}</span>
        {open ? <CloseIcon className="h-6 w-6" /> : <ShareIcon className="h-6 w-6" />}
      </button>
    </div>
  )
}
