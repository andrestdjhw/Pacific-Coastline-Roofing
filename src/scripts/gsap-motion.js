/*
  Animaciones con GSAP (ScrollTrigger, SplitText, DrawSVG).
  Brief (CLAUDE_PCR.md): movimiento sereno; el corte del techo es la única animación protagonista.
  - initHeroGsap: entrada coordinada del hero del home y salida suave al hacer scroll.
  - initLayersGsap: el corte del techo se construye pieza a pieza ligado al scroll (escritorio).
  - initFaqGsap / initStatementGsap: FAQ con pregunta activa y párrafos grandes que se encienden al bajar.
  Con prefers-reduced-motion no corre nada: quedan los estados finales del CSS.
*/
import { gsap } from "gsap"
import { ScrollTrigger } from "gsap/ScrollTrigger"
import { SplitText } from "gsap/SplitText"
import { DrawSVGPlugin } from "gsap/DrawSVGPlugin"

gsap.registerPlugin(ScrollTrigger, SplitText, DrawSVGPlugin)

const MOTION = "(prefers-reduced-motion: no-preference)"

// ---------------------------------------------------------------------------
// Hero del home (template-parts/home-hero.php)
// ---------------------------------------------------------------------------
function initHeroGsap(mm) {
  const hero = document.querySelector("[data-hero-gsap]")
  if (!hero) return

  mm.add(MOTION, () => {
    const photo = hero.querySelector(".pcr-hero-photo")
    const title = hero.querySelector("[data-hero-title]")
    const [eyebrow, body] = hero.querySelectorAll("p[data-hero-in]")
    const ctas = hero.querySelector("[data-hero-ctas]")
    const promises = hero.querySelector("[data-hero-promises]")
    const license = [...hero.querySelectorAll("p[data-hero-in]")].pop()
    const marquee = hero.querySelector("[data-hero-marquee]")
    const column = title && title.parentElement
    // Tarjeta-formulario: GSAP la toma de pop.js (quita data-pcr-pop antes de que pop.js la busque).
    const card = hero.querySelector("[data-pcr-pop]")
    if (card) card.removeAttribute("data-pcr-pop")

    // GSAP toma el control: fuera las animaciones CSS de entrada (si no, el CSS pisa los estilos en línea).
    hero.querySelectorAll(".animate-hero-in, .animate-hero-zoom").forEach(el => el.classList.remove("animate-hero-in", "animate-hero-zoom"))
    hero.classList.add("is-gsap")

    const split = title && SplitText.create(title, { type: "words", mask: "words", aria: "auto" })
    const rules = promises ? promises.querySelectorAll(".pcr-hero-rule") : []
    const promiseText = promises ? promises.querySelectorAll("li > span:not(.pcr-hero-rule)") : []

    const tl = gsap.timeline({ defaults: { ease: "expo.out" } })
    if (photo) tl.fromTo(photo, { scale: 1.18, filter: "brightness(.55)" }, { scale: 1, filter: "brightness(1)", duration: 2.6, ease: "power2.out" }, 0)
    if (eyebrow) tl.fromTo(eyebrow, { clipPath: "inset(0 100% 0 0)" }, { clipPath: "inset(0 0% 0 0)", duration: 1, ease: "power3.inOut", clearProps: "clipPath" }, 0.15)
    if (split) tl.from(split.words, { yPercent: 115, duration: 1.15, stagger: 0.06 }, 0.3)
    if (body) tl.from(body, { y: 28, autoAlpha: 0, duration: 1.1 }, 0.75)
    if (ctas) tl.from(ctas.querySelectorAll("a"), { y: 22, autoAlpha: 0, duration: 0.9, stagger: 0.1 }, 0.9)
    if (rules.length) tl.from(rules, { scaleX: 0, transformOrigin: "0% 50%", duration: 1, ease: "power3.inOut", stagger: 0.14 }, 1.05)
    if (promiseText.length) tl.from(promiseText, { y: 14, autoAlpha: 0, duration: 0.8, stagger: 0.07 }, 1.3)
    if (license) tl.from(license, { autoAlpha: 0, duration: 0.8 }, 1.55)
    if (marquee) tl.from(marquee, { yPercent: 100, duration: 1, ease: "power3.out" }, 1.2)

    // Tarjeta "pop": brota desde abajo comprimida y desenfocada, rebota con un elástico y suelta un destello.
    if (card) {
      const intro = card.querySelectorAll(":scope > span, :scope > h2, :scope > p")
      const mount = card.querySelector("#pcr-inspection-form")
      const fx = document.createElement("div")
      fx.className = "pcr-pop-fx"
      fx.setAttribute("aria-hidden", "true")
      const poof = document.createElement("span")
      poof.className = "pcr-pop-poof"
      fx.appendChild(poof)
      card.parentElement.appendChild(fx)

      gsap.set(card, { transformOrigin: "50% 100%" })
      tl.from(card, { y: 180, scaleX: 0.08, scaleY: 0.25, rotation: -8, filter: "blur(8px)", autoAlpha: 0, duration: 1.4, ease: "elastic.out(1, 0.55)", clearProps: "filter" }, 0.45)
      tl.fromTo(poof, { xPercent: -50, yPercent: -50, scale: 0, autoAlpha: 0.7 }, { scale: 1.8, autoAlpha: 0, duration: 0.9, ease: "power2.out", onComplete: () => fx.remove() }, 0.5)
      tl.from(intro, { y: 18, autoAlpha: 0, duration: 0.7, stagger: 0.06 }, 1.05)
      if (mount) {
        // El formulario lo monta React: los campos se consultan en el momento de animarlos.
        tl.set(mount, { autoAlpha: 0 }, 0)
        tl.add(() => {
          gsap.set(mount, { autoAlpha: 1 })
          const fields = mount.querySelectorAll("form > *")
          if (fields.length) gsap.from(fields, { y: 18, autoAlpha: 0, duration: 0.7, stagger: 0.05, ease: "expo.out" })
        }, 1.2)
      }
    }

    // Salida al hacer scroll: la foto se queda atrás y el texto se aleja (sutil).
    const out = gsap.timeline({ scrollTrigger: { trigger: hero, start: "top top", end: "bottom top", scrub: 0.6 } })
    if (photo) out.to(photo, { yPercent: 8, ease: "none" }, 0)
    if (column) out.to(column, { y: -40, autoAlpha: 0.35, ease: "none" }, 0)

    return () => split && split.revert()
  })
}

