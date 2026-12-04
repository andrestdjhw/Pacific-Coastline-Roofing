<?php
/**
 * Bloque de áreas de servicio (copy del brief p. 25).
 * Las ciudades salen de pcr_service_areas() (inc/content.php) y solo se muestran si están confirmadas.
 * Args: eyebrow, title, body, image, ctas.
 */
$a = wp_parse_args($args, array(
  'eyebrow' => 'Service Areas',
  'title'   => 'Roofing Services Across the Bay Area',
  'body'    => 'Pacific Coastline Roofing works with residential and commercial clients. Tell us where your property is located so we can discuss availability and the requirements of your project.',
  'image'   => 'house-white',
  'ctas'    => array(),
));
$cities = pcr_service_areas();
$coverage = array(
  array('icon' => 'building', 'title' => 'Commercial Project Coverage', 'body' => 'Commercial project locations are evaluated based on the requirements and scope of the work. Contact our team to discuss your project location.'),
  array('icon' => 'home', 'title' => 'Residential Service Areas', 'body' => 'Share your city or ZIP code when requesting an estimate so we can confirm whether your property is within our residential service area.'),
);
$icons = array(
  'building' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v16m0-10h2a2 2 0 0 1 2 2v8M9 7h2m-2 4h2m-2 4h2"/>',
  'home'     => '<path stroke-linecap="round" stroke-linejoin="round" d="m3 11 9-7 9 7M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/>',
);
?>
<section class="is-dark relative isolate overflow-hidden bg-ink text-white">
  <div class="absolute inset-0 -z-10" aria-hidden="true">
    <?php echo pcr_img($a['image'], array('class' => 'h-full w-full object-cover opacity-25', 'sizes' => '100vw', 'alt' => '')); ?>
    <div class="absolute inset-0 bg-gradient-to-r from-ink via-ink/95 to-ink/75"></div>
  </div>

  <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 md:py-28 lg:grid-cols-12">
    <div class="lg:col-span-5" data-reveal="up">
      <?php pcr_eyebrow($a['eyebrow'], true); ?>
      <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance md:text-4xl"><?php echo pcr_headline($a['title']); ?></h2>
      <p class="mt-6 text-lg leading-relaxed text-white/75"><?php echo esc_html($a['body']); ?></p>

      <?php if ($cities) : ?>
        <ul class="mt-8 flex flex-wrap gap-2" aria-label="Cities we serve">
          <?php foreach ($cities as $city) : ?>
            <li class="inline-flex items-center gap-2 rounded-sm bg-white/10 px-4 py-2 text-sm font-semibold ring-1 ring-white/15">
              <svg class="h-4 w-4 text-bridge" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18s6-5.3 6-10a6 6 0 1 0-12 0c0 4.7 6 10 6 10Zm0-7.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" clip-rule="evenodd"/></svg>
              <?php echo esc_html($city); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php pcr_render_ctas($a['ctas'], true, 'mt-10'); ?>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:col-span-7 lg:self-center">
      <?php foreach ($coverage as $i => $item) : ?>
        <div data-spot class="relative overflow-hidden rounded-3xl bg-white/5 p-8 ring-1 ring-white/10 backdrop-blur-sm transition-colors duration-300 hover:bg-white/10" data-reveal="up" style="--d: <?php echo (int) $i * 120 + 120; ?>ms">
          <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent text-white" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6"><?php echo $icons[$item['icon']]; ?></svg>
          </span>
          <h3 class="mt-6 text-xl font-bold"><?php echo esc_html($item['title']); ?></h3>
          <p class="mt-3 leading-relaxed text-white/70"><?php echo esc_html($item['body']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
