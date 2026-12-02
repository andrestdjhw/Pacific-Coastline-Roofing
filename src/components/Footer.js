import { isCurrent } from "./utils"
import { Wordmark } from "./Navbar"

export default function Footer({ site }) {
  const contact = site.contact || {}
  const year = new Date().getFullYear()

  return (
    <footer className="is-dark relative overflow-hidden bg-ink text-white">
      {/* Línea de acento superior */}
      <div className="h-1 bg-gradient-to-r from-accent via-accent/60 to-transparent" aria-hidden="true" />

      <div className="mx-auto grid max-w-7xl gap-14 px-6 py-20 md:grid-cols-12">
        <div className="md:col-span-5">
          <a href={site.homeUrl} aria-label={`${site.name} home`}>
            <Wordmark name={site.name} dark />
          </a>
          <p className="mt-6 max-w-sm text-lg leading-relaxed text-white/70">Commercial &amp; residential roofing in the Bay Area, built around clear communication and careful workmanship.</p>
          {site.cta && (
            <a href={site.cta.url} className="group mt-8 inline-flex items-center gap-2 rounded-full bg-accent px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-black/20 transition-all duration-300 hover:-translate-y-0.5 hover:bg-accent-hover">
              {site.cta.label}
              <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" className="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1">
                <path fillRule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.64l-3.72-3.72a.75.75 0 1 1 1.06-1.06l5 5a.75.75 0 0 1 0 1.06l-5 5a.75.75 0 1 1-1.06-1.06l3.72-3.72H3.75A.75.75 0 0 1 3 10Z" clipRule="evenodd" />
              </svg>
            </a>
          )}
        </div>

        <nav aria-label="Footer" className="grid grid-cols-2 gap-10 md:col-span-7 md:grid-cols-3">
          <div>
            <h2 className="text-xs font-bold uppercase tracking-[0.22em] text-accent">Explore</h2>
            <ul className="mt-5 space-y-3">
              {(site.primaryNav || []).filter(item => !item.children && item.label !== "Home").map(item => (
                <li key={item.label}>
                  <a href={item.url} className="text-white/75 transition-colors hover:text-white">{item.label}</a>
                </li>
              ))}
            </ul>
          </div>
          <div>
            <h2 className="text-xs font-bold uppercase tracking-[0.22em] text-accent">Services</h2>
            <ul className="mt-5 space-y-3">
              {((site.primaryNav || []).find(item => item.children) || { children: [] }).children.map(item => (
                <li key={item.label}>
                  <a href={item.url} className="text-white/75 transition-colors hover:text-white">{item.label}</a>
                </li>
              ))}
            </ul>
          </div>
          <div>
            <h2 className="text-xs font-bold uppercase tracking-[0.22em] text-accent">Company</h2>
            <ul className="mt-5 space-y-3">
              {(site.footerNav || []).map(item => (
                <li key={item.label}>
                  <a href={item.url} className="text-white/75 transition-colors hover:text-white">{item.label}</a>
                </li>
              ))}
            </ul>
          </div>
        </nav>
      </div>

      <div className="border-t border-white/10">
        <div className="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-6 text-sm text-white/50 md:flex-row md:items-center md:justify-between">
          <p>© {year} {site.name}. All rights reserved.</p>
          {/* Datos legales y de contacto: solo se muestran cuando están validados en inc/site-config.php */}
          <div className="flex flex-wrap gap-x-6 gap-y-1">
            {contact.phone && <a href={`tel:${contact.phone.replace(/[^\d+]/g, "")}`} className="hover:text-white">{contact.phone}</a>}
            {contact.email && <a href={`mailto:${contact.email}`} className="hover:text-white">{contact.email}</a>}
            {contact.license && <span>{contact.license}</span>}
          </div>
        </div>
      </div>

      {/* Espacio para el CTA fijo en móvil */}
      {site.cta && !isCurrent(site.cta.url) && <div className="h-[4.75rem] sm:hidden" aria-hidden="true" />}
    </footer>
  )
}
