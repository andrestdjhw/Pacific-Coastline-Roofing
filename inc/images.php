<?php

/**
 * Imágenes del tema.
 *
 * ⚠ TODAS SON FOTOS DE STOCK (Unsplash License) usadas solo como ambientación.
 * Brief p. 4: no presentarlas como proyectos de PCR. Sustituir por fotografía real antes del lanzamiento.
 * Créditos en assets/images/CREDITS.md.
 *
 * Cada clave tiene {clave}.webp (1600px) y {clave}-800.webp (800px).
 */
function pcr_image_map() {
  return array(
    'commercial-metal'      => array('alt' => 'Ventilation units on a commercial metal roof', 'h' => 1067),
    'commercial-vent-glass' => array('alt' => 'Low-slope roof membrane with a rooftop vent beside a glass building', 'h' => 1067),
    'commercial-vents'      => array('alt' => 'Rooftop ventilation units on a commercial building', 'h' => 1200),
    'commercial-white-roof' => array('alt' => 'Aerial view of an office building with a white low-slope roof and rooftop units', 'h' => 1165),
    'flashing'              => array('alt' => 'Roofer working on flashing details of a two-story home', 'h' => 1067),
    'house-modern'          => array('alt' => 'Modern residence with a flat roofline and pool', 'h' => 1200),
    'house-white'           => array('alt' => 'Contemporary white home under a blue sky', 'h' => 1061),
    'metal-dormer'          => array('alt' => 'Standing seam metal roof with dormer windows', 'h' => 1067),
    'metal-seam'            => array('alt' => 'Close view of a standing seam metal roof and dormer', 'h' => 1067),
    'roofer-standing'       => array('alt' => 'Roofer assessing a residential roof', 'h' => 1067),
    'roofer-work'           => array('alt' => 'Roofer working on a tile roof with safety scaffolding', 'h' => 1067),
    'shingles-black'        => array('alt' => 'Dark roofing material in close detail', 'h' => 1065),
    'shingles-carry'        => array('alt' => 'Roofer carrying a bundle of shingles across a roof', 'h' => 1067),
    'shingles-remove'       => array('alt' => 'Roofer removing old shingles from a residential roof', 'h' => 1067),
    'tiles-brown'           => array('alt' => 'Clay roof tiles in close detail', 'h' => 1067),
    'tiles-dark'            => array('alt' => 'Pattern of dark roof tiles', 'h' => 1200),
    'tiles-plant'           => array('alt' => 'Tile roof with dormer windows and gutter line', 'h' => 1063),
    'tiles-red'             => array('alt' => 'Red tile roof with skylights against a blue sky', 'h' => 1200),
    // Valores (About): imágenes conceptuales, sin obra de techo, para no parecer proyectos de PCR.
    'value-honesty'         => array('alt' => 'Two people talking at a kitchen table', 'h' => 900),
    'value-integrity'       => array('alt' => 'Hands signing a written agreement', 'h' => 2389),
    'value-quality'         => array('alt' => 'Hand tools resting on a wood workbench', 'h' => 832),
    'value-property'        => array('alt' => 'Covered front porch looking out on a residential street', 'h' => 1067),
    'value-safety'          => array('alt' => 'Hard hats and work gloves hanging on hooks', 'h' => 2400),
    'audience-managers'     => array('alt' => 'Apartment building with balconies in warm afternoon light', 'h' => 2400),
    'audience-developers'   => array('alt' => 'Aerial view of a crew placing steel rebar on a construction site', 'h' => 1110),
  );
}

function pcr_img_url($key, $small = false) {
  return get_theme_file_uri('/assets/images/' . $key . ($small ? '-800' : '') . '.webp');
}

/**
 * <img> responsivo. $opts: class, sizes, eager (bool), alt (override; '' = decorativa).
 */
function pcr_img($key, $opts = array()) {
  $map = pcr_image_map();
  if (!isset($map[$key])) {
    return '';
  }

  $o = wp_parse_args($opts, array(
    'class' => '',
    'sizes' => '(min-width: 768px) 50vw, 100vw',
    'eager' => false,
    'alt'   => $map[$key]['alt'],
  ));

  return sprintf(
    '<img src="%s" srcset="%s 800w, %s 1600w" sizes="%s" width="1600" height="%d" alt="%s" class="%s" %s decoding="async">',
    esc_url(pcr_img_url($key)),
    esc_url(pcr_img_url($key, true)),
    esc_url(pcr_img_url($key)),
    esc_attr($o['sizes']),
    (int) $map[$key]['h'],
    esc_attr($o['alt']),
    esc_attr($o['class']),
    $o['eager'] ? 'fetchpriority="high"' : 'loading="lazy"'
  );
}
