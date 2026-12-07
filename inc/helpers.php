<?php

/**
 * URL interna a partir de un slug: pcr_url('contact', ['type' => 'commercial']).
 */
/**
 * El Blog se enlaza (footer, Resources) y entra al sitemap solo con al menos 3 artículos publicados
 * (auditoría de Eunice 2026-12-07, punto 3). La página /blog/ sigue existiendo.
 */
function pcr_blog_ready() {
  static $ready = null;
  if ($ready === null) {
    $count = wp_count_posts('post');
    $ready = isset($count->publish) && (int) $count->publish >= 3;
  }
  return $ready;
}

function pcr_url($path = '', $query = array()) {
  $url = $path === '' ? home_url('/') : home_url('/' . trim($path, '/') . '/');
  return $query ? add_query_arg($query, $url) : $url;
}

/**
 * Flecha que se desplaza al pasar el cursor (el enlace debe tener la clase "group").
 */
function pcr_arrow($class = 'h-4 w-4') {
  return '<svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" class="' . esc_attr($class) . ' shrink-0 transition-transform duration-300 group-hover:translate-x-1"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.64l-3.72-3.72a.75.75 0 1 1 1.06-1.06l5 5a.75.75 0 0 1 0 1.06l-5 5a.75.75 0 1 1-1.06-1.06l3.72-3.72H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>';
}

/**
 * Clases de botón. $inverse se usa sobre fondos oscuros.
 */
function pcr_button_classes($variant = 'primary', $inverse = false) {
  // Botones rectos con etiqueta en IBM Plex Mono (propuesta de marca, mockup web p. 56)
  $base = 'group inline-flex items-center justify-center gap-2 rounded-sm px-6 py-3.5 font-mono text-sm font-medium transition-colors duration-300';

  if ($variant === 'link') {
    return 'group inline-flex items-center gap-2 py-1 font-semibold ' . ($inverse ? 'text-white' : 'text-accent hover:text-accent-hover');
  }

  if ($variant === 'secondary') {
    return $base . ($inverse
      ? ' text-white ring-1 ring-inset ring-white/40 hover:bg-white hover:text-ink'
      : ' text-ink ring-1 ring-inset ring-ink/20 hover:bg-ink hover:text-white hover:ring-ink');
  }

  return $base . ' bg-accent text-white hover:bg-accent-hover';
}

/**
 * Renderiza una fila de CTAs: [['label' => '', 'url' => '', 'variant' => 'primary|secondary|link', 'sr' => '']].
 */
function pcr_render_ctas($ctas, $inverse = false, $class = 'mt-8') {
  if (empty($ctas)) {
    return;
  }

  echo '<div class="flex flex-wrap items-center gap-x-6 gap-y-4 ' . esc_attr($class) . '">';
  foreach ($ctas as $cta) {
    $variant = isset($cta['variant']) ? $cta['variant'] : 'primary';
    printf(
      '<a href="%s" class="%s">%s%s%s</a>',
      esc_url($cta['url']),
      esc_attr(pcr_button_classes($variant, $inverse)),
      esc_html($cta['label']),
      !empty($cta['sr']) ? '<span class="sr-only"> ' . esc_html($cta['sr']) . '</span>' : '',
      $variant === 'secondary' ? '' : pcr_arrow()
    );
  }
  echo '</div>';
}

/**
 * Eyebrow en IBM Plex Mono minúsculas (voz de bitácora, mockup 19_MOCKUP_WEB_HERO.png).
 * Iron Oxide sobre claro, Bridge Orange sobre oscuro.
 */
function pcr_eyebrow($text, $dark = false, $extra = '') {
  if (!$text) {
    return;
  }
  printf(
    '<p class="font-mono text-sm lowercase %s %s">%s</p>',
    $dark ? 'text-bridge' : 'text-accent',
    esc_attr($extra),
    esc_html($text)
  );
}

/**
 * Imprime uno o varios párrafos.
 */
function pcr_paragraphs($body, $class = 'text-lg leading-relaxed text-ink-muted') {
  foreach ((array) $body as $paragraph) {
    echo '<p class="' . esc_attr($class) . '">' . esc_html($paragraph) . '</p>';
  }
}

