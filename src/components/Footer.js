import { SOCIAL_ICONS } from "./Topbar"

// Footer (CLAUDE_PCR.md §5.11): Deep Pacific en tres franjas para no dejar espacio muerto:
// 1) logo extended a todo el ancho + "Holding the line." (sin botón: cada página ya cierra con su CTA o formulario), 2) datos/redes y columnas de links, 3) © y créditos.
// Solo muestra los datos con valor en inc/site-config.php.

export default function Footer({ site }) {
  const contact = site.contact || {}
  const social = Object.entries(site.social || {}).filter(([key, url]) => url && SOCIAL_ICONS[key])
  const columns = site.footerColumns || []
  const year = new Date().getFullYear()
  const tel = phone => `tel:+1${phone.replace(/\D/g, "")}`

  const rows = [
    contact.phone && { label: "phone", value: <a href={tel(contact.phone)} className="inline-block py-1 hover:text-white">{contact.phone}</a> },
    contact.email && { label: "email", value: <a href={`mailto:${contact.email}`} className="inline-block break-all py-1 hover:text-white">{contact.email}</a> },
    contact.phoneOffice && { label: "office", value: <a href={tel(contact.phoneOffice)} className="inline-block py-1 hover:text-white">{contact.phoneOffice}</a> },
    ...((contact.addresses && contact.addresses.length) ? contact.addresses.map(a => a.address) : [contact.address]).filter(Boolean).map((a, i) => ({ label: i ? "address 2" : "address", value: a })),
    contact.hours && { label: "hours", value: contact.hours },
    contact.license && { label: "license", value: contact.bonded ? `${contact.license} · ${contact.bonded}` : contact.license }
  ].filter(Boolean)

  return (
    <footer className="is-dark relative overflow-hidden bg-ink text-fog">
      {/* 1. Cabecera del footer: logo extended a todo el ancho + lema */}
      <div className="mx-auto max-w-7xl px-6 pt-16 md:pt-20">
        <a href={site.homeUrl} aria-label={`${site.name} home`} className="block">
          {site.logoExtended ? (
            <>
              {/* Móvil: el extended queda diminuto, así que va el principal de tres renglones */}
              {/* (.pcr-mask fija display:block, por eso la visibilidad va en un contenedor) */}
              {site.logoStacked && <span className="block sm:hidden"><span className="pcr-mask aspect-[90/34] w-52" style={{ "--src": `url("${site.logoStacked}")` }} aria-hidden="true" /></span>}
              <span className={site.logoStacked ? "hidden sm:block" : "block"}><span className="pcr-mask aspect-[2400/146] w-full" style={{ "--src": `url("${site.logoExtended}")` }} aria-hidden="true" /></span>
            </>
          ) : (
            <span className="font-display text-2xl font-bold uppercase">{site.name}</span>
          )}
        </a>
        <div className="mt-8 flex flex-col gap-6 sm:mt-10 md:flex-row md:items-end md:justify-between">
          <div>
            <p className="font-display text-2xl font-bold uppercase md:text-3xl">Holding the line.</p>
            {site.descriptor && <p className="mt-2 font-mono text-sm text-fog/60">{site.descriptor}</p>}
          </div>
          {/* Logo anterior (pedido de Juan, 2026-12-16): referencia para los clientes de siempre */}
          {site.logoLegacy && (
            <div className="flex items-center gap-4">
              <p className="font-mono text-xs text-fog/60 md:text-right">same company,<br />new name</p>
              <img src={site.logoLegacy} alt="J.O. Roofing Inc. logo, our former name" width="640" height="462" loading="lazy" decoding="async" className="h-16 w-auto md:h-20" />
            </div>
          )}
        </div>
      </div>

      {/* 2. Datos + redes (izquierda) y columnas de enlaces (derecha), con alturas parecidas */}
      <div className="mx-auto mt-10 max-w-7xl px-6 sm:mt-12">
      <div className="grid gap-12 border-t border-fog/10 pb-20 pt-10 sm:pb-16 sm:pt-12 lg:grid-cols-12 lg:gap-10">
        <div className="lg:col-span-5">
          <table className="log-table pcr-footer-log text-fog/90">
            <tbody>
              {rows.map(row => (
                <tr key={row.label}>
                  <th scope="row">{row.label}</th>
                  <td>{row.value}</td>
                </tr>
              ))}
            </tbody>
          </table>

          {social.length > 0 && (
            <ul className="mt-8 flex flex-wrap gap-1.5 sm:gap-2" aria-label="Social media">
              {social.map(([key, url]) => (
                <li key={key}>
                  <a href={url} target="_blank" rel="noopener noreferrer" className="flex h-9 w-9 items-center justify-center text-fog/75 ring-1 ring-fog/20 transition-colors hover:bg-bridge hover:text-ink hover:ring-bridge">
                    <span className="sr-only">{SOCIAL_ICONS[key].label} (opens in a new tab)</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" className="h-4 w-4"><path d={SOCIAL_ICONS[key].path} /></svg>
                  </a>
                </li>
              ))}
            </ul>
          )}
        </div>

        <nav aria-label="Footer" className="grid grid-cols-2 gap-10 sm:grid-cols-4 lg:col-span-7 lg:pl-6">
          {columns.map(col => (
            <div key={col.title}>
              <h2 className="font-mono text-sm font-medium normal-case text-bridge" style={{ fontStretch: "100%" }}>{col.title.toLowerCase()}</h2>
              <ul className="mt-4 space-y-1 text-sm">
                {col.links.map(link => (
                  <li key={link.label}>
                    {link.action === "cookie-settings" ? (
                      <button type="button" data-cookie-settings className="inline-block py-1 text-left text-fog/75 transition-colors hover:text-white">{link.label}</button>
                    ) : (
                    <a href={link.url} {...(link.external ? { target: "_blank", rel: "noopener noreferrer" } : {})} className="inline-block py-1 text-fog/75 transition-colors hover:text-white">
                      {link.label}
                      {link.external && <span className="sr-only"> (opens in a new tab)</span>}
                    </a>
                    )}
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </nav>
      </div>
      </div>

      {/* 3. Barra final */}
      <div data-pcr-dock className="border-t border-fog/10">
        <div className="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-6 font-mono text-xs text-fog/55 md:flex-row md:items-center md:justify-between">
          <p>© {year} {site.name}</p>
          <p>residential and commercial roofing / san francisco bay area</p>
          <p>
            Crafted by{" "}
            <a href="https://828marketingsolutions.com" target="_blank" rel="noopener" className="text-fog/80 underline decoration-fog/30 underline-offset-4 transition-colors hover:text-bridge hover:decoration-bridge">
              828 Marketing Solutions<span className="sr-only"> (opens in a new tab)</span>
            </a>
          </p>
        </div>
      </div>

      {/* Espacio para la barra fija de móvil (Navbar.js) */}
      <div className="h-[4.75rem] sm:hidden" aria-hidden="true" />
    </footer>
  )
}
