<?php
/**
 * Grid de tarjetas.
 * Args: eyebrow, title, intro, columns (2|3), item_heading (h2|h3), tone (default|muted|dark), numbered (bool),
 *       items: [['label' => '', 'title' => '', 'body' => '', 'image' => '', 'media' => '', 'link' => ['label', 'url', 'sr']]].
 *       media: foto de la biblioteca (fragmento del nombre de archivo); tiene prioridad sobre image (stock).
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
          <h2 class="<?php echo $a['eyebrow'] ? 'mt-4' : ''; ?> text-3xl font-bold tracking-tight text-balance md:text-4xl <?php echo $dark ? 'text-white' : 'text-ink'; ?>"><?php echo pcr_headline($a['title']); ?></h2>
        <?php endif; ?>
        <?php if ($a['intro']) : ?>
          <div class="mt-5 space-y-4"><?php pcr_paragraphs($a['intro'], 'text-lg leading-relaxed ' . ($dark ? 'text-white/75' : 'text-ink-muted')); ?></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="<?php echo ($a['title'] || $a['intro']) ? 'mt-14' : ''; ?> grid gap-4 md:gap-6 <?php echo esc_attr($grid); ?>">
      <?php $total = count($a['items']); foreach ($a['items'] as $i => $item) : ?>
        <?php $has_link = !empty($item['link']); ?>
        <div data-reveal="up" style="--d: <?php echo (int) ($i % 3) * 120; ?>ms">
          <?php if (!empty($item['image']) || (!empty($item['media']) && pcr_media_id($item['media']))) : // Con foto: tarjeta de foto completa (pcr_photo_card en inc/helpers.php)
            echo pcr_photo_card(array(
              'img'    => (!empty($item['media']) && pcr_media_id($item['media']))
                ? pcr_media_img($item['media'], array('class' => '', 'sizes' => $a['columns'] === 2 ? '(min-width: 768px) 50vw, 100vw' : '(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw'))
                : pcr_img($item['image'], array('class' => '', 'sizes' => $a['columns'] === 2 ? '(min-width: 768px) 50vw, 100vw' : '(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw')),
              'url'    => $has_link ? $item['link']['url'] : '',
              'index'  => sprintf('%02d / %02d', $i + 1, $total),
              'label'  => !empty($item['label']) ? $item['label'] : '',
              'title'  => $item['title'],
              'tag'    => $tag,
              'body'   => !empty($item['body']) ? $item['body'] : '',
              'link'   => $has_link ? $item['link']['label'] : '',
              'sr'     => $has_link && !empty($item['link']['sr']) ? $item['link']['sr'] : '',
              'height' => $a['columns'] === 2 ? 'h-[28rem] lg:h-[34rem]' : 'h-[26rem] lg:h-[30rem]',
              'size'   => $a['columns'] === 2 ? 'lg' : 'md',
            ));
          else : // Sin foto: bloque recto Deep Pacific / Fog con el mismo orden de lectura ?>
            <<?php echo $has_link ? 'a href="' . esc_url($item['link']['url']) . '"' : 'div'; ?> class="group relative flex h-full flex-col p-8 transition-colors duration-300 <?php echo $dark ? 'bg-white/5 ring-1 ring-white/10 hover:bg-white/10' : 'bg-fog text-ink hover:bg-ink hover:text-fog'; ?>">
              <span class="font-mono text-xs text-accent group-hover:text-bridge" aria-hidden="true"><?php printf('%02d / %02d', $i + 1, $total); ?></span>
              <?php if (!empty($item['label'])) : ?><span class="mt-4 font-mono text-sm opacity-75"><?php echo esc_html($item['label']); ?></span><?php endif; ?>
              <<?php echo $tag; ?> class="mt-3 font-display text-xl font-bold uppercase leading-tight md:text-2xl" data-no-split><?php echo esc_html($item['title']); ?></<?php echo $tag; ?>>
              <?php if (!empty($item['body'])) : ?><p class="mt-3 leading-relaxed opacity-80"><?php echo esc_html($item['body']); ?></p><?php endif; ?>
              <?php if ($has_link) : ?>
                <span class="mt-auto inline-flex items-center gap-2 pt-6 font-mono text-sm font-medium"><?php echo esc_html($item['link']['label']); ?><?php if (!empty($item['link']['sr'])) : ?><span class="sr-only"> <?php echo esc_html($item['link']['sr']); ?></span><?php endif; ?> <?php echo pcr_arrow(); ?></span>
              <?php endif; ?>
            </<?php echo $has_link ? 'a' : 'div'; ?>>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
