<?php
/**
 * Proceso numerado.
 * Args: title, items [['title' => '', 'body' => '']], item_heading (h2|h3).
 */
$a = wp_parse_args($args, array('title' => '', 'items' => array(), 'item_heading' => 'h3'));
$tag = in_array($a['item_heading'], array('h2', 'h3'), true) ? $a['item_heading'] : 'h3';
?>
<section class="bg-white">
  <div class="mx-auto max-w-6xl px-6 py-16 md:py-24">
    <?php if ($a['title']) : ?>
      <h2 class="max-w-3xl text-3xl font-semibold tracking-tight text-ink"><?php echo esc_html($a['title']); ?></h2>
    <?php endif; ?>
    <ol class="mt-4 divide-y divide-line">
      <?php foreach ($a['items'] as $i => $step) : ?>
        <li class="grid gap-4 py-8 md:grid-cols-12">
          <span class="text-sm font-semibold tracking-widest text-ink-muted md:col-span-2" aria-hidden="true"><?php echo esc_html(str_pad($i + 1, 2, '0', STR_PAD_LEFT)); ?></span>
          <<?php echo $tag; ?> class="text-2xl font-semibold text-ink md:col-span-4"><?php echo esc_html($step['title']); ?></<?php echo $tag; ?>>
          <p class="text-lg leading-relaxed text-ink-muted md:col-span-6"><?php echo esc_html($step['body']); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
