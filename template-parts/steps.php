<?php
/**
 * Proceso numerado en línea de tiempo.
 * Args: eyebrow, title, items [['title' => '', 'body' => '']], item_heading (h2|h3), image (opcional, columna fija),
 *       bg (número de foto real de obra para el fondo; por defecto 16, cuadrilla trabajando, 1600 px; 0 = fondo claro sin foto).
 * Con foto de fondo la sección es oscura: velo Deep Pacific, tarjetas translúcidas y texto claro.
 */
$a = wp_parse_args($args, array('eyebrow' => '', 'title' => '', 'items' => array(), 'item_heading' => 'h3', 'image' => '', 'photo' => 0, 'bg' => 16));
if ($a['photo']) { $a['image'] = 'photo'; } // foto real de la galería
$tag = in_array($a['item_heading'], array('h2', 'h3'), true) ? $a['item_heading'] : 'h3';
$bg_img = $a['bg'] ? pcr_photo($a['bg'], array('class' => 'h-full w-full object-cover grayscale-[0.25]', 'sizes' => '100vw', 'alt' => '')) : '';
$dark = (bool) $bg_img;
?>
<section class="<?php echo $dark ? 'is-dark relative isolate overflow-clip bg-ink text-fog' : 'bg-white'; ?>">
  <?php if ($dark) : ?>
    <!-- Foto real de obra en ejecución, velada para que el texto se lea -->
    <div class="absolute inset-0 -z-10" aria-hidden="true" data-no-motion>
      <?php echo $bg_img; ?>
      <div class="absolute inset-0 bg-ink/50"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-ink/70 via-ink/20 to-ink/50"></div>
      <div class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-ink/80 to-transparent"></div>
      <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-ink to-transparent"></div>
    </div>
  <?php endif; ?>
  <div class="mx-auto grid max-w-7xl gap-16 px-6 py-20 md:py-28 <?php echo $a['image'] ? 'lg:grid-cols-12' : ''; ?>">
    <?php if ($a['image']) : ?>
      <div class="lg:col-span-5">
        <div class="sticky top-28 overflow-hidden rounded-3xl shadow-2xl shadow-ink/10" data-reveal="zoom">
          <?php echo $a['photo'] ? pcr_photo($a['photo'], array('class' => 'aspect-[4/5] w-full object-cover grayscale-[0.2]', 'sizes' => '(min-width: 1024px) 40vw, 100vw', 'alt' => 'Crew installing underlayment on a Bay Area roof')) : pcr_img($a['image'], array('class' => 'aspect-[4/5] w-full object-cover', 'sizes' => '(min-width: 1024px) 40vw, 100vw')); ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="<?php echo $a['image'] ? 'lg:col-span-7' : 'mx-auto max-w-4xl'; ?>">
      <?php if ($a['title']) : ?>
        <div data-reveal="up">
          <?php pcr_eyebrow($a['eyebrow'], $dark); ?>
          <h2 class="mt-4 text-3xl font-bold tracking-tight <?php echo $dark ? 'text-fog' : 'text-ink'; ?> md:text-4xl"><?php echo pcr_headline($a['title']); ?></h2>
        </div>
      <?php endif; ?>

      <ol class="relative <?php echo $a['title'] ? 'mt-12' : ''; ?> space-y-6">
        <span class="absolute bottom-8 left-7 top-8 w-px bg-gradient-to-b <?php echo $dark ? 'from-bridge via-fog/25 to-fog/10' : 'from-accent via-line to-line'; ?>" aria-hidden="true"></span>
        <?php foreach ($a['items'] as $i => $step) : ?>
          <li class="relative flex gap-6 md:gap-8" data-reveal="up" style="--d: <?php echo (int) $i * 100; ?>ms">
            <span class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-sm font-display text-lg font-bold <?php echo $dark ? 'bg-bridge text-ink shadow-lg shadow-ink/40' : 'bg-ink text-white ring-8 ring-white'; ?>" aria-hidden="true"><?php echo esc_html(str_pad($i + 1, 2, '0', STR_PAD_LEFT)); ?></span>
            <div class="flex-1 p-6 transition-colors duration-300 md:p-8 <?php echo $dark ? 'bg-ink/65 ring-1 ring-inset ring-fog/15 backdrop-blur-sm hover:bg-ink/80 hover:ring-bridge/50' : 'rounded-2xl bg-surface hover:bg-accent-soft'; ?>">
              <<?php echo $tag; ?> class="text-xl font-bold <?php echo $dark ? 'text-fog' : 'text-ink'; ?> md:text-2xl"><?php echo esc_html($step['title']); ?></<?php echo $tag; ?>>
              <p class="mt-2 text-lg leading-relaxed <?php echo $dark ? 'text-fog/80' : 'text-ink-muted'; ?>"><?php echo esc_html($step['body']); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
