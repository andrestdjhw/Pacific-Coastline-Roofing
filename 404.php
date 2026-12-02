<?php get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'tiles-red',
    'eyebrow' => '404',
    'title'   => 'We couldn’t find that page.',
    'body'    => 'The page you are looking for may have moved. Use the links below to continue.',
    'ctas'    => array(
      array('label' => 'Go to Homepage', 'url' => pcr_url()),
      array('label' => 'Request an Estimate', 'url' => pcr_url('contact'), 'variant' => 'secondary'),
    ),
  ));
  ?>
</main>

<?php get_footer();
