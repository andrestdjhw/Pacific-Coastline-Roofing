import { useState } from "react"
import { track } from "../scripts/analytics"

// Tarjeta-formulario del hero del home ("SCHEDULE AN INSPECTION", prompt de 828).
// Campos con línea inferior y etiquetas en IBM Plex Mono. Envía a pcr/v1/estimate con form=inspection
// (inc/forms.php): se guarda como Lead y se avisa al equipo.

const labelClass = "pcr-label block font-mono text-xs text-ink-muted"
const inputClass = "pcr-field mt-1 block w-full border-0 border-b border-ink/25 bg-transparent px-0 py-2 text-ink transition-colors placeholder:text-ink-muted/60 focus:border-accent focus:ring-0 focus:outline-none"

export default function InspectionForm({ site }) {
  const [status, setStatus] = useState("idle") // idle | sending | success | error

  async function onSubmit(e) {
    e.preventDefault()
    setStatus("sending")
    const data = new FormData(e.target)
    data.append("form", "inspection")
    try {
      const res = await fetch(`${site.restUrl}estimate`, { method: "POST", headers: { "X-WP-Nonce": site.nonce }, body: data })
      if (!res.ok) throw new Error(res.statusText)
      setStatus("success")
      track("generate_lead", { form_name: "inspection", project_type: data.get("projectType") })
    } catch {
      setStatus("error")
    }
  }

  if (status === "success") {
    return (
      <div role="status" className="py-8">
        <p className="font-display text-xl font-bold uppercase text-ink">Thank you.</p>
        <p className="mt-3 text-ink-muted">We received your request. Juan’s team will review it and call you to schedule.</p>
      </div>
    )
  }

  return (
    <form onSubmit={onSubmit} className="space-y-4">
      <div className="hidden" aria-hidden="true">
        <label htmlFor="insp-website">Website</label>
        <input id="insp-website" name="website" type="text" tabIndex={-1} autoComplete="off" />
      </div>
      <div>
        <label htmlFor="insp-name" className={labelClass}>full name</label>
        <input id="insp-name" name="fullName" type="text" autoComplete="name" required className={inputClass} />
      </div>
      <div className="grid gap-4 sm:grid-cols-2">
        <div>
          <label htmlFor="insp-email" className={labelClass}>email</label>
          <input id="insp-email" name="email" type="email" autoComplete="email" required className={inputClass} />
        </div>
        <div>
          <label htmlFor="insp-phone" className={labelClass}>phone</label>
          <input id="insp-phone" name="phone" type="tel" autoComplete="tel" required className={inputClass} />
        </div>
      </div>
      <div>
        <label htmlFor="insp-address" className={labelClass}>property address</label>
        <input id="insp-address" name="location" type="text" autoComplete="street-address" required className={inputClass} />
      </div>
      <div>
        <label htmlFor="insp-type" className={labelClass}>project type</label>
        <select id="insp-type" name="projectType" className={inputClass} defaultValue="residential">
          <option value="residential">Residential</option>
          <option value="commercial">Commercial</option>
          <option value="not-sure">Not sure</option>
        </select>
      </div>
      <div>
        <label htmlFor="insp-details" className={labelClass}>tell us about your roof</label>
        <textarea id="insp-details" name="details" rows="2" required className={inputClass} />
      </div>
      <label className="pcr-consent flex items-start gap-3 pt-1 text-xs text-ink-muted">
        <input type="checkbox" name="consent" value="1" required className="h-6 w-6 shrink-0 accent-accent" />
        <span>
          I agree to be contacted about my request. <a href={site.privacyUrl} className="underline hover:text-accent">Privacy Policy</a>
        </span>
      </label>
      {status === "error" && (
        <p role="alert" className="pcr-alert border-l-2 border-accent bg-accent-soft px-3 py-2 text-sm font-medium text-accent-hover">
          We couldn’t send your request. Please try again or call {site.contact && site.contact.phone ? site.contact.phone : "us"}.
        </p>
      )}
      <button type="submit" disabled={status === "sending"} className="pcr-submit w-full bg-ink px-6 py-4 font-mono text-sm font-medium uppercase tracking-[0.12em] text-fog transition-colors hover:bg-accent disabled:opacity-60">
        {status === "sending" ? "Sending…" : "Request inspection"}
      </button>
    </form>
  )
}