// ---------------------------------------------------------------------------
// Corte del techo (template-parts/roof-layers.php): construcción pieza a pieza ligada al scroll.
// layers.js sigue marcando el paso actual (tarjeta activa y etiquetas); aquí se dibuja el corte y cambian las fotos.
// ---------------------------------------------------------------------------
function initLayersGsap(mm) {
  const section = document.querySelector("[data-roof-layers]")
  if (!section) return

  mm.add(`(min-width: 1024px) and ${MOTION}`, () => {
    const steps = section.querySelector("[data-layer-step]")?.parentElement
    const svgRoot = section.querySelector("svg g[transform]")
    const layer = n => section.querySelector(`[data-layer="${n}"]`)
    const photos = [...section.querySelectorAll("[data-stage-photo]")]
    const progress = section.querySelector("[data-layer-progress]")
    if (!steps || !svgRoot) return

    section.classList.add("is-gsap")

    // Fantasma: copia tenue de cada capa en su sitio, así el dibujo nunca queda vacío mientras se construye.
    const ghosts = [1, 2, 3, 4, 5].map(n => {
      const g = layer(n).cloneNode(true)
      g.removeAttribute("data-layer")
      g.setAttribute("class", "pcr-layer-ghost")
      g.setAttribute("aria-hidden", "true")
      layer(1).parentNode.insertBefore(g, layer(1))
      return g
    })

    const tl = gsap.timeline({ defaults: { ease: "power2.out", duration: 1 } })

    // 01 rafters: las vigas suben desde la base, una tras otra.
    tl.from(layer(1).querySelectorAll("rect"), { scaleY: 0, transformOrigin: "50% 100%", stagger: 0.1, duration: 0.6 }, 0)
    // 02 decking: el tablero se extiende sobre las vigas.
    tl.from(layer(2).querySelector("rect"), { scaleX: 0, transformOrigin: "0% 50%" }, 1)
    // 03 underlayment: la membrana se desenrolla.
    tl.from(layer(3).querySelector("rect"), { scaleX: 0, transformOrigin: "0% 50%", ease: "power1.inOut" }, 2)
    // 04 flashing: las piezas metálicas se trazan como una línea.
    tl.from(layer(4).querySelectorAll("path"), { drawSVG: 0, stagger: 0.25, duration: 0.75, ease: "power1.inOut" }, 3)
    // 05 roofing: hiladas de teja y luego los clavos.
    const roofRects = layer(5).querySelectorAll(":scope > rect")
    tl.from(roofRects, { scaleX: 0, transformOrigin: "0% 50%", stagger: 0.25, duration: 0.6 }, 4)
    tl.from(layer(5).querySelectorAll("g rect"), { autoAlpha: 0, y: -6, stagger: 0.015, duration: 0.3 }, 4.5)

    // Fotos: cada capa entra con una cortina de abajo hacia arriba y un des-zoom lento.
    photos.forEach((ph, i) => {
      const img = ph.querySelector("img")
      if (i > 0) tl.fromTo(ph, { clipPath: "inset(100% 0 0 0)" }, { clipPath: "inset(0% 0 0 0)", duration: 0.7, ease: "power3.inOut" }, i - 0.15)
      if (img) tl.fromTo(img, { scale: 1.15 }, { scale: 1, duration: 1.3, ease: "none" }, Math.max(0, i - 0.15))
    })

    if (progress) tl.fromTo(progress, { scaleX: 0 }, { scaleX: 1, ease: "none", duration: tl.duration() }, 0)

    ScrollTrigger.create({
      trigger: steps,
      start: "top 65%",
      end: "bottom 65%",
      scrub: 0.8,
      animation: tl,
    })

    return () => {
      ghosts.forEach(g => g.remove())
      section.classList.remove("is-gsap")
    }
  })
}

