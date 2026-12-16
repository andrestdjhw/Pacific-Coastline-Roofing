<?php
/**
 * Modal de bienvenida (primera visita). Lo abre src/scripts/welcome.js y se recuerda en localStorage.
 * Base del manual de marca (CLAUDE_PCR.md §1 y §2):
 *  - retícula en tercios: panel Deep Pacific (1/3) con el logotipo apilado, el print del Bay Area y la anotación técnica;
 *    panel Coastal Fog (2/3) con el mensaje a clientes actuales "Same family. Same crew. A new name."
 *  - Archivo Expanded Black + Thin en el titular, IBM Plex Mono en etiquetas y botones, radio 0
 *  - copy tomado del sitio (historia de la home y tagline), sin datos ni promesas nuevas
 * No se muestra en Contact ni en las páginas legales, donde el visitante ya llegó a algo concreto.
 */
if (is_page(array('contact', 'privacy-policy', 'terms-and-conditions')) || is_404()) {
  return;
}
?>
<dialog id="pcr-welcome" class="pcr-welcome m-auto w-[min(56rem,calc(100%-2rem))] max-h-[calc(100dvh-2rem)] overflow-y-auto bg-fog p-0 text-ink shadow-2xl shadow-ink/40 backdrop:bg-ink/70 backdrop:backdrop-blur-sm" aria-labelledby="pcr-welcome-title" aria-describedby="pcr-welcome-body">
  <div class="grid md:grid-cols-3">
    <!-- 1/3: identidad -->
    <div class="pcr-welcome__brand relative isolate flex flex-col justify-between gap-10 overflow-hidden bg-ink p-8 text-fog md:p-10">
      <div class="pointer-events-none absolute inset-y-0 right-0 -z-10 hidden w-[180%] text-fog/[0.07] md:block" aria-hidden="true">
        <?php echo pcr_graphic('bay-print', 'absolute inset-y-0 right-0 h-full w-auto max-w-none'); ?>
      </div>
      <div class="w-40 md:w-full md:max-w-[12rem]">
        <?php echo pcr_graphic('logo-stacked', 'block h-auto w-full'); ?>
        <span class="sr-only">Pacific Coastline Roofing</span>
      </div>
      <p class="font-mono text-xs leading-relaxed text-fog/70">
        <span class="text-bridge">holding the line.</span><br>formerly j.o. roofing
      </p>
    </div>

    <!-- 2/3: mensaje -->
    <div class="pcr-welcome__body relative p-8 sm:p-10 md:col-span-2 md:p-12">
      <button type="button" class="absolute right-3 top-3 flex h-11 w-11 items-center justify-center text-ink transition-colors hover:bg-ink hover:text-fog" data-welcome-close aria-label="Close welcome message">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" class="h-5 w-5" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>

      <p class="font-mono text-sm lowercase text-accent">welcome</p>
      <h2 id="pcr-welcome-title" class="mt-4 w-fit text-[1.75rem] font-bold leading-[1.02] tracking-tight text-balance sm:text-4xl" data-no-split>
        <?php echo pcr_headline('Same family. Same crew. A new name.'); ?>
        <span class="notched-line mt-5 w-full" aria-hidden="true"></span>
      </h2>
      <p id="pcr-welcome-body" class="text-plain mt-6 max-w-lg text-lg font-light leading-relaxed text-ink-muted">
        J.O. Roofing is now Pacific Coastline Roofing. The people on your roof are the same.
      </p>
      <!-- Logo anterior → nombre nuevo (pedido de Juan, 2026-12-16): el primer momento en que un cliente de siempre
           llega al sitio. El header queda solo con el logo nuevo (CLAUDE_PCR.md §2). -->
      <div class="mt-6 flex items-center gap-4">
        <img src="<?php echo esc_url(pcr_site_config()['logoLegacy']); ?>" alt="J.O. Roofing Inc. logo, our former name" width="640" height="462" decoding="async" class="h-14 w-auto sm:h-16">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0 text-accent" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        <p class="font-mono text-xs leading-relaxed text-ink-muted">the logo you knew,<br><span class="text-ink">now pacific coastline roofing</span></p>
      </div>
      <p class="mt-6 border-t border-ink/15 pt-4 font-mono text-sm text-ink">protect it · explain it · leave it better</p>

      <div class="mt-8 flex flex-wrap items-center gap-x-4 gap-y-3">
        <a href="<?php echo esc_url(pcr_url('contact')); ?>" class="<?php echo esc_attr(pcr_button_classes('primary')); ?>">
          Schedule an inspection
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
        <button type="button" class="<?php echo esc_attr(pcr_button_classes('secondary')); ?>" data-welcome-close>Explore the site</button>
      </div>
      <a href="<?php echo esc_url(pcr_url('about')); ?>" class="mt-6 inline-flex font-mono text-sm font-medium text-accent hover:text-accent-hover">→ Read our story</a>
    </div>
  </div>
</dialog>
