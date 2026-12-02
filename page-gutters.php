<?php
/**
 * Gutter Services (brief p. 14). Confirmar alcance (instalación, reparación, limpieza, materiales) antes de enumerarlo.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'tiles-plant',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Gutter Services in the Bay Area',
    'intro'    => 'Gutters help direct water away from the roof and surrounding areas. We discuss gutter needs in the context of the roof and the property’s drainage requirements.',
    'sections' => array(
      array('image' => 'house-white', 'title' => 'Roofing and Drainage Work Together', 'body' => 'The roof configuration and drainage paths influence how water moves away from the building.'),
      array('title' => 'Evaluate Your Gutter Needs', 'body' => 'Share the concerns you are experiencing so we can discuss the scope that may be appropriate.'),
    ),
    'faq'      => array(
      array('q' => 'Can gutters be evaluated during a roofing project?', 'a' => 'Tell us about your gutter concerns when requesting an estimate so we can discuss the relevant scope.'),
    ),
    'ctas'    => array(
      array('label' => 'Request an Estimate', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
      array('label' => 'Roof Maintenance', 'url' => pcr_url('roof-maintenance')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
