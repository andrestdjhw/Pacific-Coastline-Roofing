// Logotipo tipográfico según la propuesta de marca de 828 (p. 29-33).
// ⚠ Recreación con las fuentes de la marca hasta recibir los vectores finales aprobados (p. 58):
//   cuando lleguen, sustituir este componente por el SVG oficial.
//
// - "inline": versión de un renglón, para la cabecera web (p. 32). ROOFING va alineado a la derecha bajo la línea.
// - "stacked": versión principal de tres renglones (p. 30), para el footer.
// La línea con muescas (.pcr-line en src/index.css) mide lo mismo que el texto y sus muescas se repiten, no se estiran.

export default function Wordmark({ variant = "inline", dark = false, descriptor = "" }) {
  const color = dark ? "text-fog" : "text-ink"

  if (variant === "stacked") {
    return (
      <span className={`inline-flex flex-col font-display text-[1.6rem] font-bold uppercase leading-none ${color}`} aria-hidden="true">
        <span>Pacific</span>
        <span className="pcr-line mt-[0.14em] mb-[0.18em]" />
        <span>Coastline</span>
        <span className="pcr-line mt-[0.14em]" />
        <span className="mt-[0.45em] font-mono text-[0.42em] font-medium tracking-[0.55em]">Roofing</span>
      </span>
    )
  }

  return (
    <span className={`inline-flex flex-col font-display text-[1.05rem] font-bold uppercase leading-none md:text-[1.2rem] ${color}`} aria-hidden="true">
      <span className="whitespace-nowrap">Pacific Coastline</span>
      <span className="pcr-line mt-[0.16em]" />
      <span className="mt-[0.4em] flex items-baseline justify-between gap-4 font-mono text-[0.45em] font-medium normal-case">
        <span className="tracking-[0.04em]">{descriptor}</span>
        <span className="-mr-[0.5em] uppercase tracking-[0.5em]">Roofing</span>
      </span>
    </span>
  )
}
