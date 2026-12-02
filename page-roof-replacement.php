<?php
/**
 * Roof Replacement (brief p. 11). No prometer plazos, costos ni retiro completo sin inspección.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/detail-page', null, array(
    'image'    => 'shingles-remove',
    'eyebrow'  => 'Roofing Services',
    'title'    => 'Roof Replacement in the Bay Area',
    'intro'    => 'When a roof reaches the point where repairs may no longer address its condition, replacement becomes a decision worth evaluating. We help you understand the existing system and the options available.',
    'sections' => array(
      array('image' => 'shingles-black', 'title' => 'Repair or Replace?', 'body' => 'The condition of the roof, the extent of damage and the needs of the property all matter. An assessment helps establish whether replacement should be considered.'),
      array('title' => 'A Clear Replacement Plan', 'body' => 'We discuss materials, the proposed scope, property protection and the steps involved before work begins.'),
    ),
    'faq'      => array(
      array('q' => 'Will I need to replace my entire roof?', 'a' => 'That depends on the roof condition and the scope of the issue. An assessment helps determine the options.'),
    ),
    'ctas'    => array(
      array('label' => 'Request an Estimate', 'url' => pcr_url('contact')),
      array('label' => 'Explore Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
    'related'  => array(
      array('label' => 'Roof Repair', 'url' => pcr_url('roof-repair')),
      array('label' => 'Roofing Systems', 'url' => pcr_url('roofing-systems')),
      array('label' => 'Our Process', 'url' => pcr_url('our-process')),
    ),
  ));
  ?>
</main>

<?php get_footer();
