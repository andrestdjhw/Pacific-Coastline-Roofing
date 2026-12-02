<?php
/**
 * Our Work — hub del portafolio (brief p. 24).
 * Los proyectos se gestionan en el CPT "Projects" (pcr_project). Sin placeholders: si no hay proyectos, no se muestra la grilla.
 */
get_header();

$projects = new WP_Query(array(
  'post_type'      => 'pcr_project',
  'posts_per_page' => -1,
  'no_found_rows'  => true,
));
?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'eyebrow' => 'Our Work',
    'title'   => 'Experience You Can See',
    'body'    => 'Every roofing project has a different set of requirements. Explore the materials, scope and project details behind our work.',
  ));
  ?>

  <?php if ($projects->have_posts()) : ?>
    <section class="bg-white">
      <div class="mx-auto grid max-w-6xl gap-8 px-6 py-16 md:grid-cols-2 md:py-24 lg:grid-cols-3">
        <?php while ($projects->have_posts()) : $projects->the_post(); ?>
          <article class="flex flex-col overflow-hidden rounded-lg border border-line">
            <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('large', array('class' => 'aspect-[4/3] w-full object-cover')); ?>
            <?php endif; ?>
            <div class="flex flex-1 flex-col p-6">
              <?php
              $terms = array_merge(
                (array) get_the_terms(get_the_ID(), 'project_division'),
                (array) get_the_terms(get_the_ID(), 'roof_system')
              );
              $terms = array_filter($terms, function ($t) { return $t instanceof WP_Term; });
              ?>
              <?php if ($terms) : ?>
                <p class="text-sm font-semibold uppercase tracking-widest text-ink-muted"><?php echo esc_html(implode(' · ', wp_list_pluck($terms, 'name'))); ?></p>
              <?php endif; ?>
              <h2 class="mt-2 text-xl font-semibold text-ink"><a href="<?php the_permalink(); ?>" class="hover:underline"><?php the_title(); ?></a></h2>
              <?php if (has_excerpt()) : ?>
                <p class="mt-3 text-ink-muted"><?php echo esc_html(get_the_excerpt()); ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endif; ?>

  <?php
  get_template_part('template-parts/cta', null, array(
    'ctas' => array(array('label' => 'Discuss Your Project', 'url' => pcr_url('contact'))),
  ));
  ?>
</main>

<?php get_footer();
