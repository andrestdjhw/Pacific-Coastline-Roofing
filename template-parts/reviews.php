<?php
/**
 * Reseñas de Google vía el plugin Trustindex (wp-reviews-plugin-for-google) + botón para dejar una reseña nueva.
 * - El widget lo pinta el shortcode [trustindex no-registration=google]; su diseño se ajusta en Ajustes > Trustindex.
 * - Si el plugin no está activo, la sección queda solo con la invitación y el botón.
 * - El botón lleva al formulario de reseñas de Google (contact.reviewUrl en inc/site-config.php).
 * Args: eyebrow, title.
 */
$a = wp_parse_args($args, array('eyebrow' => 'client reviews', 'title' => 'What Our Clients Say'));
$pcr_site = pcr_site_config();
$review_url = !empty($pcr_site['contact']['reviewUrl']) ? $pcr_site['contact']['reviewUrl'] : (isset($pcr_site['social']['google']) ? $pcr_site['social']['google'] : '');
$yelp_url = isset($pcr_site['social']['yelp']) ? $pcr_site['social']['yelp'] : '';
$widget = shortcode_exists('trustindex') ? trim(do_shortcode('[trustindex no-registration=google]')) : '';
?>
<section class="overflow-hidden bg-white" id="reviews">
  <div class="mx-auto max-w-7xl px-6 pt-20 pb-12 md:pt-28 md:pb-16">
    <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between" data-reveal="up">
      <div class="max-w-2xl">
        <?php pcr_eyebrow($a['eyebrow']); ?>
        <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline($a['title']); ?></h2>
        <p class="mt-5 text-lg leading-relaxed text-ink-muted">Worked with our team? Tell us how it went. Your feedback helps other property owners and helps us keep improving.</p>
      </div>
      <?php if ($review_url || $yelp_url) : ?>
        <div class="flex shrink-0 flex-wrap gap-3">
          <?php if ($review_url) : ?>
            <a href="<?php echo esc_url($review_url); ?>" target="_blank" rel="noopener noreferrer" class="<?php echo esc_attr(pcr_button_classes('primary')); ?>">
              Leave a review
              <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 14 14 6m-6 0h6v6"/></svg>
              <span class="sr-only"> on Google (opens in a new tab)</span>
            </a>
          <?php endif; ?>
          <?php if ($yelp_url) : ?>
            <a href="<?php echo esc_url($yelp_url); ?>" target="_blank" rel="noopener noreferrer" class="<?php echo esc_attr(pcr_button_classes('secondary')); ?>">Review us on Yelp<span class="sr-only"> (opens in a new tab)</span></a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($widget) : ?>
      <!-- Widget de Trustindex: data-no-motion evita que motion.js le aplique la cortina a sus fotos -->
      <div class="pcr-trustindex mt-14 border-t border-ink/15 pt-10" data-no-motion>
        <?php echo pcr_consent_embed($widget, 'reviews'); // HTML del plugin, sujeto a Cookie settings ?>
      </div>
    <?php endif; ?>
  </div>
</section>
