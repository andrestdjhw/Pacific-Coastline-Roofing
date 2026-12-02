<?php
/**
 * CTA final contextual con imagen de fondo.
 * Args: eyebrow, title, body, ctas, image (por defecto textura de tejas).
 */
$a = wp_parse_args($args, array('eyebrow' => '', 'title' => '', 'body' => '', 'ctas' => array(), 'image' => 'tiles-dark'));
$compact = !$a['title'] && !$a['body'];
?>
<section class="is-dark relative isolate overflow-hidden bg-ink text-white">
  <div class="absolute inset-0 -z-10" aria-hidden="true">
    <?php echo pcr_img($a['image'], array('class' => 'h-full w-full object-cover opacity-40', 'sizes' => '100vw', 'alt' => '')); ?>
    <div class="absolute inset-0 bg-gradient-to-r from-ink via-ink/90 to-ink/60"></div>
  </div>
  <div class="mx-auto max-w-7xl px-6 <?php echo $compact ? 'py-14' : 'py-24 md:py-32'; ?>">
    <div class="<?php echo $compact ? 'flex flex-col items-start justify-between gap-6 md:flex-row md:items-center' : 'max-w-3xl'; ?>" data-reveal="up">
      <?php if ($compact) : ?>
        <p class="font-display text-2xl font-bold md:text-3xl">Ready for the next step?</p>
      <?php endif; ?>
      <?php pcr_eyebrow($a['eyebrow'], true, 'mb-4'); ?>
      <?php if ($a['title']) : ?>
        <h2 class="text-4xl font-extrabold tracking-tight text-balance md:text-5xl"><?php echo esc_html($a['title']); ?></h2>
      <?php endif; ?>
      <?php if ($a['body']) : ?>
        <div class="mt-5 space-y-4"><?php pcr_paragraphs($a['body'], 'text-lg leading-relaxed text-white/80 md:text-xl'); ?></div>
      <?php endif; ?>
      <?php pcr_render_ctas($a['ctas'], true, $compact ? '' : 'mt-10'); ?>
    </div>
  </div>
</section>
