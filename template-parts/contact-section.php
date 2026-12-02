<?php
/**
 * Sección de contacto con el formulario React (ContactForm).
 * Se usa en /contact/ (H1) y en el Home (H2). Solo debe haber una por página (id único).
 * Args: heading_tag (h1|h2), eyebrow, title, body, image, steps (array), animate_on_load (bool).
 */
$a = wp_parse_args($args, array(
  'heading_tag'     => 'h2',
  'eyebrow'         => 'Request an Estimate',
  'title'           => 'Tell Us About Your Roofing Project',
  'body'            => 'Share a few details about your property and roofing needs. Our team will review your request and discuss the next steps with you.',
  'image'           => 'metal-seam',
  'steps'           => array('Tell us about your property and roofing concerns.', 'We review your request.', 'We discuss the next steps with you.'),
  'animate_on_load' => false,
));
$tag = $a['heading_tag'] === 'h1' ? 'h1' : 'h2';

// En /contact/ el bloque está arriba: animación al cargar. En el Home: al hacer scroll.
$anim_class = $a['animate_on_load'] ? 'animate-hero-in' : '';
?>
<section id="estimate" class="is-dark relative isolate scroll-mt-24 overflow-hidden bg-ink text-white">
  <div class="absolute inset-0 -z-10" aria-hidden="true">
    <?php echo pcr_img($a['image'], array('class' => 'h-full w-full object-cover opacity-30' . ($a['animate_on_load'] ? ' animate-hero-zoom' : ''), 'sizes' => '100vw', 'eager' => $a['animate_on_load'], 'alt' => '')); ?>
    <div class="absolute inset-0 bg-gradient-to-br from-ink via-ink/90 to-ink/70"></div>
  </div>

  <div class="mx-auto grid max-w-7xl gap-12 px-6 py-20 lg:grid-cols-12 lg:py-28">
    <div class="lg:col-span-5">
      <div class="<?php echo $anim_class; ?>" <?php echo $a['animate_on_load'] ? '' : 'data-reveal="up"'; ?>><?php pcr_eyebrow($a['eyebrow'], true); ?></div>
      <<?php echo $tag; ?> class="<?php echo $anim_class; ?> mt-5 font-extrabold tracking-tight text-balance <?php echo $tag === 'h1' ? 'text-4xl md:text-6xl' : 'text-4xl md:text-5xl'; ?>" <?php echo $a['animate_on_load'] ? '' : 'data-reveal="up"'; ?> style="--d: 120ms"><?php echo esc_html($a['title']); ?></<?php echo $tag; ?>>
      <p class="<?php echo $anim_class; ?> mt-6 text-lg leading-relaxed text-white/80 md:text-xl" <?php echo $a['animate_on_load'] ? '' : 'data-reveal="up"'; ?> style="--d: 240ms"><?php echo esc_html($a['body']); ?></p>

      <?php if ($a['steps']) : ?>
        <ol class="<?php echo $anim_class; ?> mt-12 space-y-5" <?php echo $a['animate_on_load'] ? '' : 'data-reveal="up"'; ?> style="--d: 360ms">
          <?php foreach ($a['steps'] as $i => $step) : ?>
            <li class="flex items-center gap-4">
              <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 font-display font-bold ring-1 ring-white/20" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
              <span class="text-white/85"><?php echo esc_html($step); ?></span>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </div>

    <div class="lg:col-span-7">
      <div id="pcr-contact-form" class="<?php echo $anim_class; ?> rounded-3xl bg-white p-6 text-ink shadow-2xl shadow-black/30 md:p-10" <?php echo $a['animate_on_load'] ? '' : 'data-reveal="up"'; ?> style="--d: 200ms">
        <noscript><p class="text-ink-muted">Please enable JavaScript to submit the estimate form.</p></noscript>
      </div>
    </div>
  </div>
</section>
