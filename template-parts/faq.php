<?php
/**
 * FAQs visibles (sin acordeón, según brief).
 * Args: title, items [['q' => '', 'a' => '']], tone, ctas.
 * Sin title, cada pregunta se imprime como H2.
 */
$a = wp_parse_args($args, array('title' => '', 'items' => array(), 'tone' => 'muted', 'ctas' => array()));
$tag = $a['title'] ? 'h3' : 'h2';
?>
<section class="<?php echo $a['tone'] === 'muted' ? 'bg-surface' : 'bg-white'; ?>">
  <div class="mx-auto grid max-w-6xl gap-8 px-6 py-16 md:grid-cols-12 md:py-24">
    <div class="md:col-span-5">
      <?php if ($a['title']) : ?>
        <h2 class="text-3xl font-semibold tracking-tight text-balance text-ink"><?php echo esc_html($a['title']); ?></h2>
      <?php else : ?>
        <p class="text-sm font-semibold uppercase tracking-widest text-ink-muted">FAQ</p>
      <?php endif; ?>
    </div>
    <div class="divide-y divide-line md:col-span-7">
      <?php foreach ($a['items'] as $item) : ?>
        <div class="py-6 first:pt-0">
          <<?php echo $tag; ?> class="text-xl font-semibold text-ink"><?php echo esc_html($item['q']); ?></<?php echo $tag; ?>>
          <p class="mt-3 text-lg leading-relaxed text-ink-muted"><?php echo esc_html($item['a']); ?></p>
        </div>
      <?php endforeach; ?>
      <?php pcr_render_ctas($a['ctas'], false, 'pt-6'); ?>
    </div>
  </div>
</section>
