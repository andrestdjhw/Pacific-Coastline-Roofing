import { useState } from "react"

// Brief p. 27. Destino de los leads (CRM/email) pendiente de definir:
// el envío apunta a la ruta REST pcr/v1/estimate, que aún no está registrada.
const SERVICES = ["Roof Installation", "Roof Replacement", "Roof Repair", "Roof Maintenance", "Gutter Services", "Not Sure Yet"]
const MAX_FILE_MB = 10
const ACCEPTED_FILES = ".pdf,.jpg,.jpeg,.png"

const inputClass = "mt-2 block w-full rounded-md border border-line bg-white px-3 py-2.5 text-ink placeholder:text-ink-muted/70 focus:border-ink"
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
    } catch {
      setStatus("error")
    }
  }

  if (status === "success") {
    return (
      <div role="status" className="space-y-3">
        <h2 className="text-2xl font-semibold text-ink">Thank you for contacting Pacific Coastline Roofing.</h2>
        <p className="text-lg text-ink-muted">Your request has been received. Our team will review your information and follow up using the contact details provided.</p>
      </div>
    )
  }

  return (
    <form onSubmit={onSubmit} className="space-y-6">
      <fieldset>
        <legend className={labelClass}>Project type</legend>
        <div className="mt-2 grid grid-cols-2 gap-2 rounded-lg bg-surface p-1">
          {[
            ["residential", "Residential Project"],
            ["commercial", "Commercial Project"]
          ].map(([value, label]) => (
            <label key={value} className={`cursor-pointer rounded-md px-4 py-2.5 text-center text-sm font-semibold has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-ink ${type === value ? "bg-white text-ink shadow-sm" : "text-ink-muted"}`}>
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
        <div className="grid gap-6 md:grid-cols-2">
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
          <input id="specs" name="specs" type="file" accept={ACCEPTED_FILES} onChange={onFileChange} aria-describedby="specs-help" className="mt-2 block w-full text-sm text-ink-muted file:mr-4 file:rounded-md file:border-0 file:bg-surface file:px-4 file:py-2 file:font-semibold file:text-ink" />
          <p id="specs-help" className="mt-2 text-sm text-ink-muted">PDF, JPG or PNG, up to {MAX_FILE_MB} MB.</p>
          {fileError && <p role="alert" className="mt-2 text-sm font-semibold text-red-700">{fileError}</p>}
        </Field>
      )}

      <label className="flex items-start gap-3 text-sm text-ink-muted">
        <input type="checkbox" name="consent" required className="mt-1 h-4 w-4 rounded border-line" />
        <span>
          I agree to be contacted about my request and have read the <a href={site.privacyUrl} className="font-semibold text-ink underline underline-offset-4">Privacy Policy</a>.
        </span>
      </label>

      {status === "error" && (
        <p role="alert" className="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
          We couldn’t submit your request. Please try again or contact our team by phone.
        </p>
      )}

      <button type="submit" disabled={status === "sending"} className="inline-flex w-full items-center justify-center rounded-md bg-accent px-5 py-3 font-semibold text-white hover:bg-accent-hover disabled:opacity-60 md:w-auto">
        {status === "sending" ? "Submitting…" : "Submit Project Request"}
      </button>
    </form>
  )
}
