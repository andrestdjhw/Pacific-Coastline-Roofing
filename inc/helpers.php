<?php

/**
 * URL interna a partir de un slug: pcr_url('contact', ['type' => 'commercial']).
 */
function pcr_url($path = '', $query = array()) {
  $url = $path === '' ? home_url('/') : home_url('/' . trim($path, '/') . '/');
  return $query ? add_query_arg($query, $url) : $url;
}

/**
 * Clases de botón. $inverse se usa sobre fondos oscuros.
 */
function pcr_button_classes($variant = 'primary', $inverse = false) {
  $base = 'inline-flex items-center justify-center rounded-md px-5 py-3 text-sm font-semibold transition-colors';

  if ($variant === 'link') {
    return 'font-semibold underline underline-offset-4 hover:no-underline ' . ($inverse ? 'text-white' : 'text-ink');
  }

  if ($variant === 'secondary') {
    return $base . ($inverse
      ? ' border border-white/40 text-white hover:border-white'
      : ' border border-ink/20 text-ink hover:border-ink');
  }

  return $base . ($inverse
    ? ' bg-white text-ink hover:bg-surface'
    : ' bg-accent text-white hover:bg-accent-hover');
}

/**
 * Renderiza una fila de CTAs: [['label' => '', 'url' => '', 'variant' => 'primary|secondary|link', 'sr' => '']].
 */
function pcr_render_ctas($ctas, $inverse = false, $class = 'mt-8') {
  if (empty($ctas)) {
    return;
  }

  echo '<div class="flex flex-wrap items-center gap-4 ' . esc_attr($class) . '">';
  foreach ($ctas as $cta) {
    $variant = isset($cta['variant']) ? $cta['variant'] : 'primary';
    printf(
      '<a href="%s" class="%s">%s%s</a>',
      esc_url($cta['url']),
      esc_attr(pcr_button_classes($variant, $inverse)),
      esc_html($cta['label']),
      !empty($cta['sr']) ? '<span class="sr-only"> ' . esc_html($cta['sr']) . '</span>' : ''
    );
  }
  echo '</div>';
}

/**
 * Imprime uno o varios párrafos.
 */
function pcr_paragraphs($body, $class = 'text-lg leading-relaxed text-ink-muted') {
  foreach ((array) $body as $paragraph) {
    echo '<p class="' . esc_attr($class) . '">' . esc_html($paragraph) . '</p>';
  }
}
