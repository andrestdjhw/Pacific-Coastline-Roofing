import { useEffect, useRef, useState } from "react"
import Topbar, { hasTopbar } from "./Topbar"
import { isCurrent } from "./utils"
import Wordmark from "./Wordmark"

// Header (CLAUDE_PCR.md §5.0 y mockup 19_MOCKUP_WEB_HERO.png):
// logo de un renglón con "Formerly J.O. Roofing", navegación en Plex Mono minúsculas, teléfono y "Schedule an inspection".
// Transparente sobre el hero oscuro; Deep Pacific sólido al hacer scroll (o siempre, si la página no abre con hero oscuro).

function Arrow({ className = "h-4 w-4" }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" className={`${className} shrink-0 transition-transform duration-300 group-hover:translate-x-1`}>
      <path fillRule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.64l-3.72-3.72a.75.75 0 1 1 1.06-1.06l5 5a.75.75 0 0 1 0 1.06l-5 5a.75.75 0 1 1-1.06-1.06l3.72-3.72H3.75A.75.75 0 0 1 3 10Z" clipRule="evenodd" />
    </svg>
  )
}

function PhoneIcon({ className = "h-4 w-4" }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" className={className}>
      <path fillRule="evenodd" d="M2 3.5A1.5 1.5 0 0 1 3.5 2h1.15a1.5 1.5 0 0 1 1.46 1.14l.66 2.65a1.5 1.5 0 0 1-.5 1.52l-.88.7a11.03 11.03 0 0 0 6.6 6.6l.7-.88a1.5 1.5 0 0 1 1.52-.5l2.65.66A1.5 1.5 0 0 1 18 15.35v1.15a1.5 1.5 0 0 1-1.5 1.5h-1C8.04 18 2 11.96 2 4.5v-1Z" clipRule="evenodd" />
    </svg>
  )
}

const tel = phone => `tel:+1${phone.replace(/\D/g, "")}`

