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
