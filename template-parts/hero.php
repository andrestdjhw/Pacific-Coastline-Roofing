<?php
/**
 * Hero con H1 y CTAs.
 * Args: eyebrow, title, body (string|array), ctas,
 *       image (clave de inc/images.php), size (default|large).
 * Con imagen: foto a sangre con degradado. Sin imagen: fondo oscuro con textura.
 */
$a = wp_parse_args($args, array('eyebrow' => '', 'title' => '', 'body' => '', 'ctas' => array(), 'image' => '', 'size' => 'default'));
$large = $a['size'] === 'large';
?>
<section class="is-dark relative isolate overflow-hidden bg-ink text-white">
  <div class="absolute inset-0 -z-10" aria-hidden="true">
    <?php if ($a['image']) : ?>
      <?php echo pcr_img($a['image'], array('class' => 'h-full w-full object-cover animate-hero-zoom', 'sizes' => '100vw', 'eager' => true, 'alt' => '')); ?>
      <div class="absolute inset-0 bg-gradient-to-r from-ink via-ink/80 to-ink/30"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-transparent to-transparent"></div>
    <?php else : ?>
      <?php echo pcr_img('tiles-dark', array('class' => 'h-full w-full object-cover opacity-15 animate-hero-zoom', 'sizes' => '100vw', 'eager' => true, 'alt' => '')); ?>
      <div class="absolute inset-0 bg-gradient-to-br from-ink via-ink/95 to-ink/80"></div>
    <?php endif; ?>
  </div>

  <div class="mx-auto flex max-w-7xl items-end px-6 <?php echo $large ? 'min-h-[min(82vh,56rem)] pb-24 pt-32 md:pb-32' : 'min-h-[min(60vh,38rem)] pb-20 pt-28 md:pb-24'; ?>">
    <div class="max-w-3xl">
      <div class="animate-hero-in"><?php pcr_eyebrow($a['eyebrow'], true); ?></div>
      <h1 class="animate-hero-in mt-5 font-extrabold tracking-tight text-balance <?php echo $large ? 'text-5xl md:text-7xl' : 'text-4xl md:text-6xl'; ?>" style="--d: 120ms"><?php echo esc_html($a['title']); ?></h1>
      <?php if ($a['body']) : ?>
        <div class="animate-hero-in mt-6 max-w-2xl space-y-4" style="--d: 240ms"><?php pcr_paragraphs($a['body'], 'text-lg leading-relaxed text-white/80 md:text-xl'); ?></div>
      <?php endif; ?>
      <?php if ($a['ctas']) : ?>
        <div class="animate-hero-in" style="--d: 360ms"><?php pcr_render_ctas($a['ctas'], true, 'mt-10'); ?></div>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($large) : ?>
    <div class="pointer-events-none absolute bottom-20 left-1/2 hidden -translate-x-1/2 flex-col items-center gap-2 text-xs font-semibold uppercase tracking-[0.3em] text-white/60 md:flex" aria-hidden="true">
      Scroll
      <span class="h-6 w-px animate-pulse bg-white/50"></span>
    </div>
  <?php endif; ?>
</section>
