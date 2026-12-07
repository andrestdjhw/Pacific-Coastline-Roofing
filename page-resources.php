<?php
/**
 * Resources & FAQs (brief p. 26). Los artículos son entradas (posts) normales de WordPress.
 */
get_header();

$articles = new WP_Query(array(
  'post_type'      => 'post',
  'posts_per_page' => 6,
  'no_found_rows'  => true,
));
?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'shingles-black',
    'eyebrow' => 'Resources',
    'title'   => 'Make Informed Roofing Decisions',
    'body'    => 'Understand the questions, materials and project details that matter before making decisions about your roof.',
  ));

  get_template_part('template-parts/faq', null, array(
    'title' => 'Frequently Asked Questions',
    'tone'  => 'default',
    'items' => pcr_general_faqs(),
  ));
  ?>

  <?php if ($articles->have_posts()) : ?>
    <section class="bg-surface">
      <div class="mx-auto max-w-7xl px-6 py-16 md:py-24">
        <h2 class="text-3xl font-bold tracking-tight text-ink md:text-4xl">Articles</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <?php while ($articles->have_posts()) : $articles->the_post(); ?>
            <article class="group relative flex flex-col rounded-3xl bg-white p-8 shadow-sm ring-1 ring-line transition-all duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-ink/10" data-reveal="up">
              <h3 class="text-xl font-semibold text-ink"><a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0 after:content-['']"><?php the_title(); ?></a></h3>
              <p class="mt-3 text-ink-muted"><?php echo esc_html(get_the_excerpt()); ?></p>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php
  get_template_part('template-parts/cta', null, array(
    'ctas' => array(
      array('label' => 'Schedule an inspection', 'url' => pcr_url('contact')),
      pcr_blog_ready() ? array('label' => 'Read the Blog', 'url' => pcr_url('blog'), 'variant' => 'secondary') : array('label' => 'See how we work', 'url' => pcr_url('our-process'), 'variant' => 'secondary'),
    ),
  ));
  ?>
</main>

<?php get_footer();
