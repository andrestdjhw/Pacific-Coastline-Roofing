<?php
/**
 * Bloque oscuro de puntos clave para fichas de servicio ("signs to look for", "what shapes an installation"...).
 * Seis tarjetas numeradas con un tinte de la paleta cada una (Marine, Bridge, Fog, Rust...), como el corte del techo.
 * Args: eyebrow, title, intro, items [['title' => '', 'body' => '']].
 */
$a = wp_parse_args($args, array('eyebrow' => '', 'title' => '', 'intro' => '', 'items' => array()));
if (!$a['items']) {
  return;
}
?>
<section class="pcr-layers is-dark relative isolate overflow-hidden text-fog">
  <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <div class="grid gap-6 lg:grid-cols-12 lg:items-end" data-reveal="up">
      <div class="lg:col-span-7">
        <?php if ($a['eyebrow']) : ?><p class="font-mono text-sm text-bridge"><?php echo esc_html($a['eyebrow']); ?></p><?php endif; ?>
        <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance md:text-4xl"><?php echo pcr_headline($a['title']); ?></h2>
      </div>
      <?php if ($a['intro']) : ?>
        <p class="text-lg font-light leading-relaxed text-fog/80 lg:col-span-5"><?php echo esc_html($a['intro']); ?></p>
      <?php endif; ?>
    </div>
    <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($a['items'] as $i => $item) : ?>
        <li data-spot class="pcr-tint-card relative overflow-hidden p-6 md:p-8" data-reveal="up" style="--d: <?php echo (int) ($i % 3) * 100; ?>ms">
          <span class="pcr-tint-num font-mono text-sm font-medium"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
          <h3 class="text-plain mt-4 text-lg font-semibold text-fog md:text-xl"><?php echo esc_html($item['title']); ?></h3>
          <p class="mt-3 leading-relaxed text-fog/75"><?php echo esc_html($item['body']); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
