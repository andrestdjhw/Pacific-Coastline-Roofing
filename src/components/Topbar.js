// Barra superior (pedido de Juan Osorio, revisión del 2026-12-07): teléfono y correo a la izquierda, todas las redes
// de site.social a la derecha y, al centro, el pin con la calle de la oficina (enlace a Google Maps, pedido de Danny 2026-12-07).
// Mientras está visible, la barra lateral de redes se oculta (Navbar.js).
// Íconos de TikTok, Pinterest, Yelp y Houzz: Simple Icons (CC0).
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
  },
  tiktok: {
    label: "TikTok",
    path: "M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"
  },
  pinterest: {
    label: "Pinterest",
    path: "M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z"
  },
  yelp: {
    label: "Yelp",
    path: "m7.6885 15.1415-3.6715.8483c-.3769.0871-.755.183-1.1452.155-.2611-.0188-.5122-.0414-.7606-.213a1.179 1.179 0 0 1-.331-.3594c-.3486-.5519-.3656-1.3661-.3697-2.0004a6.2874 6.2874 0 0 1 .3314-2.0642 1.857 1.857 0 0 1 .1073-.2474 2.3426 2.3426 0 0 1 .1255-.2165 2.4572 2.4572 0 0 1 .1563-.1975 1.1736 1.1736 0 0 1 .399-.2831 1.082 1.082 0 0 1 .4592-.0837c.2355.0016.5139.052.91.1734.0555.0191.1237.0382.1856.0572.3277.1013.7048.2404 1.1499.3987.6863.2404 1.3663.487 2.0463.7397l1.2117.4423c.2217.0807.4363.18.6412.297.174.0984.3273.2298.4512.387a1.217 1.217 0 0 1 .192.4309 1.2205 1.2205 0 0 1-.872 1.4522c-.0468.0151-.0852.0239-.1085.0293l-1.105.2553-.0031-.001zM18.8208 7.565a1.8506 1.8506 0 0 0-.2042-.1754 2.4082 2.4082 0 0 0-.2077-.1394 2.3607 2.3607 0 0 0-.2269-.109 1.1705 1.1705 0 0 0-.482-.0796 1.0862 1.0862 0 0 0-.4498.1263c-.2107.1048-.4388.2732-.742.5551-.042.0417-.0947.0886-.142.133-.2502.2351-.5286.5252-.8599.863a114.6363 114.6363 0 0 0-1.5166 1.5629l-.8962.9293a4.1897 4.1897 0 0 0-.4466.5483 1.541 1.541 0 0 0-.2364.5459 1.2199 1.2199 0 0 0 .0107.4518l.0046.02a1.218 1.218 0 0 0 1.4184.923 1.162 1.162 0 0 0 .1105-.0213l4.7781-1.104c.3766-.087.7587-.1667 1.097-.3631.2269-.1316.4428-.262.5909-.5252a1.1793 1.1793 0 0 0 .1405-.4683c.0733-.6512-.2668-1.3908-.5403-1.963a6.2792 6.2792 0 0 0-1.2001-1.7103zM8.9703.0754a8.6724 8.6724 0 0 0-.83.1564c-.2754.066-.548.1383-.8146.2236-.868.2844-2.0884.8063-2.295 1.8065-.1165.5655.1595 1.1439.3737 1.66.2595.6254.614 1.1889.9373 1.7777.8543 1.5545 1.7245 3.0993 2.5922 4.6457.259.4617.5416 1.0464 1.043 1.2856a1.058 1.058 0 0 0 .1013.0383c.2248.0851.4699.1016.7041.0471a4.3015 4.3015 0 0 0 .0418-.0097 1.2136 1.2136 0 0 0 .5658-.3397 1.1033 1.1033 0 0 0 .079-.0822c.3463-.435.3454-1.0833.3764-1.6134.1042-1.771.2139-3.5423.3009-5.3142.0332-.6712.1055-1.3333.0655-2.0096-.0328-.5579-.0368-1.1984-.3891-1.6563-.6218-.8073-1.9476-.741-2.8523-.6158zm2.084 15.9505a1.1053 1.1053 0 0 0-1.2306-.4145 1.1398 1.1398 0 0 0-.1526.0633 1.4806 1.4806 0 0 0-.2171.1354c-.1992.1475-.3668.3392-.5196.5315-.0386.049-.074.1143-.12.1562l-.7686 1.0573a113.9168 113.9168 0 0 0-1.2913 1.789c-.278.3895-.5184.7184-.7083 1.0094-.036.0547-.0734.116-.1075.1647-.2277.3522-.3566.6092-.4228.8381a1.0945 1.0945 0 0 0-.046.4721c.0211.1655.0768.3246.1635.467.046.0715.0957.1406.1487.207a2.334 2.334 0 0 0 .1754.1825 1.843 1.843 0 0 0 .2108.1732c.5304.369 1.1112.6342 1.722.8391a6.0958 6.0958 0 0 0 1.5716.3004c.091.0046.1821.0025.2728-.006a2.3878 2.3878 0 0 0 .2506-.0351 2.3862 2.3862 0 0 0 .2447-.071 1.1927 1.1927 0 0 0 .4175-.2658c.1127-.113.1994-.249.2541-.3989.0889-.2214.1473-.5026.1857-.92.0034-.0593.0118-.1305.0177-.1958.0304-.3463.0443-.7531.0666-1.2315.0375-.7357.067-1.4681.0903-2.2026 0 0 .0495-1.3053.0494-1.306.0113-.3008.002-.6342-.0814-.9336a1.396 1.396 0 0 0-.1756-.4054zm8.6754 2.0439c-.1605-.176-.3878-.3514-.7462-.5682-.0518-.0288-.1124-.0674-.1684-.1009-.2985-.1795-.658-.3684-1.078-.5965a120.7615 120.7615 0 0 0-1.9427-1.042l-1.1515-.6107c-.0597-.0175-.1203-.0607-.1766-.0878-.2212-.1058-.4558-.2045-.6992-.2498a1.4915 1.4915 0 0 0-.2545-.0265 1.1527 1.1527 0 0 0-.1648.01 1.1077 1.1077 0 0 0-.9227.9133 1.4186 1.4186 0 0 0 .0159.439c.0563.3065.1932.6096.3346.875l.615 1.1526c.3422.65.6884 1.2963 1.0435 1.9406.229.4202.4196.7799.5982 1.078.0338.056.0721.1163.1011.1682.2173.3584.392.584.569.7458.1146.1107.252.195.4026.247.1583.0525.326.071.4919.0546a2.368 2.368 0 0 0 .251-.0435c.0817-.022.1622-.048.241-.0784a1.863 1.863 0 0 0 .2475-.1143 6.1018 6.1018 0 0 0 1.2818-.9597c.4596-.4522.8659-.9454 1.182-1.51.044-.08.0819-.163.1138-.2483a2.49 2.49 0 0 0 .0773-.2411c.0186-.083.033-.1669.0429-.2513a1.188 1.188 0 0 0-.0565-.491 1.0933 1.0933 0 0 0-.248-.4041zm2.86 3.742a.8523.8523 0 0 1-.111.4236c-.074.132-.178.2377-.3115.3172a.8428.8428 0 0 1-.4385.119.847.847 0 0 1-.4373-.1179.8526.8526 0 0 1-.3125-.3171.8548.8548 0 0 1-.111-.4248c0-.1526.038-.2958.1143-.4294a.8405.8405 0 0 1 .315-.3159.849.849 0 0 1 .4315-.1156.8514.8514 0 0 1 .4294.1144.84.84 0 0 1 .316.3148.8494.8494 0 0 1 .1156.4317zm-.1202 0c0-.1328-.0332-.256-.0996-.3698s-.1564-.2038-.2702-.2702a.7125.7125 0 0 0-.371-.1007.7204.7204 0 0 0-.3698.0996.7487.7487 0 0 0-.2713.2702.7181.7181 0 0 0-.0996.3709c0 .132.0332.2557.0996.371a.7355.7355 0 0 0 .2713.2713.7354.7354 0 0 0 .3698.0985.7205.7205 0 0 0 .3698-.0996.7423.7423 0 0 0 .2702-.2691.7186.7186 0 0 0 .1008-.3721zm-.577.0584.2724.4522h-.1922l-.237-.4052h-.1546v.4052h-.1695v-1.02h.2988c.1268 0 .2195.0247.2783.0744.0595.0496.0892.1252.0892.2267a.2785.2785 0 0 1-.0492.1625c-.032.0466-.0775.0813-.1362.1042zm-.0412-.1408a.1532.1532 0 0 0 .056-.1214c0-.0573-.0164-.0981-.0491-.1225-.0329-.0251-.0847-.0377-.1557-.0377h-.1214v.3285h.1237c.061 0 .1098-.0157.1465-.047z"
  },
  houzz: {
    label: "Houzz",
    path: "M1.27 0V24H9.32V16.44H14.68V24H22.73V10.37L6.61 5.75V0H1.27Z"
  }
}

