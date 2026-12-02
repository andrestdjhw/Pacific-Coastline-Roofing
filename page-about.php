<?php
/**
 * About Us (brief p. 21).
 * Pendiente: fotografía de Juan y equipo; validar 20+ años y uso de "formerly J.O. Roofing".
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'tiles-red',
    'eyebrow' => 'About PCR',
    'title'   => 'Built on Experience. Defined by Integrity.',
    'body'    => 'Our story began with a decision to build something of our own. After years of working in roofing, our founder started taking on projects through referrals. A kitchen became the first office, and the business grew one project and one relationship at a time.',
    'ctas'    => array(
      array('label' => 'Meet Our Approach', 'url' => pcr_url('our-process')),
      array('label' => 'View Our Work', 'url' => pcr_url('projects'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Building More Than a Business',
    'body'  => 'The goal was not simply to work independently. It was to build a respected company, create a lasting legacy for the family, and demonstrate what honest work and commitment can achieve.',
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Our Mission',
    'image'   => 'metal-dormer',
    'reverse' => true,
    'body'  => 'To provide quality roofing solutions through honest workmanship, attention to safety, thoughtful material choices, and clear communication throughout each project.',
    'tone'  => 'muted',
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Our Vision',
    'body'  => 'To become a trusted roofing company in our community, recognized for integrity, commitment, innovation, and a team that values responsible work.',
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Our Values',
    'tone'  => 'muted',
    'list'  => array(
      'Honesty in our recommendations.',
      'Integrity in our commitments.',
      'Quality in our workmanship.',
      'Respect for every property.',
      'Safety in the way we approach our work.',
    ),
  ));

  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Meet Our Approach', 'url' => pcr_url('our-process')),
      array('label' => 'View Our Work', 'url' => pcr_url('projects'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/related-links', null, array('links' => array(
    array('label' => 'Our Process', 'url' => pcr_url('our-process')),
    array('label' => 'Safety & Quality', 'url' => pcr_url('quality-and-safety')),
    array('label' => 'Contact', 'url' => pcr_url('contact')),
  )));
  ?>
</main>

<?php get_footer();
