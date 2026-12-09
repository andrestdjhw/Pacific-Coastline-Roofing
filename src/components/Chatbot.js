import { useEffect, useMemo, useRef, useState } from "react"
import { buildIntents, matchIntent, OPTION_LABELS } from "./chatbot/intents"
import SocialDock from "./SocialDock"

// Asistente guiado (sin IA): responde solo con copy aprobado del brief y enlaza a las páginas del sitio.
// No guarda conversaciones ni datos personales.

const prefersReducedMotion = () => window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches

function ChatIcon({ className }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className={className}>
      <path strokeLinecap="round" strokeLinejoin="round" d="M8 10h8M8 14h5m-9 6 3-3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v13Z" />
    </svg>
  )
}

function CloseIcon({ className }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className={className}>
      <path strokeLinecap="round" d="M6 6l12 12M18 6L6 18" />
    </svg>
  )
}

// Avatar del asistente: monograma PCR oficial (window.pcrSite.logoMonogram) sobre Deep Pacific.
function Avatar() {
  const src = window.pcrSite && window.pcrSite.logoMonogram
  return (
    <span className="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-ink text-xs font-bold text-fog" aria-hidden="true">
      {src ? <span className="pcr-mask aspect-[300/119] w-6" style={{ "--src": `url("${src}")` }} /> : "PCR"}
    </span>
  )
}

function BotMessage({ message }) {
  return (
    <div className="animate-hero-in flex items-end gap-2">
      <Avatar />
      <div className="max-w-[85%] space-y-3 rounded-2xl rounded-bl-md bg-surface px-4 py-3 text-sm leading-relaxed text-ink">
        <p>{message.text}</p>
        {message.links && message.links.length > 0 && (
          <div className="flex flex-col gap-2">
            {message.links.map(link => (
              <a
                key={link.url + link.label}
                href={link.url}
                {...(link.external ? { target: "_blank", rel: "noopener noreferrer" } : {})}
                className={`group flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-sm font-semibold transition-colors ${
                  link.primary ? "bg-accent text-white hover:bg-accent-hover" : "bg-white text-ink ring-1 ring-line hover:ring-ink"
                }`}
              >
                <span>
                  {link.label}
                  {link.external && <span className="sr-only"> (opens in a new tab)</span>}
                </span>
                <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" className="h-4 w-4 shrink-0 transition-transform group-hover:translate-x-0.5">
                  <path fillRule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.64l-3.72-3.72a.75.75 0 1 1 1.06-1.06l5 5a.75.75 0 0 1 0 1.06l-5 5a.75.75 0 1 1-1.06-1.06l3.72-3.72H3.75A.75.75 0 0 1 3 10Z" clipRule="evenodd" />
                </svg>
              </a>
            ))}
          </div>
        )}
      </div>
    </div>
  )
}

function UserMessage({ message }) {
  return (
    <div className="animate-hero-in flex justify-end">
      <p className="max-w-[85%] rounded-2xl rounded-br-md bg-ink px-4 py-3 text-sm leading-relaxed text-white">{message.text}</p>
    </div>
  )
}

function Typing() {
  return (
    <div className="flex items-end gap-2" aria-hidden="true">
      <Avatar />
      <div className="flex gap-1 rounded-2xl rounded-bl-md bg-surface px-4 py-4">
        {[0, 150, 300].map(delay => (
          <span key={delay} className="h-2 w-2 animate-bounce rounded-full bg-ink-muted" style={{ animationDelay: `${delay}ms` }} />
        ))}
      </div>
    </div>
  )
}

function PhoneIcon({ className }) {
  return (
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className={className}>
      <path strokeLinejoin="round" d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z" />
    </svg>
  )
}

