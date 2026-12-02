<?php
/**
 * Grid de tarjetas.
 * Args: eyebrow, title, intro, columns (2|3), item_heading (h2|h3), tone (default|muted|dark), numbered (bool),
 *       items: [['label' => '', 'title' => '', 'body' => '', 'image' => '', 'link' => ['label', 'url', 'sr']]].
 * Si la tarjeta tiene link, toda la tarjeta es clicable.
 */
$a = wp_parse_args($args, array('eyebrow' => '', 'title' => '', 'intro' => '', 'columns' => 3, 'item_heading' => 'h3', 'tone' => 'default', 'numbered' => false, 'items' => array()));
$tag = in_array($a['item_heading'], array('h2', 'h3'), true) ? $a['item_heading'] : 'h3';
$grid = $a['columns'] === 2 ? 'md:grid-cols-2' : 'md:grid-cols-2 lg:grid-cols-3';
$dark = $a['tone'] === 'dark';
$bg = $dark ? 'is-dark bg-ink text-white' : ($a['tone'] === 'muted' ? 'bg-surface' : 'bg-white');
?>
<section class="<?php echo esc_attr($bg); ?>">
  <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
    <?php if ($a['title'] || $a['intro']) : ?>
      <div class="max-w-3xl" data-reveal="up">
        <?php pcr_eyebrow($a['eyebrow'], $dark); ?>
        <?php if ($a['title']) : ?>
          <h2 class="<?php echo $a['eyebrow'] ? 'mt-4' : ''; ?> text-3xl font-extrabold tracking-tight text-balance md:text-4xl <?php echo $dark ? 'text-white' : 'text-ink'; ?>"><?php echo esc_html($a['title']); ?></h2>
        <?php endif; ?>
        <?php if ($a['intro']) : ?>
          <div class="mt-5 space-y-4"><?php pcr_paragraphs($a['intro'], 'text-lg leading-relaxed ' . ($dark ? 'text-white/75' : 'text-ink-muted')); ?></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="<?php echo ($a['title'] || $a['intro']) ? 'mt-14' : ''; ?> grid gap-8 <?php echo esc_attr($grid); ?>">
      <?php foreach ($a['items'] as $i => $item) : ?>
        <?php $has_link = !empty($item['link']); ?>
        <article class="group relative flex flex-col overflow-hidden rounded-3xl transition-all duration-500 <?php echo $dark ? 'bg-white/5 ring-1 ring-white/10 hover:bg-white/10' : 'bg-white shadow-sm ring-1 ring-line hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-ink/10'; ?>" data-reveal="up" style="--d: <?php echo (int) ($i % 3) * 120; ?>ms">
          <?php if (!empty($item['image'])) : ?>
            <div class="relative aspect-[16/10] overflow-hidden">
              <?php echo pcr_img($item['image'], array('class' => 'h-full w-full object-cover transition-transform duration-[1.2s] ease-out group-hover:scale-110', 'sizes' => $a['columns'] === 2 ? '(min-width: 768px) 50vw, 100vw' : '(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw')); ?>
              <div class="absolute inset-0 bg-gradient-to-t from-ink/40 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100" aria-hidden="true"></div>
            </div>
          <?php endif; ?>

          <div class="flex flex-1 flex-col p-8">
            <?php if ($a['numbered']) : ?>
              <span class="font-display text-5xl font-extrabold <?php echo $dark ? 'text-accent' : 'text-accent/80'; ?>" aria-hidden="true"><?php echo esc_html(str_pad($i + 1, 2, '0', STR_PAD_LEFT)); ?></span>
            <?php endif; ?>
            <?php if (!empty($item['label'])) : ?>
              <p class="<?php echo $a['numbered'] ? 'mt-6' : ''; ?> text-xs font-bold uppercase tracking-[0.22em] <?php echo $dark ? 'text-white/60' : 'text-accent'; ?>"><?php echo esc_html($item['label']); ?></p>
            <?php endif; ?>
            <<?php echo $tag; ?> class="mt-2 text-xl font-bold md:text-2xl <?php echo $dark ? 'text-white' : 'text-ink'; ?>"><?php echo esc_html($item['title']); ?></<?php echo $tag; ?>>
            <?php if (!empty($item['body'])) : ?>
              <p class="mt-3 leading-relaxed <?php echo $dark ? 'text-white/70' : 'text-ink-muted'; ?>"><?php echo esc_html($item['body']); ?></p>
            <?php endif; ?>
            <?php if ($has_link) : ?>
              <a href="<?php echo esc_url($item['link']['url']); ?>" class="mt-auto inline-flex items-center gap-2 pt-6 font-semibold text-accent after:absolute after:inset-0 after:content-['']">
                <?php echo esc_html($item['link']['label']); ?><?php if (!empty($item['link']['sr'])) : ?><span class="sr-only"> <?php echo esc_html($item['link']['sr']); ?></span><?php endif; ?>
                <?php echo pcr_arrow(); ?>
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
