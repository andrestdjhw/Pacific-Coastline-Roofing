<?php
/**
 * Layout compartido para fichas de servicio y de sistema.
 * Args: eyebrow, title, intro, image, sections [['title', 'body', 'image']], faq [['q', 'a']], ctas, related [['label', 'url']].
 */
$a = wp_parse_args($args, array(
  'eyebrow'  => '',
  'title'    => '',
  'intro'    => '',
  'image'    => '',
  'sections' => array(),
  'faq'      => array(),
  'ctas'     => array(),
  'related'  => array(),
));

get_template_part('template-parts/hero', null, array(
  'eyebrow' => $a['eyebrow'],
  'title'   => $a['title'],
  'body'    => $a['intro'],
  'ctas'    => $a['ctas'],
  'image'   => $a['image'],
));

foreach ($a['sections'] as $i => $section) {
  get_template_part('template-parts/section', null, array(
    'title'   => $section['title'],
    'body'    => $section['body'],
    'image'   => isset($section['image']) ? $section['image'] : '',
    'tone'    => $i % 2 ? 'muted' : 'default',
    'reverse' => (bool) ($i % 2),
  ));
}

if ($a['faq']) {
  get_template_part('template-parts/faq', null, array('items' => $a['faq']));
}

get_template_part('template-parts/cta', null, array('ctas' => $a['ctas']));
get_template_part('template-parts/related-links', null, array('links' => $a['related']));
