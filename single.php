<?php
/**
 * Artículo de Resources (brief p. 26): incluir autor/revisor técnico real y enlace al servicio.
 */
get_header(); ?>

<main id="main">
  <?php while (have_posts()) : the_post(); ?>
    <?php
    get_template_part('template-parts/hero', null, array(
      'eyebrow' => 'Resources',
      'title'   => get_the_title(),
    ));
    ?>
    <article class="mx-auto max-w-3xl px-6 py-16">
      <p class="text-sm text-ink-muted">
        By <?php the_author(); ?> · Updated <time datetime="<?php echo esc_attr(get_the_modified_date('c')); ?>"><?php echo esc_html(get_the_modified_date()); ?></time>
      </p>
      <div class="prose prose-lg mt-8 max-w-none">
        <?php the_content(); ?>
      </div>
    </article>
  <?php endwhile; ?>

  <?php
  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Request an Estimate', 'url' => pcr_url('contact')),
      array('label' => 'More Resources', 'url' => pcr_url('resources'), 'variant' => 'secondary'),
    ),
  ));
  ?>
</main>

<?php get_footer();
