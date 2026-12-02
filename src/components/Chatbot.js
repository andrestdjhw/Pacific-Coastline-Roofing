import { useEffect, useMemo, useRef, useState } from "react"
import { buildIntents, matchIntent, OPTION_LABELS } from "./chatbot/intents"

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

function BotMessage({ message }) {
  return (
    <div className="animate-hero-in flex items-end gap-2">
      <span className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink text-xs font-bold text-white" aria-hidden="true">
        PCR
      </span>
      <div className="max-w-[85%] space-y-3 rounded-2xl rounded-bl-md bg-surface px-4 py-3 text-sm leading-relaxed text-ink">
        <p>{message.text}</p>
        {message.links && message.links.length > 0 && (
          <div className="flex flex-col gap-2">
            {message.links.map(link => (
              <a
                key={link.url + link.label}
                href={link.url}
                className={`group flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-sm font-semibold transition-colors ${
                  link.primary ? "bg-accent text-white hover:bg-accent-hover" : "bg-white text-ink ring-1 ring-line hover:ring-ink"
                }`}
              >
                {link.label}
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
      <span className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink text-xs font-bold text-white">PCR</span>
      <div className="flex gap-1 rounded-2xl rounded-bl-md bg-surface px-4 py-4">
        {[0, 150, 300].map(delay => (
          <span key={delay} className="h-2 w-2 animate-bounce rounded-full bg-ink-muted" style={{ animationDelay: `${delay}ms` }} />
        ))}
      </div>
    </div>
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
    const t = setTimeout(() => {
      setShowTeaser(true)
      sessionStorage.setItem("pcr-chat-teaser", "1")
    }, 6000)
    return () => clearTimeout(t)
  }, [])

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
    const intent = optionId === "menu" ? { ...byId.greeting, text: "Sure! What else can I help you with?" } : byId[optionId]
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
    <div className="fixed bottom-24 right-4 z-[60] flex flex-col items-end gap-3 sm:bottom-6 sm:right-6">
      {/* Panel */}
      {open && (
        <div
          role="dialog"
          aria-modal="false"
          aria-labelledby="pcr-chat-title"
          className="animate-dropdown flex h-[min(36rem,calc(100vh-9rem))] w-[calc(100vw-2rem)] origin-bottom-right flex-col overflow-hidden rounded-3xl bg-white shadow-2xl shadow-ink/25 ring-1 ring-line sm:w-[24rem]"
        >
          <div className="flex items-center gap-3 bg-ink px-5 py-4 text-white">
            <span className="relative flex h-10 w-10 items-center justify-center rounded-full bg-accent" aria-hidden="true">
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
              className="flex h-9 w-9 items-center justify-center rounded-full text-white/80 hover:bg-white/10 hover:text-white"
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
                    className="rounded-full bg-white px-3.5 py-2 text-xs font-semibold text-ink ring-1 ring-line transition-colors hover:bg-accent-soft hover:text-accent hover:ring-accent"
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
              className="flex-1 rounded-full bg-surface px-4 py-2.5 text-sm text-ink ring-1 ring-inset ring-line placeholder:text-ink-muted/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent"
            />
            <button type="submit" disabled={!input.trim()} className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent text-white transition-colors hover:bg-accent-hover disabled:opacity-40">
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
          className="animate-hero-in max-w-60 rounded-2xl rounded-br-md bg-white px-4 py-3 text-left text-sm font-medium text-ink shadow-xl shadow-ink/15 ring-1 ring-line"
        >
          Have a question about your roof? I can help you find the right page.
        </button>
      )}

      {/* Botón flotante */}
      <button
        ref={launcherRef}
        type="button"
        aria-expanded={open}
        onClick={() => setOpen(!open)}
        className="group relative flex h-14 w-14 items-center justify-center rounded-full bg-accent text-white shadow-xl shadow-accent/30 transition-all duration-300 hover:scale-105 hover:bg-accent-hover"
      >
        <span className="sr-only">{open ? "Close chat" : "Open chat assistant"}</span>
        {!open && showTeaser && <span className="absolute inset-0 animate-ping rounded-full bg-accent opacity-20 motion-reduce:hidden" aria-hidden="true" />}
        {open ? <CloseIcon className="h-6 w-6" /> : <ChatIcon className="h-6 w-6" />}
      </button>
    </div>
  )
}