/**
 * Foto real de obra (galería importada del sitio actual: Medios → pcr-project-NNN.webp).
 * Propuesta de marca: solo fotos reales de PCR para proyectos. Devuelve '' si la foto no existe.
 * $opts: class, sizes, eager (bool), alt.
 */
function pcr_photo_id($n) {
  static $cache = array();
  $n = str_pad((string) (int) $n, 3, '0', STR_PAD_LEFT);
  if (!isset($cache[$n])) {
    global $wpdb;
    $cache[$n] = (int) $wpdb->get_var($wpdb->prepare(
      "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1",
      '%/pcr-project-' . $n . '.webp'
    ));
  }
  return $cache[$n];
}

/**
 * ID de un adjunto de la biblioteca de medios a partir de un fragmento de su nombre de archivo.
 * Sirve para imágenes subidas a mano (no dependen del ID, que cambia entre Local y producción).
 */
function pcr_media_id($fragment) {
  static $cache = array();
  if (!isset($cache[$fragment])) {
    global $wpdb;
    $cache[$fragment] = (int) $wpdb->get_var($wpdb->prepare(
      "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id DESC LIMIT 1",
      '%' . $wpdb->esc_like($fragment) . '%'
    ));
  }
  return $cache[$fragment];
}

/**
 * <img> de un adjunto de la biblioteca de medios a partir de un fragmento de su nombre de archivo
 * (p. ej. las fotos que mandó Juan por WhatsApp: 'IMG_3371.', sin extensión para que valga en .jpg y .webp). Mismas opciones que pcr_photo().
 * El alt sale del adjunto si no se pasa uno.
 */
function pcr_media_img($fragment, $opts = array()) {
  $id = pcr_media_id($fragment);
  if (!$id) {
    return '';
  }
  $o = wp_parse_args($opts, array('class' => '', 'sizes' => '(min-width: 1024px) 66vw, 100vw', 'eager' => false, 'alt' => null));
  $attr = array('class' => $o['class'], 'sizes' => $o['sizes'], 'decoding' => 'async', 'loading' => $o['eager'] ? 'eager' : 'lazy');
  if ($o['eager']) {
    $attr['fetchpriority'] = 'high';
  }
  if ($o['alt'] !== null) {
    $attr['alt'] = $o['alt'];
  }
  return wp_get_attachment_image($id, 'full', false, $attr);
}

function pcr_photo($n, $opts = array()) {
  $id = pcr_photo_id($n);
  if (!$id) {
    return '';
  }
  $o = wp_parse_args($opts, array('class' => '', 'sizes' => '(min-width: 1024px) 66vw, 100vw', 'eager' => false, 'alt' => null));
  $attr = array('class' => $o['class'], 'sizes' => $o['sizes'], 'decoding' => 'async');
  if ($o['eager']) {
    $attr['loading'] = 'eager';
    $attr['fetchpriority'] = 'high';
  } else {
    $attr['loading'] = 'lazy';
  }
  if ($o['alt'] !== null) {
    $attr['alt'] = $o['alt'];
  }
  return wp_get_attachment_image($id, 'full', false, $attr);
}

/**
 * Marcador visible de dato pendiente: [CONFIRMAR: …] (no se inventan datos).
 * Se muestra en Local y staging; en producción se oculta salvo que PCR_SHOW_PLACEHOLDERS sea true.
 */
function pcr_show_placeholders() {
  return defined('PCR_SHOW_PLACEHOLDERS') ? (bool) PCR_SHOW_PLACEHOLDERS : wp_get_environment_type() !== 'production';
}

function pcr_confirm($what, $dark = false) {
  if (!pcr_show_placeholders()) {
    return '';
  }
  return sprintf(
    '<span class="inline-block rounded-sm border border-dashed px-1.5 font-mono text-[0.8em] font-medium normal-case tracking-normal %s">[CONFIRMAR: %s]</span>',
    $dark ? 'border-bridge/70 text-bridge' : 'border-accent/60 text-accent',
    esc_html($what)
  );
}

/**
 * SVG de assets/graphics inline (para que herede currentColor).
 */
