<?php
/**
 * TPO Roofing (brief p. 19). Validar fabricantes, espesores, fijación y soldadura con el equipo técnico.
 * Fotos reales de la galería (membrana blanca): 13 en el hero, 64 en la sección. Sin stock.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'photo'    => 13,
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'TPO Roofing Solutions',
    'intro'    => 'TPO is a roofing membrane commonly used in low-slope applications. We discuss the suitability of the system in relation to the building and project requirements.',
    'sections' => array(
      array('photo' => 64, 'title' => 'Details Beyond the Membrane', 'body' => 'Drainage, penetrations, seams and the existing roof assembly are important considerations when evaluating a membrane system.'),
    ),
    'faq'      => array(
      array('q' => 'Is TPO the same as flat roofing?', 'a' => 'No. TPO is a type of membrane; flat roofing describes a roof configuration.'),
    ),
    'ctas'     => array(
      array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact')),
      array('label' => 'All Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'Flat Roofing', 'url' => pcr_url('flat-roofing')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