function Icon({ d, className = "h-4 w-4" }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className={`${className} shrink-0 text-bridge`}>
      <path strokeLinecap="round" strokeLinejoin="round" d={d} />
    </svg>
  )
}

const PHONE = "M3 5.5A2.5 2.5 0 0 1 5.5 3h1.2c.6 0 1.1.4 1.3 1l1 3.2c.2.6 0 1.2-.5 1.5l-1.4 1a12 12 0 0 0 6.2 6.2l1-1.4c.4-.5 1-.7 1.5-.5l3.2 1c.6.2 1 .7 1 1.3v1.2a2.5 2.5 0 0 1-2.5 2.5h-1C9.5 21 3 14.5 3 6.5v-1Z"
const MAIL = "M3 6.5A1.5 1.5 0 0 1 4.5 5h15A1.5 1.5 0 0 1 21 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-11Zm0 .5 9 6 9-6"
const PIN = "M12 21s7-6 7-11.5a7 7 0 1 0-14 0C5 15 12 21 12 21Zm0-9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"

export { SOCIAL_ICONS }

export function hasTopbar(site) {
  const c = site.contact || {}
  return Boolean(c.phone || c.email)
}

export default function Topbar({ site, hidden }) {
  const contact = site.contact || {}
  const social = Object.entries(site.social || {}).filter(([key, url]) => url && SOCIAL_ICONS[key])

  if (!hasTopbar(site)) return null

  // Direcciones (pedido de Juan, 2026-12-16): la principal y la de Alameda. Solo se muestra la calle
  // (lo que va antes de la primera coma); la dirección completa queda para lectores de pantalla.
  const addresses = (contact.addresses && contact.addresses.length)
    ? contact.addresses
    : (contact.address ? [{ address: contact.address, url: contact.addressUrl }] : [])
  const street = a => (a || "").split(",")[0].trim()
  const linkClass = "inline-flex min-h-6 min-w-6 items-center justify-center gap-2 text-fog/80 transition-colors hover:text-white"
  // Mismo estilo, pero oculto hasta un ancho dado (sin "inline-flex" fijo, que le ganaba a "hidden").
  // Las clases van escritas completas para que Tailwind las genere.
  const linkFrom = { lg: linkClass.replace("inline-flex", "hidden lg:inline-flex"), xl: linkClass.replace("inline-flex", "hidden xl:inline-flex") }

  return (
    // Se colapsa al hacer scroll para no ocupar espacio en la barra fija
    <div className={`grid border-b border-fog/10 bg-ink font-mono text-xs text-fog transition-[grid-template-rows] duration-300 ${hidden ? "grid-rows-[0fr]" : "grid-rows-[1fr]"}`} aria-hidden={hidden || undefined}>
      <div className="overflow-hidden">
        {/* Tres columnas: la del centro queda centrada en la pantalla aunque los lados midan distinto */}
        <div className="mx-auto grid h-10 max-w-7xl grid-cols-[1fr_auto_1fr] items-center gap-4 px-6 md:gap-6">
          {/* Izquierda: teléfono y correo */}
          <div className="flex items-center gap-5">
            {contact.phone && (
              <a href={`tel:+1${contact.phone.replace(/\D/g, "")}`} className={linkClass} tabIndex={hidden ? -1 : undefined}>
                <Icon d={PHONE} />
                <span className="whitespace-nowrap font-medium">{contact.phone}</span>
              </a>
            )}
            {contact.phoneOffice && (
              // Oficina: desde lg (en pantallas chicas no cabe junto al resto)
              <a href={`tel:+1${contact.phoneOffice.replace(/\D/g, "")}`} className={linkFrom.lg} tabIndex={hidden ? -1 : undefined}>
                <span className="text-fog/50">office</span>
                <span className="whitespace-nowrap font-medium">{contact.phoneOffice}</span>
              </a>
            )}
            {contact.email && (
              <a href={`mailto:${contact.email}`} className={linkClass} tabIndex={hidden ? -1 : undefined}>
                <Icon d={MAIL} />
                {/* En móvil solo el ícono (el texto queda para lectores de pantalla) */}
                <span className="sr-only sm:not-sr-only">{contact.email}</span>
              </a>
            )}
          </div>

          {/* Centro: calles de las dos oficinas, cada una abre Google Maps en otra pestaña.
              En móvil solo el pin de la principal; la segunda aparece desde lg. */}
          {addresses.length > 0 ? (
            <div className="flex items-center gap-5 justify-self-center">
              {addresses.map((a, i) => (
                <a key={a.address} href={a.url} target="_blank" rel="noopener noreferrer" className={i > 0 ? linkFrom.xl : linkClass} tabIndex={hidden ? -1 : undefined}>
                  <Icon d={PIN} />
                  <span className="sr-only whitespace-nowrap md:not-sr-only">{street(a.address) || "find us"}</span>
                  <span className="sr-only">, {a.address}, Google Maps (opens in a new tab)</span>
                </a>
              ))}
            </div>
          ) : (
            <span aria-hidden="true" />
          )}

          {/* Derecha: redes sociales */}
          {social.length > 0 ? (
            <ul className="flex items-center justify-end gap-1" aria-label="Social media">
              {social.map(([key, url], i) => (
                // En móvil solo caben los primeros perfiles junto al teléfono
                <li key={key} className={i >= 4 ? "hidden sm:block" : undefined}>
                  <a
                    href={url}
                    // Enlace demo ('#'): no abre pestaña ni salta al inicio de la página
                    {...(url === "#"
                      ? { onClick: e => e.preventDefault() }
                      : { target: "_blank", rel: "noopener noreferrer" })}
                    tabIndex={hidden ? -1 : undefined}
                    className="flex h-7 w-7 items-center justify-center text-fog/70 transition-colors hover:bg-bridge hover:text-ink"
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
