<?php

/**
 * Crea las páginas del brief si no existen (una sola vez por versión).
 * Cada slug usa automáticamente su plantilla page-{slug}.php.
 */
define('PCR_PAGES_VERSION', '3');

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
    'privacy-policy'         => 'Privacy Policy',
    'terms-and-conditions'   => 'Terms and Conditions',
    'home'                   => 'Home',
    'blog'                   => 'Blog',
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

  // Portada estática (front-page.php) y página de entradas /blog/ (home.php).
  $home = get_page_by_path('home');
  $blog = get_page_by_path('blog');
  if ($home && $blog) {
    update_option('show_on_front', 'page');
    update_option('page_on_front', $home->ID);
    update_option('page_for_posts', $blog->ID);
  }

  // Las entradas conservan las URL del sitio actual (joroofinginc.com/blog/slug).
  if (get_option('permalink_structure') === '/%postname%/') {
    update_option('permalink_structure', '/blog/%postname%/');
  }

  update_option('pcr_pages_version', PCR_PAGES_VERSION);
  flush_rewrite_rules();
}

add_action('admin_init', 'pcr_create_pages');
