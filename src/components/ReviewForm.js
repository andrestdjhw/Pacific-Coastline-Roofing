import { useState } from "react"

// Formulario de reseñas (el sitio actual permite que los clientes dejen reseñas).
// Envía a pcr/v1/review (inc/forms.php): la reseña queda PENDIENTE hasta que el equipo la aprueba.

const inputClass = "mt-1 block w-full border-0 border-b border-ink/25 bg-transparent px-0 py-2 text-ink transition-colors placeholder:text-ink-muted/60 focus:border-accent focus:ring-0 focus:outline-none"
const labelClass = "block font-mono text-xs text-ink-muted"

function Star({ filled }) {
  return (
    <svg viewBox="0 0 20 20" fill="currentColor" className={`h-7 w-7 ${filled ? "text-accent" : "text-ink/20"}`} aria-hidden="true">
      <path d="M10 1.5l2.6 5.3 5.9.9-4.2 4.1 1 5.8L10 14.9l-5.3 2.7 1-5.8L1.5 7.7l5.9-.9L10 1.5Z" />
    </svg>
  )
}

export default function ReviewForm({ site }) {
  const [rating, setRating] = useState(5)
  const [hover, setHover] = useState(0)
  const [status, setStatus] = useState("idle") // idle | sending | success | error

  async function onSubmit(e) {
    e.preventDefault()
    setStatus("sending")
    const data = new FormData(e.target)
    data.set("rating", rating)
    try {
      const res = await fetch(`${site.restUrl}review`, { method: "POST", headers: { "X-WP-Nonce": site.nonce }, body: data })
      if (!res.ok) throw new Error(res.statusText)
      setStatus("success")
    } catch {
      setStatus("error")
    }
  }

  if (status === "success") {
    return (
      <div role="status" className="py-6">
        <p className="font-display text-xl font-bold uppercase text-ink">Thank you for sharing your experience.</p>
        <p className="mt-3 text-ink-muted">Our team reviews every submission before it appears on the site.</p>
      </div>
    )
  }

  const shown = hover || rating

  return (
    <form onSubmit={onSubmit} className="space-y-5">
      <div className="hidden" aria-hidden="true">
        <label htmlFor="review-website">Website</label>
        <input id="review-website" name="website" type="text" tabIndex={-1} autoComplete="off" />
      </div>

      <fieldset>
        <legend className={labelClass}>your rating</legend>
        <div className="mt-2 flex gap-1" onMouseLeave={() => setHover(0)}>
          {[1, 2, 3, 4, 5].map(n => (
            <label key={n} className="cursor-pointer" onMouseEnter={() => setHover(n)}>
              <input type="radio" name="rating-choice" value={n} checked={rating === n} onChange={() => setRating(n)} className="peer sr-only" />
              <span className="sr-only">{n} out of 5</span>
              <span className="block rounded-sm peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">
                <Star filled={n <= shown} />
              </span>
            </label>
          ))}
        </div>
      </fieldset>

      <div className="grid gap-5 sm:grid-cols-2">
        <div>
          <label htmlFor="review-name" className={labelClass}>name</label>
          <input id="review-name" name="name" type="text" autoComplete="name" required className={inputClass} />
        </div>
        <div>
          <label htmlFor="review-location" className={labelClass}>city (optional)</label>
          <input id="review-location" name="location" type="text" autoComplete="address-level2" className={inputClass} />
        </div>
      </div>

      <div>
        <label htmlFor="review-type" className={labelClass}>project (optional)</label>
        <input id="review-type" name="projectType" type="text" placeholder="e.g. Residential roof replacement" className={inputClass} />
      </div>

      <div>
        <label htmlFor="review-text" className={labelClass}>your review</label>
        <textarea id="review-text" name="review" rows="4" required minLength={10} maxLength={1500} className={inputClass} />
      </div>

      <label className="flex items-start gap-3 pt-1 text-xs text-ink-muted">
        <input type="checkbox" name="consent" value="1" required className="h-6 w-6 shrink-0 accent-accent" />
        <span>I allow {site.name} to publish my review and first name on this website.</span>
      </label>

      {status === "error" && (
        <p role="alert" className="border-l-2 border-accent bg-accent-soft px-3 py-2 text-sm font-medium text-accent-hover">
          We couldn’t submit your review. Please try again later.
        </p>
      )}

      <button type="submit" disabled={status === "sending"} className="inline-flex w-full items-center justify-center gap-2 bg-ink px-6 py-4 font-mono text-sm font-medium uppercase tracking-[0.12em] text-fog transition-colors hover:bg-accent disabled:opacity-60">
        {status === "sending" ? "Submitting…" : "Submit review"}
      </button>
    </form>
  )
}