export default function Chatbot({ site }) {
  const intents = useMemo(() => buildIntents(site), [site])
  const byId = useMemo(() => Object.fromEntries(intents.map(i => [i.id, i])), [intents])

  const [open, setOpen] = useState(false)
  const [messages, setMessages] = useState([])
  const [options, setOptions] = useState([])
  const [typing, setTyping] = useState(false)
  const [input, setInput] = useState("")
  const [showTeaser, setShowTeaser] = useState(false)

  const logRef = useRef(null)
  const inputRef = useRef(null)
  const launcherRef = useRef(null)
  const timerRef = useRef(null)

  // Posición de los botones flotantes:
  // - lift: px que suben para no tapar la cinta de credenciales del hero, la franja de cierre de las capas… ([data-pcr-dock]) mientras está en pantalla.
  // - pastHero: el botón de llamada aparece cuando el primer bloque de la página ya salió del viewport.
  const [lift, setLift] = useState(0)
  const [pastHero, setPastHero] = useState(false)
  useEffect(() => {
    const docks = [...document.querySelectorAll("[data-pcr-dock]")]
    const hero = document.querySelector("#main > :first-child")
    let frame = 0
    const update = () => {
      frame = 0
      const vh = window.innerHeight
      // Distancia base de los botones al borde inferior (bottom-24 en móvil por la barra fija, bottom-6 desde sm).
      const base = window.innerWidth >= 640 ? 24 : 96
      setLift(docks.reduce((max, dock) => {
        const r = dock.getBoundingClientRect()
        // Solo cuenta si la franja llega a la zona inferior donde están los botones (últimos ~110 px).
        return r.bottom > vh - 110 && r.top < vh ? Math.max(max, Math.round(Math.max(0, Math.min(vh - r.top - base + 16, vh * 0.4)))) : max
      }, 0))
      if (hero) setPastHero(hero.getBoundingClientRect().bottom < 80)
    }
    const onScroll = () => { if (!frame) frame = requestAnimationFrame(update) }
    update()
    window.addEventListener("scroll", onScroll, { passive: true })
    window.addEventListener("resize", onScroll)
    return () => {
      window.removeEventListener("scroll", onScroll)
      window.removeEventListener("resize", onScroll)
      cancelAnimationFrame(frame)
    }
  }, [])
  const phone = site && site.contact && site.contact.phone

  // Mensaje de bienvenida al abrir por primera vez
  useEffect(() => {
    if (open && messages.length === 0) reply(byId.greeting)
    if (open) {
      setShowTeaser(false)
      setTimeout(() => inputRef.current && inputRef.current.focus(), 50)
    }
  }, [open])

  // Burbuja de invitación tras unos segundos (una vez por sesión)
  useEffect(() => {
    if (sessionStorage.getItem("pcr-chat-teaser")) return
    let t
    const show = () => {
      // Si el modal de bienvenida está abierto, la burbuja espera a que se cierre (src/scripts/welcome.js)
      if (document.documentElement.classList.contains("pcr-welcome-open")) {
        window.addEventListener("pcr:welcome-closed", () => { t = setTimeout(show, 2500) }, { once: true })
        return
      }
      setShowTeaser(true)
      sessionStorage.setItem("pcr-chat-teaser", "1")
    }
    t = setTimeout(show, 6000)
    return () => clearTimeout(t)
  }, [])

  // Móvil (auditoría de Eunice 2026-12-07, punto 21): el botón del chat vive en la barra fija de Navbar.js,
  // que abre y cierra con "pcr:toggle-chat"; aquí se avisa el estado para su aria-expanded.
  useEffect(() => {
    const toggle = () => setOpen(o => !o)
    window.addEventListener("pcr:toggle-chat", toggle)
    return () => window.removeEventListener("pcr:toggle-chat", toggle)
  }, [])
  useEffect(() => {
    window.dispatchEvent(new CustomEvent("pcr:chat-state", { detail: { open } }))
  }, [open])

  // Escape cierra y devuelve el foco al botón
  useEffect(() => {
    function onKey(e) {
      if (e.key === "Escape" && open) {
        setOpen(false)
        launcherRef.current && launcherRef.current.focus()
      }
    }
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [open])

  // Scroll al último mensaje
  useEffect(() => {
    if (logRef.current) logRef.current.scrollTop = logRef.current.scrollHeight
  }, [messages, typing])

  useEffect(() => () => clearTimeout(timerRef.current), [])

  function reply(intent) {
    setOptions([])
    setTyping(true)
    clearTimeout(timerRef.current)
    timerRef.current = setTimeout(
      () => {
        setTyping(false)
        setMessages(prev => [...prev, { from: "bot", text: intent.text, links: intent.links }])
        setOptions(intent.options || [])
      },
      prefersReducedMotion() ? 0 : 650
    )
  }

  function choose(optionId) {
    const intent = optionId === "menu" ? { ...byId.greeting, text: "What else can I help you with?" } : byId[optionId]
    if (!intent) return
    setMessages(prev => [...prev, { from: "user", text: OPTION_LABELS[optionId] || optionId }])
    reply(intent)
  }

  function onSubmit(e) {
    e.preventDefault()
    const text = input.trim()
    if (!text) return
    setInput("")
    setMessages(prev => [...prev, { from: "user", text }])
    reply(matchIntent(text, intents))
  }

  return (
    <>
    {/* Ubicación y redes: barra fija a la izquierda, siempre visible desde md (SocialDock.js) */}
    <SocialDock site={site} />
    <div
      className="fixed bottom-24 right-4 z-[60] flex flex-col items-end gap-3 transition-transform duration-300 ease-out sm:bottom-6 sm:right-6"
      style={{ transform: lift ? `translateY(-${lift}px)` : undefined }}
    >
      {/* Panel */}
      {open && (
        <div
          role="dialog"
          aria-modal="false"
          aria-labelledby="pcr-chat-title"
          className="animate-dropdown flex h-[min(36rem,calc(100vh-9rem))] w-[calc(100vw-2rem)] origin-bottom-right flex-col overflow-hidden rounded-3xl bg-white shadow-2xl shadow-ink/25 ring-1 ring-line sm:w-[24rem]"
        >
          <div className="flex items-center gap-3 bg-ink px-5 py-4 text-white">
            <span className="relative flex h-10 w-10 items-center justify-center rounded-sm bg-accent" aria-hidden="true">
              <ChatIcon className="h-5 w-5" />
            </span>
            <div className="flex-1">
              <h2 id="pcr-chat-title" className="font-display font-bold leading-tight">PCR Assistant</h2>
              <p className="text-xs text-white/60">Automated answers · No personal data stored</p>
            </div>
            <button
              type="button"
              onClick={() => {
                setOpen(false)
                launcherRef.current && launcherRef.current.focus()
              }}
              className="flex h-9 w-9 items-center justify-center rounded-sm text-white/80 hover:bg-white/10 hover:text-white"
            >
              <span className="sr-only">Close chat</span>
              <CloseIcon className="h-5 w-5" />
            </button>
          </div>

          <div ref={logRef} role="log" aria-live="polite" className="flex-1 space-y-4 overflow-y-auto px-4 py-5">
            {messages.map((m, i) => (m.from === "bot" ? <BotMessage key={i} message={m} /> : <UserMessage key={i} message={m} />))}
            {typing && <Typing />}
            {!typing && options.length > 0 && (
              <div className="animate-hero-in flex flex-wrap gap-2 pl-10">
                {options.map(id => (
                  <button
                    key={id}
                    type="button"
                    onClick={() => choose(id)}
                    className="rounded-sm bg-white px-3.5 py-2 text-xs font-semibold text-ink ring-1 ring-line transition-colors hover:bg-accent-soft hover:text-accent hover:ring-accent"
                  >
                    {OPTION_LABELS[id] || id}
                  </button>
                ))}
              </div>
            )}
          </div>

          <form onSubmit={onSubmit} className="flex items-center gap-2 border-t border-line p-3">
            <label htmlFor="pcr-chat-input" className="sr-only">Type your question</label>
            <input
              ref={inputRef}
              id="pcr-chat-input"
              type="text"
              autoComplete="off"
              maxLength={200}
              value={input}
              onChange={e => setInput(e.target.value)}
              placeholder="Type your question…"
              className="flex-1 rounded-sm bg-surface px-4 py-2.5 text-sm text-ink ring-1 ring-inset ring-line placeholder:text-ink-muted/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent"
            />
            <button type="submit" disabled={!input.trim()} className="flex h-10 w-10 shrink-0 items-center justify-center rounded-sm bg-accent text-white transition-colors hover:bg-accent-hover disabled:opacity-40">
              <span className="sr-only">Send</span>
              <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" className="h-4 w-4">
                <path d="M3.1 2.3a.75.75 0 0 0-.98.95l2.04 6H11a.75.75 0 0 1 0 1.5H4.16l-2.04 6a.75.75 0 0 0 .98.95l15-7a.75.75 0 0 0 0-1.36l-15-7Z" />
              </svg>
            </button>
          </form>
        </div>
      )}

      {/* Invitación */}
      {showTeaser && !open && (
        <button
          type="button"
          onClick={() => setOpen(true)}
          className="animate-hero-in hidden max-w-60 rounded-2xl rounded-br-md bg-white px-4 py-3 text-left text-sm font-medium text-ink shadow-xl shadow-ink/15 ring-1 ring-line sm:block"
        >
          Have a question about your roof? I can help you find the right page.
        </button>
      )}

      {/* Móvil: ya no flota nada sobre el contenido (auditoría, punto 21). Ubicación y redes están en la barra
          superior y el chat se abre desde la barra fija inferior. SocialToggle queda en SocialDock.js por si se retoma. */}

      <div className="flex items-center gap-3">
      {/* Llamada flotante: solo después del hero y en sm+ (en móvil ya existe la barra inferior con "Call") */}
      {phone && !open && (
        <a
          href={`tel:+1${phone.replace(/\D/g, "")}`}
          aria-hidden={!pastHero}
          tabIndex={pastHero ? undefined : -1}
          className={`hidden h-14 items-center gap-3 bg-ink px-5 font-mono text-sm text-fog shadow-lg shadow-ink/20 ring-1 ring-fog/20 transition-all duration-300 hover:bg-ink/90 sm:flex ${pastHero ? "translate-y-0 opacity-100" : "pointer-events-none translate-y-3 opacity-0"}`}
        >
          <PhoneIcon className="h-5 w-5 text-bridge" />
          <span className="sr-only">Call </span>
          <span>{phone}</span>
        </a>
      )}

      {/* Botón flotante */}
      <button
        ref={launcherRef}
        type="button"
        aria-expanded={open}
        onClick={() => setOpen(!open)}
        className="group relative hidden h-14 w-14 items-center justify-center rounded-sm bg-accent text-white shadow-lg shadow-ink/20 transition-all duration-300 hover:scale-105 hover:bg-accent-hover sm:flex"
      >
        <span className="sr-only">{open ? "Close chat" : "Open chat assistant"}</span>
        {!open && showTeaser && <span className="absolute inset-0 animate-ping rounded-sm bg-accent opacity-20 motion-reduce:hidden" aria-hidden="true" />}
        {open ? <CloseIcon className="h-6 w-6" /> : <ChatIcon className="h-6 w-6" />}
      </button>
      </div>
    </div>
    </>
  )
}
