// Barra superior: teléfono y correo (izquierda), dirección (centro), redes sociales (derecha).
// Solo muestra los datos configurados en inc/site-config.php; si no hay ninguno, no se renderiza.

const SOCIAL_ICONS = {
  facebook: {
    label: "Facebook",
    path: "M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.5V4.4c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2.4H8.1v3h2.5V21h2.9Z"
  },
  instagram: {
    label: "Instagram",
    path: "M12 7.4A4.6 4.6 0 1 0 12 16.6 4.6 4.6 0 0 0 12 7.4Zm0 7.6a3 3 0 1 1 0-6 3 3 0 0 1 0 6Zm4.8-8.9a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2ZM21 8.3c-.1-1.4-.4-2.7-1.4-3.7S17.3 3.1 15.9 3c-1.5-.1-5.9-.1-7.4 0-1.4.1-2.7.4-3.7 1.4S3.1 6.9 3 8.3c-.1 1.5-.1 5.9 0 7.4.1 1.4.4 2.7 1.4 3.7s2.3 1.3 3.7 1.4c1.5.1 5.9.1 7.4 0 1.4-.1 2.7-.4 3.7-1.4s1.3-2.3 1.4-3.7c.1-1.5.1-5.9 0-7.4Zm-1.9 9a3 3 0 0 1-1.7 1.7c-1.2.5-3.9.4-5.2.4s-4 .1-5.2-.4a3 3 0 0 1-1.7-1.7c-.5-1.2-.4-3.9-.4-5.2s-.1-4 .4-5.2a3 3 0 0 1 1.7-1.7c1.2-.5 3.9-.4 5.2-.4s4-.1 5.2.4a3 3 0 0 1 1.7 1.7c.5 1.2.4 3.9.4 5.2s.1 4-.4 5.2Z"
  },
  linkedin: {
    label: "LinkedIn",
    path: "M7 9H4v11h3V9Zm-1.5-1.4a1.8 1.8 0 1 0 0-3.6 1.8 1.8 0 0 0 0 3.6ZM20 13.6c0-3-1.6-4.8-4.1-4.8-1.4 0-2.4.8-2.8 1.5V9h-3v11h3v-6c0-1.4.7-2.4 2-2.4s1.9 1 1.9 2.4v6h3v-6.4Z"
  },
  youtube: {
    label: "YouTube",
    path: "M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.3 5 12 5 12 5s-6.3 0-7.8.4a2.5 2.5 0 0 0-1.8 1.8C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.7 19 12 19 12 19s6.3 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8ZM10 15V9l5.2 3-5.2 3Z"
  },
  x: {
    label: "X",
    path: "M17.8 3h3l-6.6 7.6L22 21h-6.1l-4.8-6.3L5.6 21h-3l7.1-8.1L2.2 3h6.2l4.3 5.7L17.8 3Zm-1 16.2h1.7L7.3 4.7H5.5l11.3 14.5Z"
  },
  google: {
    label: "Google Business Profile",
    path: "M21.6 12.2c0-.7-.1-1.4-.2-2H12v3.8h5.4a4.6 4.6 0 0 1-2 3v2.5h3.2c1.9-1.7 3-4.3 3-7.3ZM12 22c2.7 0 5-.9 6.6-2.4l-3.2-2.5c-.9.6-2 1-3.4 1-2.6 0-4.8-1.8-5.6-4.1H3.1v2.6A10 10 0 0 0 12 22Zm-5.6-8a6 6 0 0 1 0-3.9V7.5H3.1a10 10 0 0 0 0 9l3.3-2.5ZM12 6c1.5 0 2.8.5 3.8 1.5l2.9-2.9A10 10 0 0 0 3.1 7.5l3.3 2.6C7.2 7.8 9.4 6 12 6Z"
  }
}

function Icon({ d, className = "h-4 w-4" }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className={`${className} shrink-0 text-accent`}>
      <path strokeLinecap="round" strokeLinejoin="round" d={d} />
    </svg>
  )
}

