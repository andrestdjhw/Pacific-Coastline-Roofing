<?php
/**
 * Roof Maintenance (brief p. 13). No presentar programas o contratos recurrentes no confirmados.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'tiles-red',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Roof Maintenance in the Bay Area',
    'intro'    => 'Regular attention to roof condition can help identify concerns before they become more disruptive. We discuss maintenance needs according to the system and property.',
    'sections' => array(
      array('image' => 'commercial-metal', 'title' => 'Care for the Existing System', 'body' => 'Roofing materials, drainage and exposed details can require different types of attention over time.'),
      array('title' => 'Plan the Next Steps', 'body' => 'We discuss observed concerns and potential next steps based on the agreed scope.'),
    ),
    'faq'      => array(
      array('q' => 'How often should a roof be maintained?', 'a' => 'Maintenance needs vary by roof system, condition and exposure. Discuss a suitable approach with our team.'),
    ),
    'ctas'    => array(
      array('label' => 'Request an Estimate', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'Roof Repair', 'url' => pcr_url('roof-repair')),
      array('label' => 'Roofing Systems', 'url' => pcr_url('roofing-systems')),
    ),
  ));
  ?>
</main>

<?php get_footer();
