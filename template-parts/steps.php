<?php
/**
 * Proceso numerado en línea de tiempo.
 * Args: eyebrow, title, items [['title' => '', 'body' => '']], item_heading (h2|h3), image (opcional, columna fija).
 */
$a = wp_parse_args($args, array('eyebrow' => '', 'title' => '', 'items' => array(), 'item_heading' => 'h3', 'image' => ''));
$tag = in_array($a['item_heading'], array('h2', 'h3'), true) ? $a['item_heading'] : 'h3';
?>
<section class="bg-white">
  <div class="mx-auto grid max-w-7xl gap-16 px-6 py-20 md:py-28 <?php echo $a['image'] ? 'lg:grid-cols-12' : ''; ?>">
    <?php if ($a['image']) : ?>
      <div class="lg:col-span-5">
        <div class="sticky top-28 overflow-hidden rounded-3xl shadow-2xl shadow-ink/10" data-reveal="zoom">
          <?php echo pcr_img($a['image'], array('class' => 'aspect-[4/5] w-full object-cover', 'sizes' => '(min-width: 1024px) 40vw, 100vw')); ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="<?php echo $a['image'] ? 'lg:col-span-7' : 'mx-auto max-w-4xl'; ?>">
      <?php if ($a['title']) : ?>
        <div data-reveal="up">
          <?php pcr_eyebrow($a['eyebrow']); ?>
          <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-ink md:text-4xl"><?php echo esc_html($a['title']); ?></h2>
        </div>
      <?php endif; ?>

      <ol class="relative <?php echo $a['title'] ? 'mt-12' : ''; ?> space-y-6">
        <span class="absolute bottom-8 left-7 top-8 w-px bg-gradient-to-b from-accent via-line to-line" aria-hidden="true"></span>
        <?php foreach ($a['items'] as $i => $step) : ?>
          <li class="relative flex gap-6 md:gap-8" data-reveal="up" style="--d: <?php echo (int) $i * 100; ?>ms">
            <span class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-ink font-display text-lg font-extrabold text-white ring-8 ring-white" aria-hidden="true"><?php echo esc_html(str_pad($i + 1, 2, '0', STR_PAD_LEFT)); ?></span>
            <div class="flex-1 rounded-2xl bg-surface p-6 transition-colors duration-300 hover:bg-accent-soft md:p-8">
              <<?php echo $tag; ?> class="text-xl font-bold text-ink md:text-2xl"><?php echo esc_html($step['title']); ?></<?php echo $tag; ?>>
              <p class="mt-2 text-lg leading-relaxed text-ink-muted"><?php echo esc_html($step['body']); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
