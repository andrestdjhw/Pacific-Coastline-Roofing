/*
  Movimiento inspirado en lauraelenamartinez.com, reescrito sin GSAP:
  1. Titulares que suben palabra por palabra desde una máscara (H1 de los heroes y H2 de main).
  2. Fotos que entran con cortina (clip-path) y se des-zoomean 1.12 → 1 mientras se hace scroll.
  3. Inclinación 3D leve al pasar el cursor sobre tarjetas [data-tilt].
  4. Foco de luz que sigue al cursor dentro de tarjetas [data-spot].
  5. Fondo del hero que se desplaza con el cursor y un brillo que lo sigue.
  Nada de esto corre con prefers-reduced-motion. Los efectos de cursor solo con ratón (hover + pointer fine).
  Descartados a propósito: contadores animados (prohibidos en CLAUDE_PCR §8) y smooth scroll (Lenis).
*/
const reduced = () => window.matchMedia("(prefers-reduced-motion: reduce)").matches
const finePointer = () => window.matchMedia("(hover: hover) and (pointer: fine)").matches

// 1. Titulares por palabras ---------------------------------------------------
function splitHeading(h) {
  const text = h.textContent.trim().replace(/\s+/g, " ")
  if (!text) return []
  const words = []
  const walker = document.createTreeWalker(h, NodeFilter.SHOW_TEXT)
  const nodes = []
  while (walker.nextNode()) nodes.push(walker.currentNode)
  nodes.forEach(node => {
    const frag = document.createDocumentFragment()
    node.textContent.split(/(\s+)/).forEach(part => {
      if (!part) return
      if (/^\s+$/.test(part)) return frag.append(" ")
      const outer = document.createElement("span")
      outer.className = "pcr-w"
      outer.setAttribute("aria-hidden", "true")
      const inner = document.createElement("span")
      inner.className = "pcr-w__i"
      inner.textContent = part
      outer.append(inner)
      frag.append(outer)
      words.push(inner)
    })
    node.replaceWith(frag)
  })
  // El texto completo queda en aria-label (las palabras visuales van aria-hidden) sin duplicar el contenido.
  h.setAttribute("aria-label", text)
  words.forEach((w, i) => w.style.setProperty("--i", i))
  h.classList.add("pcr-split")
  h.classList.remove("animate-hero-in")
  return words
}

function initSplitHeadings() {
  const heroTitles = [...document.querySelectorAll("main > section:first-child h1:not([data-hero-title])")] // el del home lo anima GSAP
  const titles = [...document.querySelectorAll("main h2")].filter(
    h => !h.closest("[data-pcr-pop], form, [data-no-split]") && !h.querySelector("a, button, img, svg")
  )
  heroTitles.forEach(h => {
    splitHeading(h)
    requestAnimationFrame(() => setTimeout(() => h.classList.add("is-split-in"), 150))
  })
  if (!("IntersectionObserver" in window)) return
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return
      e.target.classList.add("is-split-in")
      io.unobserve(e.target)
    })
  }, { rootMargin: "0px 0px -12% 0px" })
  titles.forEach(h => {
    splitHeading(h)
    io.observe(h)
  })
}

// 2. Fotos: cortina + des-zoom con scroll -------------------------------------
function clipsOverflow(el) {
  for (let n = el.parentElement, i = 0; n && i < 3; n = n.parentElement, i++) {
    const s = getComputedStyle(n)
    if (/(hidden|clip)/.test(s.overflow + s.overflowX + s.overflowY)) return true
  }
  return false
}

