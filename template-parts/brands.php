<?php
/**
 * Marcas y membresías (fabricantes con los que trabaja PCR + Diamond Certified y NRCA).
 * Logos tomados del sitio anterior (joroofinginc.com), en assets/logos/brands/.
 * CLAUDE_PCR.md §9: los logos de fabricantes van solo cuando 828 confirme la certificación;
 * por eso el texto dice "materials we install" (no "certified installer") y queda un [CONFIRMAR] visible fuera de producción.
 * Los logos se muestran en gris y toman su color al pasar el cursor, para no competir con la paleta de la marca.
 */
$brands = array(
  array('file' => 'diamond-certified', 'name' => 'Diamond Certified', 'role' => 'rated 5.0', 'url' => 'https://www.diamondcertified.org/report/jo-roofing-inc/'),
  array('file' => 'gaf', 'name' => 'GAF', 'role' => 'shingle roofing', 'url' => 'https://www.gaf.com/'),
  array('file' => 'brava', 'name' => 'Brava Roof Tile', 'role' => 'synthetic tile', 'url' => 'https://www.bravarooftile.com/'),
  array('file' => 'mule-hide', 'name' => 'Mule-Hide', 'role' => 'flat roofing / tpo', 'url' => 'https://www.mulehide.com/'),
  array('file' => 'nrca-member', 'name' => 'National Roofing Contractors Association', 'role' => 'nrca member', 'url' => 'https://www.nrca.net/'),
);
$dir = get_template_directory_uri() . '/assets/logos/brands/';
?>
<section class="border-t border-ink/10 bg-white" aria-labelledby="brands-title">
  <div class="mx-auto max-w-7xl px-6 py-16 md:py-20">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between" data-reveal="up">
      <div>
        <p class="font-mono text-sm text-accent">materials and memberships</p>
        <h2 id="brands-title" class="mt-4 text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl">Our Roofing Brands</h2>
      </div>
      <p class="max-w-md font-mono text-sm text-ink-muted">The systems we install and the standards we answer to. <?php echo pcr_confirm('certificaciones de fabricante y uso de logos con el nombre nuevo'); ?></p>
    </div>

    <ul class="mt-12 grid grid-cols-2 border-l border-t border-ink/10 sm:grid-cols-3 lg:grid-cols-5" data-reveal="up" style="--d: 120ms">
      <?php foreach ($brands as $b) : ?>
        <li class="border-b border-r border-ink/10 last:col-span-2 lg:last:col-span-1">
          <a href="<?php echo esc_url($b['url']); ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full flex-col items-center justify-between gap-6 px-6 pb-5 pt-10 transition-colors duration-300 hover:bg-fog">
            <img src="<?php echo esc_url($dir . $b['file'] . '.webp'); ?>" alt="<?php echo esc_attr($b['name']); ?> logo" width="160" height="160" loading="lazy" decoding="async" class="h-24 w-auto max-w-[9rem] object-contain opacity-70 grayscale transition duration-500 group-hover:opacity-100 group-hover:grayscale-0 md:h-28">
            <span class="flex w-full items-center justify-between font-mono text-xs text-ink-muted">
              <span><?php echo esc_html($b['role']); ?></span>
              <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-accent">↗</span>
            </span>
            <span class="sr-only">(opens in a new tab)</span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