export default function Navbar({ site }) {
  const nav = site.primaryNav || []
  const cta = site.cta
  const phone = site.contact && site.contact.phone
  const [mobileOpen, setMobileOpen] = useState(false)
  const [openDropdown, setOpenDropdown] = useState(null)
  const [scrolled, setScrolled] = useState(false)
  const [overHero, setOverHero] = useState(false)
  // Estado del chat (Chatbot.js) para el botón de la barra fija en móvil
  const [chatOpen, setChatOpen] = useState(false)
  useEffect(() => {
    const onState = e => setChatOpen(!!(e.detail && e.detail.open))
    window.addEventListener("pcr:chat-state", onState)
    return () => window.removeEventListener("pcr:chat-state", onState)
  }, [])
  const navRef = useRef(null)
  const hoverTimer = useRef(0)
  // Mega menú: se abre al pasar el cursor (con una pausa corta al salir) y también con clic o teclado.
  const hoverOpen = label => {
    clearTimeout(hoverTimer.current)
    setOpenDropdown(label)
  }
  const hoverClose = () => {
    clearTimeout(hoverTimer.current)
    hoverTimer.current = setTimeout(() => setOpenDropdown(null), 160)
  }

  useEffect(() => {
    // ¿La página abre con un bloque oscuro (hero)? Entonces el header puede ir transparente arriba.
    const first = document.querySelector("#main > :first-child")
    setOverHero(!!(first && first.classList.contains("is-dark")))

    function onKey(e) {
      if (e.key === "Escape") {
        setOpenDropdown(null)
        setMobileOpen(false)
      }
    }
    function onClick(e) {
      if (navRef.current && !navRef.current.contains(e.target)) setOpenDropdown(null)
    }
    function onScroll() {
      setScrolled(window.scrollY > 24)
    }
    onScroll()
    document.addEventListener("keydown", onKey)
    document.addEventListener("click", onClick)
    window.addEventListener("scroll", onScroll, { passive: true })
    return () => {
      document.removeEventListener("keydown", onKey)
      document.removeEventListener("click", onClick)
      window.removeEventListener("scroll", onScroll)
    }
  }, [])

  useEffect(() => {
    document.body.style.overflow = mobileOpen ? "hidden" : ""
    // Oculta los botones flotantes (chat, llamada, redes) mientras el menú móvil está abierto.
    document.documentElement.classList.toggle("pcr-menu-open", mobileOpen)
  }, [mobileOpen])

  // Mientras la barra superior está visible (arriba del todo, menú cerrado) sus redes reemplazan a las flotantes:
  // la barra lateral y el botón de redes en móvil se ocultan (src/index.css, .pcr-topbar-visible) y vuelven al hacer scroll.
  const topbarVisible = hasTopbar(site) && !scrolled && !mobileOpen
  useEffect(() => {
    document.documentElement.classList.toggle("pcr-topbar-visible", topbarVisible)
  }, [topbarVisible])

  // Con el mega menú abierto se oculta la barra lateral de redes (quedaría encima del panel).
  useEffect(() => {
    document.documentElement.classList.toggle("pcr-mega-open", !!openDropdown)
  }, [openDropdown])

  const solid = scrolled || mobileOpen || !overHero || !!openDropdown
  const onContactPage = cta && isCurrent(cta.url)
  const linkBase = "relative px-3 py-2 font-mono text-sm lowercase text-fog/85 transition-colors hover:text-white"

  return (
    <>
      {/* Barra superior: teléfono, correo y redes; se colapsa al hacer scroll o al abrir el menú */}
      <Topbar site={site} hidden={!topbarVisible} />
      <header className={`is-dark relative text-fog transition-[background-color,box-shadow] duration-300 ${solid ? "bg-ink shadow-[0_1px_0_rgb(255_255_255/0.08)]" : "bg-transparent"}`}>
        <nav ref={navRef} aria-label="Main" className={`mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 transition-[height] duration-300 ${scrolled ? "h-16" : "h-20 md:h-24"}`}>
          <a href={site.homeUrl} aria-label={`${site.name} home`} className="shrink-0">
            {site.logoHeader ? (
              <>
                {/* Móvil: logo sin bajada. La visibilidad va en un contenedor porque .pcr-mask fija display:block. */}
                {site.logoHeaderMobile && (
                  <span className="block sm:hidden">
                    <span className={`pcr-mask aspect-[1000/123] text-fog transition-[width] duration-300 ${scrolled ? "w-52" : "w-60"}`} style={{ "--src": `url("${site.logoHeaderMobile}")` }} aria-hidden="true" />
                  </span>
                )}
                <span className={site.logoHeaderMobile ? "hidden sm:block" : "block"}>
                  <span
                    className={`pcr-mask aspect-[8/1] text-fog transition-[width] duration-300 ${scrolled ? "w-52 md:w-60" : "w-56 md:w-72"}`}
                    style={{ "--src": `url("${site.logoHeader}")` }}
                    aria-hidden="true"
                  />
                </span>
              </>
            ) : (
              <Wordmark descriptor={site.descriptor} dark />
            )}
          </a>

          {/* Desktop */}
          <ul className="hidden items-center gap-1 lg:flex">
            {nav.map(item =>
              item.children ? (
                <li key={item.label} onMouseEnter={() => hoverOpen(item.label)} onMouseLeave={hoverClose}>
                  <button
                    type="button"
                    aria-expanded={openDropdown === item.label}
                    aria-controls={`menu-${item.label}`}
                    onClick={() => setOpenDropdown(openDropdown === item.label ? null : item.label)}
                    className={`${linkBase} inline-flex items-center gap-1 ${openDropdown === item.label ? "text-white" : ""}`}
                  >
                    {item.label}
                    <svg aria-hidden="true" viewBox="0 0 20 20" className={`h-4 w-4 transition-transform duration-300 ${openDropdown === item.label ? "rotate-180" : ""}`} fill="currentColor">
                      <path d="M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4Z" />
                    </svg>
                  </button>
                  {openDropdown === item.label && (
                    // Panel a todo el ancho bajo el header (referencia: cliconstructions.com): tarjetas con foto, título y una línea,
                    // y una franja inferior con "all services", cobertura y teléfono.
                    <div id={`menu-${item.label}`} className="pcr-mega absolute inset-x-0 top-full border-t border-ink/10 bg-fog text-ink shadow-2xl shadow-black/30">
                      <div className="mx-auto max-w-7xl px-6 pb-6 pt-8">
                        <ul className="grid grid-cols-6 gap-4">
                          {item.children.map((child, i) => (
                            <li key={child.label} className="pcr-mega-item" style={{ "--i": i }}>
                              <a
                                href={child.url}
                                aria-current={isCurrent(child.url) ? "page" : undefined}
                                className="group flex h-full flex-col bg-white ring-1 ring-ink/10 transition-[box-shadow,transform] duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-ink/10 hover:ring-ink/20 aria-[current=page]:ring-2 aria-[current=page]:ring-accent"
                              >
                                <span className="relative block aspect-[4/3] overflow-hidden bg-ink">
                                  {child.image && <img src={child.image} alt="" width="800" height="533" loading="lazy" className="absolute inset-0 h-full w-full object-cover grayscale-[0.4] transition-[transform,filter] duration-700 ease-out group-hover:scale-[1.05] group-hover:grayscale-0" />}
                                  <span className="absolute left-0 top-0 bg-ink/80 px-2 py-1 font-mono text-xs text-bridge">{String(i + 1).padStart(2, "0")}</span>
                                </span>
                                <span className="flex flex-1 flex-col p-4">
                                  <span className="flex items-center justify-between gap-2 text-[0.95rem] font-semibold text-ink transition-colors group-hover:text-accent">
                                    {child.label}
                                    <Arrow className="h-4 w-4 -translate-x-1 opacity-0 transition-all duration-300 group-hover:translate-x-0 group-hover:opacity-100" />
                                  </span>
                                  {child.desc && <span className="mt-1.5 text-sm leading-snug text-ink-muted">{child.desc}</span>}
                                  <span className="mt-auto block h-px origin-left scale-x-0 bg-accent pt-0 transition-transform duration-500 group-hover:scale-x-100" aria-hidden="true" />
                                </span>
                              </a>
                            </li>
                          ))}
                        </ul>
                        <div className="mt-6 flex items-center justify-between gap-6 border-t border-ink/15 pt-5 font-mono text-sm">
                          <a href={item.url} className="group inline-flex items-center gap-3 font-medium text-ink transition-colors hover:text-accent">
                            all services
                            <Arrow />
                          </a>
                          <span className="text-ink-muted">residential and commercial <span className="text-accent">/</span> san francisco bay area</span>
                          {phone && (
                            <a href={tel(phone)} className="inline-flex items-center gap-2 text-ink transition-colors hover:text-accent">
                              <PhoneIcon className="h-4 w-4 text-accent" />
                              {phone}
                            </a>
                          )}
                        </div>
                      </div>
                    </div>
                  )}
                </li>
              ) : (
                <li key={item.label}>
                  <a
                    href={item.url}
                    aria-current={isCurrent(item.url) ? "page" : undefined}
                    className={`${linkBase} aria-[current=page]:text-white after:absolute after:inset-x-3 after:-bottom-0.5 after:h-px after:origin-left after:scale-x-0 after:bg-bridge after:transition-transform after:duration-300 hover:after:scale-x-100 aria-[current=page]:after:scale-x-100`}
                  >
                    {item.label}
                  </a>
                </li>
              )
            )}
          </ul>

          <div className="flex items-center gap-4">
            {phone && (
              <a href={tel(phone)} className="hidden font-mono text-sm text-fog/85 hover:text-white xl:inline">
                {phone}
              </a>
            )}
            {cta && (
              <a href={cta.url} className="group hidden items-center gap-2 bg-accent px-5 py-3 font-mono text-sm font-medium text-fog transition-colors duration-300 hover:bg-accent-hover sm:inline-flex">
                {cta.label}
                <Arrow />
              </a>
            )}
            <button
              type="button"
              aria-expanded={mobileOpen}
              aria-controls="mobile-menu"
              onClick={() => setMobileOpen(!mobileOpen)}
              className="relative inline-flex h-11 w-11 items-center justify-center text-fog ring-1 ring-fog/30 hover:bg-white/10 lg:hidden"
            >
              <span className="sr-only">{mobileOpen ? "Close menu" : "Open menu"}</span>
              <span aria-hidden="true" className="relative block h-3.5 w-5">
                <span className={`absolute left-0 block h-0.5 w-5 bg-current transition-all duration-300 ${mobileOpen ? "top-1.5 rotate-45" : "top-0"}`} />
                <span className={`absolute left-0 top-1.5 block h-0.5 w-5 bg-current transition-opacity duration-300 ${mobileOpen ? "opacity-0" : ""}`} />
                <span className={`absolute left-0 block h-0.5 w-5 bg-current transition-all duration-300 ${mobileOpen ? "top-1.5 -rotate-45" : "top-3"}`} />
              </span>
            </button>
          </div>
        </nav>

        {/* Mobile */}
        <div id="mobile-menu" hidden={!mobileOpen} className={`fixed inset-x-0 bottom-0 overflow-y-auto ${scrolled ? "top-16" : "top-20 md:top-24"} border-t border-white/10 bg-ink lg:hidden`}>
          <ul className="mx-auto max-w-7xl space-y-1 px-6 py-6">
            {nav.map((item, i) => (
              <li key={item.label} className="animate-hero-in" style={{ "--d": `${i * 50}ms` }}>
                <a href={item.url} aria-current={isCurrent(item.url) ? "page" : undefined} className="flex gap-3 border-b border-white/10 py-4 font-display text-xl font-bold uppercase text-fog aria-[current=page]:text-bridge">
                  <span className="font-mono text-sm font-medium text-bridge">{String(i + 1).padStart(2, "0")}</span>
                  {item.label}
                </a>
                {item.children && (
                  <ul className="grid grid-cols-2 gap-x-4 py-3 pl-8">
                    {item.children.map(child => (
                      <li key={child.label}>
                        <a href={child.url} aria-current={isCurrent(child.url) ? "page" : undefined} className="block py-2 font-mono text-sm lowercase text-fog/80 hover:text-white aria-[current=page]:text-bridge">
                          {child.label}
                        </a>
                      </li>
                    ))}
                  </ul>
                )}
              </li>
            ))}
          </ul>
          {/* Acciones del menú: el menú tapa la barra fija inferior, así que repite la inspección y la llamada */}
          <div className="mx-auto max-w-7xl space-y-4 px-6 pb-10">
            {cta && !onContactPage && (
              <a href={cta.url} className="flex items-center justify-center gap-2 bg-accent px-5 py-4 font-mono text-sm font-medium text-fog transition-colors hover:bg-accent-hover">
                {cta.label}
                <Arrow />
              </a>
            )}
            {phone && (
              <a href={tel(phone)} className="flex items-center justify-center gap-3 px-5 py-4 font-mono text-sm text-fog ring-1 ring-inset ring-fog/30">
                <PhoneIcon /> {phone}
              </a>
            )}
            {site.descriptor && <p className="pt-2 text-center font-mono text-xs text-fog/55">{site.descriptor}</p>}
          </div>
        </div>
      </header>

      {/* Barra fija en móvil: llamada + inspección (CLAUDE_PCR.md §11) + chat (auditoría, punto 21: el botón
          flotante del chat tapaba contenido justo encima de esta barra). El Footer reserva su altura. */}
      {!mobileOpen && (phone || (cta && !onContactPage)) && (
        <div className="fixed inset-x-0 bottom-0 z-40 flex gap-2 border-t border-white/10 bg-ink p-3 sm:hidden">
          {phone && (
            <a href={tel(phone)} className="flex flex-1 items-center justify-center gap-2 px-4 py-3.5 font-mono text-sm font-medium text-fog ring-1 ring-inset ring-fog/30">
              <PhoneIcon /> Call
            </a>
          )}
          {cta && !onContactPage && (
            <a href={cta.url} className="flex flex-[2] items-center justify-center gap-2 bg-accent px-4 py-3.5 font-mono text-sm font-medium text-fog">
              {cta.label}
            </a>
          )}
          <button
            type="button"
            aria-expanded={chatOpen}
            onClick={() => window.dispatchEvent(new CustomEvent("pcr:toggle-chat"))}
            className="flex w-12 items-center justify-center text-fog ring-1 ring-inset ring-fog/30"
          >
            <span className="sr-only">{chatOpen ? "Close chat" : "Open chat assistant"}</span>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className="h-5 w-5">
              {chatOpen
                ? <path strokeLinecap="round" d="M6 6l12 12M18 6 6 18" />
                : <path strokeLinecap="round" strokeLinejoin="round" d="M8 10h8M8 14h5m-9 6 3-3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v13Z" />}
            </svg>
          </button>
        </div>
      )}
    </>
  )
}
