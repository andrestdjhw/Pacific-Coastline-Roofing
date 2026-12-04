<?php
/**
 * About Us (brief p. 21).
 * CLAUDE_PCR.md §7: logo de tres renglones, historia en tres momentos, misión y visión. Pendiente: foto de Juan y equipo.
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
    <div class="mx-auto grid max-w-7xl items-center gap-16 px-6 py-20 md:py-28 lg:grid-cols-3">
      <div class="text-ink" data-reveal="up">
        <span class="pcr-mask aspect-[90/34] w-full max-w-sm" style="--src: url('<?php echo esc_url(pcr_site_config()['logoStacked']); ?>')" role="img" aria-label="Pacific Coastline Roofing logo"></span>
        <p class="mt-6 font-mono text-sm text-ink-muted"><?php echo esc_html(pcr_site_config()['descriptor']); ?></p>
      </div>
      <div class="lg:col-span-2" data-reveal="up" style="--d: 120ms">
        <p class="font-mono text-sm text-accent">our story</p>
        <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline('Built one referral at a time.'); ?></h2>
        <table class="log-table mt-8 text-ink">
          <tbody>
            <tr><th scope="row" class="text-accent !opacity-100">2006</th><td>Juan Osorio starts in the roofing trade.</td></tr>
            <tr><th scope="row" class="text-accent !opacity-100">2022</th><td>He opens his own company. The kitchen table is the first office and every job comes from a referral.</td></tr>
            <tr><th scope="row" class="text-accent !opacity-100">today</th><td>The ground floor of his home is the shop and office. J.O. Roofing becomes Pacific Coastline Roofing.</td></tr>
          </tbody>
        </table>
        <p class="mt-8 text-lg leading-relaxed text-ink-muted">He wanted to build something his family would be proud to carry on. The name changes. The people on your roof are the same.</p>
        <p class="mt-6 font-mono text-sm text-ink">juan osorio <span class="text-ink-muted">· founder, project lead</span></p>
        <p class="mt-4 text-sm"><?php echo pcr_confirm('foto de Juan y del equipo'); ?></p>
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
            <?php echo pcr_img('value-' . $v[0], array('class' => 'absolute inset-0 -z-10 h-full w-full object-cover ' . $v[3] . ' grayscale-[0.45] transition duration-700 group-hover:scale-[1.05] group-hover:grayscale-0', 'sizes' => '(min-width: 1024px) 20vw, (min-width: 640px) 50vw, 100vw', 'alt' => '')); ?>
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
  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      array('label' => 'See how we work', 'url' => pcr_url('our-process'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/related-links', null, array('links' => array(
    array('label' => 'How We Work', 'url' => pcr_url('our-process')),
    array('label' => 'Projects', 'url' => pcr_url('projects')),
    array('label' => 'Contact', 'url' => pcr_url('contact')),
  )));
  ?>
</main>

<?php get_footer();