const PHONE = "M3 5.5A2.5 2.5 0 0 1 5.5 3h1.2c.6 0 1.1.4 1.3 1l1 3.2c.2.6 0 1.2-.5 1.5l-1.4 1a12 12 0 0 0 6.2 6.2l1-1.4c.4-.5 1-.7 1.5-.5l3.2 1c.6.2 1 .7 1 1.3v1.2a2.5 2.5 0 0 1-2.5 2.5h-1C9.5 21 3 14.5 3 6.5v-1Z"
const MAIL = "M3 6.5A1.5 1.5 0 0 1 4.5 5h15A1.5 1.5 0 0 1 21 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-11Zm0 .5 9 6 9-6"
const PIN = "M12 21s7-6 7-11.5a7 7 0 1 0-14 0C5 15 12 21 12 21Zm0-9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"

export function hasTopbar(site) {
  const c = site.contact || {}
  return Boolean(c.phone || c.email || c.address || Object.keys(site.social || {}).length)
}

export default function Topbar({ site, hidden }) {
  const contact = site.contact || {}
  const social = Object.entries(site.social || {}).filter(([key, url]) => url && SOCIAL_ICONS[key])

  if (!hasTopbar(site)) return null

  const linkClass = "inline-flex items-center gap-2 text-white/80 transition-colors hover:text-white"

  return (
    // Se colapsa al hacer scroll para no ocupar espacio en la barra fija
    <div className={`grid bg-ink text-xs text-white transition-[grid-template-rows] duration-300 ${hidden ? "grid-rows-[0fr]" : "grid-rows-[1fr]"}`} aria-hidden={hidden || undefined}>
      <div className="overflow-hidden">
        <div className="mx-auto grid h-10 max-w-7xl grid-cols-[1fr_auto] items-center gap-6 px-6 lg:grid-cols-[1fr_auto_1fr]">
          {/* Izquierda: teléfono y correo */}
          <div className="flex items-center gap-5">
            {contact.phone && (
              <a href={`tel:${contact.phone.replace(/[^\d+]/g, "")}`} className={linkClass} tabIndex={hidden ? -1 : undefined}>
                <Icon d={PHONE} />
                <span className="font-semibold">{contact.phone}</span>
              </a>
            )}
            {contact.email && (
              <a href={`mailto:${contact.email}`} className={`${linkClass} hidden sm:inline-flex`} tabIndex={hidden ? -1 : undefined}>
                <Icon d={MAIL} />
                {contact.email}
              </a>
            )}
          </div>

          {/* Centro: dirección */}
          <div className="hidden lg:block">
            {contact.address &&
              (contact.addressUrl ? (
                <a href={contact.addressUrl} target="_blank" rel="noopener noreferrer" className={linkClass} tabIndex={hidden ? -1 : undefined}>
                  <Icon d={PIN} />
                  {contact.address}
                  <span className="sr-only">(opens in a new tab)</span>
                </a>
              ) : (
                <span className="inline-flex items-center gap-2 text-white/80">
                  <Icon d={PIN} />
                  {contact.address}
                </span>
              ))}
          </div>

          {/* Derecha: redes sociales */}
          {social.length > 0 ? (
            <ul className="flex items-center justify-end gap-1" aria-label="Social media">
              {social.map(([key, url]) => (
                <li key={key}>
                  <a
                    href={url}
                    // Enlace demo ('#'): no abre pestaña ni salta al inicio de la página
                    {...(url === "#"
                      ? { onClick: e => e.preventDefault() }
                      : { target: "_blank", rel: "noopener noreferrer" })}
                    tabIndex={hidden ? -1 : undefined}
                    className="flex h-7 w-7 items-center justify-center rounded-full text-white/70 transition-colors hover:bg-accent hover:text-white"
                  >
                    <span className="sr-only">{SOCIAL_ICONS[key].label}{url === "#" ? "" : " (opens in a new tab)"}</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" className="h-4 w-4">
                      <path d={SOCIAL_ICONS[key].path} />
                    </svg>
                  </a>
                </li>
              ))}
            </ul>
          ) : (
            <span aria-hidden="true" />
          )}
        </div>
      </div>
    </div>
  )
}
