<?php
/**
 * Sección editorial.
 * Args: eyebrow, title, body (string|array), ctas, tone (default|muted), list (array),
 *       image (clave de inc/images.php), media (fragmento del nombre de archivo en la biblioteca de medios),
 *       reverse (bool: imagen a la izquierda).
 */
$a = wp_parse_args($args, array('eyebrow' => '', 'title' => '', 'body' => '', 'ctas' => array(), 'tone' => 'default', 'list' => array(), 'image' => '', 'photo' => 0, 'media' => '', 'reverse' => false));
$bg = $a['tone'] === 'muted' ? 'bg-surface' : 'bg-white';
// Con foto: mitad y mitad (template-parts/split.php), foto a sangre y texto enmarcado por la línea con muescas.
if ($a['image'] || $a['photo'] || ($a['media'] && pcr_media_id($a['media']))) {
    $img_class = 'absolute inset-0 h-full w-full object-cover grayscale-[0.2] transition-transform duration-[1.2s] ease-out group-hover:scale-[1.03]';
    $media = $a['media'] && pcr_media_id($a['media'])
      ? pcr_media_img($a['media'], array('class' => $img_class, 'sizes' => '(min-width: 1024px) 50vw, 100vw'))
      : ($a['photo']
      ? pcr_photo($a['photo'], array('class' => $img_class, 'sizes' => '(min-width: 1024px) 50vw, 100vw', 'alt' => 'Roofing project in the San Francisco Bay Area'))
      : pcr_img($a['image'], array('class' => $img_class, 'sizes' => '(min-width: 1024px) 50vw, 100vw')));
    ob_start();
    pcr_eyebrow($a['eyebrow']); ?>
    <h2 class="<?php echo $a['eyebrow'] ? 'mt-4' : ''; ?> text-3xl font-bold tracking-tight text-balance text-ink md:text-4xl"><?php echo pcr_headline($a['title']); ?></h2>
    <div class="mt-6 space-y-4"><?php pcr_paragraphs($a['body']); ?></div>
    <?php get_template_part('template-parts/value-list', null, array('items' => $a['list'])); ?>
    <?php pcr_render_ctas($a['ctas'], false, 'mt-8');
    $content = ob_get_clean();
    get_template_part('template-parts/split', null, array('media' => $media, 'content' => $content, 'reverse' => $a['reverse'], 'bg' => $bg));
    return;
}
?>
<section class="<?php echo $bg; ?> pcr-glow relative isolate overflow-hidden" style="--gx0: 20%; --gy0: 40%">
  <?php
    // Sección sin foto = "declaración", mitad y mitad como las secciones con foto (misma retícula que template-parts/split.php):
    // - izquierda: título dentro de una tarjeta translúcida que entra desde la izquierda y luego levita (src/index.css, .pcr-levitate)
    // - derecha: el párrafo grande entra desde la derecha y sus palabras se encienden al hacer scroll (gsap-motion.js, initStatementGsap)
    // Detrás de la tarjeta: el print del Bay Area muy tenue y el difuminado naranja que recorre el borde (.pcr-glow).
    $paras = array_values(array_filter((array) $a['body']));
    $lead  = $paras ? array_shift($paras) : '';
    ?>
    <div class="pointer-events-none absolute inset-y-0 left-0 -z-10 hidden w-1/2 text-ink/[0.07] lg:block" data-parallax aria-hidden="true">
      <?php echo pcr_graphic('bay-print', 'absolute inset-0 h-full w-full'); ?>
    </div>
    <div class="grid items-center gap-10 py-16 md:py-24 lg:min-h-[min(80vh,46rem)] lg:grid-cols-2 lg:gap-0 lg:py-28">
      <div class="px-6 sm:px-10 lg:pr-16 xl:pr-20 lg:pl-[max(4rem,calc((100vw_-_80rem)*0.4_+_1.5rem))]">
        <div class="pcr-slide" data-reveal="left">
          <div class="pcr-levitate min-w-0 max-w-xl bg-white/50 p-6 shadow-2xl shadow-ink/10 ring-1 ring-inset ring-white/70 backdrop-blur-md md:p-12">
            <?php pcr_eyebrow($a['eyebrow']); ?>
            <h2 class="<?php echo $a['eyebrow'] ? 'mt-4' : ''; ?> hyphens-auto break-words text-[1.625rem] font-bold leading-tight tracking-tight text-balance text-ink sm:text-3xl lg:text-4xl"><?php echo pcr_headline($a['title']); ?></h2>
            <span class="notched-line mt-8 w-full text-ink" data-draw aria-hidden="true"></span>
          </div>
        </div>
      </div>
      <div class="px-6 sm:px-10 lg:pl-16 xl:pl-20 lg:pr-[max(4rem,calc((100vw_-_80rem)*0.4_+_1.5rem))]">
        <div class="pcr-slide max-w-xl" data-reveal="right" style="--d: 150ms">
          <?php if ($lead) : ?>
            <p class="pcr-statement text-2xl font-light leading-snug tracking-tight text-ink md:text-3xl lg:text-[2rem] lg:leading-[1.3]" data-statement>
              <?php foreach (preg_split('/\s+/', trim($lead)) as $w) : ?><span data-word><?php echo esc_html($w); ?></span> <?php endforeach; ?>
            </p>
          <?php endif; ?>
          <?php if ($paras || $a['list'] || $a['ctas']) : ?>
            <div class="<?php echo $lead ? 'mt-8' : ''; ?> space-y-4">
              <?php pcr_paragraphs($paras); ?>
              <?php get_template_part('template-parts/value-list', null, array('items' => $a['list'])); ?>
              <?php pcr_render_ctas($a['ctas'], false, 'pt-4'); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
</section>
