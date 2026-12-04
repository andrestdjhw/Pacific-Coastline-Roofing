<?php
/**
 * Página del blog (/blog/). Las entradas usan single.php.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'eyebrow' => 'Blog',
    'title'   => 'Roofing Articles and Updates',
    'body'    => 'Practical information to help you understand your roof, the materials involved and what to expect from a project.',
    'image'   => 'shingles-black',
  ));
  get_template_part('template-parts/post-list');
  get_template_part('template-parts/cta', null, array(
    'compact' => true,
    'ctas'    => array(array('label' => 'Schedule an inspection', 'url' => pcr_url('contact'))),
  ));
  ?>
</main>

<?php get_footer();
