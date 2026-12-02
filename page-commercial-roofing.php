<?php
/**
 * Commercial Roofing — landing B2B (brief p. 7).
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'commercial-vents',
    'eyebrow' => 'Commercial Roofing',
    'title'   => 'Commercial Roofing Built Around Your Building',
    'body'    => 'Commercial roofing requires a clear understanding of the building, the roof system, and the people responsible for the property. We help clients evaluate their roofing needs and plan the work with clear expectations.',
    'ctas'    => array(
      array('label' => 'Discuss Your Commercial Project', 'url' => pcr_url('contact', array('type' => 'commercial'))),
      array('label' => 'View Our Work', 'url' => pcr_url('projects'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Roofing Solutions for Commercial Properties',
    'image'   => 'commercial-metal',
    'body'  => 'Whether you manage an occupied property or coordinate work for a building owner, we discuss the condition of the roof, project requirements and material options before defining the next steps.',
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'A Clear Scope Makes a Difference',
    'body'  => 'We believe effective roofing work begins with communication. Understanding the proposed scope, access needs, materials and scheduling considerations helps everyone involved prepare for the project.',
    'tone'  => 'muted',
    'ctas'  => array(array('label' => 'Learn About Our Process', 'url' => pcr_url('our-process'), 'variant' => 'link')),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Systems and Services',
    'image'   => 'commercial-vent-glass',
    'reverse' => true,
    'body'  => 'Explore TPO, low-slope and metal roofing options, along with installation, replacement, repair and maintenance services. System suitability depends on the building and project requirements.',
    'ctas'  => array(
      array('label' => 'TPO Roofing', 'url' => pcr_url('tpo-roofing'), 'variant' => 'link'),
      array('label' => 'Flat Roofing', 'url' => pcr_url('flat-roofing'), 'variant' => 'link'),
      array('label' => 'Metal Roofing', 'url' => pcr_url('metal-roofing'), 'variant' => 'link'),
      array('label' => 'Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'link'),
    ),
  ));

  get_template_part('template-parts/faq', null, array(
    'title' => 'Frequently Asked Questions',
    'items' => array(
      array('q' => 'Can I submit project specifications?', 'a' => 'Share your available project details when contacting our team so we can review your request.'),
    ),
  ));

  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Discuss Your Commercial Project', 'url' => pcr_url('contact', array('type' => 'commercial'))),
      array('label' => 'View Our Work', 'url' => pcr_url('projects'), 'variant' => 'secondary'),
    ),
  ));
  ?>
</main>

<?php get_footer();
