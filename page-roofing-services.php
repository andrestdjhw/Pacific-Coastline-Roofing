<?php
/**
 * Roofing Services — hub (brief p. 9).
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'roofer-standing',
    'eyebrow' => 'Roofing Services',
    'title'   => 'Roofing Services for the Life of Your Property',
    'body'    => 'Different roofing needs call for different solutions. Whether you are planning a new roof, addressing damage or evaluating the condition of an existing system, we help you understand the next step.',
  ));

  $services = array(
    array('Roof Installation', 'Plan a roofing system around the building, materials and project requirements.', 'roof-installation', 'roofer-work'),
    array('Roof Replacement', 'Evaluate your existing roof and discuss options for replacing the system.', 'roof-replacement', 'shingles-remove'),
    array('Roof Repair', 'Address specific roofing concerns based on an assessment of the affected area.', 'roof-repair', 'flashing'),
    array('Roof Maintenance', 'Discuss ongoing roof care based on the system and property needs.', 'roof-maintenance', 'tiles-red'),
    array('Gutter Services', 'Consider roof drainage and gutter needs as part of protecting your property.', 'gutters', 'tiles-plant'),
  );

  get_template_part('template-parts/cards', null, array(
    'item_heading' => 'h2',
    'items'        => array_map(function ($s) {
      return array(
        'title' => $s[0],
        'body'  => $s[1],
        'image' => $s[3],
        'link'  => array('label' => 'Learn More', 'sr' => 'about ' . $s[0], 'url' => pcr_url($s[2])),
      );
    }, $services),
  ));

  get_template_part('template-parts/cta', null, array(
    'title' => 'Not Sure Which Service You Need?',
    'body'  => 'Tell us about the condition of your roof and the concerns you have. We can discuss which next step makes sense for your property.',
    'ctas'  => array(array('label' => 'Schedule an inspection', 'url' => pcr_url('contact'))),
  ));
  ?>
</main>

<?php get_footer();
