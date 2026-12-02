<?php
/**
 * Grid de tarjetas.
 * Args: title, intro, columns (2|3), item_heading (h2|h3), tone,
 *       items: [['label' => '', 'title' => '', 'body' => '', 'link' => ['label', 'url', 'sr']]].
 */
$a = wp_parse_args($args, array('title' => '', 'intro' => '', 'columns' => 3, 'item_heading' => 'h3', 'tone' => 'default', 'items' => array()));
$tag = in_array($a['item_heading'], array('h2', 'h3'), true) ? $a['item_heading'] : 'h3';
$grid = $a['columns'] === 2 ? 'md:grid-cols-2' : 'md:grid-cols-2 lg:grid-cols-3';
?>
<section class="<?php echo $a['tone'] === 'muted' ? 'bg-surface' : 'bg-white'; ?>">
  <div class="mx-auto max-w-6xl px-6 py-16 md:py-24">
    <?php if ($a['title'] || $a['intro']) : ?>
      <div class="max-w-3xl">
        <?php if ($a['title']) : ?>
          <h2 class="text-3xl font-semibold tracking-tight text-balance text-ink"><?php echo esc_html($a['title']); ?></h2>
        <?php endif; ?>
        <?php if ($a['intro']) : ?>
          <div class="mt-4 space-y-4"><?php pcr_paragraphs($a['intro']); ?></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="mt-12 grid gap-6 <?php echo esc_attr($grid); ?>">
      <?php foreach ($a['items'] as $item) : ?>
        <article class="flex flex-col rounded-lg border border-line bg-white p-8">
          <?php if (!empty($item['label'])) : ?>
            <p class="text-sm font-semibold uppercase tracking-widest text-ink-muted"><?php echo esc_html($item['label']); ?></p>
          <?php endif; ?>
          <<?php echo $tag; ?> class="mt-2 text-xl font-semibold text-ink"><?php echo esc_html($item['title']); ?></<?php echo $tag; ?>>
          <?php if (!empty($item['body'])) : ?>
            <p class="mt-3 leading-relaxed text-ink-muted"><?php echo esc_html($item['body']); ?></p>
          <?php endif; ?>
          <?php if (!empty($item['link'])) : ?>
            <a href="<?php echo esc_url($item['link']['url']); ?>" class="mt-auto pt-6 font-semibold text-ink underline underline-offset-4 hover:no-underline">
              <?php echo esc_html($item['link']['label']); ?><?php if (!empty($item['link']['sr'])) : ?><span class="sr-only"> <?php echo esc_html($item['link']['sr']); ?></span><?php endif; ?>
            </a>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
