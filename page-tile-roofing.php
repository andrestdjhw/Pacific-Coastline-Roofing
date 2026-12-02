<?php
/**
 * Tile Roofing (brief p. 18). Validar clay/concrete y evaluación estructural; no prometer compatibilidad.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'tiles-red',
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'Tile Roofing Solutions',
    'intro'    => 'Tile roofing can complement a range of architectural styles. Material selection should account for the roof structure, configuration and installation requirements.',
    'sections' => array(
      array('image' => 'tiles-brown', 'title' => 'Appearance and Structure', 'body' => 'The desired profile and the building’s ability to accommodate the system are important considerations.'),
    ),
    'faq'      => array(
      array('q' => 'Can any roof be converted to tile?', 'a' => 'Not necessarily. The structure and roof configuration must be considered.'),
    ),
    'ctas'     => array(
      array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact')),
      array('label' => 'All Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
      array('label' => 'Roof Replacement', 'url' => pcr_url('roof-replacement')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
