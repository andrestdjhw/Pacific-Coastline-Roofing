<?php
/**
 * Flat Roofing (brief p. 20). No enumerar PVC, EPDM u otros materiales hasta confirmación.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'commercial-vents',
    'eyebrow'  => 'Roofing Systems',
    'title'    => 'Flat Roofing Solutions',
    'intro'    => 'Low-slope roofing requires attention to the roof assembly, drainage and details around penetrations. We help discuss system options based on the needs of the building.',
    'sections' => array(
      array('image' => 'commercial-vent-glass', 'title' => 'Plan for Drainage and Details', 'body' => 'The condition of the existing roof and how water moves across it help inform the proposed scope.'),
    ),
    'faq'      => array(
      array('q' => 'Which flat roofing system should I choose?', 'a' => 'The choice depends on the building, existing conditions and project requirements.'),
    ),
    'ctas'     => array(
      array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact')),
      array('label' => 'All Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
      array('label' => 'TPO Roofing', 'url' => pcr_url('tpo-roofing')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
