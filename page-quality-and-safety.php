<?php
/**
 * Safety, Quality & Why PCR (brief p. 23).
 * No afirmar certificaciones OSHA, métricas ni protocolos sin documentos.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'house-white',
    'eyebrow' => 'Safety & Quality',
    'title'   => 'Quality Without Shortcuts',
    'body'    => 'We believe the way a roofing project is carried out matters as much as the finished result. Our approach is grounded in honesty, respect, quality and attention to safety.',
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Respect for Your Property',
    'image'   => 'house-modern',
    'body'  => 'Before work begins, we discuss how the project may affect the property and the areas that need protection. Respect continues through the work and the final cleanup.',
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Safety Is Part of the Work',
    'image'   => 'roofer-work',
    'reverse' => true,
    'body'  => 'We value the safety of our team and the people who use the property. Planning and communication are important parts of that commitment.',
    'tone'  => 'muted',
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Honest Recommendations',
    'body'  => 'We want you to understand the proposed materials and scope before making a decision. Clear explanations help you evaluate the investment with confidence.',
  ));

  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Learn About Our Process', 'url' => pcr_url('our-process')),
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/related-links', null, array('links' => array(
    array('label' => 'About', 'url' => pcr_url('about')),
    array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
    array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
  )));
  ?>
</main>

<?php get_footer();
