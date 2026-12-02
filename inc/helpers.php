<?php

/**
 * URL interna a partir de un slug: pcr_url('contact', ['type' => 'commercial']).
 */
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
  $base = 'group inline-flex items-center justify-center gap-2 rounded-full px-6 py-3.5 text-sm font-semibold transition-all duration-300';

  if ($variant === 'link') {
    return 'group inline-flex items-center gap-2 font-semibold ' . ($inverse ? 'text-white' : 'text-accent hover:text-accent-hover');
  }

  if ($variant === 'secondary') {
    return $base . ($inverse
      ? ' text-white ring-1 ring-inset ring-white/40 hover:bg-white hover:text-ink'
      : ' text-ink ring-1 ring-inset ring-ink/20 hover:bg-ink hover:text-white hover:ring-ink');
  }

  return $base . ' bg-accent text-white shadow-lg shadow-accent/20 hover:-translate-y-0.5 hover:bg-accent-hover hover:shadow-xl hover:shadow-accent/30';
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
 * Etiqueta superior con línea de acento.
 */
function pcr_eyebrow($text, $dark = false, $extra = '') {
  if (!$text) {
    return;
  }
  printf(
    '<p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.22em] %s %s"><span class="h-px w-10 %s" aria-hidden="true"></span>%s</p>',
    $dark ? 'text-white/80' : 'text-accent',
    esc_attr($extra),
    $dark ? 'bg-white/60' : 'bg-accent',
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
