<?php
/**
 * About Us (brief p. 21).
 * CLAUDE_PCR.md §7: logo de tres renglones, historia en tres momentos, misión y visión. Foto de Juan y equipo: aún no llega (se usa foto de obra).
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'photo'   => 71,
    'eyebrow' => 'about us',
    'title'   => 'About Pacific Coastline Roofing',
    'body'    => 'Same family. Same crew. A new name. J.O. Roofing is now Pacific Coastline Roofing.',
    'ctas'    => array(
      array('label' => 'See how we work', 'url' => pcr_url('our-process')),
      array('label' => 'View our projects', 'url' => pcr_url('projects'), 'variant' => 'secondary'),
    ),
  ));
  ?>

  <!-- Logo principal de tres renglones (CLAUDE_PCR.md §2) + historia en tres momentos -->
  <section class="bg-white">
    <div class="mx-auto grid max-w-7xl items-start gap-16 px-6 py-20 md:py-28 lg:grid-cols-3">
      <div class="text-ink" data-reveal="up">
        <span class="pcr-mask aspect-[90/34] w-full max-w-sm" style="--src: url('<?php echo esc_url(pcr_site_config()['logoStacked']); ?>')" role="img" aria-label="Pacific Coastline Roofing logo"></span>
        <p class="mt-6 font-mono text-sm text-ink-muted"><?php echo esc_html(pcr_site_config()['descriptor']); ?></p>
        <!-- Logo anterior (pedido de Juan, 2026-12-16): para que los clientes de siempre reconozcan la empresa -->
        <div class="mt-8 flex items-center gap-5 border-t border-ink/10 pt-6">
          <img src="<?php echo esc_url(pcr_site_config()['logoLegacy']); ?>" alt="J.O. Roofing Inc. logo, our former name" width="640" height="462" loading="lazy" decoding="async" class="h-20 w-auto">
          <p class="font-mono text-xs leading-relaxed text-ink-muted">the logo you knew.<br>same owner, same crews,<br>now pacific coastline roofing.</p>
        </div>
        <!-- Foto real de obra de PCR (WhatsApp de Juan) para equilibrar la columna izquierda frente a la historia -->
        <figure class="!m-0 pt-12"><!-- margin vía padding: el reset de figure de WP (sin capa) le gana a mt-* -->
          <div class="aspect-[4/5] overflow-hidden bg-ink/5">
            <?php
            $story_alt = 'Finished flat roof by our crew, with new vent flashings and a view over the Bay Area hills';
            echo pcr_media_img('IMG_3358.', array('class' => 'h-full w-full object-cover object-[35%_50%]', 'sizes' => '(min-width: 1024px) 30vw, 100vw', 'alt' => $story_alt))
              ?: pcr_photo(273, array('class' => 'h-full w-full object-cover', 'sizes' => '(min-width: 1024px) 30vw, 100vw', 'alt' => $story_alt));
            ?>
          </div>
          <figcaption class="mt-3 font-mono text-xs text-ink-muted">our work · finished flat roof</figcaption>
        </figure>
      </div>
      <div class="lg:col-span-2" data-reveal="up" style="--d: 120ms">
        <p class="font-mono text-sm text-accent">our story</p>
        <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline('Built on referrals. Backed by 20 years on the roof.'); ?></h2>
        <!-- Copy de la historia entregado por Danny (2026-12-07) -->
        <p class="mt-8 text-lg leading-relaxed text-ink-muted">Pacific Coastline Roofing is led by Juan Osorio, a roofer who has been working on Bay Area homes since 2006. In 2022 he started his own company, J.O. Roofing, and it grew the only way he trusted: one satisfied customer recommending him to the next.</p>
        <p class="mt-6 text-lg leading-relaxed text-ink-muted">Today that same company carries a new name, Pacific Coastline Roofing. The owner, the crews and the standard of work are the same. Juan still leads every project himself, from the first inspection to the final walkthrough.</p>
        <table class="log-table mt-10 text-ink">
          <tbody>
            <!-- Historia con datos confirmados por Juan (2026-12-07): 2006 entra al oficio, 2022 abre J.O. Roofing,
                 creció por referencias, hoy pasa a ser Pacific Coastline Roofing (misma compañía). Nada más sin confirmar. -->
            <tr><th scope="row" class="text-accent !opacity-100">2006</th><td>Juan Osorio starts in the roofing trade and learns it from the ground up.</td></tr>
            <tr><th scope="row" class="text-accent !opacity-100">2022</th><td>He opens his own company, J.O. Roofing. Every new job comes from a customer who recommends him.</td></tr>
            <tr><th scope="row" class="text-accent !opacity-100">today</th><td>J.O. Roofing becomes Pacific Coastline Roofing. New name, same owner, same crews, same standard of work.</td></tr>
          </tbody>
        </table>
        <p class="mt-6 font-mono text-sm uppercase text-ink">juan osorio <span class="text-ink-muted">· founder, project lead</span></p>
        <p class="mt-8 border-t border-ink/10 pt-6 font-mono text-sm text-ink-muted">Licensed, bonded &amp; insured · CSLB #1091379 · Serving the San Francisco Bay Area</p>
        <?php pcr_render_ctas(array(array('label' => 'Schedule a roof inspection', 'url' => pcr_url('contact'))), false, 'mt-6'); ?>
      </div>
    </div>
  </section>

  <!-- Misión y visión (texto exacto de CLAUDE_PCR.md §7).
       Regla tipográfica: Archivo Expanded en mayúsculas solo para títulos cortos; los enunciados largos van en tipo oración. -->
  <section class="is-dark bg-ink text-fog" aria-label="Mission and vision">
    <div class="mx-auto grid max-w-7xl gap-6 px-6 py-20 md:grid-cols-2 md:py-28">
      <?php
      $statements = array(
        array('01', 'Mission', 'Protect Bay Area homes and buildings with roofs done right, caring for the whole property and explaining every decision, from the first visit to the final walkthrough.'),
        array('02', 'Vision', 'Become the Bay Area roofing company people can hire without having to watch, and build a family legacy the next generation can carry on.'),
      );
      foreach ($statements as $i => $st) : ?>
        <div class="relative flex flex-col overflow-hidden bg-white/[0.04] p-8 ring-1 ring-white/10 md:p-12" data-reveal="up" data-spot style="--d: <?php echo 120 * $i; ?>ms">
          <p class="font-mono text-sm text-bridge"><?php echo $st[0]; ?></p>
          <h2 class="mt-3 w-fit text-3xl font-bold tracking-tight md:text-4xl"><?php echo esc_html($st[1]); ?><span class="notched-line mt-3 w-full" data-draw aria-hidden="true"></span></h2>
          <p class="text-plain mt-8 text-xl font-light leading-relaxed text-fog/90 md:text-2xl md:leading-relaxed"><?php echo esc_html($st[2]); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php
  ?>

  <!-- Valores: 5 tarjetas iguales con imagen conceptual de stock (Unsplash, ambientación; no son obras de PCR) -->
  <section class="bg-fog" aria-labelledby="values-title">
    <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
      <div class="grid gap-8 lg:grid-cols-12 lg:items-end lg:gap-16" data-reveal="up">
        <div class="lg:col-span-7">
          <p class="font-mono text-sm text-accent">our values</p>
          <h2 id="values-title" class="mt-4 w-fit text-3xl font-bold tracking-tight text-ink md:text-4xl">What we stand by<span class="notched-line mt-4 w-full" data-draw aria-hidden="true"></span></h2>
        </div>
        <p class="text-lg leading-relaxed text-ink-muted lg:col-span-5">Five commitments behind every visit, every estimate and every roof we close.</p>
      </div>

      <ul class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
        <?php
        $values = array(
          array('honesty', 'Honesty', 'In our recommendations.', 'object-[45%_50%]'),
          array('integrity', 'Integrity', 'In our commitments.', 'object-[50%_45%]'),
          array('quality', 'Quality', 'In our workmanship.', 'object-[40%_50%]'),
          array('property', 'Respect', 'For every property.', 'object-[30%_50%]'),
          array('safety', 'Safety', 'In the way we approach our work.', 'object-[50%_40%]'),
        );
        foreach ($values as $i => $v) : ?>
          <li class="group relative isolate aspect-[4/5] overflow-hidden bg-ink text-fog shadow-xl shadow-ink/10" data-reveal="up" data-tilt data-spot style="--d: <?php echo 100 * $i; ?>ms">
            <?php echo pcr_img('value-' . $v[0], array('class' => 'absolute inset-0 -z-10 h-full w-full object-cover ' . $v[3] . ' grayscale-[0.45] transition duration-700 group-hover:scale-[1.05] group-hover:grayscale-0', 'sizes' => '(min-width: 1024px) 20vw, (min-width: 640px) 50vw, 100vw')); ?>
            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-ink/95 via-ink/25 to-ink/0 transition-opacity duration-500 group-hover:opacity-90" aria-hidden="true"></div>
            <p class="absolute left-5 top-5 bg-ink/70 px-2 py-1 font-mono text-xs text-bridge backdrop-blur-sm"><?php printf('%02d', $i + 1); ?> / 05</p>
            <div class="absolute inset-x-0 bottom-0 p-6">
              <h3 class="text-xl font-bold"><?php echo esc_html($v[1]); ?></h3>
              <span class="notched-line mt-3 w-10 text-fog transition-[width] duration-500 group-hover:w-full" aria-hidden="true"></span>
              <p class="mt-3 leading-snug text-fog/85"><?php echo esc_html($v[2]); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <?php
  // Pruebas de confianza (auditoría de Eunice 2026-12-07, punto 22): materiales que instalamos y membresías,
  // el mismo bloque de la home en versión clara.
  get_template_part('template-parts/brands');

  // FAQ general de la empresa y los servicios (pedido de Danny, 2026-12-07).
  // Solo datos que el sitio ya publica: historia de Juan, licencia de site-config, servicios y sistemas del menú,
  // y el proceso de la home y de How We Work. Sin plazos, precios, garantías ni condados (pendientes de confirmar).
  $cfg = pcr_site_config()['contact'];
  $license_answer = !empty($cfg['license'])
    ? 'Yes. ' . $cfg['license'] . (!empty($cfg['bonded']) ? ', ' . strtolower($cfg['bonded']) : '') . '.'
    : '';
  $phone_answer = !empty($cfg['phone']) ? ' or call us at ' . $cfg['phone'] : '';
  $about_faqs = array(
    array('q' => 'Is Pacific Coastline Roofing the same company as J.O. Roofing?', 'a' => 'Yes. J.O. Roofing is now Pacific Coastline Roofing. New name, same owner, same crews, same standard of work.'),
    array('q' => 'Who is behind the company?', 'a' => 'Juan Osorio. He started in the roofing trade in 2006 and opened his own company, J.O. Roofing, in 2022. It grew the way it still grows: one satisfied customer telling the next.'),
  );
  if ($license_answer) {
    $about_faqs[] = array('q' => 'Are you licensed?', 'a' => $license_answer);
  }
  $about_faqs = array_merge($about_faqs, array(
    array('q' => 'Do you work on homes and commercial buildings?', 'a' => 'Yes. We work on residential and commercial roofs across the San Francisco Bay Area. Share your city or ZIP code when you contact us so we can confirm availability for your property.'),
    array('q' => 'What services do you offer?', 'a' => 'Roof installation, roof replacement, roof repair, roof maintenance and gutters. Sometimes a repair or a maintenance plan is the right answer, and we will tell you when it is.'),
    array('q' => 'Which roofing systems do you work with?', 'a' => 'Asphalt shingle, metal, tile, TPO and flat or low-slope roofing. The right system depends on the building, its slope, its use and your goals, and we explain the options before you decide.'),
    array('q' => 'What happens during an inspection?', 'a' => 'We look at your roof, walk you through what we found and give you a clear answer. That includes what your roof doesn’t need. No pressure to sign anything.'),
    array('q' => 'Will I get the scope and cost in writing?', 'a' => 'Yes. The scope, the schedule and the cost are in writing before any work starts.'),
    array('q' => 'Who do I talk to during the project?', 'a' => 'One project lead, from the first visit to the final walkthrough. You always know who to call.'),
    array('q' => 'How do you protect my property?', 'a' => 'Your property gets covered before your roof gets opened. Gardens, walkways and facades first. Neighbors get a note before we start, and the site is cleaned every afternoon with a magnetic sweep for nails.'),
    array('q' => 'What do I receive when the project is finished?', 'a' => 'The Roof Record: photos of each layer before it was covered, the materials we installed and the documents for your property.'),
    array('q' => 'Who handles permits?', 'a' => 'Permit requirements depend on the city and the scope of work. Applicable permits and responsibilities are discussed as part of project coordination.'),
    array('q' => 'How do I get started?', 'a' => 'Request an inspection through our contact form' . $phone_answer . '. Tell us about your property and your roof, and we’ll take it from there.'),
  ));

  get_template_part('template-parts/faq', null, array(
    'title'  => 'Questions about us',
    'tone'   => 'muted',
    'schema' => true,
    'items'  => $about_faqs,
    'ctas'   => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      array('label' => 'More questions and resources', 'url' => pcr_url('resources'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      array('label' => 'See how we work', 'url' => pcr_url('our-process'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/related-links', null, array('links' => array(
    array('label' => 'How We Work', 'url' => pcr_url('our-process')),
    array('label' => 'Safety & Quality', 'url' => pcr_url('quality-and-safety')),
    array('label' => 'Projects', 'url' => pcr_url('projects')),
    array('label' => 'Contact', 'url' => pcr_url('contact')),
  )));
  ?>
</main>

<?php get_footer();
