import { useEffect, useRef, useState } from "react"
import { isCurrent } from "./utils"

export default function Navbar({ site }) {
  const nav = site.primaryNav || []
  const cta = site.cta
  const [mobileOpen, setMobileOpen] = useState(false)
  const [openDropdown, setOpenDropdown] = useState(null)
  const navRef = useRef(null)

  // Cerrar dropdown con Escape o clic fuera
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
    document.addEventListener("keydown", onKey)
    document.addEventListener("click", onClick)
    return () => {
      document.removeEventListener("keydown", onKey)
      document.removeEventListener("click", onClick)
    }
  }, [])

  const onContactPage = cta && isCurrent(cta.url)

  return (
    <>
      <header className="sticky top-0 z-50 border-b border-line bg-white/95 backdrop-blur">
        <nav ref={navRef} aria-label="Main" className="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-6 md:h-20">
          {/* Logo provisional (texto) hasta tener el logo aprobado */}
          <a href={site.homeUrl} className="text-lg font-semibold tracking-tight text-ink">
            {site.name}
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
                    className="inline-flex items-center gap-1 rounded-md px-3 py-2 text-sm font-medium text-ink hover:bg-surface"
                  >
                    {item.label}
                    <svg aria-hidden="true" viewBox="0 0 20 20" className={`h-4 w-4 transition-transform ${openDropdown === item.label ? "rotate-180" : ""}`} fill="currentColor">
                      <path d="M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4Z" />
                    </svg>
                  </button>
                  {openDropdown === item.label && (
                    <ul id={`menu-${item.label}`} className="absolute left-0 top-full mt-2 w-60 rounded-lg border border-line bg-white p-2 shadow-lg">
                      <li>
                        <a href={item.url} aria-current={isCurrent(item.url) ? "page" : undefined} className="block rounded-md px-3 py-2 text-sm font-semibold text-ink hover:bg-surface">
                          All Services
                        </a>
                      </li>
                      {item.children.map(child => (
                        <li key={child.label}>
                          <a href={child.url} aria-current={isCurrent(child.url) ? "page" : undefined} className="block rounded-md px-3 py-2 text-sm text-ink hover:bg-surface">
                            {child.label}
                          </a>
                        </li>
                      ))}
                    </ul>
                  )}
                </li>
              ) : (
                <li key={item.label}>
                  <a
                    href={item.url}
                    aria-current={isCurrent(item.url) ? "page" : undefined}
                    className="rounded-md px-3 py-2 text-sm font-medium text-ink hover:bg-surface aria-[current=page]:underline aria-[current=page]:underline-offset-8"
                  >
                    {item.label}
                  </a>
                </li>
              )
            )}
          </ul>

          <div className="flex items-center gap-3">
            {cta && (
              <a href={cta.url} className="hidden rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-white hover:bg-accent-hover sm:inline-flex">
                {cta.label}
              </a>
            )}
            <button
              type="button"
              aria-expanded={mobileOpen}
              aria-controls="mobile-menu"
              onClick={() => setMobileOpen(!mobileOpen)}
              className="inline-flex h-10 w-10 items-center justify-center rounded-md text-ink hover:bg-surface lg:hidden"
            >
              <span className="sr-only">{mobileOpen ? "Close menu" : "Open menu"}</span>
              <svg aria-hidden="true" viewBox="0 0 24 24" className="h-6 w-6" fill="none" stroke="currentColor" strokeWidth="2">
                {mobileOpen ? <path d="M6 6l12 12M18 6L6 18" /> : <path d="M4 7h16M4 12h16M4 17h16" />}
              </svg>
            </button>
          </div>
        </nav>

        {/* Mobile */}
        {mobileOpen && (
          <div id="mobile-menu" className="border-t border-line bg-white lg:hidden">
            <ul className="mx-auto max-w-6xl space-y-1 px-6 py-4">
              {nav.map(item => (
                <li key={item.label}>
                  <a href={item.url} aria-current={isCurrent(item.url) ? "page" : undefined} className="block rounded-md px-3 py-2 font-medium text-ink hover:bg-surface">
                    {item.label}
                  </a>
                  {item.children && (
                    <ul className="ml-3 border-l border-line pl-3">
                      {item.children.map(child => (
                        <li key={child.label}>
                          <a href={child.url} aria-current={isCurrent(child.url) ? "page" : undefined} className="block rounded-md px-3 py-2 text-sm text-ink-muted hover:bg-surface">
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
        )}
      </header>

      {/* CTA persistente en móvil (brief p. 4). El Footer reserva el espacio para no tapar contenido. */}
      {cta && !onContactPage && (
        <div className="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white p-3 sm:hidden">
          <a href={cta.url} className="flex w-full items-center justify-center rounded-md bg-accent px-4 py-3 text-sm font-semibold text-white">
            {cta.label}
          </a>
        </div>
      )}
    </>
  )
}
