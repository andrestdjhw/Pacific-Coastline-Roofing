<?php
/**
 * Página genérica (Privacy Policy y cualquier página sin plantilla propia).
 */
get_header(); ?>

<main id="main">
  <?php while (have_posts()) : the_post(); ?>
    <?php get_template_part('template-parts/hero', null, array('title' => get_the_title())); ?>
    <div class="prose prose-lg mx-auto max-w-3xl px-6 py-16">
      <?php the_content(); ?>
    </div>
  <?php endwhile; ?>
</main>

<?php get_footer();
