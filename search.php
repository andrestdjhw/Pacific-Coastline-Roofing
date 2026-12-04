<?php
/**
 * Resultados de búsqueda (buscador del blog).
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'eyebrow' => 'Blog',
    'title'   => 'Search Articles',
  ));
  get_template_part('template-parts/post-list');
  ?>
</main>

<?php get_footer();