function pcr_graphic($name, $class = '') {
  $file = get_theme_file_path('/assets/graphics/' . sanitize_file_name($name) . '.svg');
  if (!file_exists($file)) {
    return '';
  }
  $svg = file_get_contents($file);
  return $class ? preg_replace('/<svg /', '<svg class="' . esc_attr($class) . '" ', $svg, 1) : $svg;
}

/**
 * Tarjeta de foto completa con el texto encima (lenguaje común del sitio; referencia: premium.828marketingsolutions.com).
 * Foto a sangre + degradado Deep Pacific desde abajo + etiqueta mono + titular con línea con muescas + texto + enlace.
 * Hover (si hay url): la foto se acerca 3 % y recupera color, la línea se extiende y la flecha avanza. Toda la tarjeta es el enlace.
 *
 * Args:
 *   img     HTML de la imagen (pcr_photo / pcr_img / wp_get_attachment_image); se le añaden las clases de la tarjeta.
 *   url     Enlace de toda la tarjeta (opcional). Sin url la tarjeta es un bloque informativo.
 *   index   "01 / 03" arriba a la izquierda (opcional, string).
 *   label   Etiqueta mono sobre el titular (opcional).
 *   title   Titular. tag: h2|h3 (default h3).
 *   body    Texto (opcional).
 *   link    Texto del enlace (opcional; requiere url). sr: texto extra para lectores de pantalla.
 *   height  Clases de altura (default 'h-[26rem] lg:h-[32rem]').
 *   size    'lg' (titular grande, para 1–2 columnas) | 'md' (3–4 columnas).
 *   tilt    Inclinación 3D al pasar el cursor (default true con url).
 *   extra   Segundo enlace junto al principal: array('label' => '', 'url' => ''). Requiere url y link.
 *           Como un <a> no puede ir dentro de otro, la tarjeta pasa a ser un <div> y el enlace principal
 *           se estira sobre toda la tarjeta (after:inset-0); el segundo enlace queda encima (z-10).
 */
