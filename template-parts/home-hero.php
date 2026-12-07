<?php
/**
 * Hero del home (CLAUDE_PCR.md §5.1 y §6, mockup 19_MOCKUP_WEB_HERO.png).
 * Alto completo, foto real de obra con overlay Deep Pacific (55–70 %), H1 en Archivo Expanded,
 * tres promesas numeradas (número en Bridge Orange y línea fina arriba) y tarjeta-formulario Coastal Fog.
 * Retícula en tercios: texto 2/3, formulario 1/3. En móvil el formulario baja y el botón principal hace scroll a él.
 */
$c = pcr_site_config()['contact'];
$promises = array(
  'we tell you what your roof doesn’t need',
  'your property is covered before we start',
  'one project lead, start to finish',
);
?>
<section class="pcr-home-hero is-dark relative isolate flex flex-col overflow-hidden bg-ink text-fog lg:min-h-[100svh]" data-hero-pointer data-hero-gsap>
  <div class="absolute inset-0 -z-10" aria-hidden="true" data-hero-bg>
    <?php
    // Foto del proyecto de techo plano que mandó Juan (vista a las colinas del Bay Area, cielo nublado: CLAUDE_PCR.md §5.1).
    // Si no está en la biblioteca, se usa la foto 158 de la galería.
    $hero_opts = array('class' => 'h-full w-full object-cover grayscale-[0.5] animate-hero-zoom pcr-hero-photo', 'sizes' => '100vw', 'eager' => true, 'alt' => '');
    echo pcr_media_id('IMG_3358.jpg') ? pcr_media_img('IMG_3358.jpg', $hero_opts) : pcr_photo(158, $hero_opts);
    ?>
    <div class="absolute inset-0 bg-ink/65"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-ink/85 via-ink/40 to-transparent"></div>
  </div>
  <div class="pcr-hero-glow" aria-hidden="true"></div>

  <div class="mx-auto grid w-full max-w-7xl flex-1 gap-12 px-6 pb-16 pt-36 md:pt-40 lg:grid-cols-2 lg:items-center lg:gap-16 lg:pb-16">
    <div>
      <p class="animate-hero-in font-mono text-sm text-fog/85" data-hero-in>residential and commercial roofing <span class="text-bridge">/</span> san francisco bay area</p>
      <h1 data-hero-title class="animate-hero-in mt-6 font-bold leading-[1.04] tracking-tight text-[clamp(2.1rem,3.2vw,2.9rem)]" style="--d: 120ms"><?php echo pcr_headline('The line between your home and the weather.'); ?></h1>
      <p data-hero-in class="animate-hero-in mt-6 max-w-2xl text-lg font-light leading-relaxed text-fog/85 md:text-xl" style="--d: 240ms">Clear answers, protected properties and one project lead, from the first visit to the final walkthrough.</p>
      <div class="animate-hero-in" style="--d: 360ms" data-hero-in data-hero-ctas>
        <?php pcr_render_ctas(array(
          array('label' => 'Schedule an inspection', 'url' => '#inspection'),
          array('label' => 'See how we work', 'url' => pcr_url('our-process'), 'variant' => 'secondary'),
        ), true, 'mt-10'); ?>
      </div>

      <ol class="animate-hero-in mt-14 grid gap-6 font-mono text-sm sm:grid-cols-3" style="--d: 480ms" data-hero-in data-hero-promises>
        <?php foreach ($promises as $i => $promise) : ?>
          <li class="relative flex gap-3 pt-4 text-fog/90"><span class="pcr-hero-rule absolute inset-x-0 top-0 h-px bg-fog/30" aria-hidden="true"></span><span class="font-medium text-bridge"><?php printf('%02d', $i + 1); ?></span><span><?php echo esc_html($promise); ?></span></li>
        <?php endforeach; ?>
      </ol>

      <p class="animate-hero-in mt-10 font-mono text-xs text-fog/60" style="--d: 560ms" data-hero-in>
        <?php echo !empty($c['license']) ? esc_html($c['license']) . (!empty($c['bonded']) ? ' · ' . esc_html($c['bonded']) : '') : 'CSLB Lic. #' . pcr_confirm('licencia', true); ?>
      </p>
    </div>

    <!-- Tarjeta-formulario: vidrio translúcido sobre la foto (.pcr-glass) con entrada "pop" (src/scripts/pop.js):
         brota desde abajo con rebote elástico y un destello suave; el contenido entra en cascada. -->
    <div class="relative">
      <div id="inspection" class="pcr-glass relative scroll-mt-28 border p-6 sm:p-8" data-pcr-pop>
        <span class="block h-1 w-12 bg-bridge" aria-hidden="true"></span>
        <h2 class="mt-4 text-lg font-bold leading-tight text-fog">Schedule an inspection</h2>
        <p class="mt-2 font-mono text-sm text-fog/75">no pressure, just a clear answer.</p>
        <div id="pcr-inspection-form" class="mt-6">
          <noscript><p><a class="underline" href="<?php echo esc_url(pcr_url('contact')); ?>">Request an inspection on our contact page.</a></p></noscript>
        </div>
      </div>
    </div>
  </div>
  <!-- 5.2 Barra de confianza (Coastal Fog, Plex Mono): dentro del alto del hero, en desplazamiento continuo.
       Pendiente con Juan: uso del sello Diamond Certified con el nombre nuevo (el reporte está a nombre de J.O Roofing Inc.). -->
  <?php
  $trust = function ($hidden) use ($c) {
    $a = $hidden ? ' aria-hidden="true"' : '';
    $tab = $hidden ? ' tabindex="-1"' : '';
    ob_start(); ?>
    <ul class="pcr-marquee-group flex shrink-0 items-center"<?php echo $a; ?>>
      <?php for ($r = 0; $r < 3; $r++) : ?>
        <li class="px-8"><a href="https://www.diamondcertified.org/report/jo-roofing-inc/" target="_blank" rel="noopener noreferrer" class="hover:text-accent"<?php echo $tab; ?>><span class="text-accent">Diamond Certified</span> · 5.0 · 35 verified customer surveys<span class="sr-only"> (opens in a new tab)</span></a></li>
        <li class="text-accent" aria-hidden="true">/</li>
        <?php if (!empty($c['license'])) : ?>
          <li class="px-8"><?php echo esc_html($c['license']); ?></li>
          <li class="text-accent" aria-hidden="true">/</li>
        <?php endif; ?>
        <?php if (!empty($c['bonded'])) : ?>
          <li class="px-8"><?php echo esc_html($c['bonded']); ?></li>
          <li class="text-accent" aria-hidden="true">/</li>
        <?php endif; ?>
        <li class="px-8 text-ink-muted"><?php echo esc_html(pcr_site_config()['descriptor']); ?></li>
        <li class="text-accent" aria-hidden="true">/</li>
      <?php endfor; ?>
    </ul>
    <?php return ob_get_clean();
  };
  ?>
  <div data-pcr-dock data-hero-marquee class="pcr-marquee relative overflow-hidden border-t border-ink/10 bg-fog font-mono text-sm whitespace-nowrap text-ink" role="region" aria-label="Credentials">
    <div class="pcr-marquee-track flex w-max py-5">
      <?php echo $trust(false) . $trust(true); ?>
    </div>
  </div>
</section>
