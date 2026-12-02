<?php
/**
 * Roof Installation (brief p. 10). Validar new construction y retiro de techo existente antes de ampliar el copy.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'roofer-work',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Roof Installation in the Bay Area',
    'intro'    => 'A roofing installation starts with understanding the building, selecting a suitable system, and defining the scope of work. We help you discuss these decisions before work begins.',
    'sections' => array(
      array('image' => 'metal-dormer', 'title' => 'Planning the Right System', 'body' => 'The roof configuration, material requirements and property conditions influence the installation approach. We discuss these factors so you understand the proposed work.'),
      array('title' => 'Preparation and Coordination', 'body' => 'Before installation, we discuss access, site preparation and the steps involved in the agreed scope.'),
    ),
    'faq'      => array(
      array('q' => 'What should I prepare before installation?', 'a' => 'We discuss access and property protection needs with you as part of planning the work.'),
    ),
    'ctas'    => array(
      array('label' => 'Request an Estimate', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Roofing Systems', 'url' => pcr_url('roofing-systems')),
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
    ),
  ));
  ?>
</main>

<?php get_footer();
