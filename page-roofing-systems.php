<?php
/**
 * Roofing Systems — hub educativo (brief p. 15).
 * Pizarra, solar e impermeabilización: no crear fichas hasta validar alcance y credenciales.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'metal-dormer',
    'eyebrow' => 'Roofing Systems',
    'title'   => 'Understand Your Roofing Options',
    'body'    => 'The right roofing system depends on more than appearance. Roof configuration, building requirements, existing conditions and project goals all influence material selection.',
  ));

  $systems = array(
    array('Asphalt Shingles', 'A range of profiles and appearances for suitable sloped roofs.', 'asphalt-shingle-roofing', 'shingles-black'),
    array('Metal Roofing', 'Metal roofing configurations that may suit different architectural and project requirements.', 'metal-roofing', 'metal-seam'),
    array('Tile Roofing', 'A material option with distinctive profiles and structural considerations.', 'tile-roofing', 'tiles-brown'),
    array('TPO Roofing', 'A membrane system commonly associated with low-slope roofing applications.', 'tpo-roofing', 'commercial-vent-glass'),
    array('Flat Roofing', 'Roofing approaches for low-slope buildings, with attention to drainage and system details.', 'flat-roofing', 'commercial-vents'),
  );

  get_template_part('template-parts/cards', null, array(
    'item_heading' => 'h2',
    'items'        => array_map(function ($s) {
      return array(
        'title' => $s[0],
        'body'  => $s[1],
        'image' => $s[3],
        'link'  => array('label' => 'Explore System', 'sr' => ': ' . $s[0], 'url' => pcr_url($s[2])),
      );
    }, $systems),
  ));

  get_template_part('template-parts/cta', null, array(
    'ctas' => array(array('label' => 'Discuss Your Roofing Options', 'url' => pcr_url('contact'))),
  ));

  get_template_part('template-parts/related-links', null, array('links' => array(
    array('label' => 'Roofing Services', 'url' => pcr_url('roofing-services')),
    array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing')),
    array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing')),
  )));
  ?>
</main>

<?php get_footer();
