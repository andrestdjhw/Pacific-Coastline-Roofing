// Entrada "pop" de la tarjeta del hero ([data-pcr-pop]), inspirada en el efecto de referencia:
// la tarjeta brota desde abajo comprimida y desenfocada, rebota con un elástico corto,
// suelta un destello suave y su contenido entra en cascada.
// Web Animations API, sin librerías. Con prefers-reduced-motion solo aparece.

function pop(card) {
  const host = card.parentElement
  const fx = document.createElement("div")
  fx.className = "pcr-pop-fx"
  fx.setAttribute("aria-hidden", "true")
  const poof = document.createElement("span")
  poof.className = "pcr-pop-poof"
  fx.appendChild(poof)
  host.appendChild(fx)

  card.style.opacity = "1"
  card.animate(
    [
      { opacity: 0, transform: "translateY(180px) scale(.08,.25) rotate(-8deg)", filter: "blur(8px)" },
      { opacity: 1, transform: "translateY(-14px) scale(.32,1.08) rotate(3deg)", filter: "blur(2px)", offset: 0.3 },
      { transform: "translateY(4px) scale(1.04,.97) rotate(-1deg)", filter: "blur(0)", offset: 0.55 },
      { transform: "translateY(-2px) scale(.99,1.01) rotate(.3deg)", offset: 0.75 },
      { transform: "translateY(0) scale(1.005,.998)", offset: 0.9 },
      { opacity: 1, transform: "none", filter: "blur(0)" },
    ],
    { duration: 1500, delay: 350, easing: "cubic-bezier(.2,.7,.2,1)", fill: "both" }
  )

  poof.animate(
    [{ transform: "translate(-50%,-50%) scale(0)", opacity: 0.7 }, { transform: "translate(-50%,-50%) scale(1.8)", opacity: 0 }],
    { duration: 900, delay: 400, easing: "ease-out", fill: "both" }
  )

  // Contenido en cascada (el formulario lo monta React: se consulta justo antes de animar)
  setTimeout(() => {
    const items = card.querySelectorAll(":scope > span, :scope > h2, :scope > p, form > *")
    items.forEach((el, i) => {
      el.animate([{ opacity: 0, transform: "translateY(18px)" }, { opacity: 1, transform: "none" }], {
        duration: 600, delay: i * 50, easing: "cubic-bezier(.2,.7,.2,1)", fill: "backwards",
      })
    })
  }, 1300)

  setTimeout(() => fx.remove(), 3200)
}

export default function initPop() {
  const cards = document.querySelectorAll("[data-pcr-pop]")
  if (!cards.length) return
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches
  cards.forEach(card => {
    if (reduced || !card.animate) { card.style.opacity = "1"; return }
    const io = new IntersectionObserver(entries => {
      if (entries.some(e => e.isIntersecting)) { io.disconnect(); pop(card) }
    }, { rootMargin: "0px 0px -5% 0px" })
    io.observe(card)
  })
}
