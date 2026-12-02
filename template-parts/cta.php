<?php
/**
 * CTA final contextual.
 * Args: title, body, ctas.
 */
$a = wp_parse_args($args, array('title' => '', 'body' => '', 'ctas' => array()));
?>
<section class="bg-ink text-white">
  <div class="mx-auto max-w-6xl px-6 py-16 md:py-20">
    <div class="max-w-3xl">
      <?php if ($a['title']) : ?>
        <h2 class="text-3xl font-semibold tracking-tight text-balance md:text-4xl"><?php echo esc_html($a['title']); ?></h2>
      <?php endif; ?>
      <?php if ($a['body']) : ?>
        <div class="mt-4 space-y-4"><?php pcr_paragraphs($a['body'], 'text-lg leading-relaxed text-white/80'); ?></div>
      <?php endif; ?>
      <?php pcr_render_ctas($a['ctas'], true, $a['title'] || $a['body'] ? 'mt-8' : ''); ?>
    </div>
  </div>
</section>
