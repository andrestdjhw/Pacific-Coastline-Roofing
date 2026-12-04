<?php
/**
 * 404 (CLAUDE_PCR.md §7): Golden Gate en líneas + "This page didn't hold the line." + link al home.
 */
get_header(); ?>

<main id="main">
  <section class="is-dark relative isolate overflow-hidden bg-ink text-fog">
    <div class="mx-auto max-w-7xl px-6 pb-12 pt-40 md:pb-16 md:pt-48">
      <p class="font-mono text-sm text-bridge">error 404 / page not found</p>
      <h1 class="mt-6 max-w-4xl text-4xl font-bold tracking-tight text-balance md:text-5xl"><?php echo pcr_headline('This page didn’t hold the line.'); ?></h1>
      <p class="mt-6 max-w-xl text-lg font-light text-fog/85">It may have moved when J.O. Roofing became Pacific Coastline Roofing.</p>
      <?php pcr_render_ctas(array(
        array('label' => 'Back to the home page', 'url' => pcr_url()),
        array('label' => 'Schedule an inspection', 'url' => pcr_url('contact'), 'variant' => 'secondary'),
      ), true, 'mt-10'); ?>
    </div>
    <!-- Golden Gate en líneas, debajo del texto (sin encimarse) -->
    <div class="pcr-gg ml-auto w-full max-w-5xl text-fog/30" data-reveal aria-hidden="true">
      <?php echo pcr_graphic('golden-gate', 'block h-auto w-full'); ?>
    </div>
  </section>
</main>

<?php get_footer();
