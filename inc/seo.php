<?php

/**
 * Meta title y description por página (brief, sección "SEO y estructura" de cada página).
 * Clave '' = homepage.
 */
function pcr_seo_map() {
  return array(
    '' => array('Pacific Coastline Roofing | Bay Area Roofing Contractor (Formerly J.O. Roofing)', 'Clear answers, protected properties and one project lead, from the first visit to the final walkthrough. Formerly J.O. Roofing.'),
    'commercial-roofing' => array('Commercial Roofing in the Bay Area | Pacific Coastline Roofing', 'Discuss commercial roof installation, replacement, repair and maintenance with a team focused on scope, communication and project coordination.'),
    'residential-roofing' => array('Residential Roofing in the Bay Area | Pacific Coastline Roofing', 'Explore residential roof replacement, repair and material options with clear communication and respect for your home.'),
    'roofing-services' => array('Roofing Services in the Bay Area | Pacific Coastline Roofing', 'Explore roof installation, replacement, repair, maintenance and gutter services for your property.'),
    'roof-installation' => array('Roof Installation in the Bay Area | Pacific Coastline Roofing', 'Plan a roof installation around your building, materials and project requirements.'),
    'roof-replacement' => array('Roof Replacement in the Bay Area | Pacific Coastline Roofing', 'Understand your roof condition, replacement options and what to expect during the project.'),
    'roof-repair' => array('Roof Repair in the Bay Area | Pacific Coastline Roofing', 'Discuss roofing damage, leaks and repair options based on the condition of your property.'),
    'roof-maintenance' => array('Roof Maintenance in the Bay Area | Pacific Coastline Roofing', 'Discuss roof care and maintenance needs based on the condition and system of your property.'),
    'gutters' => array('Gutter Services in the Bay Area | Pacific Coastline Roofing', 'Discuss gutter and roof drainage needs in relation to your property and roofing system.'),
    'roofing-systems' => array('Roofing Systems & Materials | Pacific Coastline Roofing', 'Explore shingles, metal, tile, TPO and flat roofing options and discuss what fits your building.'),
    'asphalt-shingle-roofing' => array('Asphalt Shingles in the Bay Area | Pacific Coastline Roofing', 'Shingle roofing options for suitable sloped roofs.'),
    'metal-roofing' => array('Metal Roofing in the Bay Area | Pacific Coastline Roofing', 'Explore metal roofing options for your building.'),
    'tile-roofing' => array('Tile Roofing in the Bay Area | Pacific Coastline Roofing', 'Explore tile roofing options and structural considerations.'),
    'tpo-roofing' => array('TPO Roofing in the Bay Area | Pacific Coastline Roofing', 'Discuss TPO membrane options for low-slope roofing projects.'),
    'flat-roofing' => array('Flat Roofing in the Bay Area | Pacific Coastline Roofing', 'Explore low-slope roofing solutions and drainage considerations.'),
    'about' => array('About Pacific Coastline Roofing | Formerly J.O. Roofing', 'Same family. Same crew. A new name. The story of Juan Osorio and Pacific Coastline Roofing, formerly J.O. Roofing.'),
    'our-process' => array('How We Work | Pacific Coastline Roofing', 'Protect it. Explain it. Leave it better. Our five-step process, site log and the Roof Record you receive at the end of every project.'),
    'quality-and-safety' => array('Roofing Quality & Property Care | Pacific Coastline Roofing', 'Learn how clear communication, property protection and attention to workmanship shape our roofing approach.'),
    'projects' => array('Roofing Projects | Pacific Coastline Roofing', 'Explore real roofing projects, property types and roofing systems from Pacific Coastline Roofing.'),
    'service-areas' => array('Bay Area Roofing Service Areas | Pacific Coastline Roofing', 'Contact Pacific Coastline Roofing to discuss roofing services and project availability in your area.'),
    'resources' => array('Roofing Resources & FAQs | Pacific Coastline Roofing', 'Find answers about roofing estimates, materials, repairs and what to expect during your project.'),
    'contact' => array('Schedule a Roof Inspection | Pacific Coastline Roofing', 'Tell us about your residential or commercial roofing project and request an estimate.'),
  );
}

function pcr_current_seo() {
  $map = pcr_seo_map();

  if (is_front_page()) {
    return $map[''];
  }

  if (is_page()) {
    $slug = get_post_field('post_name', get_queried_object_id());
    return isset($map[$slug]) ? $map[$slug] : null;
  }

  return null;
}

add_filter('pre_get_document_title', function ($title) {
  $seo = pcr_current_seo();
  return $seo ? $seo[0] : $title;
});

add_action('wp_head', function () {
  $seo = pcr_current_seo();
  $description = $seo ? $seo[1] : '';

  if (!$description && is_singular() && has_excerpt()) {
    $description = wp_strip_all_tags(get_the_excerpt());
  }

  if ($description) {
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  }

  // Open Graph con el nombre completo (CLAUDE_PCR.md §11).
  printf('<meta property="og:site_name" content="Pacific Coastline Roofing">' . "\n");
  printf('<meta property="og:type" content="%s">' . "\n", is_singular('post') ? 'article' : 'website');
  printf('<meta property="og:title" content="%s">' . "\n", esc_attr($seo ? $seo[0] : wp_get_document_title()));
  if ($description) {
    printf('<meta property="og:description" content="%s">' . "\n", esc_attr($description));
  }
  printf('<meta property="og:url" content="%s">' . "\n", esc_url(is_singular() ? get_permalink() : home_url(add_query_arg(array()))));
}, 1);

/**
 * Schema RoofingContractor (prompt de 828, "SEO y técnico"): nombre completo, alternateName del nombre anterior,
 * sin ratings ni estrellas. areaServed solo con lo confirmado (región + ciudades de pcr_service_areas()).
 */
add_action('wp_head', function () {
  if (!is_front_page()) {
    return;
  }
  $config  = pcr_site_config();
  $contact = $config['contact'];
  $schema  = array(
    '@context'      => 'https://schema.org',
    '@type'         => 'RoofingContractor',
    'name'          => 'Pacific Coastline Roofing',
    'alternateName' => 'J.O. Roofing',
    'url'           => home_url('/'),
    'image'         => get_theme_file_uri('/assets/favicon/pcr-192.png'),
    'areaServed'    => array_merge(
      array(array('@type' => 'Place', 'name' => 'San Francisco Bay Area')),
      array_map(function ($city) { return array('@type' => 'City', 'name' => is_array($city) ? $city['name'] : $city); }, pcr_service_areas())
    ),
  );
  if (!empty($contact['phone'])) {
    $schema['telephone'] = '+1-' . implode('-', array_slice(preg_split('/\D+/', $contact['phone'], -1, PREG_SPLIT_NO_EMPTY), 0, 3));
  }
  if (!empty($contact['email'])) {
    $schema['email'] = $contact['email'];
  }
  if (!empty($contact['address']) && preg_match('/^(.+),\s*(.+),\s*([A-Z]{2})\s+(\d{5})$/', $contact['address'], $m)) {
    $schema['address'] = array('@type' => 'PostalAddress', 'streetAddress' => $m[1], 'addressLocality' => $m[2], 'addressRegion' => $m[3], 'postalCode' => $m[4], 'addressCountry' => 'US');
  }
  $schema['sameAs'] = array_values(array_filter($config['social'], function ($url, $key) { return $key !== 'google'; }, ARRAY_FILTER_USE_BOTH));
  echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}, 5);
