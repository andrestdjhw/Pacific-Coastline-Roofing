import { useCallback, useEffect, useMemo, useRef, useState } from "react"

// Galería de obra con filtros por categoría y visor ampliado (integra la galería del sitio actual).
// Los datos llegan como JSON en data-gallery (inc/post-types.php → pcr_gallery_photos()).

const PAGE = 24

export default function ProjectGallery({ el }) {
  const data = useMemo(() => {
    try {
      return JSON.parse(el.dataset.gallery || "{}")
    } catch {
      return {}
    }
  }, [el])
  const categories = data.categories || []
  const photos = data.photos || []

  const [filter, setFilter] = useState("all")
  const [visible, setVisible] = useState(PAGE)
  const [open, setOpen] = useState(null) // índice dentro de "filtered"
  const dialogRef = useRef(null)
  const lastFocus = useRef(null)

  const filtered = useMemo(() => (filter === "all" ? photos : photos.filter(p => p.cats.includes(filter))), [photos, filter])
  const shown = filtered.slice(0, visible)

  const close = useCallback(() => {
    setOpen(null)
    if (lastFocus.current) lastFocus.current.focus()
  }, [])
  const step = useCallback(dir => setOpen(i => (i === null ? i : (i + dir + filtered.length) % filtered.length)), [filtered.length])

  useEffect(() => {
    const dialog = dialogRef.current
    if (!dialog) return
    if (open !== null && !dialog.open) dialog.showModal()
    if (open === null && dialog.open) dialog.close()
  }, [open])

  useEffect(() => {
    if (open === null) return
    function onKey(e) {
      if (e.key === "ArrowRight") step(1)
      if (e.key === "ArrowLeft") step(-1)
    }
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [open, step])

  if (!photos.length) return null

  const tabClass = active =>
    `rounded-sm px-4 py-2 font-mono text-sm font-medium transition-colors ${active ? "bg-ink text-white" : "text-ink ring-1 ring-inset ring-line hover:bg-surface"}`

  const current = open !== null ? filtered[open] : null

  return (
    <div>
      {categories.length > 0 && (
        <div className="flex flex-wrap gap-2" role="group" aria-label="Filter photos">
          {[{ slug: "all", name: "All" }, ...categories].map(cat => (
            <button
              key={cat.slug}
              type="button"
              aria-pressed={filter === cat.slug}
              onClick={() => {
                setFilter(cat.slug)
                setVisible(PAGE)
              }}
              className={tabClass(filter === cat.slug)}
            >
              {cat.name}
              <span className="ml-2 opacity-60">{cat.slug === "all" ? photos.length : photos.filter(p => p.cats.includes(cat.slug)).length}</span>
            </button>
          ))}
        </div>
      )}

      <ul className="mt-10 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4">
        {shown.map((photo, i) => (
          <li key={photo.id}>
            <button
              type="button"
              onClick={e => {
                lastFocus.current = e.currentTarget
                setOpen(i)
              }}
              className="group relative block aspect-[4/3] w-full overflow-hidden rounded-sm bg-surface"
            >
              <img src={photo.thumb} alt={photo.alt} loading="lazy" decoding="async" className="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
              <span className="sr-only">Open larger photo</span>
            </button>
          </li>
        ))}
      </ul>

      <div className="mt-10 flex flex-wrap items-center gap-4">
        <p className="font-mono text-sm text-ink-muted" aria-live="polite">
          Showing {shown.length} of {filtered.length} photos
        </p>
        {visible < filtered.length && (
          <button type="button" onClick={() => setVisible(v => v + PAGE)} className="rounded-sm px-6 py-3.5 font-mono text-sm font-medium text-ink ring-1 ring-inset ring-ink/20 transition-colors hover:bg-ink hover:text-white">
            Load more photos
          </button>
        )}
      </div>

      {/* Visor: <dialog> nativo (foco atrapado y Escape incluidos) */}
      <dialog
        ref={dialogRef}
        onClose={close}
        onClick={e => e.target === dialogRef.current && close()}
        aria-label="Project photo"
        className="m-auto max-h-none max-w-none bg-transparent p-0 backdrop:bg-ink/90"
      >
        {current && (
          <figure className="relative flex max-h-[92vh] w-[min(92vw,80rem)] flex-col items-center">
            <img src={current.full} alt={current.alt} className="max-h-[80vh] w-auto rounded-sm object-contain" />
            <figcaption className="mt-4 flex w-full items-center justify-between gap-4 font-mono text-sm text-fog">
              <span>
                {open + 1} / {filtered.length}
              </span>
              <span className="flex gap-2">
                <button type="button" onClick={() => step(-1)} className="rounded-sm px-3 py-2 ring-1 ring-fog/30 hover:bg-fog hover:text-ink">← Prev</button>
                <button type="button" onClick={() => step(1)} className="rounded-sm px-3 py-2 ring-1 ring-fog/30 hover:bg-fog hover:text-ink">Next →</button>
                <button type="button" onClick={close} className="rounded-sm bg-fog px-3 py-2 text-ink hover:bg-white">Close</button>
              </span>
            </figcaption>
          </figure>
        )}
      </dialog>
    </div>
  )
}
