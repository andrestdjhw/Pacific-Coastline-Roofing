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
  <div class="mx-auto grid max-w-7xl gap-10 px-6 py-20 md:grid-cols-12 md:py-28">
    <div class="md:col-span-4" data-reveal="up">
      <?php pcr_eyebrow('FAQ'); ?>
      <?php if ($a['title']) : ?>
        <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-balance text-ink md:text-4xl"><?php echo esc_html($a['title']); ?></h2>
      <?php endif; ?>
    </div>
    <div class="space-y-4 md:col-span-8">
      <?php foreach ($a['items'] as $i => $item) : ?>
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-line md:p-8" data-reveal="up" style="--d: <?php echo (int) $i * 80; ?>ms">
          <<?php echo $tag; ?> class="flex gap-4 text-lg font-bold text-ink md:text-xl">
            <span class="font-display text-accent" aria-hidden="true">Q.</span>
            <?php echo esc_html($item['q']); ?>
          </<?php echo $tag; ?>>
          <p class="mt-3 pl-9 text-lg leading-relaxed text-ink-muted"><?php echo esc_html($item['a']); ?></p>
        </div>
      <?php endforeach; ?>
      <?php pcr_render_ctas($a['ctas'], false, 'pt-4'); ?>
    </div>
  </div>
</section>
