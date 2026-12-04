import { createRoot } from "react-dom/client"
import Navbar from "./components/Navbar"
import Footer from "./components/Footer"
import ContactForm from "./components/ContactForm"
import Chatbot from "./components/Chatbot"
import ReviewForm from "./components/ReviewForm"
import ProjectGallery from "./components/ProjectGallery"
import InspectionForm from "./components/InspectionForm"
import initReveal, { initParallax } from "./scripts/reveal"
import initLayers from "./scripts/layers"
import initAnalytics from "./scripts/analytics"
import initPop from "./scripts/pop"
import initMotion from "./scripts/motion"
import initGsapMotion from "./scripts/gsap-motion"
import initWelcome from "./scripts/welcome"
import initConsent from "./scripts/consent"

// window.pcrSite se define en functions.php (inc/site-config.php)
const site = window.pcrSite || {}

const mounts = {
  "pcr-navbar": Navbar,
  "pcr-footer": Footer,
  "pcr-contact-form": ContactForm,
  "pcr-chatbot": Chatbot,
  "pcr-review-form": ReviewForm,
  "pcr-project-gallery": ProjectGallery,
  "pcr-inspection-form": InspectionForm
}

Object.entries(mounts).forEach(([id, Component]) => {
  const el = document.getElementById(id)
  if (el) createRoot(el).render(<Component site={site} el={el} />)
})

initReveal()
initParallax()
initLayers()
initAnalytics()
initMotion()
initGsapMotion()
initConsent()
initPop()
initWelcome()