// ---------------------------------------------------------------------------
// FAQ (template-parts/faq.php): el título queda fijo (CSS sticky) y, al bajar, se marca la pregunta en curso,
// avanza el contador "01 / 06" y se llena la barra. Solo escritorio y sin reduced motion.
// ---------------------------------------------------------------------------
function initFaqGsap(mm) {
  const sections = document.querySelectorAll("[data-faq]")
  if (!sections.length) return

  mm.add(`(min-width: 768px) and ${MOTION}`, () => {
    const triggers = []
    sections.forEach(section => {
      const list = section.querySelector("[data-faq-list]")
      const items = [...section.querySelectorAll("[data-faq-item]")]
      const current = section.querySelector("[data-faq-current]")
      const bar = section.querySelector("[data-faq-bar]")
      if (!list || items.length < 2) return
      section.classList.add("is-gsap")

      const setActive = i => {
        items.forEach((el, k) => el.classList.toggle("is-active", k === i))
        if (current) current.textContent = String(i + 1).padStart(2, "0")
      }
      setActive(0)

      // Cada pregunta se activa cuando su línea superior cruza el 55 % del viewport.
      items.forEach((el, i) => {
        triggers.push(ScrollTrigger.create({
          trigger: el,
          start: "top 55%",
          end: "bottom 55%",
          onToggle: self => { if (self.isActive) setActive(i) },
        }))
      })
      if (bar) {
        triggers.push(ScrollTrigger.create({
          trigger: list,
          start: "top 55%",
          end: "bottom 55%",
          scrub: 0.4,
          animation: gsap.fromTo(bar, { scaleX: 0 }, { scaleX: 1, ease: "none" }),
        }))
      }
    })
    return () => {
      triggers.forEach(t => t.kill())
      sections.forEach(s => {
        s.classList.remove("is-gsap")
        s.querySelectorAll("[data-faq-item]").forEach(el => el.classList.remove("is-active"))
      })
    }
  })
}

// ---------------------------------------------------------------------------
// Secciones "declaración" (template-parts/section.php sin foto): las palabras del párrafo grande pasan
// de tenues a tinta completa ligadas al scroll, como si se fueran escribiendo. Sin reduced motion.
// ---------------------------------------------------------------------------
function initStatementGsap(mm) {
  const blocks = document.querySelectorAll("[data-statement]")
  if (!blocks.length) return

  mm.add(MOTION, () => {
    const tweens = []
    blocks.forEach(el => {
      const words = el.querySelectorAll("[data-word]")
      if (!words.length) return
      tweens.push(gsap.fromTo(words, { opacity: 0.16 }, {
        opacity: 1,
        ease: "none",
        stagger: 0.08,
        scrollTrigger: { trigger: el, start: "top 85%", end: "bottom 50%", scrub: 0.6 },
      }))
    })
    return () => tweens.forEach(t => { t.scrollTrigger && t.scrollTrigger.kill(); t.kill() })
  })
}

export default function initGsapMotion() {
  const mm = gsap.matchMedia()
  initHeroGsap(mm)
  initLayersGsap(mm)
  initFaqGsap(mm)
  initStatementGsap(mm)
  // Las fuentes y las imágenes cambian alturas: recalcula los puntos de inicio y fin.
  window.addEventListener("load", () => ScrollTrigger.refresh())
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => ScrollTrigger.refresh())
  // Contenido que llega tarde (widget de Trustindex, formularios React, mapas) cambia el alto de la página:
  // al cambiar, se recalculan los puntos de los ScrollTrigger (con espera para no hacerlo en cada píxel).
  if ("ResizeObserver" in window) {
    let t = 0
    let lastH = document.body.scrollHeight
    new ResizeObserver(() => {
      const h = document.body.scrollHeight
      if (Math.abs(h - lastH) < 2) return
      lastH = h
      clearTimeout(t)
      t = setTimeout(() => ScrollTrigger.refresh(), 200)
    }).observe(document.body)
  }
}
