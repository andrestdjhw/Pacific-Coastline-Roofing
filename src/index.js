import { createRoot } from "react-dom/client"
import Navbar from "./components/Navbar"
import Footer from "./components/Footer"
import ContactForm from "./components/ContactForm"
import Chatbot from "./components/Chatbot"
import initReveal from "./scripts/reveal"

// window.pcrSite se define en functions.php (inc/site-config.php)
const site = window.pcrSite || {}

const mounts = {
  "pcr-navbar": Navbar,
  "pcr-footer": Footer,
  "pcr-contact-form": ContactForm,
  "pcr-chatbot": Chatbot
}

Object.entries(mounts).forEach(([id, Component]) => {
  const el = document.getElementById(id)
  if (el) createRoot(el).render(<Component site={site} />)
})

initReveal()
