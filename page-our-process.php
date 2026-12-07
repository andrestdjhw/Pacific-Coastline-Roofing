<?php
/**
 * How We Work (CLAUDE_PCR.md §7): fusiona Process y Quality.
 * Mantra, proceso en 5 pasos, tabla de bitácora, muestra del Roof Record y aviso para vecinos.
 * Sin HowTo schema. Pendiente: confirmar responsabilidades de permisos, inspección final y documentación.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'photo'   => 3,
    'eyebrow' => 'how we work',
    'title'   => 'Protect it. Explain it. Leave it better.',
    'body'    => 'Three moments on every project. You shouldn’t have to watch the people working on your roof, so we make everything visible and explain it as we go.',
    'ctas'    => array(array('label' => 'Schedule an inspection', 'url' => pcr_url('contact'))),
  ));

  get_template_part('template-parts/steps', null, array(
    'item_heading' => 'h2',
    // Foto de fondo: cuadrilla en obra (otra toma del mismo proyecto que el fondo por defecto)
    'bg'           => 15,
    'items'        => array(
      array('title' => 'Listen & assess', 'body' => 'We start with your concerns and inspect the roof. You get clear answers about its condition.'),
      array('title' => 'Explain the options', 'body' => 'We’ll tell you what your roof needs. And what it doesn’t. Materials, scope and cost in writing.'),
      array('title' => 'Coordinate', 'body' => 'Schedule, access and preparation are agreed before we start. Neighbors get a note.'),
      array('title' => 'Protect & execute', 'body' => 'Your property gets covered before your roof gets opened. Every layer is photographed before it’s closed.'),
      array('title' => 'Complete & clean up', 'body' => 'We don’t leave until the site is cleaner than we found it. Final walkthrough with you.'),
    ),
  ));
  ?>

  <!-- Bitácora de obra sobre la foto del Bay Bridge y el skyline (la misma del hero de Projects; foto de ambiente, no obra de PCR) -->
  <section class="is-dark relative isolate overflow-hidden bg-ink text-fog">
    <div class="absolute inset-0 -z-10" aria-hidden="true">
      <?php $sf = pcr_media_id('bay-bridge-san-francisco-skyline'); ?>
      <?php if ($sf) echo wp_get_attachment_image($sf, 'full', false, array('class' => 'h-full w-full object-cover object-[65%_50%] grayscale-[0.3]', 'sizes' => '100vw', 'loading' => 'lazy', 'decoding' => 'async')); ?>
      <div class="absolute inset-0 bg-ink/70"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-ink via-ink/75 to-ink/30"></div>
      <!-- Fundido abajo: la sección siguiente (Roof Record) también es Deep Pacific -->
      <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-ink to-transparent"></div>
    </div>
    <div class="mx-auto grid max-w-7xl gap-10 px-6 py-24 md:py-32 lg:grid-cols-3">
      <div data-reveal="up">
        <p class="font-mono text-sm text-bridge">site log</p>
        <h2 class="mt-4 text-3xl font-bold tracking-tight text-fog"><?php echo pcr_headline('Judge us by what we leave.'); ?></h2>
      </div>
      <table class="log-table text-fog lg:col-span-2" data-reveal="up">
        <tbody>
          <tr><th scope="row">project lead</th><td>on site every day</td></tr>
          <tr><th scope="row">property</th><td>covered before the roof is opened</td></tr>
          <tr><th scope="row">site</th><td>cleaned every afternoon</td></tr>
          <tr><th scope="row">nails</th><td>magnetic sweep every afternoon</td></tr>
          <tr><th scope="row">records</th><td>every layer photographed before it’s closed</td></tr>
          <tr><th scope="row">walkthrough</th><td>final walkthrough with you</td></tr>
        </tbody>
      </table>
    </div>
  </section>

  <?php
  get_template_part('template-parts/roof-record');
  get_template_part('template-parts/form-map');

  // Auditoría (punto 7): Safety & Quality no tenía ningún enlace interno.
  get_template_part('template-parts/related-links', null, array('links' => array(
    array('label' => 'Safety & Quality', 'url' => pcr_url('quality-and-safety')),
    array('label' => 'About Us', 'url' => pcr_url('about')),
    array('label' => 'Projects', 'url' => pcr_url('projects')),
  )));
  ?>
</main>

<?php get_footer();
