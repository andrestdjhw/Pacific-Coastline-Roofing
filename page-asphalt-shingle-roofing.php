<?php
/**
 * Asphalt Shingles (brief p. 16). Confirmar fabricantes, colores, perfiles y clasificaciones.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'shingles-black',
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'Asphalt Shingles Solutions',
    'intro'    => 'Asphalt shingles offer a range of profiles and appearances. We discuss options based on the roof configuration, property needs and desired appearance.',
    'sections' => array(
      array('image' => 'shingles-carry', 'title' => 'What to Consider', 'body' => 'The roof slope, existing conditions, material specifications and installation requirements help guide the selection.'),
    ),
    'faq'      => array(
      array('q' => 'Can I choose the shingle appearance?', 'a' => 'We can discuss available options and their suitability for your property.'),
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
