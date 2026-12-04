<?php
/**
 * Service Areas (brief p. 25).
 * No listar ciudades hasta confirmarlas. Las páginas /service-areas/[city]/ se crean solo con contenido local propio.
 */
get_header(); ?>

<main id="main">
  <?php
  get_template_part('template-parts/hero', null, array(
    'image'   => 'house-white',
    'eyebrow' => 'Service Areas',
    'title'   => 'Roofing Services Across the Bay Area',
    'body'    => 'Pacific Coastline Roofing works with residential and commercial clients. Tell us where your property is located so we can discuss availability and the requirements of your project.',
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Commercial Project Coverage',
    'image'   => 'commercial-metal',
    'body'  => 'Commercial project locations are evaluated based on the requirements and scope of the work. Contact our team to discuss your project location.',
    'ctas'  => array(array('label' => 'Commercial Roofing', 'url' => pcr_url('commercial-roofing'), 'variant' => 'link')),
  ));

  get_template_part('template-parts/section', null, array(
    'title' => 'Residential Service Areas',
    'image'   => 'house-modern',
    'reverse' => true,
    'body'  => 'Share your city or ZIP code when requesting an estimate so we can confirm whether your property is within our residential service area.',
    'tone'  => 'muted',
    'ctas'  => array(array('label' => 'Residential Roofing', 'url' => pcr_url('residential-roofing'), 'variant' => 'link')),
  ));

  get_template_part('template-parts/contact-details', null, array(
    'eyebrow' => 'Coverage Map',
    'title'   => 'Based in the San Francisco Bay Area',
    'body'    => 'Share your city or ZIP code when requesting an estimate so we can confirm availability for your property.',
  ));

  get_template_part('template-parts/cta', null, array(
    'ctas' => array(array('label' => 'Check Project Availability', 'url' => pcr_url('contact'))),
  ));
  ?>
</main>

<?php get_footer();
