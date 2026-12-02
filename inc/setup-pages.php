<?php

/**
 * Crea las páginas del brief si no existen (una sola vez por versión).
 * Cada slug usa automáticamente su plantilla page-{slug}.php.
 */
define('PCR_PAGES_VERSION', '1');

function pcr_required_pages() {
  return array(
    'commercial-roofing'     => 'Commercial Roofing',
    'residential-roofing'    => 'Residential Roofing',
    'roofing-services'       => 'Roofing Services',
    'roof-installation'      => 'Roof Installation',
    'roof-replacement'       => 'Roof Replacement',
    'roof-repair'            => 'Roof Repair',
    'roof-maintenance'       => 'Roof Maintenance',
    'gutters'                => 'Gutter Services',
    'roofing-systems'        => 'Roofing Systems',
    'asphalt-shingle-roofing'=> 'Asphalt Shingles',
    'metal-roofing'          => 'Metal Roofing',
    'tile-roofing'           => 'Tile Roofing',
    'tpo-roofing'            => 'TPO Roofing',
    'flat-roofing'           => 'Flat Roofing',
    'about'                  => 'About',
    'our-process'            => 'Our Process',
    'quality-and-safety'     => 'Safety & Quality',
    'projects'               => 'Our Work',
    'service-areas'          => 'Service Areas',
    'resources'              => 'Resources & FAQs',
    'contact'                => 'Contact',
  );
}

function pcr_create_pages() {
  if (get_option('pcr_pages_version') === PCR_PAGES_VERSION || !current_user_can('publish_pages')) {
    return;
  }

  foreach (pcr_required_pages() as $slug => $title) {
    if (!get_page_by_path($slug)) {
      wp_insert_post(array(
        'post_type'   => 'page',
        'post_status' => 'publish',
        'post_name'   => $slug,
        'post_title'  => $title,
      ));
    }
  }

  update_option('pcr_pages_version', PCR_PAGES_VERSION);
  flush_rewrite_rules();
}

add_action('admin_init', 'pcr_create_pages');
