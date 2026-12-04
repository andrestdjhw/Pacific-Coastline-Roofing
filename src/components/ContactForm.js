import { useState } from "react"
import { track } from "../scripts/analytics"

// Brief p. 27. Envía a la ruta REST pcr/v1/estimate (inc/forms.php): el lead se guarda en
// WordPress (Leads) y se envía por correo al equipo. El CRM final se conecta en 'pcr_lead_created'.
const SERVICES = ["Roof Installation", "Roof Replacement", "Roof Repair", "Roof Maintenance", "Gutter Services", "Not Sure Yet"]
const MAX_FILE_MB = 10
const ACCEPTED_FILES = ".pdf,.jpg,.jpeg,.png"

const inputClass = "mt-2 block w-full rounded-xl border-0 bg-surface px-4 py-3 text-ink ring-1 ring-inset ring-line transition placeholder:text-ink-muted/70 focus:bg-white focus:ring-2 focus:ring-accent focus:outline-none"
const labelClass = "block text-sm font-semibold text-ink"

function Field({ id, label, optional, children }) {
  return (
    <div>
      <label htmlFor={id} className={labelClass}>
        {label} {optional && <span className="font-normal text-ink-muted">(optional)</span>}
      </label>
      {children}
    </div>
  )
}

export default function ContactForm({ site }) {
  const initialType = new URLSearchParams(window.location.search).get("type") === "commercial" ? "commercial" : "residential"
  const [type, setType] = useState(initialType)
  const [status, setStatus] = useState("idle") // idle | sending | success | error
  const [fileError, setFileError] = useState("")

  const isCommercial = type === "commercial"

  function onFileChange(e) {
    const file = e.target.files[0]
    if (file && file.size > MAX_FILE_MB * 1024 * 1024) {
      setFileError(`The file must be smaller than ${MAX_FILE_MB} MB.`)
      e.target.value = ""
    } else {
      setFileError("")
    }
  }

  async function onSubmit(e) {
    e.preventDefault()
    setStatus("sending")
    const data = new FormData(e.target)
    data.append("projectType", type)

    try {
      const res = await fetch(`${site.restUrl}estimate`, {
        method: "POST",
        headers: { "X-WP-Nonce": site.nonce },
        body: data
      })
      if (!res.ok) throw new Error(res.statusText)
      setStatus("success")
      track("generate_lead", { form_name: "estimate", project_type: type })
    } catch {
      setStatus("error")
    }
  }

  if (status === "success") {
    return (
      <div role="status" className="animate-hero-in space-y-4 py-6 text-center">
        <span className="mx-auto flex h-14 w-14 items-center justify-center rounded-sm bg-accent-soft text-accent" aria-hidden="true">
          <svg viewBox="0 0 20 20" fill="currentColor" className="h-7 w-7"><path fillRule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-8 8a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.4L8 12.6l7.3-7.3a1 1 0 0 1 1.4 0Z" clipRule="evenodd" /></svg>
        </span>
        <h2 className="text-2xl font-semibold text-ink">Thank you for contacting Pacific Coastline Roofing.</h2>
        <p className="text-lg text-ink-muted">Your request has been received. Our team will review your information and follow up using the contact details provided.</p>
      </div>
    )
  }

  return (
    <form onSubmit={onSubmit} className="space-y-6">
      {/* Campo trampa antispam: invisible para personas, los bots suelen rellenarlo */}
      <div className="hidden" aria-hidden="true">
        <label htmlFor="website">Website</label>
        <input id="website" name="website" type="text" tabIndex={-1} autoComplete="off" />
      </div>
      <fieldset>
        <legend className={labelClass}>Project type</legend>
        <div className="mt-2 grid grid-cols-2 gap-1 rounded-sm bg-surface p-1 ring-1 ring-line">
          {[
            ["residential", "Residential Project"],
            ["commercial", "Commercial Project"]
          ].map(([value, label]) => (
            <label key={value} className={`cursor-pointer rounded-sm px-4 py-3 text-center text-sm font-semibold transition-all duration-300 has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-accent ${type === value ? "bg-ink text-white shadow-md" : "text-ink-muted hover:text-ink"}`}>
              <input type="radio" name="type" value={value} checked={type === value} onChange={() => setType(value)} className="sr-only" />
              {label}
            </label>
          ))}
        </div>
      </fieldset>

      <div className="grid gap-6 md:grid-cols-2">
        <Field id="fullName" label="Full Name">
          <input id="fullName" name="fullName" type="text" autoComplete="name" required className={inputClass} />
        </Field>
        <Field id="email" label="Email">
          <input id="email" name="email" type="email" autoComplete="email" required className={inputClass} />
        </Field>
        <Field id="phone" label="Phone">
          <input id="phone" name="phone" type="tel" autoComplete="tel" required className={inputClass} />
        </Field>
        <Field id="location" label="City / ZIP Code">
          <input id="location" name="location" type="text" autoComplete="postal-code" required className={inputClass} />
        </Field>
      </div>

      {isCommercial && (
        <div className="animate-hero-in grid gap-6 md:grid-cols-2">
          <Field id="company" label="Company Name">
            <input id="company" name="company" type="text" autoComplete="organization" required className={inputClass} />
          </Field>
          <Field id="role" label="Your Role">
            <input id="role" name="role" type="text" autoComplete="organization-title" required className={inputClass} />
          </Field>
          <Field id="propertyType" label="Property Type">
            <input id="propertyType" name="propertyType" type="text" required className={inputClass} />
          </Field>
          <Field id="timeline" label="Project Timeline" optional>
            <input id="timeline" name="timeline" type="text" className={inputClass} />
          </Field>
        </div>
      )}

      <Field id="service" label="Service Needed">
        <select id="service" name="service" required defaultValue="" className={inputClass}>
          <option value="" disabled>Select a service</option>
          {SERVICES.map(s => <option key={s}>{s}</option>)}
        </select>
      </Field>

      <Field id="details" label="Project Details">
        <textarea id="details" name="details" rows="5" required className={inputClass} />
      </Field>

      {isCommercial && (
        <Field id="specs" label="Project Specifications" optional>
          <input id="specs" name="specs" type="file" accept={ACCEPTED_FILES} onChange={onFileChange} aria-describedby="specs-help" className="mt-2 block w-full rounded-xl border-2 border-dashed border-line p-4 text-sm text-ink-muted file:mr-4 file:rounded-sm file:border-0 file:bg-ink file:px-4 file:py-2 file:font-semibold file:text-white" />
          <p id="specs-help" className="mt-2 text-sm text-ink-muted">PDF, JPG or PNG, up to {MAX_FILE_MB} MB.</p>
          {fileError && <p role="alert" className="mt-2 text-sm font-semibold text-red-700">{fileError}</p>}
        </Field>
      )}

      <label className="flex items-start gap-3 text-sm text-ink-muted">
        <input type="checkbox" name="consent" required className="mt-1 h-4 w-4 rounded border-line accent-accent" />
        <span>
          I agree to be contacted about my request and have read the <a href={site.privacyUrl} className="font-semibold text-ink underline underline-offset-4">Privacy Policy</a>.
        </span>
      </label>

      {status === "error" && (
        <p role="alert" className="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
          We couldn’t submit your request. Please try again or contact our team by phone.
        </p>
      )}

      <button type="submit" disabled={status === "sending"} className="group inline-flex w-full items-center justify-center gap-2 rounded-sm bg-accent px-8 py-4 font-mono text-sm font-medium text-white transition-all duration-300 hover:bg-accent-hover disabled:translate-y-0 disabled:opacity-60 md:w-auto">
        {status === "sending" ? "Submitting…" : "Submit Project Request"}
        {status !== "sending" && (
          <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" className="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1"><path fillRule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.64l-3.72-3.72a.75.75 0 1 1 1.06-1.06l5 5a.75.75 0 0 1 0 1.06l-5 5a.75.75 0 1 1-1.06-1.06l3.72-3.72H3.75A.75.75 0 0 1 3 10Z" clipRule="evenodd" /></svg>
        )}
      </button>
    </form>
  )
}
