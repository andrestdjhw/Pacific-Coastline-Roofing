<?php
/**
 * Marcas y membresías, en dos grupos separados (pedido de Juan, revisión 2026-12-07):
 *  - materials: fabricantes cuyos sistemas instala PCR (GAF, Brava, Mule-Hide; Duro-Last y Garland agregados por
 *    Juan en su correo del 2026-12-11, donde dice que están certificados con ambas)
 *  - memberships: Diamond Certified y NRCA, que son membresías y no certificaciones de material
 * La sección sigue en el mismo lugar de la home: la ubicación final de las membresías está pendiente de confirmar.
 * Logos tomados del sitio anterior (joroofinginc.com), en assets/logos/brands/.
 * CLAUDE_PCR.md §9: los logos de fabricantes van solo cuando 828 confirme la certificación;
 * por eso el texto dice "materials we install" (no "certified installer") y queda un [CONFIRMAR] visible fuera de producción.
 * Los logos se muestran en gris y toman su color al pasar el cursor, para no competir con la paleta de la marca.
 * Args: dark (bool) → fondo Deep Pacific con el print del Bay Area; cada logo va sobre una placa Coastal Fog
 *       (los logos son a color y el de GAF es un cuadrado rojo: invertirlos a blanco no funciona).
 */
$a = wp_parse_args($args, array('dark' => false));
$dark = (bool) $a['dark'];
$groups = array(
  array(
    'key'   => 'materials',
    'label' => 'materials we install',
    'note'  => 'Manufacturer systems for shingle, tile and low-slope roofs.',
    'items' => array(
      array('file' => 'gaf', 'name' => 'GAF', 'role' => 'shingle roofing', 'url' => 'https://www.gaf.com/'),
      array('file' => 'brava', 'name' => 'Brava Roof Tile', 'role' => 'synthetic tile', 'url' => 'https://www.bravarooftile.com/'),
      array('file' => 'mule-hide', 'name' => 'Mule-Hide', 'role' => 'flat roofing / tpo', 'url' => 'https://www.mulehide.com/'),
      array('file' => 'duro-last', 'name' => 'Duro-Last', 'role' => 'single-ply membrane', 'url' => 'https://duro-last.com/', 'wide' => true), // logo horizontal: más ancho
      array('file' => 'garland', 'name' => 'Garland', 'role' => 'commercial roofing', 'url' => 'https://www.garlandco.com/'),
    ),
  ),
  array(
    'key'   => 'memberships',
    'label' => 'memberships',
    'note'  => 'Organizations that review and rate our work.',
    'items' => array(
      array('file' => 'diamond-certified', 'name' => 'Diamond Certified', 'role' => 'rated 5.0', 'url' => 'https://www.diamondcertified.org/report/jo-roofing-inc/'),
      array('file' => 'nrca-member', 'name' => 'National Roofing Contractors Association', 'role' => 'nrca member', 'url' => 'https://www.nrca.net/'),
    ),
  ),
);
$dir  = get_template_directory_uri() . '/assets/logos/brands/';
$line = $dark ? 'border-fog/15' : 'border-ink/10';
?>
<section class="<?php echo $dark ? 'is-dark relative isolate overflow-hidden bg-ink text-fog' : 'border-t border-ink/10 bg-white'; ?>" aria-labelledby="brands-title">
  <?php if ($dark) : ?>
    <!-- Print del Bay Area anclado a la derecha (CLAUDE_PCR.md §2), oculto en móvil -->
    <div class="pointer-events-none absolute inset-y-0 right-0 -z-10 hidden w-1/2 text-fog/[0.05] md:block" data-parallax aria-hidden="true">
      <?php echo pcr_graphic('bay-print', 'absolute inset-0 h-full w-full'); ?>
    </div>
  <?php endif; ?>
  <div class="mx-auto max-w-7xl px-6 <?php echo $dark ? 'py-20 md:py-28' : 'py-16 md:py-20'; ?>">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between" data-reveal="up">
      <div>
        <p class="font-mono text-sm <?php echo $dark ? 'text-bridge' : 'text-accent'; ?>">materials and memberships</p>
        <h2 id="brands-title" class="mt-4 text-3xl font-bold tracking-tight text-balance md:text-4xl <?php echo $dark ? 'text-fog' : 'text-ink'; ?>"><?php echo pcr_headline('Our Roofing Brands'); ?></h2>
      </div>
      <p class="max-w-md font-mono text-sm <?php echo $dark ? 'text-fog/70' : 'text-ink-muted'; ?>">The systems we install and the standards we answer to. <?php echo pcr_confirm('certificaciones de fabricante y uso de logos con el nombre nuevo'); ?></p>
    </div>

    <div class="mt-12 grid gap-10 lg:grid-cols-[3fr_2fr] lg:gap-8">
      <?php foreach ($groups as $gi => $g) : $member = $g['key'] === 'memberships'; $gid = 'brands-' . $g['key']; ?>
        <div data-reveal="up" style="--d: <?php echo 120 + $gi * 120; ?>ms">
          <!-- Encabezado del grupo: etiqueta mono + conteo, con la línea de acento solo en membresías -->
          <div class="flex items-baseline justify-between gap-4 border-b pb-3 <?php echo $member ? ($dark ? 'border-bridge' : 'border-accent') : $line; ?>">
            <h3 id="<?php echo esc_attr($gid); ?>" class="font-mono text-sm <?php echo $member ? ($dark ? 'text-bridge' : 'text-accent') : ($dark ? 'text-fog' : 'text-ink'); ?>"><?php echo esc_html($g['label']); ?></h3>
            <span class="font-mono text-xs <?php echo $dark ? 'text-fog/50' : 'text-ink-muted'; ?>" aria-hidden="true"><?php echo esc_html(sprintf('%02d', count($g['items']))); ?></span>
          </div>
          <p class="mt-3 text-sm <?php echo $dark ? 'text-fog/60' : 'text-ink-muted'; ?>"><?php echo esc_html($g['note']); ?></p>

          <ul class="mt-6 grid border-l border-t <?php echo $line; ?> <?php echo $member ? 'grid-cols-2' : 'grid-cols-2 sm:grid-cols-3'; ?> <?php echo $member && $dark ? 'bg-fog/[0.04]' : ''; ?>" aria-labelledby="<?php echo esc_attr($gid); ?>">
            <?php foreach ($g['items'] as $b) : ?>
              <li class="border-b border-r <?php echo $line; ?> <?php echo $member ? '' : 'last:col-span-2 sm:last:col-span-1'; ?>">
                <a href="<?php echo esc_url($b['url']); ?>" target="_blank" rel="noopener noreferrer" class="group flex h-full flex-col items-center justify-between gap-6 px-6 pb-5 pt-10 transition-colors duration-300 <?php echo $dark ? 'hover:bg-fog/[0.06]' : 'hover:bg-fog'; ?>">
                  <?php if ($dark) : ?><span class="flex aspect-square w-full max-w-[10rem] items-center justify-center p-4 shadow-xl shadow-black/20 transition-transform duration-500 group-hover:-translate-y-1 bg-fog"><?php endif; ?>
                  <img src="<?php echo esc_url($dir . $b['file'] . '.webp'); ?>" alt="<?php echo esc_attr($b['name']); ?> logo" width="160" height="160" loading="lazy" decoding="async" class="<?php echo $dark ? 'h-full max-h-28' : 'h-24 md:h-28'; ?> w-auto <?php echo empty($b['wide']) ? 'max-w-[9rem]' : 'max-w-full'; ?> object-contain opacity-70 grayscale transition duration-500 group-hover:opacity-100 group-hover:grayscale-0">
                  <?php if ($dark) : ?></span><?php endif; ?>
                  <span class="flex w-full items-center justify-between font-mono text-xs <?php echo $dark ? 'text-fog/70' : 'text-ink-muted'; ?>">
                    <span><?php echo esc_html($b['role']); ?></span>
                    <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 <?php echo $dark ? 'group-hover:text-bridge' : 'group-hover:text-accent'; ?>">↗</span>
                  </span>
                  <span class="sr-only">(opens in a new tab)</span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
