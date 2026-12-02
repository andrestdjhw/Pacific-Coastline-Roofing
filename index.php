<?php
/**
 * Plantilla de respaldo requerida por WordPress.
 */
get_header(); ?>

<main id="main" class="mx-auto max-w-3xl px-6 py-16">
  <?php while (have_posts()) : the_post(); ?>
    <article class="border-b border-line py-8">
      <h2 class="text-2xl font-semibold text-ink"><a href="<?php the_permalink(); ?>" class="hover:underline"><?php the_title(); ?></a></h2>
      <p class="mt-3 text-ink-muted"><?php echo esc_html(get_the_excerpt()); ?></p>
    </article>
  <?php endwhile; ?>
</main>

<?php get_footer();
