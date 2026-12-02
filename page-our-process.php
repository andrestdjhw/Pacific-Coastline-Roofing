<?php
/**
 * Our Process (brief p. 22). Sin HowTo schema.
 * Pendiente: confirmar responsabilidades de permisos, inspección final, documentación y entrega.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'shingles-carry',
    'eyebrow' => 'Our Process',
    'title'   => 'Clarity From the First Conversation to the Final Details',
    'body'    => 'We believe you should understand what is happening on your property, why it matters, and what comes next.',
  ));

  get_template_part('template-parts/steps', null, array(
    'item_heading' => 'h2',
    'image'        => 'roofer-standing',
    'items'        => array(
      array('title' => 'Listen & Assess', 'body' => 'We begin by discussing your concerns and reviewing the roofing needs of your property.'),
      array('title' => 'Explain the Options', 'body' => 'We discuss materials, the proposed scope and the estimate so you can make an informed decision.'),
      array('title' => 'Coordinate the Work', 'body' => 'We discuss scheduling, applicable permit requirements and the preparation needed for the project.'),
      array('title' => 'Protect & Execute', 'body' => 'We carry out the agreed work with attention to property protection, workmanship and safety.'),
      array('title' => 'Complete & Clean Up', 'body' => 'We address final project details and cleanup so the property is treated with respect through completion.'),
    ),
  ));

  get_template_part('template-parts/cta', null, array(
    'ctas' => array(array('label' => 'Start Your Roofing Project', 'url' => pcr_url('contact'))),
  ));

  get_template_part('template-parts/related-links', null, array('links' => array(
    array('label' => 'Roofing Services', 'url' => pcr_url('roofing-services')),
    array('label' => 'Safety & Quality', 'url' => pcr_url('quality-and-safety')),
    array('label' => 'Our Work', 'url' => pcr_url('projects')),
    array('label' => 'Contact', 'url' => pcr_url('contact')),
  )));
  ?>
</main>

<?php get_footer();
