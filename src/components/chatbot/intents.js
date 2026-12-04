// Base de conocimiento del asistente.
// Regla del brief: solo copy aprobado. No precios, plazos, garantías, 24/7 ni cifras.
// Cada intent: id, keywords (para texto libre), text (respuesta), links, options (siguientes botones).

export const MAIN_OPTIONS = ["commercial", "residential", "services", "systems", "faq", "contact", "estimate"]

export const OPTION_LABELS = {
  commercial: "Commercial roofing",
  residential: "Residential roofing",
  services: "Roofing services",
  systems: "Roofing materials",
  faq: "Common questions",
  estimate: "Schedule an inspection",
  areas: "Service areas",
  process: "Our process",
  "faq-both": "Commercial and residential?",
  "faq-estimate": "How do I request an estimate?",
  "faq-repair-replace": "Repair or replacement?",
  "faq-materials": "Will you explain the materials?",
  "faq-permits": "Who handles permits?",
  "tpo-flat": "Is TPO the same as flat roofing?",
  contact: "Talk to our team",
  hours: "Office hours",
  license: "Are you licensed?",
  menu: "Main menu"
}

export function buildIntents(site) {
  const url = (slug, query = "") => `${(site.homeUrl || "/").replace(/\/$/, "")}/${slug}/${query}`
  const contact = site.contact || {}
  const phone = contact.phone
  // Enlaces de contacto directo: llamadas y WhatsApp (el sitio actual ofrece ambos)
  const phones = contact.phones && contact.phones.length ? contact.phones : phone ? [{ label: "", number: phone }] : []
  const callLinks = phones.map(p => ({ label: `Call ${p.number}${p.label ? ` (${p.label.toLowerCase()})` : ""}`, url: `tel:+1${p.number.replace(/\D/g, "")}` }))
  const whatsappLink = contact.whatsapp ? [{ label: "Message us on WhatsApp", url: `https://wa.me/${contact.whatsapp}`, external: true }] : []

  return [
    {
      id: "greeting",
      keywords: ["hi", "hello", "hey", "hola", "good morning", "good afternoon"],
      text: "Hi. I can help you find the right information about our commercial and residential roofing services. What can I help you with?",
      options: MAIN_OPTIONS
    },
    {
      id: "commercial",
      keywords: ["commercial", "business", "building", "multifamily", "property manager", "developer", "contractor", "warehouse", "office", "apartment"],
      text: "Commercial roofing requires a clear understanding of the building, the roof system, and the people responsible for the property. We help clients evaluate their roofing needs and plan the work with clear expectations.",
      links: [
        { label: "Commercial Roofing", url: url("commercial-roofing") },
        { label: "Discuss Your Commercial Project", url: url("contact", "?type=commercial"), primary: true }
      ],
      options: ["systems", "process", "menu"]
    },
    {
      id: "residential",
      keywords: ["residential", "home", "house", "homeowner", "my home", "my house"],
      text: "Your home deserves informed decisions and careful work. We help homeowners understand roofing options, the proposed scope, and what to expect throughout the project.",
      links: [
        { label: "Residential Roofing", url: url("residential-roofing") },
        { label: "Schedule an inspection", url: url("contact", "?type=residential"), primary: true }
      ],
      options: ["systems", "process", "menu"]
    },
    {
      id: "services",
      keywords: ["service", "services", "what do you do", "what services"],
      text: "Different roofing needs call for different solutions. Here are our services:",
      links: [
        { label: "Roof Installation", url: url("roof-installation") },
        { label: "Roof Replacement", url: url("roof-replacement") },
        { label: "Roof Repair", url: url("roof-repair") },
        { label: "Roof Maintenance", url: url("roof-maintenance") },
        { label: "Gutter Services", url: url("gutters") }
      ],
      options: ["estimate", "menu"]
    },
    {
      id: "systems",
      keywords: ["material", "materials", "system", "systems", "shingle", "shingles", "metal", "tile", "tpo", "membrane", "flat", "low-slope", "low slope"],
      text: "The right roofing system depends on more than appearance. Roof configuration, building requirements, existing conditions and project goals all influence material selection.",
      links: [
        { label: "Asphalt Shingles", url: url("asphalt-shingle-roofing") },
        { label: "Metal Roofing", url: url("metal-roofing") },
        { label: "Tile Roofing", url: url("tile-roofing") },
        { label: "TPO Roofing", url: url("tpo-roofing") },
        { label: "Flat Roofing", url: url("flat-roofing") }
      ],
      options: ["tpo-flat", "estimate", "menu"]
    },
    {
      id: "tpo-flat",
      keywords: ["tpo vs flat", "tpo the same as flat", "same as flat roofing", "difference between tpo", "tpo and flat"],
      text: "No. TPO is a type of membrane; flat roofing describes a roof configuration.",
      links: [
        { label: "TPO Roofing", url: url("tpo-roofing") },
        { label: "Flat Roofing", url: url("flat-roofing") }
      ],
      options: ["systems", "menu"]
    },
    {
      id: "repair",
      keywords: ["leak", "leaking", "repair", "damage", "damaged", "broken", "fix", "water"],
      text: "A visible roof concern may have more than one cause. Not every leak can be fixed with a small repair. The source and extent of the problem need to be evaluated before defining a repair.",
      links: [
        { label: "Roof Repair", url: url("roof-repair") },
        { label: "Schedule an Inspection", url: url("contact"), primary: true }
      ],
      options: ["faq-repair-replace", "menu"]
    },
    {
      id: "faq-repair-replace",
      keywords: ["replace", "replacement", "new roof", "reroof", "repair or replace", "entire roof"],
      text: "The roof condition and extent of the issue help determine which options should be considered. An assessment helps establish whether replacement should be considered.",
      links: [
        { label: "Roof Replacement", url: url("roof-replacement") },
        { label: "Roof Repair", url: url("roof-repair") }
      ],
      options: ["estimate", "menu"]
    },
    {
      id: "maintenance",
      keywords: ["maintenance", "maintain", "inspection", "inspect", "how often"],
      text: "Maintenance needs vary by roof system, condition and exposure. We discuss a suitable approach according to the system and property.",
      links: [{ label: "Roof Maintenance", url: url("roof-maintenance") }],
      options: ["estimate", "menu"]
    },
    {
      id: "gutters",
      keywords: ["gutter", "gutters", "drainage", "downspout"],
      text: "Gutters help direct water away from the roof and surrounding areas. Tell us about your gutter concerns when requesting an estimate so we can discuss the relevant scope.",
      links: [{ label: "Gutter Services", url: url("gutters") }],
      options: ["estimate", "menu"]
    },
    {
      id: "areas",
      keywords: ["area", "areas", "location", "where", "city", "zip", "bay area", "serve", "near me", "san francisco", "san jose", "oakland", "marin", "sonoma", "napa"],
      text: "We work with residential and commercial clients across the Bay Area. Share your city or ZIP code when requesting an estimate so we can confirm availability for your property.",
      links: [
        { label: "Service Areas", url: url("service-areas") },
        { label: "Check Project Availability", url: url("contact"), primary: true }
      ],
      options: ["menu"]
    },
    {
      id: "process",
      keywords: ["process", "steps", "what to expect", "how does it work", "timeline", "schedule", "cleanup", "clean up"],
      text: "Our process: 1) Listen & Assess, 2) Explain the Options, 3) Coordinate the Work, 4) Protect & Execute, 5) Complete & Clean Up. We believe you should understand what is happening on your property and what comes next.",
      links: [{ label: "Our Process", url: url("our-process") }],
      options: ["estimate", "menu"]
    },
    {
      id: "faq",
      keywords: ["question", "questions", "faq", "faqs"],
      text: "Here are some common questions. Pick one:",
      options: ["faq-both", "faq-estimate", "faq-repair-replace", "faq-materials", "faq-permits", "menu"]
    },
    {
      id: "faq-both",
      keywords: ["both", "commercial and residential"],
      text: "Yes. We discuss roofing needs for both property types. Contact us with the details of your project.",
      options: ["commercial", "residential", "faq"]
    },
    {
      id: "faq-materials",
      keywords: ["explain", "choose material", "which material", "know which material"],
      text: "Yes. Our approach includes discussing material options and the proposed scope so you understand the work. You don’t need to know which material you want. Start by telling us about your property and roofing concerns.",
      options: ["systems", "faq"]
    },
    {
      id: "faq-permits",
      keywords: ["permit", "permits", "city approval"],
      text: "Applicable permit requirements and responsibilities are discussed as part of project coordination.",
      options: ["process", "faq"]
    },
    {
      id: "faq-estimate",
      keywords: ["estimate", "quote", "bid", "proposal"],
      text: "Share your contact information, property location and roofing concerns through our inspection form. Our team will review your request and discuss the next steps with you.",
      links: [{ label: "Schedule an Inspection", url: url("contact"), primary: true }],
      options: ["menu"]
    },
    {
      // Precios: el brief prohíbe publicar precios o rangos.
      id: "price",
      keywords: ["price", "prices", "cost", "costs", "how much", "expensive", "cheap", "budget", "pricing", "financing"],
      text: "Every roof is different: cost depends on the roof condition, the materials and the scope of work, so we don’t provide prices online. Share your project details and our team will review your request.",
      links: [{ label: "Schedule an Inspection", url: url("contact"), primary: true }],
      options: ["process", "menu"]
    },
    {
      // Garantías y urgencias: no prometer nada no documentado.
      id: "warranty",
      keywords: ["warranty", "warranties", "guarantee", "guaranteed", "certified", "certification"],
      text: "Those details depend on the project and should come directly from our team. Ask about them when you request an estimate and we’ll discuss them with you.",
      links: [{ label: "Schedule an Inspection", url: url("contact"), primary: true }],
      options: ["menu"]
    },
    {
      id: "urgent",
      keywords: ["emergency", "urgent", "asap", "today", "right now", "24/7", "storm"],
      text: phone
        ? `Please describe the issue in our estimate form so our team can review it, or call us at ${phone}.`
        : "Please describe the issue in our estimate form so our team can review it and follow up with you.",
      links: [...callLinks.slice(0, 1), { label: "Schedule an Inspection", url: url("contact"), primary: true }],
      options: ["faq-repair-replace", "menu"]
    },
    {
      id: "contact",
      keywords: ["contact", "talk", "human", "person", "call", "phone", "email", "someone", "agent", "representative", "whatsapp", "text", "message"],
      text: phones.length
        ? `You can call our team${contact.hours ? ` (${contact.hours})` : ""}, message us${contact.email ? ` or email ${contact.email}` : ""}, or send your project details through the estimate form.`
        : "You can reach our team through the inspection form. We’ll review your request and follow up using the contact details you provide.",
      links: [...callLinks, ...whatsappLink, { label: "Schedule an Inspection", url: url("contact"), primary: true }],
      options: ["hours", "menu"]
    },
    {
      id: "hours",
      keywords: ["hours", "open", "opening", "office hours", "business hours", "when are you open", "saturday", "sunday", "weekend", "closed"],
      text: contact.hours
        ? `Our office hours are ${contact.hours}. You can send your project details through the estimate form at any time and our team will follow up.`
        : "You can send your project details through the estimate form at any time and our team will follow up.",
      links: [...callLinks.slice(0, 1), { label: "Schedule an Inspection", url: url("contact"), primary: true }],
      options: ["contact", "menu"]
    },
    {
      // Solo el número de licencia publicado; seguros y garantías se confirman con el equipo (brief).
      id: "license",
      keywords: ["license", "licensed", "licence", "cslb", "bonded", "insured", "insurance"],
      text: contact.license
        ? `Yes. Our license: ${contact.license}. Insurance details depend on the project and should come directly from our team — ask about them when you request an estimate.`
        : "License and insurance details should come directly from our team. Ask about them when you request an estimate.",
      links: [{ label: "Schedule an Inspection", url: url("contact"), primary: true }],
      options: ["contact", "menu"]
    },
    {
      id: "estimate",
      keywords: [],
      text: "Tell us about your property and roofing needs in our estimate form. Is this a residential or commercial project?",
      links: [
        { label: "Residential Project", url: url("contact", "?type=residential"), primary: true },
        { label: "Commercial Project", url: url("contact", "?type=commercial"), primary: true }
      ],
      options: ["menu"]
    },
    {
      id: "about",
      keywords: ["about", "who are you", "company", "story", "owner", "founder", "experience"],
      text: "Pacific Coastline Roofing is built on experience and defined by integrity. Our story began with years of roofing work and a business that grew one project and one relationship at a time.",
      links: [{ label: "About PCR", url: url("about") }],
      options: ["process", "menu"]
    },
    {
      id: "thanks",
      keywords: ["thanks", "thank you", "great", "perfect", "ok", "okay", "bye"],
      text: "You’re welcome. If you have another question, I’m here.",
      options: MAIN_OPTIONS
    }
  ]
}

// Respuesta cuando no se entiende el texto
export const FALLBACK = {
  id: "fallback",
  text: "I’m not sure I understood. I can help with our services, roofing materials, common questions, or requesting an estimate. For anything specific to your project, our team can help through the estimate form.",
  options: MAIN_OPTIONS
}

// Elige el intent con más coincidencias de palabras clave
export function matchIntent(input, intents) {
  const text = ` ${input.toLowerCase().replace(/[^\w\s/'-]/g, " ").replace(/\s+/g, " ")} `
  let best = null
  let bestScore = 0

  intents.forEach(intent => {
    const score = intent.keywords.reduce((sum, kw) => {
      if (!text.includes(` ${kw} `) && !(kw.includes(" ") && text.includes(kw))) return sum
      return sum + kw.split(" ").length // las frases pesan más que palabras sueltas
    }, 0)
    if (score > bestScore) {
      best = intent
      bestScore = score
    }
  })

  return best || FALLBACK
}
