import { useEffect, useRef, useState } from "react"
import { isCurrent } from "./utils"
import Topbar from "./Topbar"

function Arrow({ className = "h-4 w-4" }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" className={`${className} shrink-0 transition-transform duration-300 group-hover:translate-x-1`}>
      <path fillRule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.64l-3.72-3.72a.75.75 0 1 1 1.06-1.06l5 5a.75.75 0 0 1 0 1.06l-5 5a.75.75 0 1 1-1.06-1.06l3.72-3.72H3.75A.75.75 0 0 1 3 10Z" clipRule="evenodd" />
    </svg>
  )
}

// Logotipo provisional en texto hasta tener el logo aprobado
export function Wordmark({ name, dark = false }) {
  const [first, ...rest] = (name || "").split(" ")
  return (
    <span className="flex flex-col leading-none">
      <span className={`font-display text-lg font-extrabold tracking-tight ${dark ? "text-white" : "text-ink"}`}>
        {first} {rest.slice(0, -1).join(" ")}
      </span>
      <span className={`mt-1 text-[0.65rem] font-bold uppercase tracking-[0.35em] ${dark ? "text-white/60" : "text-accent"}`}>{rest.slice(-1)}</span>
    </span>
  )
}

export default function Navbar({ site }) {
  const nav = site.primaryNav || []
  const cta = site.cta
  const [mobileOpen, setMobileOpen] = useState(false)
  const [openDropdown, setOpenDropdown] = useState(null)
  const [scrolled, setScrolled] = useState(false)
  const [menuTop, setMenuTop] = useState(64)
  const navRef = useRef(null)
  const headerRef = useRef(null)

  useEffect(() => {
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
      setScrolled(window.scrollY > 12)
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

  // La altura mínima del contenedor solo sirve antes de montar React (evita saltos de diseño).
  // Ya montado, se libera para que la franja fija no tape clics al colapsar el topbar.
  useEffect(() => {
    const mount = navRef.current && navRef.current.closest("#pcr-navbar")
    if (mount) mount.style.minHeight = "0"
  }, [])

  // Bloquear scroll del fondo con el menú móvil abierto y colocar el menú justo bajo el header
  // (mide la posición real: cambia con el topbar y con el admin bar de WordPress).
  useEffect(() => {
    document.body.style.overflow = mobileOpen ? "hidden" : ""
    if (mobileOpen && headerRef.current) setMenuTop(headerRef.current.getBoundingClientRect().bottom)
  }, [mobileOpen])

  const onContactPage = cta && isCurrent(cta.url)
  const linkBase = "relative rounded-full px-3.5 py-2 text-sm font-semibold text-ink transition-colors hover:bg-surface"

  return (
    <>
      <header ref={headerRef} className={`transition-all duration-300 ${scrolled && !mobileOpen ? "bg-white/90 shadow-lg shadow-ink/5 backdrop-blur-md" : "bg-white"}`}>
        <Topbar site={site} hidden={scrolled} />
        <nav ref={navRef} aria-label="Main" className={`mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 transition-all duration-300 ${scrolled ? "h-16" : "h-16 md:h-20"}`}>
          <a href={site.homeUrl} aria-label={`${site.name} home`}>
            <Wordmark name={site.name} />
          </a>

          {/* Desktop */}
          <ul className="hidden items-center gap-1 lg:flex">
            {nav.map(item =>
              item.children ? (
                <li key={item.label} className="relative">
                  <button
                    type="button"
                    aria-expanded={openDropdown === item.label}
                    aria-controls={`menu-${item.label}`}
                    onClick={() => setOpenDropdown(openDropdown === item.label ? null : item.label)}
                    className={`${linkBase} inline-flex items-center gap-1`}
                  >
                    {item.label}
                    <svg aria-hidden="true" viewBox="0 0 20 20" className={`h-4 w-4 transition-transform duration-300 ${openDropdown === item.label ? "rotate-180" : ""}`} fill="currentColor">
                      <path d="M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4Z" />
                    </svg>
                  </button>
                  {openDropdown === item.label && (
                    <div id={`menu-${item.label}`} className="animate-dropdown absolute left-1/2 top-full mt-3 w-[46rem] -translate-x-1/2 origin-top">
                      <div className="rounded-3xl bg-white p-4 shadow-2xl shadow-ink/15 ring-1 ring-line">
                        <div className="grid grid-cols-3 gap-3">
                          {item.children.map((child, i) => (
                            <a
                              key={child.label}
                              href={child.url}
                              aria-current={isCurrent(child.url) ? "page" : undefined}
                              className="animate-hero-in group relative block aspect-[4/3] overflow-hidden rounded-2xl bg-ink ring-accent aria-[current=page]:ring-2"
                              style={{ "--d": `${i * 40}ms` }}
                            >
                              {child.image && (
                                <img src={child.image} alt="" width="800" height="533" className="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" />
                              )}
                              <span className="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/30 to-transparent transition-colors duration-300 group-hover:from-accent/90" aria-hidden="true" />
                              <span className="absolute inset-x-0 bottom-0 flex items-center justify-between gap-2 p-4 font-display text-base font-bold text-white">
                                {child.label}
                                <Arrow className="h-4 w-4 -translate-x-1 opacity-0 transition-all duration-300 group-hover:translate-x-0 group-hover:opacity-100" />
                              </span>
                            </a>
                          ))}
                        </div>
                        <a href={item.url} className="group mt-3 flex items-center justify-between rounded-2xl bg-surface px-5 py-4 text-sm font-semibold text-ink transition-colors hover:bg-ink hover:text-white">
                          <span>
                            View All Services
                            <span className="ml-3 font-normal text-ink-muted transition-colors group-hover:text-white/70">Not sure which one you need? Start here.</span>
                          </span>
                          <Arrow />
                        </a>
                      </div>
                    </div>
                  )}
                </li>
              ) : (
                <li key={item.label}>
                  <a
                    href={item.url}
                    aria-current={isCurrent(item.url) ? "page" : undefined}
                    className={`${linkBase} aria-[current=page]:text-accent after:absolute after:inset-x-3.5 after:-bottom-0.5 after:h-0.5 after:origin-left after:scale-x-0 after:rounded-full after:bg-accent after:transition-transform after:duration-300 hover:after:scale-x-100 aria-[current=page]:after:scale-x-100`}
                  >
                    {item.label}
                  </a>
                </li>
              )
            )}
          </ul>

          <div className="flex items-center gap-3">
            {cta && (
              <a href={cta.url} className="group hidden items-center gap-2 rounded-full bg-accent px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-accent/25 transition-all duration-300 hover:-translate-y-0.5 hover:bg-accent-hover sm:inline-flex">
                {cta.label}
                <Arrow />
              </a>
            )}
            <button
              type="button"
              aria-expanded={mobileOpen}
              aria-controls="mobile-menu"
              onClick={() => setMobileOpen(!mobileOpen)}
              className="relative inline-flex h-11 w-11 items-center justify-center rounded-full text-ink ring-1 ring-line hover:bg-surface lg:hidden"
            >
              <span className="sr-only">{mobileOpen ? "Close menu" : "Open menu"}</span>
              <span aria-hidden="true" className="relative block h-3.5 w-5">
                <span className={`absolute left-0 block h-0.5 w-5 rounded bg-current transition-all duration-300 ${mobileOpen ? "top-1.5 rotate-45" : "top-0"}`} />
                <span className={`absolute left-0 top-1.5 block h-0.5 w-5 rounded bg-current transition-opacity duration-300 ${mobileOpen ? "opacity-0" : ""}`} />
                <span className={`absolute left-0 block h-0.5 w-5 rounded bg-current transition-all duration-300 ${mobileOpen ? "top-1.5 -rotate-45" : "top-3"}`} />
              </span>
            </button>
          </div>
        </nav>

        {/* Mobile */}
        <div
          id="mobile-menu"
          hidden={!mobileOpen}
          style={{ top: menuTop }}
          className="fixed inset-x-0 bottom-0 overflow-y-auto border-t border-line bg-white lg:hidden"
        >
          <ul className="mx-auto max-w-7xl space-y-1 px-6 py-6">
            {nav.map((item, i) => (
              <li key={item.label} className="animate-hero-in" style={{ "--d": `${i * 50}ms` }}>
                <a href={item.url} aria-current={isCurrent(item.url) ? "page" : undefined} className="block rounded-xl px-4 py-3 font-display text-xl font-bold text-ink hover:bg-surface aria-[current=page]:text-accent">
                  {item.label}
                </a>
                {item.children && (
                  <ul className="mb-2 ml-4 grid grid-cols-2 gap-1 border-l-2 border-accent-soft pl-3">
                    {item.children.map(child => (
                      <li key={child.label}>
                        <a href={child.url} aria-current={isCurrent(child.url) ? "page" : undefined} className="flex items-center gap-3 rounded-xl px-2 py-2 text-sm font-semibold text-ink hover:bg-surface aria-[current=page]:text-accent">
                          {child.image && <img src={child.image} alt="" width="40" height="40" loading="lazy" className="h-10 w-10 shrink-0 rounded-lg object-cover" />}
                          {child.label}
                        </a>
                      </li>
                    ))}
                  </ul>
                )}
              </li>
            ))}
          </ul>
        </div>
      </header>

      {/* CTA persistente en móvil (brief p. 4). El Footer reserva el espacio para no tapar contenido. */}
      {cta && !onContactPage && !mobileOpen && (
        <div className="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white/95 p-3 backdrop-blur sm:hidden">
          <a href={cta.url} className="group flex w-full items-center justify-center gap-2 rounded-full bg-accent px-4 py-3.5 text-sm font-semibold text-white">
            {cta.label}
            <Arrow />
          </a>
        </div>
      )}
    </>
  )
}
