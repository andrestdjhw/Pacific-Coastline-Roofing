<?php
/**
 * Roof Repair (brief p. 12). No prometer servicio 24/7, reparación inmediata ni diagnóstico remoto.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'flashing',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Roof Repair in the Bay Area',
    'intro'    => 'A visible roof concern may have more than one cause. We help assess the reported issue and discuss repair options based on the condition of the roof.',
    'sections' => array(
      array('image' => 'roofer-standing', 'title' => 'Address the Concern, Not Just the Symptom', 'body' => 'Water entry, damaged roofing materials and deteriorated details may require different approaches. The condition of the affected area helps guide the recommended work.'),
      array('title' => 'Understand the Repair Scope', 'body' => 'We explain the proposed work and any relevant limitations before proceeding.'),
    ),
    'faq'      => array(
      array('q' => 'Can every leak be fixed with a small repair?', 'a' => 'Not necessarily. The source and extent of the problem need to be evaluated before defining a repair.'),
    ),
    'ctas'    => array(
      array('label' => 'Request an Estimate', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Roof Replacement', 'url' => pcr_url('roof-replacement')),
      array('label' => 'Roof Maintenance', 'url' => pcr_url('roof-maintenance')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
    ),
  ));
  ?>
</main>

<?php get_footer();
