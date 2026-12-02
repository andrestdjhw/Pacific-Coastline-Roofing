import { isCurrent } from "./utils"

export default function Footer({ site }) {
  const contact = site.contact || {}
  const year = new Date().getFullYear()

  return (
    <footer className="bg-ink text-white">
      <div className="mx-auto grid max-w-6xl gap-10 px-6 py-16 md:grid-cols-12">
        <div className="md:col-span-5">
          <a href={site.homeUrl} className="text-lg font-semibold tracking-tight">
            {site.name}
          </a>
          <p className="mt-4 max-w-sm text-white/70">Commercial &amp; residential roofing in the Bay Area.</p>
          {site.cta && (
            <a href={site.cta.url} className="mt-6 inline-flex rounded-md bg-white px-5 py-3 text-sm font-semibold text-ink hover:bg-surface">
              {site.cta.label}
            </a>
          )}
        </div>

        <nav aria-label="Footer" className="grid grid-cols-2 gap-8 md:col-span-7">
          <div>
            <h2 className="text-sm font-semibold uppercase tracking-widest text-white/60">Explore</h2>
            <ul className="mt-4 space-y-2">
              {(site.primaryNav || []).filter(item => item.label !== "Home").map(item => (
                <li key={item.label}>
                  <a href={item.url} className="text-white/85 hover:text-white hover:underline">{item.label}</a>
                </li>
              ))}
            </ul>
          </div>
          <div>
            <h2 className="text-sm font-semibold uppercase tracking-widest text-white/60">Company</h2>
            <ul className="mt-4 space-y-2">
              {(site.footerNav || []).map(item => (
                <li key={item.label}>
                  <a href={item.url} className="text-white/85 hover:text-white hover:underline">{item.label}</a>
                </li>
              ))}
            </ul>
          </div>
        </nav>
      </div>

      <div className="border-t border-white/15">
        <div className="mx-auto flex max-w-6xl flex-col gap-2 px-6 py-6 text-sm text-white/60 md:flex-row md:items-center md:justify-between">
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
      {site.cta && !isCurrent(site.cta.url) && <div className="h-[4.5rem] sm:hidden" aria-hidden="true" />}
    </footer>
  )
}
