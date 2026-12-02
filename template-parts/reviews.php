<?php
/**
 * Reseñas reales de clientes (inc/reviews.php).
 * Si no hay reseñas publicadas con autorización, la sección no se muestra.
 * Args: eyebrow, title, limit.
 */
$a = wp_parse_args($args, array('eyebrow' => 'Client Reviews', 'title' => 'What Our Clients Say', 'limit' => 6));
$reviews = pcr_get_reviews($a['limit']);

if (!$reviews) {
  return;
}
?>
<section class="overflow-hidden bg-surface">
  <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <div class="max-w-3xl" data-reveal="up">
      <?php pcr_eyebrow($a['eyebrow']); ?>
      <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-balance text-ink md:text-4xl"><?php echo esc_html($a['title']); ?></h2>
    </div>

    <div class="mt-14 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($reviews as $i => $review) : ?>
        <figure class="relative flex flex-col rounded-3xl bg-white p-8 shadow-sm ring-1 ring-line transition-all duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-ink/10" data-reveal="up" style="--d: <?php echo (int) ($i % 3) * 120; ?>ms">
          <svg class="absolute right-8 top-8 h-10 w-10 text-accent-soft" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M9.3 24.7c-2 0-3.6-.7-4.8-2C3.3 21.3 2.7 19.6 2.7 17.6c0-2.3.7-4.6 2.1-6.8 1.4-2.2 3.4-4.1 6-5.6l1.6 2.2c-1.6 1-2.9 2.2-3.8 3.6-.9 1.3-1.4 2.6-1.4 3.8.3-.1.7-.1 1.1-.1 1.5 0 2.8.5 3.8 1.4 1 .9 1.5 2.2 1.5 3.7s-.5 2.7-1.6 3.7c-1 .8-2.3 1.2-3.7 1.2Zm15.3 0c-2 0-3.6-.7-4.8-2-1.2-1.4-1.8-3.1-1.8-5.1 0-2.3.7-4.6 2.1-6.8 1.4-2.2 3.4-4.1 6-5.6l1.6 2.2c-1.6 1-2.9 2.2-3.8 3.6-.9 1.3-1.4 2.6-1.4 3.8.3-.1.7-.1 1.1-.1 1.5 0 2.8.5 3.8 1.4 1 .9 1.5 2.2 1.5 3.7s-.5 2.7-1.6 3.7c-1 .8-2.3 1.2-3.5 1.2Z"/></svg>

          <?php if ($review['rating']) : ?>
            <div class="flex gap-1 text-accent" role="img" aria-label="<?php echo esc_attr(sprintf('Rated %d out of 5', $review['rating'])); ?>">
              <?php for ($s = 1; $s <= 5; $s++) : ?>
                <svg class="h-5 w-5 <?php echo $s <= $review['rating'] ? '' : 'opacity-20'; ?>" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.2 4.1 1 5.8L10 14.9l-5.3 2.7 1-5.8L1.5 7.7l5.9-.9L10 1.5Z"/></svg>
              <?php endfor; ?>
            </div>
          <?php endif; ?>

          <blockquote class="<?php echo $review['rating'] ? 'mt-5' : ''; ?> flex-1 text-lg leading-relaxed text-ink">
            <p>“<?php echo esc_html($review['text']); ?>”</p>
          </blockquote>

          <figcaption class="mt-8 flex items-center gap-4 border-t border-line pt-6">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-ink font-display font-bold text-white" aria-hidden="true"><?php echo esc_html(mb_strtoupper(mb_substr($review['name'], 0, 1))); ?></span>
            <span>
              <span class="block font-bold text-ink"><?php echo esc_html($review['name']); ?></span>
              <?php $meta = array_filter(array($review['type'], $review['location'], $review['source'] ? 'via ' . $review['source'] : '')); ?>
              <?php if ($meta) : ?>
                <span class="block text-sm text-ink-muted"><?php echo esc_html(implode(' · ', $meta)); ?></span>
              <?php endif; ?>
            </span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