function pcr_photo_card($args) {
  $a = wp_parse_args($args, array('img' => '', 'url' => '', 'index' => '', 'label' => '', 'title' => '', 'tag' => 'h3', 'body' => '', 'link' => '', 'sr' => '', 'height' => 'h-[26rem] lg:h-[32rem]', 'size' => 'md', 'tilt' => null, 'extra' => array()));
  $tag = in_array($a['tag'], array('h2', 'h3'), true) ? $a['tag'] : 'h3';
  $has_url = (bool) $a['url'];
  $tilt = $a['tilt'] === null ? $has_url : (bool) $a['tilt'];
  $extra = ($has_url && $a['link'] && !empty($a['extra']['label']) && !empty($a['extra']['url'])) ? $a['extra'] : array();
  $el = ($has_url && !$extra) ? 'a' : 'div';
  $lg = $a['size'] === 'lg';

  // Clases de la foto: a sangre, detrás del texto, con zoom/color al pasar el cursor.
  $img = preg_replace('/class="/', 'class="absolute inset-0 -z-10 h-full w-full object-cover grayscale-[0.25] transition-[scale,filter] duration-700 ease-out group-hover:scale-[1.03] group-hover:grayscale-0 ', $a['img'], 1);
  // sizes según el ancho real de la foto: la tarjeta es vertical y de alto fijo, así que una foto 16:9 en object-cover
  // se pinta más ancha que la tarjeta (≈ 920px CSS a 32rem de alto, ≈ 760px a 26rem). Con el sizes de la columna (33vw)
  // el navegador elegía una versión de ~1000px y la estiraba ×3 en pantallas retina.
  $img = preg_replace('/\ssizes="[^"]*"/', ' sizes="(min-width: 1024px) max(50vw, 920px), max(100vw, 760px)"', $img, 1);

  ob_start(); ?>
  <<?php echo $el; ?><?php echo $el === 'a' ? ' href="' . esc_url($a['url']) . '"' : ''; ?><?php echo $tilt ? ' data-tilt' : ''; ?> class="pcr-photo-card group relative isolate flex flex-col justify-end overflow-hidden bg-ink text-fog shadow-xl shadow-ink/10 <?php echo esc_attr($a['height']); ?>">
    <?php echo $img; ?>
    <span class="absolute inset-0 -z-10 bg-gradient-to-t from-ink via-ink/70 via-45% to-ink/0" aria-hidden="true"></span>
    <span class="absolute inset-0 -z-10 bg-ink/25 opacity-0 transition-opacity duration-500 group-hover:opacity-100" aria-hidden="true"></span>

    <?php if ($a['index']) : ?>
      <span class="absolute left-5 top-5 bg-ink/70 px-3 py-1.5 font-mono text-xs text-bridge <?php echo $lg ? 'lg:left-9 lg:top-9' : ''; ?>" aria-hidden="true"><?php echo esc_html($a['index']); ?></span>
    <?php endif; ?>

    <span class="block <?php echo $lg ? 'p-6 sm:p-8 lg:p-10' : 'p-6 lg:p-7'; ?>">
      <?php if ($a['label']) : ?>
        <span class="flex items-center gap-2 font-mono text-sm text-fog/80"><span class="h-px w-6 bg-bridge" aria-hidden="true"></span><?php echo esc_html($a['label']); ?></span>
      <?php endif; ?>
      <<?php echo $tag; ?> class="<?php echo $a['label'] ? 'mt-2' : ''; ?> w-fit font-display font-bold uppercase leading-tight tracking-tight <?php echo $lg ? 'text-2xl md:text-3xl' : 'text-xl md:text-2xl'; ?>" data-no-split>
        <?php echo esc_html($a['title']); ?>
        <span class="notched-line mt-3 w-16 transition-[width] duration-500 ease-out <?php echo $has_url ? 'group-hover:w-full' : ''; ?>" aria-hidden="true"></span>
      </<?php echo $tag; ?>>
      <?php if ($a['body']) : ?>
        <span class="mt-4 block max-w-md font-light leading-relaxed text-fog/85 <?php echo $lg ? 'text-lg' : ''; ?>"><?php echo esc_html($a['body']); ?></span>
      <?php endif; ?>
      <?php if ($has_url && $a['link']) : ?>
        <?php if ($extra) : ?><span class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-4"><a href="<?php echo esc_url($a['url']); ?>" class="inline-flex items-center gap-3 font-mono text-sm font-medium text-fog after:absolute after:inset-0 after:content-[''] focus-visible:outline-none focus-visible:after:outline focus-visible:after:outline-2 focus-visible:after:-outline-offset-4 focus-visible:after:outline-bridge"><?php else : ?>
        <span class="mt-6 inline-flex items-center gap-3 font-mono text-sm font-medium text-fog"><?php endif; ?>
          <?php echo esc_html($a['link']); ?><?php if ($a['sr']) : ?><span class="sr-only"> <?php echo esc_html($a['sr']); ?></span><?php endif; ?>
          <span class="flex h-9 w-9 items-center justify-center ring-1 ring-fog/30 transition-all duration-300 group-hover:translate-x-1 group-hover:bg-bridge group-hover:text-ink group-hover:ring-bridge" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </span>
        <?php if ($extra) : ?></a>
          <a href="<?php echo esc_url($extra['url']); ?>" class="relative z-10 inline-flex items-center px-5 py-2.5 font-mono text-sm font-medium text-fog ring-1 ring-inset ring-fog/40 transition-colors duration-300 hover:bg-fog hover:text-ink"><?php echo esc_html($extra['label']); ?></a>
        </span>
        <?php else : ?></span><?php endif; ?>
      <?php endif; ?>
    </span>
  </<?php echo $el; ?>>
  <?php return ob_get_clean();
}

/**
 * Titular con contraste de pesos (Archivo Expanded Black + Thin, ver src/index.css .pcr-thin).
 * La primera parte va en Black y el resto en Thin; en fondos oscuros la parte fina va en Bridge Orange.
 * Dónde se corta:
 *  - "|" explícito en el texto: "Commercial roofing | built around your building."
 *  - varias frases: tras la primera ("Same family. | Same crew. A new name.")
 *  - si no, antes de la primera palabra de enlace (between, for, with, by, at…),
 *    dejando al menos 2 palabras a cada lado. Títulos cortos o sin corte natural quedan enteros en Black.
 * Devuelve HTML escapado.
 */
