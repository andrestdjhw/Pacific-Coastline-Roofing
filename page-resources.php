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
    'eyebrow' => 'Resources',
    'title'   => 'Make Informed Roofing Decisions',
    'body'    => 'Understand the questions, materials and project details that matter before making decisions about your roof.',
  ));

  get_template_part('template-parts/faq', null, array(
    'title' => 'Frequently Asked Questions',
    'tone'  => 'default',
    'items' => array(
      array('q' => 'Do you work on commercial and residential properties?', 'a' => 'Yes. We discuss roofing needs for both property types. Contact us with the details of your project.'),
      array('q' => 'How do I request an estimate?', 'a' => 'Share your contact information, property location and roofing concerns through our estimate form.'),
      array('q' => 'How do I know if I need repair or replacement?', 'a' => 'The roof condition and extent of the issue help determine which options should be considered.'),
      array('q' => 'Will you explain the materials before work begins?', 'a' => 'Our approach includes discussing material options and the proposed scope so you understand the work.'),
      array('q' => 'Who handles permits?', 'a' => 'Applicable permit requirements and responsibilities are discussed as part of project coordination.'),
    ),
  ));
  ?>

  <?php if ($articles->have_posts()) : ?>
    <section class="bg-surface">
      <div class="mx-auto max-w-6xl px-6 py-16 md:py-24">
        <h2 class="text-3xl font-semibold tracking-tight text-ink">Articles</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <?php while ($articles->have_posts()) : $articles->the_post(); ?>
            <article class="flex flex-col rounded-lg border border-line bg-white p-6">
              <h3 class="text-xl font-semibold text-ink"><a href="<?php the_permalink(); ?>" class="hover:underline"><?php the_title(); ?></a></h3>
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
      array('label' => 'Request an Estimate', 'url' => pcr_url('contact')),
      array('label' => 'Roofing Services', 'url' => pcr_url('roofing-services'), 'variant' => 'secondary'),
    ),
  ));
  ?>
</main>

<?php get_footer();
