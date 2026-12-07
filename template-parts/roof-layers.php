<?php
/**
 * Elemento firma "WHAT'S REALLY UP THERE?" (prompt de 828, home punto 4).
 * Corte del techo que se arma capa por capa con el scroll: rafters → decking → underlayment → flashing → roofing.
 * SVG + IntersectionObserver (src/scripts/layers.js) para el paso actual, y GSAP (src/scripts/gsap-motion.js) que construye
 * cada pieza ligada al scroll en escritorio. Respeta prefers-reduced-motion; sin JS se ven todas las capas.
 * Escritorio: pasos a la izquierda (5/12) y un "escenario" fijo a la derecha (7/12) con la foto real de la capa
 * actual (fundido entre fotos) y el corte técnico en una tarjeta Coastal Fog. Las capas que faltan se ven como
 * contorno tenue, así el dibujo nunca queda vacío. Móvil / sin JS / reduced motion: cada paso lleva su foto.
 */
$layers = array(
  1 => array('label' => 'rafters', 'body' => 'The structure that carries everything above it.', 'photo' => 33),
  2 => array('label' => 'decking', 'body' => 'The surface every other layer depends on. We replace damaged boards before we build on them.', 'photo' => 131),
  3 => array('label' => 'underlayment', 'body' => 'The water barrier beneath the roofing. You never see it. We photograph it.', 'photo' => 177),
  4 => array('label' => 'flashing', 'body' => 'Where most leaks begin: walls, chimneys, vents and valleys.', 'photo' => 53),
  5 => array('label' => 'roofing', 'body' => 'Shingle, metal, tile or membrane. The layer you see, installed over a sound system.', 'photo' => 29),
);
?>
<section class="pcr-layers is-dark relative isolate overflow-x-clip text-fog" data-roof-layers aria-labelledby="layers-title">
  <!-- Retícula de plano técnico: textura sutil para que el fondo no sea un plano liso -->
  <div class="pcr-blueprint absolute inset-0 -z-10" aria-hidden="true"></div>

  <div class="mx-auto grid max-w-7xl gap-8 px-6 pt-20 md:pt-28 lg:grid-cols-12 lg:items-end lg:gap-16">
    <div class="lg:col-span-7" data-reveal="up">
      <p class="font-mono text-sm text-bridge">what’s really up there</p>
      <h2 id="layers-title" class="mt-4 w-fit text-3xl font-bold tracking-tight md:text-4xl"><?php echo pcr_headline('What’s really up there?'); ?><span class="notched-line mt-4 w-full" data-draw aria-hidden="true"></span></h2>
    </div>
    <div class="lg:col-span-5" data-reveal="up" style="--d: 120ms">
      <p class="text-lg font-light leading-relaxed text-fog/85">Most people never see their roof. We show you every layer before we close it.</p>
      <ol class="mt-6 flex flex-wrap gap-x-5 gap-y-2 font-mono text-xs text-fog/60" aria-label="Layers">
        <?php foreach ($layers as $n => $layer) : ?>
          <li><span class="text-bridge"><?php printf('%02d', $n); ?></span> <?php echo esc_html($layer['label']); ?></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>

  <div class="mx-auto grid max-w-7xl gap-12 px-6 pb-20 pt-14 md:pb-28 lg:grid-cols-12 lg:gap-16">
    <!-- Escenario (7/12): fijo en escritorio mientras pasan los pasos -->
    <div class="lg:order-last lg:col-span-7">
      <figure class="pcr-stage relative overflow-hidden bg-black/30 ring-1 ring-white/10 lg:sticky lg:top-28 lg:h-[calc(100svh-9rem)] lg:max-h-[46rem]">
        <!-- Fotos reales por capa (fundido según el paso) -->
        <div class="absolute inset-0 hidden lg:block" aria-hidden="true">
          <?php foreach ($layers as $n => $layer) : ?>
            <div class="pcr-stage-photo absolute inset-0" data-stage-photo="<?php echo $n; ?>">
              <?php echo pcr_photo($layer['photo'], array('class' => 'h-full w-full object-cover grayscale-[0.35]', 'sizes' => '(min-width: 1024px) 55vw, 100vw')); ?>
            </div>
          <?php endforeach; ?>
          <div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/20 to-ink/30"></div>
        </div>

        <!-- Etiqueta de la capa actual -->
        <figcaption class="relative z-10 hidden items-center justify-between px-6 py-5 font-mono text-sm lg:flex">
          <span class="text-fog/80">roof section</span>
          <span class="bg-ink/70 px-3 py-1.5 text-bridge" data-layer-status aria-hidden="true">01 → 05</span>
        </figcaption>

        <!-- Corte técnico en tarjeta Coastal Fog -->
        <div class="relative z-10 bg-fog p-5 text-ink shadow-2xl shadow-black/40 lg:absolute lg:bottom-6 lg:left-6 lg:w-[62%] lg:p-6">
          <div class="flex items-baseline justify-between gap-4 font-mono text-xs">
            <span class="text-ink-muted">cross-section</span>
            <span class="text-accent" data-layer-status-card aria-hidden="true">5 layers</span>
          </div>
          <!-- Progreso del corte (solo con GSAP): se llena con el scroll -->
          <span class="pcr-layer-progress mt-3 h-0.5 bg-ink/10" aria-hidden="true"><span class="block h-full origin-left bg-accent" data-layer-progress></span></span>
          <svg viewBox="10 50 660 340" class="mt-3 h-auto w-full text-ink" role="img" aria-labelledby="layers-svg-title">
            <title id="layers-svg-title">Cross-section of a roof: rafters, decking, underlayment, flashing and the finished roofing</title>
            <defs>
              <pattern id="pcr-wood" width="10" height="6" patternUnits="userSpaceOnUse"><path d="M0 1H10" stroke="currentColor" stroke-width="1.2" /></pattern>
              <pattern id="pcr-wood-tight" width="10" height="4" patternUnits="userSpaceOnUse"><path d="M0 1H10" stroke="currentColor" stroke-width="1" /></pattern>
            </defs>
            <g transform="translate(20 60) skewY(-10)">
              <!-- Muro de referencia (siempre visible) -->
              <rect x="600" y="80" width="40" height="250" fill="none" stroke="currentColor" stroke-opacity=".3" stroke-dasharray="4 6" />

              <g data-layer="1" fill="url(#pcr-wood)" stroke="currentColor" stroke-width="1.5">
                <?php for ($i = 0; $i < 7; $i++) : ?>
                  <rect x="<?php echo 30 + $i * 90; ?>" y="230" width="24" height="100" />
                <?php endfor; ?>
              </g>
              <g data-layer="2"><rect x="10" y="210" width="590" height="20" fill="url(#pcr-wood-tight)" stroke="currentColor" stroke-width="1.5" /></g>
              <g data-layer="3"><rect x="10" y="202" width="590" height="8" fill="currentColor" /></g>
              <g data-layer="4" fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="miter">
                <path d="M14 200H2V240H8" />
                <path d="M548 196H600V110" />
              </g>
              <g data-layer="5">
                <rect x="10" y="176" width="540" height="24" fill="currentColor" />
                <rect x="40" y="160" width="480" height="18" fill="currentColor" opacity=".7" />
                <g class="fill-fog">
                  <?php for ($i = 0; $i < 9; $i++) : ?>
                    <rect x="<?php echo 64 + $i * 56; ?>" y="190" width="5" height="10" />
                    <rect x="<?php echo 92 + $i * 56; ?>" y="170" width="5" height="8" />
                  <?php endfor; ?>
                </g>
              </g>
            </g>
          </svg>
        </div>
      </figure>
    </div>

    <!-- Pasos (5/12) -->
    <ol class="space-y-6 lg:col-span-5">
      <?php foreach ($layers as $n => $layer) : $num = sprintf('%02d', $n); ?>
        <li data-spot class="pcr-step-card relative overflow-hidden p-6 backdrop-blur-sm sm:p-8 lg:flex lg:min-h-[17rem] lg:items-center" data-layer-step="<?php echo $n; ?>" data-layer-label="<?php echo esc_attr($num . ' ' . $layer['label']); ?>">
          <div class="w-full">
            <div class="flex items-baseline gap-5">
              <span class="pcr-step-num font-display text-4xl font-bold leading-none text-bridge md:text-5xl"><?php echo $num; ?></span>
              <h3 class="text-xl font-bold tracking-tight md:text-2xl"><?php echo esc_html($layer['label']); ?></h3>
            </div>
            <p class="mt-5 max-w-md text-lg font-light leading-relaxed text-fog/80"><?php echo esc_html($layer['body']); ?></p>
            <?php $img = pcr_photo($layer['photo'], array('class' => 'h-full w-full object-cover grayscale-[0.35]', 'sizes' => '100vw', 'alt' => ucfirst($layer['label']) . ' on a roofing project in the San Francisco Bay Area')); ?>
            <?php if ($img) : ?>
              <div class="pcr-step-photo mt-6 aspect-[3/2] overflow-hidden bg-white/5 sm:max-w-md"><?php echo $img; ?></div>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>

  <div class="bg-bridge/95 text-ink" data-pcr-dock>
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-8">
      <p class="font-display text-2xl font-bold uppercase md:text-3xl">Nothing hidden overhead.</p>
      <a href="<?php echo esc_url(pcr_url('our-process')); ?>" class="inline-block py-1 font-mono text-sm font-medium underline-offset-4 hover:underline">→ See how we work</a>
    </div>
  </div>
</section>
