/*
  Modal de bienvenida (template-parts/welcome.php).
  - Solo en la primera visita: se recuerda en localStorage ("pcr-welcome"), sin datos personales.
  - Se abre con calma (1.8 s después de cargar) y nunca si el visitante ya está escribiendo en un formulario.
  - <dialog> nativo: atrapa el foco, Escape cierra, el resto de la página queda inerte.
  - Clic en el fondo o en "Explore the site" cierra. Al cerrar avisa con "pcr:welcome-closed" (el chat espera a ese evento).
  - Movimiento sereno vía CSS (src/index.css, .pcr-welcome); sin animación con prefers-reduced-motion.
*/
const KEY = "pcr-welcome"

function seen() {
  try { return localStorage.getItem(KEY) === "1" } catch (e) { return true } // sin storage: no molestar
}
function remember() {
  try { localStorage.setItem(KEY, "1") } catch (e) { /* modo privado */ }
}

export default function initWelcome() {
  const dlg = document.getElementById("pcr-welcome")
  if (!dlg || typeof dlg.showModal !== "function" || seen()) return

  const close = () => {
    if (!dlg.open || dlg.classList.contains("is-closing")) return
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches
    dlg.classList.add("is-closing")
    setTimeout(() => { dlg.close(); dlg.classList.remove("is-closing") }, reduced ? 0 : 320)
  }

  dlg.querySelectorAll("[data-welcome-close]").forEach(b => b.addEventListener("click", close))
  // Clic en el fondo (fuera de la caja)
  dlg.addEventListener("click", e => {
    if (e.target !== dlg) return
    const r = dlg.getBoundingClientRect()
    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) close()
  })
  // Escape: cierre con la misma transición
  dlg.addEventListener("cancel", e => { e.preventDefault(); close() })
  dlg.addEventListener("close", () => {
    document.documentElement.classList.remove("pcr-welcome-open")
    window.dispatchEvent(new CustomEvent("pcr:welcome-closed"))
  })

  setTimeout(() => {
    const active = document.activeElement
    if (active && active.matches("input, textarea, select")) { remember(); return } // ya está ocupado: no interrumpir
    remember()
    document.documentElement.classList.add("pcr-welcome-open")
    dlg.showModal()
    // El foco va al titular (no al botón de cerrar) para que el lector de pantalla lea el mensaje
    const title = dlg.querySelector("#pcr-welcome-title")
    if (title) { title.setAttribute("tabindex", "-1"); title.focus({ preventScroll: true }) }
  }, 1800)
}