function pcr_headline($text) {
  $text = trim((string) $text);
  if (strpos($text, '|') !== false) {
    list($a, $b) = array_map('trim', explode('|', $text, 2));
  } else {
    $a = $text; $b = '';
    $words = preg_split('/\s+/', $text);
    $n = count($words);
    if ($n >= 4) {
      // 1. Primera frase (termina en . ? o ;) con al menos 2 palabras y algo detrás
      foreach ($words as $i => $w) {
        if ($i >= 1 && $i < $n - 1 && preg_match('/[.?;]$/', $w)) {
          $a = implode(' ', array_slice($words, 0, $i + 1));
          $b = implode(' ', array_slice($words, $i + 1));
          break;
        }
      }
      // 2. Primera palabra de enlace (desde la 3.ª palabra)
      if ($b === '') {
        $links = array('between', 'for', 'with', 'that', 'to', 'before', 'so', 'in', 'on', 'of', 'around', 'from', 'when', 'by', 'at', 'about', 'than', 'built', 'without', 'after', 'into', 'and');
        $best = -1;
        for ($i = 2; $i <= $n - 2; $i++) {
          if (in_array(strtolower($words[$i]), $links, true)) { $best = $i; break; }
        }
        if ($best > 0) {
          $a = implode(' ', array_slice($words, 0, $best));
          $b = implode(' ', array_slice($words, $best));
        }
      }
    }
  }
  return esc_html($a) . ($b !== '' ? ' <span class="pcr-thin">' . esc_html($b) . '</span>' : '');
}

/**
 * Contenido de terceros sujeto a "Cookie settings" (src/scripts/consent.js, template-parts/cookie-settings.php).
 * El HTML queda dentro de un <template> inerte: consent.js lo activa si el visitante permite "maps and reviews"
 * (por defecto sí, modelo opt-out de California); si no, muestra un aviso con "Load once" y "Cookie settings".
 * Sin JavaScript se muestra tal cual (<noscript>).
 *  - $kind: 'map' (el aviso cubre el contenedor del mapa) | 'reviews' (aviso en bloque)
 */
function pcr_consent_embed($html, $kind = 'map') {
  if (!$html) {
    return '';
  }
  $is_map = $kind === 'map';
  $what   = $is_map ? 'This map is provided by Google.' : 'Our Google reviews are shown with a widget by Trustindex.';
  $load   = $is_map ? 'Load map once' : 'Load reviews once';
  ob_start(); ?>
  <div class="contents" data-consent-embed="embeds">
    <template><?php echo $html; // HTML de la plantilla que llama / shortcode del plugin ?></template>
    <noscript><?php echo $html; ?></noscript>
    <div class="pcr-consent-ph <?php echo $is_map ? 'absolute inset-0' : 'py-6'; ?> flex flex-col items-start justify-center gap-4 bg-surface p-6 text-ink md:p-8" hidden>
      <p class="font-mono text-sm text-accent"><?php echo $is_map ? 'map · google' : 'reviews · google'; ?></p>
      <p class="max-w-sm leading-relaxed text-ink-muted"><?php echo esc_html($what); ?> It’s turned off in your cookie settings.</p>
      <div class="flex flex-wrap items-center gap-x-5 gap-y-3">
        <button type="button" class="<?php echo esc_attr(pcr_button_classes('secondary')); ?>" data-consent-load><?php echo esc_html($load); ?></button>
        <button type="button" class="font-mono text-sm font-medium text-accent hover:text-accent-hover" data-cookie-settings>Cookie settings</button>
      </div>
    </div>
  </div>
  <?php return ob_get_clean();
}

/**
 * El loader de Trustindex se activa junto con el widget (pcr_consent_embed): el script encolado se quita
 * y el propio shortcode lo carga con su "fallback" cuando consent.js mete el widget en la página.
 */
add_filter('script_loader_tag', function ($tag, $handle) {
  return (!is_admin() && $handle === 'trustindex-loader-js') ? '' : $tag;
}, 10, 2);