function initPhotos() {
  const first = document.querySelector("main > section:first-child")
  const imgs = [...document.querySelectorAll("main img.object-cover")].filter(
    img => !(first && first.contains(img)) && !img.closest("[data-stage-photo], [data-no-motion]") && clipsOverflow(img)
  )
  if (!imgs.length || !("IntersectionObserver" in window)) return

  // Se observa el contenedor: la foto oculta por clip-path no cuenta como visible para IntersectionObserver.
  const active = new Set()
  const byBox = new Map()
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      const img = byBox.get(e.target)
      if (e.isIntersecting) {
        img.classList.add("is-in")
        active.add(img)
      } else active.delete(img)
    })
    schedule()
  }, { rootMargin: "0px 0px -8% 0px" })

  imgs.forEach(img => {
    img.classList.add("pcr-pz")
    const box = img.parentElement || img
    byBox.set(box, img)
    io.observe(box)
  })

  let ticking = false
  function update() {
    ticking = false
    const vh = window.innerHeight
    active.forEach(img => {
      const r = (img.parentElement || img).getBoundingClientRect()
      // De "arriba de la foto toca el fondo" a "abajo de la foto al 30 % del viewport".
      const p = Math.min(1, Math.max(0, (vh - r.top) / (r.height + vh * 0.7)))
      img.style.setProperty("--pz", (1.12 - 0.12 * p).toFixed(4))
    })
  }
  function schedule() {
    if (!ticking) {
      ticking = true
      requestAnimationFrame(update)
    }
  }
  window.addEventListener("scroll", schedule, { passive: true })
  window.addEventListener("resize", schedule)
}

// 3. Inclinación 3D -----------------------------------------------------------
function initTilt() {
  document.querySelectorAll("[data-tilt]").forEach(card => {
    let raf = 0
    card.addEventListener("pointermove", ev => {
      if (raf) return
      raf = requestAnimationFrame(() => {
        raf = 0
        const r = card.getBoundingClientRect()
        const x = (ev.clientX - r.left) / r.width - 0.5
        const y = (ev.clientY - r.top) / r.height - 0.5
        card.style.transition = "transform .6s cubic-bezier(.16,1,.3,1)"
        card.style.transform = `perspective(900px) rotateY(${(x * 6).toFixed(2)}deg) rotateX(${(-y * 6).toFixed(2)}deg) translateY(-6px)`
      })
    })
    card.addEventListener("pointerleave", () => {
      card.style.transition = "transform .9s cubic-bezier(.34,1.56,.64,1)"
      card.style.transform = ""
    })
  })
}

// 4. Foco de luz que sigue al cursor -------------------------------------------
function initSpot() {
  document.querySelectorAll("[data-spot]").forEach(card => {
    card.addEventListener("pointermove", ev => {
      const r = card.getBoundingClientRect()
      card.style.setProperty("--mx", `${ev.clientX - r.left}px`)
      card.style.setProperty("--my", `${ev.clientY - r.top}px`)
      card.classList.add("is-spot")
    })
    card.addEventListener("pointerleave", () => card.classList.remove("is-spot"))
  })
}

// 5. Hero: fondo con desplazamiento y brillo que siguen al cursor ----------------
function initHeroPointer() {
  document.querySelectorAll("[data-hero-pointer]").forEach(hero => {
    const bg = hero.querySelector("[data-hero-bg]")
    const target = { x: 0.72, y: 0.4 }
    const cur = { ...target }
    let raf = 0
    function tick() {
      cur.x += (target.x - cur.x) * 0.06
      cur.y += (target.y - cur.y) * 0.06
      hero.style.setProperty("--gx", `${(cur.x * 100).toFixed(2)}%`)
      hero.style.setProperty("--gy", `${(cur.y * 100).toFixed(2)}%`)
      if (bg) bg.style.translate = `${((0.5 - cur.x) * 20).toFixed(2)}px ${((0.5 - cur.y) * 12).toFixed(2)}px`
      raf = Math.abs(target.x - cur.x) + Math.abs(target.y - cur.y) > 0.001 ? requestAnimationFrame(tick) : 0
    }
    const kick = () => { if (!raf) raf = requestAnimationFrame(tick) }
    hero.addEventListener("pointermove", ev => {
      const r = hero.getBoundingClientRect()
      target.x = (ev.clientX - r.left) / r.width
      target.y = (ev.clientY - r.top) / r.height
      hero.classList.add("is-glow")
      kick()
    })
    hero.addEventListener("pointerleave", () => {
      target.x = 0.72
      target.y = 0.4
      hero.classList.remove("is-glow")
      kick()
    })
  })
}

export default function initMotion() {
  if (reduced()) return
  document.documentElement.classList.add("pcr-motion")
  initSplitHeadings()
  initPhotos()
  if (finePointer()) {
    initTilt()
    initSpot()
    initHeroPointer()
  }
}
