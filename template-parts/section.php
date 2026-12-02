<?php
/**
 * Sección editorial.
 * Args: eyebrow, title, body (string|array), ctas, tone (default|muted), list (array),
 *       image (clave de inc/images.php), reverse (bool: imagen a la izquierda).
 */
$a = wp_parse_args($args, array('eyebrow' => '', 'title' => '', 'body' => '', 'ctas' => array(), 'tone' => 'default', 'list' => array(), 'image' => '', 'reverse' => false));
$bg = $a['tone'] === 'muted' ? 'bg-surface' : 'bg-white';
?>
<section class="<?php echo $bg; ?> overflow-hidden">
  <?php if ($a['image']) : ?>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:gap-20 md:py-28">
      <div class="relative <?php echo $a['reverse'] ? 'md:order-first' : 'md:order-last'; ?>" data-reveal="<?php echo $a['reverse'] ? 'left' : 'right'; ?>">
        <div class="absolute -inset-4 -z-0 translate-x-6 translate-y-6 rounded-3xl bg-accent-soft md:-inset-6" aria-hidden="true"></div>
        <div class="group relative aspect-[4/3] overflow-hidden rounded-3xl shadow-2xl shadow-ink/10">
          <?php echo pcr_img($a['image'], array('class' => 'h-full w-full object-cover transition-transform duration-[1.2s] ease-out group-hover:scale-105')); ?>
        </div>
      </div>
      <div data-reveal="up">
        <?php pcr_eyebrow($a['eyebrow']); ?>
        <h2 class="<?php echo $a['eyebrow'] ? 'mt-4' : ''; ?> text-3xl font-extrabold tracking-tight text-balance text-ink md:text-4xl"><?php echo esc_html($a['title']); ?></h2>
        <div class="mt-6 space-y-4"><?php pcr_paragraphs($a['body']); ?></div>
        <?php get_template_part('template-parts/value-list', null, array('items' => $a['list'])); ?>
        <?php pcr_render_ctas($a['ctas'], false, 'mt-8'); ?>
      </div>
    </div>
  <?php else : ?>
    <div class="mx-auto grid max-w-7xl gap-10 px-6 py-20 md:grid-cols-12 md:py-28">
      <div class="md:col-span-5" data-reveal="up">
        <?php pcr_eyebrow($a['eyebrow']); ?>
        <h2 class="<?php echo $a['eyebrow'] ? 'mt-4' : ''; ?> text-3xl font-extrabold tracking-tight text-balance text-ink md:text-4xl"><?php echo esc_html($a['title']); ?></h2>
      </div>
      <div class="space-y-4 md:col-span-7" data-reveal="up" style="--d: 120ms">
        <?php pcr_paragraphs($a['body']); ?>
        <?php get_template_part('template-parts/value-list', null, array('items' => $a['list'])); ?>
        <?php pcr_render_ctas($a['ctas'], false, 'pt-4'); ?>
      </div>
    </div>
  <?php endif; ?>
</section>
