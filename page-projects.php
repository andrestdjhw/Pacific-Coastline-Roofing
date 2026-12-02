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
      <div class="mx-auto grid max-w-7xl gap-8 px-6 py-16 md:grid-cols-2 md:py-24 lg:grid-cols-3">
        <?php while ($projects->have_posts()) : $projects->the_post(); ?>
          <article class="group relative flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-line transition-all duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-ink/10" data-reveal="up">
            <?php if (has_post_thumbnail()) : ?>
              <div class="aspect-[4/3] overflow-hidden"><?php the_post_thumbnail('large', array('class' => 'h-full w-full object-cover transition-transform duration-[1.2s] group-hover:scale-110')); ?></div>
            <?php endif; ?>
            <div class="flex flex-1 flex-col p-8">
              <?php
              $terms = array_merge(
                (array) get_the_terms(get_the_ID(), 'project_division'),
                (array) get_the_terms(get_the_ID(), 'roof_system')
              );
              $terms = array_filter($terms, function ($t) { return $t instanceof WP_Term; });
              ?>
              <?php if ($terms) : ?>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-accent"><?php echo esc_html(implode(' · ', wp_list_pluck($terms, 'name'))); ?></p>
              <?php endif; ?>
              <h2 class="mt-2 text-xl font-semibold text-ink"><a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0 after:content-['']"><?php the_title(); ?></a></h2>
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
