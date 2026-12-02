<?php
/**
 * Metal Roofing (brief p. 17). Validar standing seam, paneles, acabados y aplicaciones.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'metal-seam',
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'Metal Roofing Solutions',
    'intro'    => 'Metal roofing can be considered when appearance, roof design and system requirements are important. The appropriate configuration depends on the project.',
    'sections' => array(
      array('image' => 'metal-dormer', 'title' => 'System Details Matter', 'body' => 'Panel configuration, connections and roof details influence the proposed approach.'),
    ),
    'faq'      => array(
      array('q' => 'Is metal roofing suitable for every property?', 'a' => 'Suitability depends on the building, roof configuration and system requirements.'),
    ),
    'ctas'     => array(
      array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact')),
      array('label' => 'All Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
      array('label' => 'Roof Installation', 'url' => pcr_url('roof-installation')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
