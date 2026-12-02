<?php
/**
 * Residential Roofing — landing B2C (brief p. 8).
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'house-modern',
    'eyebrow' => 'Residential Roofing',
    'title'   => 'Residential Roofing That Respects Your Home',
    'body'    => 'Your home is more than a building. It is an investment that deserves informed decisions and careful work. We help homeowners understand roofing options, the proposed scope, and what to expect throughout the project.',
    'ctas'    => array(
      array('label' => 'Request a Residential Estimate', 'url' => pcr_url('contact', array('type' => 'residential'))),
      array('label' => 'Explore Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Find a Solution That Fits Your Home',
    'image'   => 'metal-dormer',
    'body'  => 'Roof condition, architecture, material preferences, and the requirements of your property all influence the right approach. We discuss options with you before the work begins.',
    'ctas'  => array(
      array('label' => 'Roof Replacement', 'url' => pcr_url('roof-replacement'), 'variant' => 'link'),
      array('label' => 'Roof Repair', 'url' => pcr_url('roof-repair'), 'variant' => 'link'),
    ),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Care Beyond the Roof',
    'image'   => 'roofer-standing',
    'reverse' => true,
    'body'  => 'A roofing project affects the space around your home, too. Our approach emphasizes property protection, safe work practices, and cleanup as part of the project.',
    'tone'  => 'muted',
    'ctas'  => array(array('label' => 'Learn About Our Process', 'url' => pcr_url('our-process'), 'variant' => 'link')),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Materials That Complement Your Property',
    'image'   => 'tiles-plant',
    'body'  => 'Explore shingle, metal and tile roofing options. We help you consider their appearance and suitability for your roof.',
    'ctas'  => array(
      array('label' => 'Asphalt Shingles', 'url' => pcr_url('asphalt-shingle-roofing'), 'variant' => 'link'),
      array('label' => 'Metal Roofing', 'url' => pcr_url('metal-roofing'), 'variant' => 'link'),
      array('label' => 'Tile Roofing', 'url' => pcr_url('tile-roofing'), 'variant' => 'link'),
    ),
  ));

  get_template_part('template-parts/faq', null, array(
    'title' => 'Frequently Asked Questions',
    'items' => array(
      array('q' => 'Do I need to know which material I want?', 'a' => 'No. Start by telling us about your property and roofing concerns so we can discuss the options.'),
    ),
  ));

  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Request a Residential Estimate', 'url' => pcr_url('contact', array('type' => 'residential'))),
      array('label' => 'Explore Roofing Systems', 'url' => pcr_url('roofing-systems'), 'variant' => 'secondary'),
    ),
  ));
  ?>
</main>

<?php get_footer();
