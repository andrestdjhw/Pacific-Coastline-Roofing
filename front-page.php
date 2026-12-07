<?php
/**
 * Homepage — estructura y copy exactos de PCR_Claude_Code/CLAUDE_PCR.md (§5 y §6).
 * hero + formulario → barra de confianza → dos puertas → elemento firma → how we work → projects
 * → patrimonio (print del Bay Area) → historia → reseña Diamond Certified → CTA final (Golden Gate en líneas).
 * Retícula en tercios. Fotos: solo obra real de la galería (pcr_photo). Datos sin confirmar: pcr_confirm().
 */
get_header();
$c = pcr_site_config()['contact'];
$tel = !empty($c['phone']) ? 'tel:+1' . preg_replace('/\D/', '', $c['phone']) : '';
?>

<main id="main">
  <?php get_template_part('template-parts/home-hero'); ?>

  <?php
  // Justo después de la cinta de credenciales del hero: prueba social primero.
  // 5.9 Reseñas de Google (widget de Trustindex) + botón para dejar una reseña nueva.
  get_template_part('template-parts/reviews');
  // Marcas y membresías (fabricantes, Diamond Certified, NRCA), en Deep Pacific.
  get_template_part('template-parts/brands', null, array('dark' => true));
  ?>

  <!-- 5.3 Dos puertas: Residential / Commercial (CLAUDE_PCR.md §5.3).
       Tarjetas altas de foto completa con el texto encima (referencia: premium.828marketingsolutions.com, "Solutions by project type").
       Toda la tarjeta es el enlace. Hover: la foto se acerca 3 %, la línea con muescas se extiende y la flecha avanza. -->
  <section class="bg-white" aria-labelledby="services-title">
    <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
      <!-- Encabezado de la sección (mismo patrón que "how we work"); las tarjetas quedan como H3 debajo -->
      <div class="max-w-3xl" data-reveal="up">
        <p class="font-mono text-sm text-accent">residential and commercial</p>
        <h2 id="services-title" class="mt-4 w-fit text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline('Our Services'); ?><span class="notched-line mt-4 w-full" data-draw aria-hidden="true"></span></h2>
      </div>
      <ul class="mt-14 grid gap-4 md:grid-cols-2 md:gap-6">
        <?php
        $doors = array(
          array('label' => 'residential', 'photo' => 29, 'title' => 'Your home, covered.', 'body' => 'Never think about your roof again. Every layer documented, every decision explained.', 'link' => 'Residential roofing', 'url' => pcr_url('residential-roofing'), 'extra' => array('label' => 'Explore all services', 'url' => pcr_url('roofing-services'))),
          array('label' => 'commercial', 'photo' => 83, 'title' => 'Your building, on schedule.', 'body' => 'Written scope, schedule and cost before we start. Fewer surprises for the people you answer to.', 'link' => 'Commercial roofing', 'url' => pcr_url('commercial-roofing')),
        );
        foreach ($doors as $i => $door) : ?>
          <li data-reveal="up" style="--d: <?php echo 120 * $i; ?>ms">
            <?php echo pcr_photo_card(array(
              'img'    => pcr_photo($door['photo'], array('class' => '', 'sizes' => '(min-width: 768px) 50vw, 100vw', 'alt' => ucfirst($door['label']) . ' roofing project in the San Francisco Bay Area')),
              'url'    => $door['url'],
              'index'  => sprintf('%02d / 02', $i + 1),
              'label'  => $door['label'],
              'title'  => $door['title'],
              'body'   => $door['body'],
              'link'   => $door['link'],
              'extra'  => isset($door['extra']) ? $door['extra'] : array(),
              'height' => 'h-[30rem] lg:h-[36rem]',
              'size'   => 'lg',
            )); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- 5.4 Elemento firma -->
  <?php get_template_part('template-parts/roof-layers'); ?>

  <!-- 5.5 How we work -->
  <section class="bg-fog">
    <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
      <div class="max-w-3xl" data-reveal="up">
        <p class="font-mono text-sm text-accent">how we work</p>
        <h2 class="mt-4 w-fit text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline('Protect it. Explain it. Leave it better.'); ?><span class="notched-line mt-4 w-full" data-draw aria-hidden="true"></span></h2>
      </div>
      <div class="mt-14 grid gap-4 md:grid-cols-3 md:gap-6">
        <?php
        // Fotos del proyecto de techo plano que Juan mandó por WhatsApp (1600 px, más nítidas que las de la galería).
        // 'photo' queda de respaldo si el adjunto no está en la biblioteca de medios (p. ej. en producción sin migrar).
        $moments = array(
          array('title' => 'Protect it.', 'body' => 'Your property gets covered before your roof gets opened. Gardens, walkways and facades first. Neighbors get a note.', 'media' => 'IMG_3362.', 'photo' => 3, 'alt' => 'New flat roof sealed with metal flashing along the wall of the house, San Francisco'),
          array('title' => 'Explain it.', 'body' => 'We’ll tell you what your roof needs. And what it doesn’t. Every decision in writing, every layer photographed.', 'media' => 'IMG_3367.', 'photo' => 272, 'alt' => 'Vent pipe sealed into the membrane of a new flat roof'),
          array('title' => 'Leave it better.', 'body' => 'We don’t leave until the site is cleaner than we found it. Magnetic sweep every afternoon. Final walkthrough with you.', 'media' => 'IMG_3372.', 'photo' => 273, 'alt' => 'Finished flat roof, clean and clear of debris, overlooking a San Francisco neighborhood'),
        );
        foreach ($moments as $i => $m) : ?>
          <div data-reveal="up" style="--d: <?php echo 120 * $i; ?>ms">
            <?php echo pcr_photo_card(array(
              'img'    => pcr_media_img($m['media'], array('class' => '', 'alt' => $m['alt'])) ?: pcr_photo($m['photo'], array('class' => '', 'alt' => $m['alt'])),
              'index'  => sprintf('%02d / 03', $i + 1),
              'title'  => $m['title'],
              'body'   => $m['body'],
              'height' => 'h-[28rem] lg:h-[32rem]',
            )); ?>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-12" data-reveal="up">
        <?php pcr_render_ctas(array(array('label' => 'Learn how we work', 'url' => pcr_url('our-process'), 'variant' => 'secondary')), false, ''); ?>
      </div>
    </div>
  </section>

  <!-- 5.6 Projects: fichas si hay proyectos confirmados; si no, la galería real 3×2 (sin inventar ciudades). -->
  <section class="bg-white">
    <div class="mx-auto max-w-7xl px-6 py-20 md:py-28">
      <div class="flex flex-wrap items-end justify-between gap-6" data-reveal="up">
        <div class="max-w-2xl">
          <p class="font-mono text-sm text-accent">projects</p>
          <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline('Judge us by what we leave.'); ?></h2>
        </div>
        <a href="<?php echo esc_url(pcr_url('projects')); ?>" class="inline-block py-1 font-mono text-sm font-medium text-accent hover:text-accent-hover">→ View all projects</a>
      </div>
      <?php
      $projects = get_posts(array('post_type' => 'pcr_project', 'numberposts' => 6, 'fields' => 'ids'));
      if ($projects) : ?>
        <div class="mt-12 grid gap-10 md:grid-cols-3">
          <?php foreach ($projects as $pid) {
            get_template_part('template-parts/project-file', null, pcr_project_file_args($pid));
          } ?>
        </div>
      <?php else :
        $gallery = pcr_gallery_photos();
        $names = wp_list_pluck($gallery['categories'], 'name', 'slug');
        // Primero el proyecto más reciente (fotos de Juan, categoría Flat Roofing: 3 fotos); después hasta 2 por categoría.
        $limits = array('flat-roofing' => 3);
        $slugs = array_keys($names);
        usort($slugs, function ($x, $y) use ($limits) { return isset($limits[$y]) - isset($limits[$x]); });
        $picked = array();
        foreach ($slugs as $slug) {
          $max = isset($limits[$slug]) ? $limits[$slug] : 2;
          foreach ($gallery['photos'] as $photo) {
            if (count($picked) >= 6) break 2;
            if (in_array($slug, $photo['cats'], true) && !isset($picked[$photo['id']])) {
              $picked[$photo['id']] = array($photo, $slug);
              if (count(array_filter($picked, function ($p) use ($slug) { return $p[1] === $slug; })) >= $max) break;
            }
          }
        }
        ?>
        <!-- Galería: foto a sangre con número y categoría encima (mismo lenguaje que pcr_photo_card) -->
        <ul class="mt-12 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4">
          <?php foreach (array_values($picked) as $i => $item) : list($photo, $slug) = $item; ?>
            <li data-reveal="up" style="--d: <?php echo 60 * $i; ?>ms">
              <a href="<?php echo esc_url(pcr_url('projects')); ?>" class="group relative isolate block aspect-[4/3] overflow-hidden bg-ink text-fog">
                <?php echo wp_get_attachment_image($photo['id'], 'large', false, array('class' => 'absolute inset-0 -z-10 h-full w-full object-cover grayscale-[0.25] transition-[scale,filter] duration-700 ease-out group-hover:scale-[1.03] group-hover:grayscale-0', 'sizes' => '(min-width: 768px) 33vw, 50vw', 'loading' => 'lazy')); ?>
                <span class="absolute inset-0 -z-10 bg-gradient-to-t from-ink/90 via-ink/20 to-ink/0" aria-hidden="true"></span>
                <span class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-4 font-mono text-xs sm:p-5 sm:text-sm">
                  <span><span class="text-bridge"><?php printf('%02d', $i + 1); ?></span> <?php echo esc_html(strtolower($names[$slug])); ?></span>
                  <span class="hidden text-fog/70 transition-transform duration-300 group-hover:translate-x-1 sm:inline" aria-hidden="true">bay area →</span>
                </span>
                <span class="sr-only"> · view all projects</span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
        <p class="mt-6 text-sm"><?php echo pcr_confirm('fichas de proyecto: nº, ciudad, sistema y alcance'); ?></p>
      <?php endif; ?>
    </div>
  </section>

  <!-- 5.7 Patrimonio: Deep Pacific con el print del Bay Area anclado a la derecha -->
  <section class="is-dark relative isolate overflow-hidden bg-ink text-fog">
    <div class="pointer-events-none absolute inset-y-0 right-0 -z-10 hidden w-[48%] text-fog/20 md:block" data-parallax aria-hidden="true">
      <?php echo pcr_graphic('bay-print', 'absolute inset-0 h-full w-full'); ?>
    </div>
    <div class="mx-auto max-w-7xl px-6 py-24 md:py-32">
      <div class="max-w-xl md:max-w-[50%]" data-reveal="up">
        <p class="font-mono text-sm text-bridge">your roof and your property</p>
        <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance md:text-4xl"><?php echo pcr_headline('Your roof decides more than you think.'); ?></h2>
        <p class="mt-6 text-lg font-light leading-relaxed text-fog/85">In California, your roof shapes whether your home can be insured, what it’s worth when you sell, and how it stands up to wildfire season. We help you understand where yours stands.</p>
        <ul class="mt-10 border-b border-fog/20 font-mono text-sm">
          <?php foreach (array('Your insurer flagged your roof. What now?', 'Roofs, embers and Zone 0', 'When a reroof must be a cool roof') as $i => $topic) : ?>
            <li class="border-t border-fog/20">
              <a href="<?php echo esc_url(pcr_url('resources')); ?>" class="group flex items-center justify-between gap-4 py-4 hover:text-white">
                <span><span class="text-bridge"><?php printf('%02d', $i + 1); ?></span> <?php echo esc_html($topic); ?></span>
                <?php echo pcr_arrow(); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <?php
    // Cinta de condados del Bay Area (pedido de Danny, 2026-12-07). Reusa .pcr-marquee del hero:
    // pausa con hover/foco y se detiene con prefers-reduced-motion (src/index.css).
    // ⚠ VALIDAR con Juan: son los 9 condados de la región, no una lista confirmada de cobertura
    // (Service Areas no lista ciudades hasta confirmarlas). Quitar o ajustar los que no atienda.
    $counties = array('San Francisco', 'San Mateo', 'Marin', 'Alameda', 'Contra Costa', 'Santa Clara', 'Sonoma', 'Napa', 'Solano');
    $county_group = function ($hidden) use ($counties) {
      ob_start(); ?>
      <ul class="pcr-marquee-group flex shrink-0 items-center"<?php echo $hidden ? ' aria-hidden="true"' : ''; ?>>
        <?php for ($r = 0; $r < 2; $r++) : foreach ($counties as $county) : ?>
          <li class="px-8"><?php echo esc_html($county); ?> <span class="text-fog/45">County</span></li>
          <li class="text-bridge" aria-hidden="true">/</li>
        <?php endforeach; endfor; ?>
      </ul>
      <?php return ob_get_clean();
    };
    ?>
    <div class="pcr-marquee relative overflow-hidden border-t border-fog/15 bg-ink/60 font-mono text-sm whitespace-nowrap text-fog/85" role="region" aria-label="San Francisco Bay Area counties we serve">
      <div class="pcr-marquee-track flex w-max py-5">
        <?php echo $county_group(false) . $county_group(true); ?>
      </div>
    </div>
  </section>

  <!-- 5.8 Historia: mitad y mitad (template-parts/split.php), foto a la izquierda -->
  <?php
  ob_start(); ?>
    <p class="font-mono text-sm text-accent">our story</p>
    <h2 class="mt-4 text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline('Same family. Same crew. A new name.'); ?></h2>
    <p class="mt-6 leading-relaxed text-ink-muted">Juan Osorio started in the roofing trade in 2006 and opened his own company, J.O. Roofing, in 2022. It grew the way it still grows: one satisfied customer telling the next. J.O. Roofing is now Pacific Coastline Roofing. New name, same owner, same crews.</p>
    <p class="mt-6 border-t border-ink/15 pt-4 font-mono text-sm text-ink">juan osorio <span class="text-ink-muted">· founder, project lead</span></p>
    <a href="<?php echo esc_url(pcr_url('about')); ?>" class="mt-6 inline-flex py-1 font-mono text-sm font-medium text-accent hover:text-accent-hover">→ Read our story</a>
  <?php
  get_template_part('template-parts/split', null, array(
    'media'   => pcr_photo(71, array('class' => 'absolute inset-0 h-full w-full object-cover grayscale-[0.2] transition-transform duration-[1.2s] ease-out group-hover:scale-[1.03]', 'sizes' => '(min-width: 1024px) 50vw, 100vw', 'alt' => 'Crew installing a roof in the San Francisco Bay Area')),
    'content' => ob_get_clean(),
    'reverse' => true,
  ));
  ?>

  <?php
  // Preguntas frecuentes: respuestas basadas solo en lo que el sitio ya promete (sin plazos, precios ni garantías sin validar).
  get_template_part('template-parts/faq', null, array(
    'title'  => 'Questions before you call',
    // Foto real de la galería como fondo, igual que en las páginas de servicio (antes skyline de stock; auditoría, punto 10)
    'media'  => 'pcr-project-390.webp',
    'tone'   => 'default',
    'class'  => 'border-t border-ink/10',
    'schema' => true,
    'items'  => array(
      array('q' => 'What happens during an inspection?', 'a' => 'We look at your roof, walk you through what we found and give you a clear answer. That includes what your roof doesn’t need. No pressure to sign anything.'),
      array('q' => 'How do I know if I need a repair or a full replacement?', 'a' => 'It depends on the condition of the roof and how far the problem goes. We explain both options in writing, with photos, so you can decide with the full picture.'),
      array('q' => 'How do you protect my property during the work?', 'a' => 'Your property gets covered before your roof gets opened. Gardens, walkways and facades first. Neighbors get a note before we start.'),
      array('q' => 'Who do I talk to while the project is running?', 'a' => 'One project lead, from the first visit to the final walkthrough. The same person is on site every day and answers your questions.'),
      array('q' => 'What happens to the old roofing and the nails?', 'a' => 'The site is cleaned every afternoon, with a magnetic sweep for nails. We don’t leave until it’s cleaner than we found it.'),
      array('q' => 'Do you work on homes and commercial buildings?', 'a' => 'Yes. We work on residential and commercial roofs across the San Francisco Bay Area. Tell us about your property and we’ll take it from there.'),
    ),
    'ctas'   => array(
      array('label' => 'Schedule an inspection', 'url' => '#inspection'),
      array('label' => 'More questions and resources', 'url' => pcr_url('resources'), 'variant' => 'secondary'),
    ),
  ));
  ?>

  <!-- 5.10 CTA final: Coastal Fog. Texto a la izquierda (5/12) y el Golden Gate en líneas a la derecha (7/12),
       apoyado en el borde inferior para que el agua "toque" el footer. La ilustración se dibuja de izquierda a derecha. -->
  <section class="relative isolate overflow-hidden bg-fog">
    <div class="mx-auto grid max-w-7xl gap-12 px-6 pt-24 md:pt-28 lg:grid-cols-12 lg:items-end lg:gap-16">
      <div class="lg:col-span-5 lg:pb-24" data-reveal="up">
        <p class="font-mono text-sm text-accent">holding the line</p>
        <h2 class="mt-4 w-fit text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline('Never think about your roof again.'); ?><span class="notched-line mt-5 w-full" data-draw aria-hidden="true"></span></h2>
        <p class="mt-6 max-w-md text-lg leading-relaxed text-ink-muted">Tell us about your property. We’ll give you a clear answer, including what your roof doesn’t need.</p>
        <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-4">
          <?php pcr_render_ctas(array(array('label' => 'Schedule an inspection', 'url' => pcr_url('contact'))), false, 'mt-0'); ?>
          <?php if ($tel) : ?>
            <p class="font-mono text-sm text-ink-muted">or call <a href="<?php echo esc_url($tel); ?>" class="inline-block py-1 font-medium text-ink hover:text-accent"><?php echo esc_html($c['phone']); ?></a></p>
          <?php endif; ?>
        </div>
      </div>
      <div class="pcr-gg pcr-gg-bleed -mx-6 text-ink lg:col-span-7" data-reveal aria-hidden="true">
        <?php echo pcr_graphic('golden-gate', 'block h-auto w-full'); ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer();
