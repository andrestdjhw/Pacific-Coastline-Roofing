// Elemento firma "What's really up there?" (template-parts/roof-layers.php).
// En escritorio, el corte del techo se arma capa por capa según el paso que está en pantalla.
// Sin JS, en móvil o con prefers-reduced-motion se ven todas las capas a la vez.
export default function initLayers() {
  const section = document.querySelector("[data-roof-layers]")
  if (!section || !("IntersectionObserver" in window)) return

  const desktop = window.matchMedia("(min-width: 1024px)")
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)")
  const steps = [...section.querySelectorAll("[data-layer-step]")]
  const status = section.querySelector("[data-layer-status]")
  const statusCard = section.querySelector("[data-layer-status-card]")
  let observer = null

  function setStep(n) {
    section.dataset.step = n
    steps.forEach(step => step.classList.toggle("is-current", Number(step.dataset.layerStep) === n))
    const current = steps.find(step => Number(step.dataset.layerStep) === n)
    if (status && current) status.textContent = current.dataset.layerLabel
    if (statusCard) statusCard.textContent = `layer ${n} of ${steps.length}`
  }

  function setup() {
    if (observer) observer.disconnect()
    if (!desktop.matches || reduced.matches) {
      section.classList.remove("is-scrolly")
      if (statusCard) statusCard.textContent = `${steps.length} layers`
      delete section.dataset.step
      return
    }
    section.classList.add("is-scrolly")
    setStep(1)
    observer = new IntersectionObserver(
      entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) setStep(Number(entry.target.dataset.layerStep))
        })
      },
      { rootMargin: "-45% 0px -45% 0px" }
    )
    steps.forEach(step => observer.observe(step))
  }

  setup()
  desktop.addEventListener("change", setup)
  reduced.addEventListener("change", setup)
}
