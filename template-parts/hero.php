<?php
/**
 * Hero con H1 y CTAs.
 * Args: eyebrow, title, body (string|array), ctas.
 */
$a = wp_parse_args($args, array('eyebrow' => '', 'title' => '', 'body' => '', 'ctas' => array()));
?>
<section class="border-b border-line bg-surface">
  <div class="mx-auto max-w-6xl px-6 py-20 md:py-28">
    <div class="max-w-3xl">
      <?php if ($a['eyebrow']) : ?>
        <p class="text-sm font-semibold uppercase tracking-widest text-ink-muted"><?php echo esc_html($a['eyebrow']); ?></p>
      <?php endif; ?>
      <h1 class="mt-3 text-4xl font-semibold tracking-tight text-balance text-ink md:text-5xl"><?php echo esc_html($a['title']); ?></h1>
      <?php if ($a['body']) : ?>
        <div class="mt-6 space-y-4"><?php pcr_paragraphs($a['body'], 'text-lg leading-relaxed text-ink-muted md:text-xl'); ?></div>
      <?php endif; ?>
      <?php pcr_render_ctas($a['ctas'], false, 'mt-10'); ?>
    </div>
  </div>
</section>
