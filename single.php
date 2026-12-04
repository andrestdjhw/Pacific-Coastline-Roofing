<?php
/**
 * Artículo del blog (brief p. 26). Muestra el autor solo si tiene una biografía en su perfil
 * (para no publicar "By admin"); conviene asignar un autor/revisor técnico real.
 */
get_header(); ?>

<main id="main">
  <?php while (have_posts()) : the_post(); ?>
    <?php
    get_template_part('template-parts/hero', null, array(
      'eyebrow' => 'Blog',
      'title'   => get_the_title(),
    ));
    ?>
    <article class="mx-auto max-w-3xl px-6 py-16">
      <p class="font-mono text-sm text-ink-muted">
        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="text-accent hover:underline">← All articles</a>
        · <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
        <?php if (get_the_author_meta('description')) : ?> · By <?php the_author(); ?><?php endif; ?>
      </p>
      <div class="prose prose-lg mt-8 max-w-none">
        <?php the_content(); ?>
      </div>
    </article>
  <?php endwhile; ?>

  <?php
  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      array('label' => 'More Articles', 'url' => get_permalink(get_option('page_for_posts')), 'variant' => 'secondary'),
    ),
  ));
  ?>
</main>

<?php get_footer();
