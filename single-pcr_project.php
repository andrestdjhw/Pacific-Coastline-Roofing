<?php
/**
 * Caso de éxito individual (brief p. 24).
 * Estructura esperada en el editor: Overview (extracto) + H2 The Challenge / Our Approach / The Result.
 */
get_header(); ?>

<main id="main">
  <?php while (have_posts()) : the_post(); ?>
    <?php
    get_template_part('template-parts/hero', null, array(
      'eyebrow' => 'Our Work',
      'title'   => get_the_title(),
      'body'    => has_excerpt() ? get_the_excerpt() : '',
    ));
    ?>

    <?php if (has_post_thumbnail()) : ?>
      <div class="mx-auto max-w-7xl px-6 pt-12">
        <?php the_post_thumbnail('full', array('class' => 'w-full rounded-3xl shadow-2xl shadow-ink/10')); ?>
      </div>
    <?php endif; ?>

    <article class="prose prose-lg mx-auto max-w-3xl px-6 py-16">
      <?php the_content(); ?>
    </article>
  <?php endwhile; ?>

  <?php
  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Discuss a Similar Project', 'url' => pcr_url('contact')),
      array('label' => 'View Our Work', 'url' => pcr_url('projects'), 'variant' => 'secondary'),
    ),
  ));
  ?>
</main>

<?php get_footer();
