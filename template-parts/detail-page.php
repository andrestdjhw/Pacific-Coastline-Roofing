<?php
/**
 * Layout compartido para fichas de servicio y de sistema.
 * Args: eyebrow, title, intro, image, media (foto de la biblioteca para el hero), photo (nº de foto real de la galería),
 *       sections [['title', 'body', 'image', 'media', 'photo']], faq [['q', 'a']], ctas, related [['label', 'url']],
 *       signs ['eyebrow', 'title', 'intro', 'items' => [['title', 'body']]] (bloque oscuro tras la primera sección),
 *       steps ['eyebrow', 'title', 'items' => [['title', 'body']]] (proceso numerado tras las secciones),
 *       form (bool: formulario + mapa en lugar del CTA final; solo si la página no tiene otro formulario).
 */
$a = wp_parse_args($args, array(
  'eyebrow'  => '',
  'title'    => '',
  'intro'    => '',
  'image'    => '',
  'media'    => '',
  'photo'    => 0,
  'sections' => array(),
  'faq'      => array(),
  'ctas'     => array(),
  'related'  => array(),
  'signs'    => array(),
  'steps'    => array(),
  'form'     => false,
));

get_template_part('template-parts/hero', null, array(
  'eyebrow' => $a['eyebrow'],
  'title'   => $a['title'],
  'body'    => $a['intro'],
  'ctas'    => $a['ctas'],
  'image'   => $a['image'],
  'media'   => $a['media'],
  'photo'   => $a['photo'],
));

foreach ($a['sections'] as $i => $section) {
  get_template_part('template-parts/section', null, array(
    'title'   => $section['title'],
    'body'    => $section['body'],
    'image'   => isset($section['image']) ? $section['image'] : '',
    'media'   => isset($section['media']) ? $section['media'] : '',
    'photo'   => isset($section['photo']) ? $section['photo'] : 0,
    'tone'    => $i % 2 ? 'muted' : 'default',
    'reverse' => (bool) ($i % 2),
  ));
  // El bloque oscuro de puntos clave va después de la primera sección, para alternar ritmo claro / oscuro.
  if ($i === 0 && $a['signs']) {
    get_template_part('template-parts/service-signs', null, $a['signs']);
  }
}

if ($a['steps']) {
  get_template_part('template-parts/steps', null, $a['steps']);
}

if ($a['faq']) {
  get_template_part('template-parts/faq', null, array(
    'title'  => 'Frequently Asked Questions',
    'items'  => $a['faq'],
    // Skyline de San Francisco (biblioteca de medios) como fondo de la sección
    'media'  => 'san-francisco-skyline-2026-09',
    'schema' => true,
    'class'  => 'border-t border-ink/10',
  ));
}

if ($a['form']) {
  get_template_part('template-parts/form-map');
} else {
  get_template_part('template-parts/cta', null, array('ctas' => $a['ctas']));
}
get_template_part('template-parts/related-links', null, array('links' => $a['related']));
