// Muestra los elementos [data-reveal] al entrar en pantalla (ver src/index.css).
export default function initReveal() {
  window.pcrRevealReady = true
  const items = document.querySelectorAll("[data-reveal]")

  if (!("IntersectionObserver" in window)) {
    items.forEach(el => el.classList.add("is-visible"))
    return
  }

  const observer = new IntersectionObserver(
    entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible")
          observer.unobserve(entry.target)
        }
      })
    },
    { rootMargin: "0px 0px -24px 0px", threshold: 0.05 }
  )

  items.forEach(el => observer.observe(el))
}

// Parallax leve del print del Bay Area (máximo 20 px, CLAUDE_PCR.md §2). Sin efecto con reduced motion.
export function initParallax() {
  const items = [...document.querySelectorAll("[data-parallax]")]
  if (!items.length || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return
  let ticking = false
  function update() {
    const vh = window.innerHeight
    items.forEach(el => {
      const r = el.getBoundingClientRect()
      const progress = Math.max(-1, Math.min(1, (r.top + r.height / 2 - vh / 2) / vh))
      el.style.transform = `translate3d(0, ${(progress * 20).toFixed(1)}px, 0)`
    })
    ticking = false
  }
  window.addEventListener("scroll", () => {
    if (!ticking) {
      ticking = true
      requestAnimationFrame(update)
    }
  }, { passive: true })
  update()
}
